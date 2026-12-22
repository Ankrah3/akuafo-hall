# AGENTS.md: Akuafo Hall, rebuilding the static site in Drupal

## Mission

Rebuild https://akuafo-hall.vercel.app/ (Akuafo Hall, University of Ghana) as a properly structured Drupal site.

The reference site is the source of truth for content, layout and look. Your job is to **model the content**, not to paste pages.

### The core rule

**Do NOT create one Basic page or Article per page and style it.** Work through every page **section by section**. For each section, decide the best Drupal construct:

- content type
- paragraph type
- custom block type
- taxonomy vocabulary
- media type
- menu
- view (with block and/or page displays)

Design for **reuse**. A construct built for one page should serve other pages wherever it makes sense. Examples:

- The "latest news" listing on the homepage and the `/news` page are **one view with two displays**.
- A "feature section" paragraph is used on About, Our Story, JCR and Residential Information.
- Leadership profiles are one content type, shown on the homepage (Hall Master welcome), `/management` and `/jcr`.

## Environment

- Project root: `~/akuafo-hall` (Ubuntu on WSL, edited in VS Code on Windows).
- Local dev: **DDEV**, project name `akuafo-hall`, URL `https://akuafo-hall.ddev.site:8443`.
- Drupal **10.6.x**, `drupal/recommended-project`, docroot `web/`.
- Run every PHP, Composer and Drush command through DDEV: `ddev composer ...`, `ddev drush ...`, `ddev exec ...`. Never run host PHP or Composer.
- Custom theme: `web/themes/custom/hall`. It was copied from an older UG "school" theme.
  - It declares `base theme: classy` (`drupal/classy` is installed via Composer).
  - It contains leftover UG and ETS-specific templates, regions and libraries (see "Theme work").
- Only work inside `~/akuafo-hall`. Other DDEV projects exist on this machine (`marine`, `spaweb`). **Never touch them**, and never run `ddev delete`, `ddev stop --all`, `docker system prune` or anything that affects other projects or Docker volumes.

## Non-negotiable working rules

1. **Everything must be reproducible from code.** Do not rely on clicking in the admin UI.
   - Create structure by running Drush or PHP and then export config: `ddev drush cex -y`.
   - Config lives in `config/sync`. Check `settings.php` for `config_sync_directory`. If it is not set to `../config/sync`, set it up first.
   - Commit-quality config only: no stray test fields, no duplicate vocabularies.
2. **Use contributed modules for common needs.** Prefer well-maintained ones over custom code. Install with `ddev composer require drupal/<module>` and enable with `ddev drush en <module> -y`.
   - Expected: `paragraphs`, `pathauto`, `token`, `metatag`, `field_group`, `focal_point` (or core image styles), `admin_toolbar`, `redirect`, `smart_trim` or Views trimmed text.
   - Core: Media, Views, Taxonomy, Block Content, Menu UI, Datetime, Link.
   - Optional, and only if justified: `layout_builder` for landing-page flexibility.
   - Avoid heavy or abandoned modules.
3. **Never hardcode content in Twig.** Anything an editor might change must be a field, block, menu item or setting. Exceptions are labels such as "Read more", which should go through `|t`.
4. **Do not invent content.** Copy real text, dates, names and images from the reference site.
   - The reference site contains starter placeholders ("Replace this starter text…", the phone number `+233 30 000 0000`). Import them as they are, but tag them for review (see "Placeholder handling").
5. **Match the reference URLs** with Pathauto patterns and aliases (listed below), so links keep working.
6. **After each phase**: run `ddev drush cr`, check the pages in the browser or with `curl`, run `ddev drush cex -y`, and note progress in `docs/PROGRESS.md`.
7. If something is ambiguous, choose the most reusable and editor-friendly option, record the decision in `docs/DECISIONS.md`, and keep going. Do not stop to ask unless the action is destructive.
8. Do not store secrets. Do not edit `web/core` or contrib code. Do not use the `admin` username for any account you create.

## Phase 0: Audit (do this BEFORE building anything)

