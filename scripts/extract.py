from pathlib import Path
import re,html,json,collections,urllib.parse
root=Path('docs/reference-site/akuafo-hall.vercel.app')
pages={('/'+str(p.relative_to(root))[:-5]).replace('/index','/'):p.read_text() for p in sorted(root.rglob('*.html'))}
def clean(s):return ' '.join(html.unescape(re.sub('<[^>]+>',' ',s)).split())
main={k:s.split('<main')[1].split('>',1)[1].split('</main>')[0] for k,s in pages.items()}
js=next(root.glob('assets/content*')).read_text()
def parse(s):return json.loads(s.replace('\\\\','\\').replace("\\'","'").replace('\\`','`'))
routes=parse(js.split('t=JSON.parse(`')[1].split('`),i=')[0])
nodes=parse(js.split('i=JSON.parse(`')[1].split('`),n=')[0])
home=parse(js.split("e=JSON.parse('")[1].split("'),a=")[0])

from datetime import datetime, timezone
from hashlib import sha256

out = Path("docs/import-data")
data = {"media": {}, "items": {}}
items = data["items"]
facility_descriptions = json.loads((out / "facility-descriptions.json").read_text())
review = []
logo = "/images/akuafo-hall-logo.png"
avatar = "/media/akuafo/profile-placeholders/avatar.png"

def media(url, alt, *, supplied=False):
    path = urllib.parse.unquote(url)
    file = (Path("docs/assets-raw") if supplied else root) / path.lstrip("/")
    assert file.is_file(), path
    key = sha256(file.read_bytes()).hexdigest()
    if re.search("avatar|placeholder",path,re.I):
        alt = "Portrait placeholder"
    elif "/pages/AKUAFO" in path:
        alt = "Aerial view of Akuafo Hall"
    elif "/offices/logo" in path:
        alt = "Akuafo Hall crest"
    data["media"].setdefault(key, dict(path=path, alt=alt.strip(),
        review=bool(re.search("avatar|placeholder|sample",path,re.I))))
    if supplied:
        data["media"][key]["source"] = "assets-raw"
    return "media:" + key

def image(obj, prefix="", fallback="Akuafo Hall"):
    url = obj.get(prefix+"image_url")
    if url:
        alt = obj.get(prefix+"image_alt") or ""
        if len(alt.strip()) < 5 or alt.isnumeric():
            alt = obj.get("title") or fallback
        return media(url,alt)

def add(key, kind, title, path="", issue="", **fields):
    assert key not in items, key
    items[key] = dict(type=kind, title=title.strip(), path=path,
        fields=dict(fields, needs_review=int(bool(issue))))
    if issue:
        review.append((path or key, title.strip(), issue))
    return items[key]["fields"]

def part(kind, **fields):
    return dict(type=kind,fields=fields)

def link(url,title):
    return dict(uri="internal:"+url,title=title)

def embed(display,heading="",url="",label="",**kwargs):
    return part("listing",display=display,heading=heading,
        link=link(url,label) if url else None,**kwargs)

def hero(heading, obj=None, intro=""):
    return part("page_hero",heading=heading,intro=intro,image=image(obj or {},fallback=heading))

def prose(title,copy,subheading=False):
    return part("rich_text",heading=title,copy=copy,subheading=int(subheading))

def page(path,title,*sections,issue=""):
    add(path,"landing_page",title,path,issue)
    blocks = items[path]["blocks"] = []
    counts = collections.Counter()
    for block in sections:
        kind, fields = block["type"], block["fields"]
        counts[kind] += 1
        key = f"{path}/{kind}/{counts[kind]}"
        if kind == "listing":
            key = f"{path}/{fields['display']}"
        if kind == "page_hero" and fields["heading"] == "Leadership":
            key = "shared/leadership"
        if kind == "message_spotlight" and fields["person"] == "node:63":
            key = "shared/hall-master"
            if path == "/management":
                block["reuse"] = True
                block["fields"] = spotlight(cta=True)["fields"]
        blocks.append(dict(block, key=key))
    if path == "/contact":
        for i, kind in [(0, "contact_info"), (2, "enquiry")]:
            blocks.append(dict(type=kind, fields={}, key="shared/"+kind,
                               uuid="ab372d61-dcae-44cc-bf00-8f935a70c10"+str(i)))

