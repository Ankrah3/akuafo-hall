"""Generate a URL-by-URL owner review from the structured mirror manifest."""
import json
from pathlib import Path

data = json.loads(Path('docs/import-data/content.json').read_text())
base = "https://akuafo-hall.ddev.site:8443"
mirror = Path("docs/reference-site/akuafo-hall.vercel.app")
saved = {"/" + str(f.relative_to(mirror).with_suffix("")) for f in mirror.rglob("*.html")}
saved.remove("/index")
saved.add("/")
rows = {}
for key, node in (data["items"] | data["pages"]).items():
    path = node["path"]
    if not path:
        continue
    kind, values = node["type"], node["fields"]
    sections = [x for x in node.get("blocks", []) if not x.get("disabled")]
    placements = []
    for section in sections:
        label = section["type"]
        if label == "view":
            label += " with title" if section["key"] == "hall_people-block_1" else " with title and More link"
        elif "view_mode" in section:
            label += " / " + section["view_mode"]
        placements.append(f"{section['region']} → {section['placement']} ({label})")
    paragraphs = []
    views = [x['key'] for x in sections if x['type']=='view']
    if 'view' in node:
        views.append(node['view'])
        placements.append("content → hall_main")
    if path == '/home':
        kind = 'block route + homepage_slide'
    # Keep original heading text for comparison even when the View now owns it.
    compare = [x["fields"]["heading"] for x in node.get("blocks", []) if x["fields"].get("heading")]
    if kind == "page":
        placements.append("content → hall_main (Basic page Body)")
    elif path in ("/about/past-hall-masters", "/management/hall-council", "/management/management"):
        kind = "views_page + person"
        paragraphs = ["appointment"]
    elif path == "/jcr":
        kind = "block route + person"
        paragraphs = ["appointment"]
    elif kind == "person":
        paragraphs = ["appointment"]
        a = values["appointments"][0]["fields"]
        compare = [a.get("tenure", a["role"]), "portrait and archive return", "biography" if values.get("bio") else "shared avatar"]
    elif kind == "office":
        staff = [p["title"] for p in data["items"].values() for a in p["fields"].get("appointments", []) if a["fields"].get("office") == "node:" + key]
        compare = ["banner, remit and officer links", *staff]
        views.append("hall_people-staff")
        placements.append("related → hall_officers")
    elif kind in ("news", "event"):
        compare = ["lead photo and story paragraphs" if kind == "news" else "10 December 2026, Quadrangle, lead image and copy"]
        compare.append("no More or View all blocks")
    elif not sections:
        views.append("hall_"+dict(facility="facilities", newsletter="newsletters", announcement="announcements")[kind]+"-related")
        group = views[-1][5:-8]
        placements.append(f"related → hall_more_{group}" + ("" if kind == "newsletter" else f", hall_return_{group}"))
        compare = [dict(facility="photo, available description and three related cards",
                        newsletter="issue introduction and sample PDF",
                        announcement="starter copy, two other notices and archive link")[kind]]
    notes = {
        "/newsletters/academic-and-student-life-bulletin":"larger download button and no View all newsletters link",
        "/home":"three slides, active dot playback controls, 2 equal news cards, 3 notices editable from the block pencil, one event card and larger right-aligned News and Events links, 1 newsletter card with courtyard photo and a right-aligned archive link, 4 facilities and 1955 badge",
        "/about":"Profile and Motto visible with either image position, Logo placement disabled",
        "/about/facilities":"5 images, all five descriptions and order",
        "/about/past-hall-masters":"Views fields, 20 Events-style cards, portrait or initials, tenure ranges and profile links, no add button",
        "/management":"same welcome as home without CTA",
        "/management/hall-council":"Message spotlight with three introductory paragraphs, View heading without a line, 17 Events-style cards, names and roles, portraits or initials",
        "/management/management":"Message spotlight, View heading, 7 member cards with roles and profile links in source order",
        "/management/offices":"Offices Message spotlight with four paragraphs, then 6 alternating Office cards with photos, titles, summaries and green View full details links",
        "/management/organogram":"one Basic page edit form, uncropped chart, hierarchy, all five units and nested lists",
        "/jcr":"full-width aerial banner with centered title, president, three executive cards with green names and roles, no add link, publish through Content → Add content → Person",
        "/contact":"shared address, phone, email and mail client draft",
        "/faqs":"two visible answers in order",
        "/news":"full-width aerial banner with centered title, new residents then Farmers’ Market",
        "/events":"full-width aerial banner with centered title, one archived Christmas event",
        "/newsletters":"full-width aerial banner with centered title, cover, issue link and direct PDF",
        "/announcements":"3 linked notices with dates and summaries",
        "/news-events":"2 articles, 1 event and 3 notices",
        "/forms-downloads":"retain starter copy and no invented files",
    }
    if kind not in ("news", "event"):
        compare.append(notes.get(path,"check body, spacing and return links"))
    if path == "/management/offices/68":
        compare.append("retain conflicting bursary description")
    row = (kind, "<br>".join(placements) or "content → hall_main", ", ".join(dict.fromkeys(paragraphs)) or "—", ", ".join(views) or "—", node["title"]+" · "+" · ".join(dict.fromkeys(compare)))
    if path != "/page-not-found":
        actual = "/" if path == "/home" else path
        if kind != "newsletter":
            rows[actual] = (actual, row)
        if node.get("nid"):
            rows["/node/"+str(node["nid"])] = (actual, row)
for alias, primary in data["aliases"].items():
    rows[alias] = (alias, rows[primary][1])
assert not saved - rows.keys()
lines = ["# Akuafo Hall review checklist", "",
    "Compare each local mirror page with Drupal at 360, 768 and 1280 pixels. Check the crest, main and section menus, mobile toggle, social icons, footer columns, focus order and image cropping throughout. Boxes are for owner sign-off. Automated checks do not mark them complete.", "",
    "Use the pencil on each placed block for text or links and the card pencil for individual entries. Use Manage listed content for list records. Administrators can find placements under Structure → Block layout and edit display settings in Views. Node pages use content → hall_main. Shared header and footer placements are in the [region map](CONTENT-MODEL.md#stable-hall-regions). A related display stays hidden with no other items. The newsletter also retains its numeric route. The homepage event has passed. Review outstanding copy and media in [NEEDS-REVIEW.md](NEEDS-REVIEW.md)."]
for title, paths in [("Saved pages",saved), ("Additional router paths and numeric variants",rows.keys()-saved)]:
    lines += ["","## "+title, "", "| Reviewed | Reference URL | Drupal URL | Route or node | Region → placement | Paragraphs | Views | What to compare |","|---|---|---|---|---|---|---|---|"]
    for path in sorted(paths):
        target, row = rows[path]
        lines.append("| ☐ | ["+path+"](https://akuafo-hall.vercel.app"+path+") | ["+target+"]("+base+target+") | "+" | ".join(row)+" |")
lines += ["", "Also open an unknown URL. Confirm HTTP 404, the shared header and footer and the working Return home link from the CTA in content → hall_page_not_found_01 (Message spotlight / Call to action) on /page-not-found."]
Path("docs/REVIEW-CHECKLIST.md").write_text("\n".join(lines)+"\n")
print(len(rows),"review rows")