Fetch and read **every page** of https://akuafo-hall.vercel.app/. Start from the header and footer navigation, and follow all internal links:

`/`, `/about`, `/about/our-story`, `/about/facilities`, `/facilities`, `/management`, `/jcr`, `/events` (and each event), `/news` (and each article), `/newsletters` (and each newsletter, which may be at `/node/<id>`), `/announcements/*`, `/hall-rules`, `/forms-downloads`, `/residential-information`, `/student-support`, `/faqs`.

Write `docs/SECTION-INVENTORY.md`: a table with one row per **section** on each page.

| Page | Section | What it contains | Repeating items? | Appears on other pages? | Drupal construct chosen | Reason |
|------|---------|------------------|------------------|-------------------------|-------------------------|--------|

Then write `docs/CONTENT-MODEL.md` listing every content type, paragraph type, block type, vocabulary, media type, menu and view with its fields. Only then start building. Download assets (images, PDFs, logo) into `docs/assets-raw/` for import. Do not hotlink the Vercel site in the final build.

## Phase 1: Content model (starting point)

This is a starting point derived from the homepage. **Refine it from your audit.** Add, merge or split types where the other pages show a better structure, but keep the reuse principle.

### Content types (repeating, listable things)

| Type | Machine name | Key fields | Notes |
|------|--------------|-----------|-------|
| News article | `news` | title, publish date, summary (plain, trimmed), body, hero image (Media), gallery (Media, multiple), category (taxonomy), featured (boolean) | `/news/<slug>` |
| Event | `event` | title, start and end date/time, venue, summary, body, image (Media), event type (taxonomy), registration link (optional) | `/events/<slug>` |
| Newsletter | `newsletter` | title, issue date, summary, cover image, PDF (Media document), series label (e.g. "Akuafo Hall Newsletter") | Page is currently `/node/<id>`; give it a clean alias such as `/newsletters/<slug>` |
| Announcement | `announcement` | title, summary, body, start and expiry date, priority (boolean "pin to homepage"), category | `/announcements/<slug>` |
| Leader / profile | `person` | name, title/role, photo (Media), short bio, full message (long text), group (taxonomy), weight/order | Used by Hall Master welcome, Management, JCR |
| Facility | `facility` | name, short description, image (Media), body (optional), facility type (taxonomy), weight | Homepage grid and `/facilities` |
| FAQ item | `faq` | question (title), answer, FAQ category (taxonomy), weight | FAQs page plus reuse in other pages |
| Downloadable form | `download` | title, file (Media document), description, category (taxonomy), updated date | Forms & Downloads page |
| Landing page | `landing_page` | title, summary, **sections** (Paragraphs reference, unlimited) | For pages that are a sequence of sections: About, Our Story, Hall Rules, Residential Information, Student Support, JCR intro. **This is not a basic page with a body blob.** Every section must be a paragraph. |

### Taxonomy vocabularies

- `news_category`
- `event_type`
- `person_group` (e.g. Hall Management, Hall Executives, JCR Executives, Tutors and Wardens. Confirm from the real pages.)
- `facility_type`
- `faq_category`
- `download_category`
- `announcement_category` (optional, merge with an existing one if it overlaps)

Seed terms from the real content.

### Paragraph types (sections on landing pages, and reusable anywhere)

Each paragraph type needs a clear name, a small field set and a Twig template.

- `hero_slider` containing `hero_slide` (image, heading, text, link). This matches the homepage carousel.
- `page_hero` (heading, subheading, background image, optional CTA)
- `section_heading` (eyebrow, title, intro, optional "view all" link)
- `rich_text` (formatted text, optional width/alignment)
- `feature_split` (image plus text, left/right option, CTA)
- `message_spotlight` (references a `person`, shows photo, short message, link). This is the "Welcome from the Hall Master" block.
- `card_grid` containing `card` (image, title, text, link)
- `stat_highlight` (e.g. the "1955" story callout) with optional `stat_item`
- `timeline` containing `timeline_item` (year, heading, text, image) for Our Story
- `accordion` / `faq_list` (references `faq` items by category, or holds inline items)
- `cta_banner` (heading, text, button)
- `view_embed` (references a View and display ID, plus optional title and "view all" link). **This is how a landing page shows live lists** (latest news, upcoming events, facilities, leadership, FAQs).
- `download_list` (references `download` items or a category)
- `image_gallery` (Media, multiple)
- `callout` / `notice` (rules, warnings, important info)