def spotlight(jcr=False,cta=False):
    return part("message_spotlight",heading="Welcome from the "+("JCR President" if jcr else "Hall Master"),
        person="node:"+("99" if jcr else "63"),
        message=routes["/jcr"]["president"]["body"] if jcr else home["hall_master"]["message"],
        group="term:"+("JCR Executives" if jcr else "Akuafo Hall Management"),
        link=link("/management","View full message") if cta else None)

# Reserve every numeric detail path before creating nodes with automatic IDs.
for n in nodes:
    kind, key, f = n["type"], n["id"], n["fields"]
    if kind not in ["announcement","event","news","newsletter","facility"]:
        continue
    date = datetime.fromtimestamp(int(n["date"]),timezone.utc).date().isoformat()
    url = n["url"]
    extra = {}
    issue = ""
    if kind == "facility":
        extra["weight"] = f["field_home_weight"][0]
    if kind == "announcement":
        extra.update(published=date,pin=1,weight=key)
        issue = clean(f["body"][0])
    if kind == "event":
        extra.update(start=f["field_event_date"][0],venue=f["field_location"][0])
        issue = "Confirm schedule and timezone. The source displays a date but describes details as pending."
    if kind == "news":
        extra.update(published=date,featured=int(key=="45"))
        issue = "Verify September publication date against October story."
        if key == "45":
            extra["gallery"] = []
            for entry in f["field_news_story_images"]:
                if (root / urllib.parse.unquote(entry["url"]).lstrip("/")).is_file():
                    extra["gallery"].append(media(entry["url"],entry["alt"]))
                else:
                    extra["gallery"].append(media(logo,"Akuafo Hall logo"))
                    review.append((url,entry["name"],"Missing gallery file. Hall logo placeholder, excluded from public gallery."))
    if kind == "newsletter":
        pdf = f["field_newsletter_document"][0]
        extra.update(issue_date=date,series="Akuafo Hall Newsletter",pdf=media(pdf["url"],pdf["alt"]))
        url = "/newsletters/academic-and-student-life-bulletin"
        issue = "Replace sample-akuafo-newsletter.pdf with approved issue."
    pic = f["field_home_image"]
    add(key,kind,n["title"],url,issue,copy="".join(f["body"]),
        photo=media(pic[0]["url"],n["title"]) if pic else None,**extra)
    if kind == "facility" and str(key) in facility_descriptions:
        items[key]["fields"]["copy"] = "<p>" + html.escape(facility_descriptions[str(key)]) + "</p>"
    if url == "/newsletters/academic-and-student-life-bulletin":
        items[key]["fields"]["photo"] = media(
            "/academic-and-student-life-bulletin.jpg",
            "Akuafo Hall courtyard with a paved walkway and a white and green residence building", supplied=True)
    if "issue_date" in items[key]["fields"]:
        items[key]["fields"]["issue"] = items[key]["fields"].pop("issue_date")
    items[key]["nid"] = int(key)
    items[key]["created"] = int(n["date"])

offices = routes["/management/offices"]["offices"]
for i,o in enumerate(offices):
    unit = routes[o["url"]]
    issue = "Deputy Hall Tutor heading with Hall Bursary responsibilities." if o["id"]=="68" else ""
    add(o["id"],"office",o["title"],o["url"],issue,weight=i,summary=o["summary"],
        responsibilities=unit["office"]["body"],photo=image(o),banner=image(unit["banner"]))

def appointment(p,group,weight,**values):
    return part("appointment",group="term:"+group,role=p["role"],weight=weight,
        source_key=p["id"],**values)

staff = {}
for i,p in enumerate(routes["/management/management"]["profiles"]):
    key = p["id"]
    staff[p["title"]] = key
    issue = "Check role or honorific against Council roster." if key in ["82","83","65"] else ""
    add(key,"person",p["title"],p["url"],issue,photo=image(p),bio=routes[p["url"]]["profile"]["body"],
        appointments=[appointment(p,"Akuafo Hall Management",i,profile_link=1,
            welcome=home["hall_master"]["message"] if key=="63" else None)])
for o in offices:
    for i,p in enumerate(routes[o["url"]]["officers"]):
        key = p["profile_url"].split("/")[-1] if p.get("profile_url") else p["id"]
        if key not in items:
            add(key,"person",p["title"],photo=image(p),appointments=[])
        if "avatar" in (p["image_url"] or "").lower():
            review.append((o["url"],p["title"],"Replace staff avatar."))
            items[key]["fields"]["needs_review"] = 1
        items[key]["fields"]["appointments"].append(appointment(p,"Officers",i,
            office="node:"+o["id"],image=image(p),profile_link=int(bool(p.get("profile_url")))))
for i,p in enumerate(routes["/management/hall-council"]["profiles"]):
    key = staff.get(p["title"],p["id"])
    issue = "Replace placeholder portrait." if "placeholder" in p["image_url"] else ""
    if i<7 and key==p["id"]:
        issue += " Reconcile honorific and identity with management."
    if key not in items:
        add(key,"person",p["title"],issue=issue,photo=image(p),appointments=[])
    items[key]["fields"]["appointments"].append(appointment(p,"Hall Council Members",i,image=image(p)))
for path,r in routes.items():
    if "master" in r:
        m = r["master"]
        start,end = m["years"].split("-")
        add(path.split("/")[-1],"person",m["title"],path,"Replace archive avatar and verify tenure.",
            photo=image(m),appointments=[part("appointment",role="Hall Master",source_key=path,
                group="term:Past Hall Masters",start_year=start,end_year=end,tenure=m["years"],weight=int(start),profile_link=1)])
jcr = routes["/jcr"]
for i,p in enumerate([jcr["president"]]+jcr["executives"]):
    add(p["id"],"person",p["title"],issue="Role-only name and avatar. Verify current JCR officeholder.",
        photo=image(p),appointments=[appointment(p,"JCR Executives",i,welcome=p["body"] if not i else None)])

for i,(q,a) in enumerate(re.findall("<h3>(.*?)</h3>(.*?)(?=<h3>|$)",routes["/faqs"]["page"]["body"],re.S)):
    add("faq-"+str(i),"faq",clean(q),answer=a,category="term:Common questions",weight=i)

welcome, story = home["welcome"], home["story"]
slide_descriptions = [
    "Akuafo Hall group portrait with members in patterned cloth",
    "Guests at an indoor gathering with green and white balloons",
    "Group outside the Akuafo Hall Comfort Zone",
]
for index, (slide, desc) in enumerate(zip(home["slides"], slide_descriptions, strict=True)):
    add("slide-" + str(index+1), "homepage_slide", desc,
        photo=media(slide["image_url"], desc), weight=index)

page("/home","Akuafo Hall",
    part("homepage_banner",interval=home["carousel_interval"],
         banner_slides=[f"node:slide-{i+1}" for i in range(len(home["slides"]))]),
    part("cta_banner",heading=welcome["heading"],copy=welcome["description"],link=link(welcome["link_url"],welcome["link_label"])),
    embed("news_latest","Latest News","/news","View all news"),spotlight(cta=True),
    part("homepage_announcements",interval=home["announcement_interval"],
         announcements=[f"node:{k}" for k,n in items.items() if n["type"] == "announcement" and n["fields"].get("pin")]),
    embed("events_upcoming","Events","/events","View All Events"),
    embed("newsletters_latest","Latest Newsletters","/newsletters","View all newsletters"),
    embed("facilities_home","Explore Our Facilities","/about/facilities","All facilities"),
    part("feature_split",heading=story["heading"],badge="1955",image=image(story),image_left=1,
         copy=story["description"],link=link(story["link_url"],story["link_label"])))