### Custom block types (site-wide, placed via Block layout)

- `contact_info` (address, email, phone, optional map link). Used in the footer and the Student Support page.
- `social_links` (repeatable link plus platform). Used in the header and footer. A menu is also acceptable. Pick one and note it in DECISIONS.md.
- `brand_tagline` ("A community of purpose, discipline and excellence…", "More Than a Hall. A Home for Life.")

### Media

Use Drupal Media. Types: `image`, `document` (PDF/DOC/XLS). Create image styles for each real use (hero, card, thumbnail, portrait, gallery) and use responsive image styles for the hero.

### Menus

- `main`: About, Leadership (`/management`), JCR, Upcoming Events, Latest News
- Header CTA: Newsletter (separate menu or block)
- `footer-explore`: About, Management, JCR, Facilities, News
- `footer-student-resources`: Hall Rules, Forms & Downloads, Residential Information, Student Support, FAQs
- Social links: a menu or block (see above)

### Views (build reusable displays; avoid one-off views)

| View | Displays | Used on |
|------|----------|---------|
| News | Block "Latest news" (featured and recent, 3 items), Page `/news` (category filter, pager) | Homepage, news page, related-news block on article pages |
| Events | Block "Upcoming" (date ≥ today, ascending), Page `/events`, Page or block "Past events" | Homepage, events page |
| Newsletters | Block "Latest" (1-3), Page `/newsletters` | Homepage, newsletters page |
| Announcements | Block (pinned and not expired), Page `/announcements` | Homepage, announcements page |
| Facilities | Block "Grid" (limited), Page `/facilities` (all) | Homepage, facilities page |
| People | Blocks and pages filtered by `person_group` (contextual or exposed arg) | `/management`, `/jcr`, Hall Master block |
| FAQs | Page and block, grouped by category | `/faqs`, Student Support |
| Downloads | Page `/forms-downloads`, grouped by category | Forms and Downloads |

Use the same teaser or view mode and Twig partial for news cards wherever news cards appear, and likewise for events.

## Phase 2: Build order

1. Install and enable modules. Set up the config sync directory. Create Media types and image styles.
2. Create taxonomy vocabularies and seed terms.
3. Create content types, fields, form displays (with sensible field groups and help text) and view modes (teaser, card, full).
4. Create paragraph types and fields.
5. Create custom block types and the footer and header block instances.
6. Create menus and menu links.
7. Create views.
8. Set up Pathauto patterns and URL aliases to match the reference URLs.
9. Import content (Phase 3).
10. Theme (Phase 4).
11. QA (Phase 5).

## Phase 3: Content import

- Write a repeatable importer, for example a custom module `akuafo_hall_import` with a Drush command, or a Migrate-based setup, that reads structured data (JSON or YAML) generated from your audit into `docs/import-data/`.
- It must be **idempotent**. Re-running it updates items instead of duplicating them, matching on a stable key such as the original slug.
- Import in this order: taxonomy terms, media (download files into `public://`), people, facilities, FAQs, downloads, news, events, newsletters, announcements, landing pages with their paragraphs.
- Assemble the homepage as a `landing_page` (or a dedicated `home` display) using `hero_slider`, `view_embed`, `message_spotlight`, `feature_split` and so on. Set it as the front page: `ddev drush config:set system.site page.front /<alias> -y`.
- Reuse a single media item wherever the same image appears more than once.
- Set sensible alt text from the reference site where it exists. Otherwise write a short descriptive alt.

### Placeholder handling

The reference site contains starter text and placeholder contact details. Import it, but:

- Add a boolean field `field_needs_review` on the relevant types, or use a `needs_review` taxonomy term, and flag those items.
- List them in `docs/NEEDS-REVIEW.md` (item, URL, what must be replaced).
- Do not invent real dates, phone numbers or venues.

## Phase 4: Theme work (`web/themes/custom/hall`)

The theme is a clone of an older UG "school" theme.

1. **Audit first.** List which templates, regions and libraries are actually used, versus ETS/UG-specific leftovers (e.g. `page--ets-*.html.twig`, `node--ets-project.html.twig`, `ets-*` libraries, ETS-related regions in `hall.info.yml`).
2. Remove leftovers, and rename internal settings such as `school_*` to `hall_*` consistently (functions, `theme_get_setting` keys, template variables, `hall.settings.yml`, `theme-settings.php`). Verify nothing breaks.
3. Define **regions that fit this site** (header, hero/highlighted, content, sidebar if needed, footer columns). Remove unused ones.
4. Recreate the Akuafo Hall look from the reference site: colours, typography, spacing, header with the logo, "University of Ghana" top bar, social icons, mobile navigation toggle, hero slider, card styles, footer. Inspect the reference site's CSS and assets for the actual values.
5. Provide Twig templates for each paragraph type, each node view mode (teaser/card/full), and the Views rows. Name them using Drupal template suggestions. Keep markup semantic and accessible (headings in order, alt text, focus states, skip link, `aria-label` on nav, sufficient colour contrast).
6. CSS and JS: keep plain and maintainable, attached per component through `hall.libraries.yml`, and no inline styles in Twig. Self-host fonts, and do not load unnecessary libraries. The slider and mobile nav must work without console errors.
7. Responsive from mobile up. Test at roughly 360, 768 and 1280 px.
8. Consider dropping the Classy base theme once the templates are your own, but only if the front end still renders correctly. If Classy stays, keep `drupal/classy` in Composer.
9. Install and set the default theme: `ddev drush theme:install hall -y && ddev drush config:set system.theme default hall -y`. Set `olivero` or `claro` for admin as appropriate (Claro for admin).

## Phase 5: QA and handoff

- Every page and URL in the Phase 0 inventory exists and renders, with content, images and links all working. Run a link check (for example `ddev exec` with a small crawl script) and fix broken links.
- Homepage sections, in order, match the reference: hero slider, welcome message, latest news, announcements, upcoming events, latest newsletters, facilities, "story of Akuafo Hall", footer.
- Confirm reuse: the same view or paragraph powers each repeated section (list where in DECISIONS.md).
- Editor experience: log in as a non-admin test role ("Content editor") and confirm an editor can add a news article, event, newsletter, FAQ and person, and can build a landing page from paragraphs, without touching code. Create roles and permissions: `content_editor` and, if needed, `content_manager`. Do not give editors admin rights.
- Run `ddev drush status`, check `ddev drush watchdog:show --count=50` for errors or warnings, and fix them.
- Export config: `ddev drush cex -y`. Confirm `ddev drush config:status` is clean.
- Update `docs/PROGRESS.md` with what is done and `docs/NEEDS-REVIEW.md` with what the owner must still supply or approve.
- Write a short `docs/EDITOR-GUIDE.md`: how to add news, events, newsletters, announcements, people, facilities and FAQs, and how to build or edit a landing page with paragraphs.

## Definition of done

- No page is a single blob in a Basic page or Article body.
- Every repeating thing is its own content type or taxonomy term, and every page section is a paragraph, block, view or menu.
- Each list on the site comes from a view, and the same view is reused wherever the list reappears.
- All configuration is exported in `config/sync` and the site can be rebuilt from `composer install`, `drush site:install --existing-config`, and the import command.
- The site visually and structurally matches the reference site on desktop and mobile.
- Placeholders are flagged, nothing is invented, and docs are written.

## Reference site (local copy)

The reference site is mirrored locally in `docs/reference-site/`. **Use this folder as the source of truth for Phase 0 and for content import.** Do not rely on internet access. Images, CSS and fonts are in the same folder. Copy the assets you need from there into Drupal.