a = routes["/about"]["overview"]
page("/about","About",hero(a["banner_title"],a),
    part("feature_split",heading=a["profile_heading"],copy=a["body"],image=image(a,"profile_")),
    part("callout",heading=a["motto_heading"],copy=a["motto_text"],badge=a["motto_value"]),
    part("feature_split",heading=a["logo_heading"],copy=a["logo_text"],image=media(logo,"Akuafo Hall logo"),image_left=1),
    issue="Upload instruction remains in logo explanation. Crest used until artwork is supplied.")
s = routes["/about/our-story"]
page("/about/our-story","Our Story",hero("Our Story",s["banner"]),*[
    part("feature_split",heading=v["title"],copy=v["body"],image_left=i%2,
        image=media(v["images"][0]["url"],v["images"][0]["alt"])) for i,v in enumerate(s["sections"])])
for path,title,display in [
    ("/about/facilities","Facilities","facilities_all"),
    ("/about/past-hall-masters","Past Hall Masters","people_past"),
    ("/news","News","news_all"),("/events","Events","events_all"),
    ("/newsletters","Akuafo Hall Newsletter","newsletters_all"),
    ("/announcements","Announcements","announcements_all")]:
    intro = "Find an edition below and download the newsletter document." if path=="/newsletters" else ""
    banner = routes["/management"]["banner"] if path in ("/news", "/events", "/newsletters") else routes.get(path,{}).get("banner")
    page(path,title,hero(title,banner,intro),embed(display))

page("/management","Overview",hero("Overview",routes["/management"]["banner"]),spotlight())
for end,display,label in [("management","people_management","Akuafo Hall Management"),
                          ("hall-council","people_council","Hall Council Members"),
                          ("offices","offices_all",""),("organogram","","")]:
    path = "/management/"+end
    r = routes[path]
    p = r["page"]
    sections = [hero("Leadership",r["banner"])]
    intro = "<p>"+p["intro"]+"</p>"
    if display:
        sections.extend([prose(p["title"],intro+p["body"]),embed(display,label)])
    else:
        sections += [prose(p["title"],intro),part("figure",image=image(p,"content_"))]
        chunks = re.split(r"<h([23])>(.*?)</h[23]>",p["body"])
        sections.append(prose("",chunks[0]))
        for i in range(1,len(chunks),3):
            level,heading,copy = chunks[i:i+3]
            sections.append(prose(heading,copy,level=="3") if copy.strip() else part("section_heading",heading=heading))
    page(path,p["title"],*sections)
page("/jcr","Junior Common Room",hero("Junior Common Room",routes["/management"]["banner"]),spotlight(True),embed("people_jcr","JCR Executives"))
for path in ["/student-support","/residential-information","/forms-downloads","/hall-rules","/faqs","/privacy","/accessibility"]:
    p = routes[path]["page"]
    heading,body = re.match("<h2>(.*?)</h2>(.*)",p["body"],re.S).groups()
    section = embed("faqs_all",heading) if path=="/faqs" else prose(heading,body)
    extra = [embed("downloads_all")] if path=="/forms-downloads" else []
    issue = clean(body) if path in ["/hall-rules","/privacy","/residential-information","/forms-downloads"] else ""
    page(path,p["title"],hero(p["title"],intro=p["intro"]),section,*extra,issue=issue)
page("/contact","Contact Akuafo Hall",hero("Contact Akuafo Hall"))
page("/news-events","News & Events",hero("News & Events"),
    embed("news_combined","Latest News","/news","View all news"),
    embed("events_combined","Events","/events","View all events"),
    embed("announcements_combined","Announcements","/announcements","View all announcements"))
page("/page-not-found","Page not found",part("cta_banner",heading="Page not found",
    copy="The page may have moved. Use the navigation above or return to the homepage.",link=link("/","Return home")))
data["aliases"] = {"/facilities":"/about/facilities","/student-life":"/jcr"}
review += [("/contact","Footer and Contact","Replace +233 30 000 0000 and check generic social destinations."),
           ("/faqs","Forms guidance","Confirm availability of the listed documents."),
           ("/","Hero","Verify descriptions for slide images with numeric source alt text.")]
lines = ["# Owner review","", "Rows with person source keys identify cards without standalone pages. Review the corresponding Council, JCR or office roster.","",
         "| Path or key | Item | Required review |","|---|---|---|"]
for row in review:
    lines.append("| "+" | ".join(x.replace("|","&#124;") for x in row)+" |")
Path("docs/NEEDS-REVIEW.md").write_text("\n".join(lines)+"\n")
# Public pages are routes and placements. Keep the library UUIDs stable across installs.
from uuid import uuid5, NAMESPACE_URL
uuids = json.loads((out/'block-uuids.json').read_text())
presentations = {
    'cta_banner': 'message_spotlight', 'section_heading': 'message_spotlight',
    'figure': 'feature_split', 'callout': 'feature_split',
}
home_regions = ['hero','welcome','news','master','announcements','events','newsletters','facilities','story']
data['pages'] = {}
for path in list(items):
    if items[path]['type'] != 'landing_page':
        continue
    page_data = items.pop(path)
    page_data['type'] = 'block_route'
    data['pages'][path] = page_data
    blocks = page_data.pop('blocks')
    page_data['blocks'] = []
    for i, block in enumerate(blocks):
        region = home_regions[i] if path == '/home' else ('banner' if block['type'] == 'page_hero' else 'content')
        key = block['key']
        fields = block['fields']
        def place(spec):
            name = re.sub('[^a-z0-9]+','_',path.strip('/'))
            spec.update(region=region, placement=f"hall_{name}_{len(page_data['blocks'])+1:02d}")
            # Retain the old library entry and stable placement IDs for existing sites.
            if spec['key'] == 'shared/leadership':
                spec['placement'] = 'hall_management_management_01'
            if path in ('/home', '/jcr', '/news-events') and spec['type'] == 'section_heading':
                spec['disabled'] = True
            if spec['type'] in presentations:
                spec['view_mode'] = spec['type']
                spec['type'] = presentations[spec['type']]
            if spec['type'] == 'rich_text':
                spec['type'] = 'message_spotlight'
            if spec['type'] == 'message_spotlight' and 'copy' in spec['fields']:
                spec['fields']['message'] = spec['fields'].pop('copy')
            page_data['blocks'].append(spec)
        if block['type'] == 'listing':
            display = fields['display']
            name, mode = display.split('_',1)
            if fields.get('heading'):
                heading = {k:fields[k] for k in ['heading','intro','link'] if k in fields}
                place(dict(type='section_heading',fields=heading,key=key+'/heading',
                           uuid=str(uuid5(NAMESPACE_URL,'https://akuafo-hall.vercel.app'+key+'/heading'))))
            if path in ['/home','/jcr','/news-events']:
                plugin = 'combined' if mode == 'combined' else 'block_1'
                place(dict(type='view',key='hall_'+name+'-'+plugin,fields=dict(display=display)))
            else:
                plugin = {'council':'page_2','past':'page_3'}.get(mode,'page_1')
                page_data['type']='views_page'
                page_data['view']='hall_'+name+'.'+plugin
            continue
        # Three leadership introductions received new IDs before consolidation.
        # Other former prose blocks keep their original source keys.
        if block['type'] == 'rich_text':
            spotlight_key = key.replace('/rich_text/', '/message_spotlight/')
            if spotlight_key in uuids and key not in uuids:
                key = block['key'] = spotlight_key
        if 'uuid' not in block:
            block['uuid'] = uuids.get(key,str(uuid5(NAMESPACE_URL,'https://akuafo-hall.vercel.app/'+key)))
        place(block)


(out/"content.json").write_text(json.dumps(data,ensure_ascii=False,indent=2)+"\n")
print(len(items),"nodes and",len(data["media"]),"unique media files")

