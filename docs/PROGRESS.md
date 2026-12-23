# Build log

## Phase 1 — approved model and configuration baseline

Read the approved inventory and model. Drupal 10.6.24 is installed with Hall and Claro. Moved the sync location out of public files, rebuilt caches, checked the front page and exported configuration. Generated caches were tracked in the initial repository and are now ignored. Next is Phase 2 step 1, dependencies and media.

## Phase 2.1: enable modules and configure responsive media

Installed dependencies and verified image and document types. Composer reported six advisories to inspect during QA. Next, vocabularies and terms.

## Phase 2.2: create vocabularies and seed roster groups

Created six vocabularies. Only roster groups and Common questions had source terms. Next, content types and displays.

## Phase 2.3: define ten node types and editorial displays

Configured form groups, review fields, Media references, view modes and the existing editor role. Paragraph references follow in step 4.

## Phase 2.4: add sections and contextual appointments

Defined twelve paragraph types and restricted landing page sections, slides and appointment widgets. Next, shared blocks.

## Phase 2.5: create shared blocks and isolate Media fields

Added three reusable blocks. Corrected the inherited Article field collision by using field_photo on new node types. Placement follows the region audit. Next, menus.

## Phase 2.6: populate eight editable menus

Created menus and reproducible menu links, sharing the social menu between header and footer. Destinations will resolve after import. Next, Views.

## Phase 2.7: build nine reusable Views

Added block displays for landing pages, related items and rosters. The event cutoff is dynamic. Result counts will be checked after import. Next, URL patterns.

## Phase 2.8: configure Pathauto and resolve field display defaults

Created eight patterns. Explicit mirror aliases attach at node creation. Next, Phase 3 and step 2.9, import and repeatability checks.

## Phase 3 and 2.9: import pages and deduplicated local Media

Imported twice with stable counts of 93 nodes, 136 paragraphs, 36 Media, six terms, three blocks, 30 links and 72 aliases. All Views executed. Administration returned three staff. Front page HTTP check passed after cache rebuild. The sole event has passed. Next, Phase 4 theme.

## Phase 4 and 2.10: replace school theme with responsive Hall components

Replaced legacy templates, assets, settings and regions. Placed blocks and disabled the extra Standard Home link. Chromium checked six pages at 360, 768 and 1280 px with no horizontal overflow or browser errors. Both carousels and mobile navigation worked. Next, Phase 5 crawl and editor checks.

### Phase 5 verification notes

- Standard was removed with approval after testing a separate installation and verifying the local backup at `.backups/pre-profile.sql.gz`. Repeated imports before and after removal returned the same entity counts. An isolated Composer install, profile-free existing-config installation and import reproduced those counts. The test used SQLite with the matching driver entry. After synchronizing normalized defaults the test copy reported clean configuration.
- Reviewed the actual HTML for all 61 saved pages against their Drupal main regions. The homepage omits the expired event card and adds a pause control. Confirmed the office staff joins, hero slider, contact form, archive download and aliases. All 144 checked page and asset requests passed after repairing the 404 page return link.
- A non-admin editor signed in and reached the news, event, newsletter, FAQ, person and landing page forms. A browser added a Page hero. All six draft saves passed validation and rolled back, including two landing sections. The browser account is blocked and its session closed.
- Browser tests covered home, management directory, story, news, JCR and organogram at 360, 768 and 1280 px. No console errors or horizontal overflow were seen. Human comparison remains in REVIEW-CHECKLIST.md.
- Historical watchdog entries recorded assets requested during theme replacement, a simultaneous image derivative request and an invalid 404 return link. The files and 404 link are fixed and the assets passed the crawl. Logs are retained.
- Composer audit dropped from six advisories to one after targeted Guzzle and Twig updates. Core PKSA-jny8-frgs-hf8q remains unresolved on the requested 10.6.x series. See DECISIONS.md. Owner content and image checks are listed in NEEDS-REVIEW.md.

## Phase 5 and 2.11: verify the rebuild, editor access and all reference routes

Completed the 82-URL review checklist, editor and rebuild guides. The final browser run passed 18 page and viewport combinations and the intentional 404. All 60 non-home snapshot pages matched normalized main text. Configuration is exported. Next is owner review of the checklist and outstanding placeholders, plus resolution of the core advisory before deployment.

## Review A1: verify toolbar access and allow editing shared blocks

Verified all three modules and both roles. Next, restore the document and toolbar spacing.

## Review A2: preserve Drupal page attachments and toolbar spacing

Added Hall HTML and restricted navigation markup to site menus. Next, contextual render regions.

## Review A3: restore contextual regions for blocks, Views and node rows

Rendered original Views rows and Drupal title attachments. Next, verify the editing controls in both roles.

## Review A4: verify authenticated toolbar and contextual actions

Chromium loaded / and /news as both Administrator and Content editor. Both displayed the toolbar above the header and pencils on custom blocks, Views and nodes. QA sessions closed and accounts blocked. A pre-migration backup passed gzip validation. Next, enable Layout Builder.

## Review B1: enable core Layout Builder on eight full displays

Enabled overrides on landing pages and limited editor layout permission to pages they can edit. Next, replace automatically generated detail displays.

## Review B1 revision: remove Layout Builder and restore type displays

Verified zero overrides before disabling both layout modules. Next, reusable blocks and ordered references on landing pages.

## Review B2: create reusable block types and ordered page references

Added eleven block types, editor permissions and an ordered Blocks field. Next, migrate the homepage and verify rendering.

## Review B3: migrate home to reusable blocks

Migrated nine homepage sections. Matched 353 words after excluding the elapsed event and additional pause control. Next, About.

## Review B4: migrate About to reusable blocks

Checked About against the mirror. Next, Our Story.

## Review B5: migrate Our Story to reusable blocks

Compared all five chapters. Next, Management.

## Review B6: migrate Management to reusable blocks

Verified the shared welcome. Next, JCR.

## Review B7: migrate JCR to reusable blocks

Verified the president and executives. Next, Facilities.

## Review B8: migrate Facilities to reusable blocks

Verified the facility grid. Next, Hall Rules.

## Review B9: migrate Hall Rules to reusable blocks

Verified rules text. Next, Residential Information.

## Review B10: migrate Residential Information to reusable blocks

Verified residence guidance. Next, Student Support.

## Review B11: migrate Student Support to reusable blocks

Verified support copy. Next, FAQs.

## Review B12: migrate FAQs to reusable blocks

Verified both answers. Next, secondary leadership pages.

## Review B13: migrate leadership directories to reusable blocks

Compared leadership directories and chart. Next, archives.

## Review B14: migrate archives to reusable blocks

Checked archive pages and combined feed. Next, utility pages.

## Review B15: migrate utility pages to reusable blocks

Compared router-only pages. Next, global social block and retirement of legacy sections.

## Regions 1: add Hall section regions and shared social block

Verified 79 placements on the 25 source landing pages before replacement. Added homepage regions, banner, sidebar and related. Next, create slide nodes and native Views pages.

## Regions 2: create Homepage slide nodes and a hero View

Created three weighted slide nodes referencing the original Media. Next, archive page displays and route ownership.

## Regions 3: add native page displays and contextual filters

Added page displays to all ten list Views and block_1 for primary homepage and JCR lists. Next, switch paths to native routes and placements.

## Regions 4: switch 25 routes to placed blocks and Views pages

All 140 requests passed after correcting automatic archive redirects. Compared all 61 saved main regions. Next, move office staff and related displays into Block layout.

## Regions 5: place office staff and related Views with editable return links

Staff cards matched each office. Enabled the Views hide-empty option after detecting headings on single-item archives. Next, retire legacy widgets and test clean installation.

## Regions 6: retire section widgets and remove paragraph and listing render shortcuts

Removed active landing editing and paragraph section rendering. Replaced the duplicate News CTA with the heading block link. Next, final import and browser verification.

## Regions 7: handoff and verification

The content model, editor guide, rebuild instructions and 82-row checklist reflect the region-based build. Checked all 79 page placements against exported configuration. The live checks covered 25 routes, 65 distinct page blocks, 46 Views displays, six editor drafts and 140 successful HTTP requests including 55 assets. All 61 mirror comparisons passed with the recorded homepage exceptions for the elapsed event and extra pause control. Browser tests passed at 360, 768 and 1280 pixels, including the menu, carousels and 404. Both roles showed the toolbar and pencils on home and News.

Regions 6 was the last successful configuration export. After the session changed, Docker was unavailable at /var/run/docker.sock. DDEV start, export and config status could not run. No Drupal code or configuration changed in this documentation checkpoint. The isolated SQLite database in .qa/blocks-install/second.sqlite contained all 853 exported configuration names and zero imported nodes at interruption.

Next, restore access to the existing DDEV runtime. Verify the isolated database target before running the importer twice there, compare entity counts and check-blocks.php signatures, and verify config status. On the populated site, run Drush status, review the last 50 watchdog entries, export config and confirm clean config status. Do not reinstall the populated site.

## Homepage banner

Replaced the homepage Slides View placement with a reusable Homepage banner block. The importer uses the placement UUID and the three original slide references. Running the setup twice reused the same block. Verified the custom block pencil for Content editor and Administrator, checked the original text, tested slideshow navigation and pause at 360, 768 and 1280 pixels, and checked 25 routes. Config export and status passed. No further banner work is pending.

## Banner editing

Reproduced four contextual controls at the same vertical position. The homepage now has one banner pencil. Both roles opened the three-row form and the second picture’s Media Library control in Chromium. Administrator showed Configure block, Remove block and Edit. Content editor showed Edit. Configuration export and status passed. No live image was changed during the test.

## Carousel controls

Removed the separate pause symbol from the shared controls and updated the carousel script and browser checks. Next, the welcome block label, button and browser verification.

## Welcome text and button

Changed the CTA banner label to Text and verified it through the homepage pencil as both Content editor and Administrator. Discover Our Hall now uses the Hall green button and links to /about. Confirmed three dots on each carousel, slide selection, pause and resume, button color and destination, and no overflow at 360, 768 and 1280 pixels. The test selects an inactive dot after hovering to avoid racing the slideshow timer. The homepage text comparison passed and Drupal reported no config differences.

## Homepage news and event cards

Switched both placed block_1 displays to Views fields with a three-item cap. Verified two published News cards and zero eligible Events. A temporary in-memory cutoff rendered the archived event with its venue, without altering content or the live date filter. The news grid passed at 360, 768 and 1280 pixels. Both roles opened Edit on both cards. Homepage comparison, config export and config status passed. No sample content was added. Publishing an eligible Event fills the list automatically.

## Smaller homepage news cards

Verified the two live stories and a browser-only preview of a third. Cards measured 312px at 1024px and 380px at 1280px with both counts. Checked the stacked phone and two-column tablet layouts. No content changed. Configuration export and status passed.

## Left-aligned News and Events

Verified matching card widths and first-card alignment with each heading in Chromium at 360, 768, 1024 and 1280 pixels. Previewed one to three cards per section in the browser without adding records. Config export and status passed.

## Homepage banner dots

Verified all three green dot states at 360 and 1280 pixels. Announcement dots stayed white. Configuration export and status passed.

## Welcome message editing

Migrated both live formatted welcomes to their respective blocks and updated the import manifest. Verified through the homepage pencil that Content editor and Administrator can edit the populated Message field and that the Management page shows the same text. Configuration export and status passed.

## Hall Master welcome colours

Verified the green role on the homepage and Management page and the green View full message button in Chromium at 360 and 1280 px, including hover and the /management destination. Cache rebuild, config export and status passed. Ready for review.

## Homepage News and Events links and event visibility

Verified the right edges and larger link text at 360, 768 and 1280 px. Both Views rendered the expected cards, two news articles and Christmas Around the Fountain. The event link matches /events. Homepage comparison, cache rebuild, configuration export and status passed. Ready for review.

## News and Event detail pages

Disabled the four More and View all placements and updated the placement script and review checklist. Clicked both news titles and the event title in Chromium and confirmed the detail pages omit those blocks. Homepage links and archive entries remain available. Cache rebuild, export and configuration status passed. Ready for review.

## Editable homepage announcements

Replaced the homepage View placement with one reusable block referencing all three notices. Confirmed carousel visibility at 360 and 1280 px and the first notice at 768 px without JavaScript. Both editor roles opened the block pencil and inline notice form. Checked the archive, homepage comparison, 25 routes and simulated expiry and future dates. Configuration export and status passed. Ready for review. The starter notice text still needs owner approval.

## Homepage announcement background

Applied hall green and verified white text, button and carousel controls at 360, 768 and 1280 px. Drupal cache rebuild, config export and status passed. Ready for review.

## Menu underline and newsletter heading

Verified green hover lines on all five main menu links, the removed heading rule and matching 16–18 px View all links at 360, 768 and 1280 px. Drupal export and status passed. Next, switch the homepage newsletter cards to Views fields.

## Newsletter cards using Views fields

The homepage shows one published issue with room for three. Verified matching News, Event and Newsletter widths and alignment at 360, 768 and 1280 px, the issue link and the local PDF. All three Views, the homepage text comparison and configuration checks passed. Ready for review.

## Newsletter links and cover

Verified the larger green Read newsletter label, larger Download newsletter button, working PDF and absence of the issue return link at 360 and 1280 px. Config export and status passed. The supplied building photo is visible in chat but missing from the project and Media library. Await the original file to populate the issue cover.

## Newsletter courtyard cover

Added the supplied JPEG to the workspace and linked Media 37 to the Academic and Student Life Bulletin. Verified the file matches the original, the extractor reproduces the cover reference, the homepage and archive comparisons pass, and the card, detail photo and PDF work at 360 and 1280 px. Configuration export and status passed. Ready for review.

## Newsletter heading inside the View

Moved the heading and archive link to the homepage newsletter View. Confirmed a single heading and link inside the View at 360, 768 and 1280 px. Clicking the link opens the archive with its PDF download. The homepage comparison, 25 route checks, cache rebuild, configuration export and status passed. Ready for review.

## Newsletter photo fit

Verified the homepage image fills the entire card width at 360 and 1280 px. Archive photo, issue page, PDF, configuration export and status checks passed. Next, update the homepage Facilities View.

## Facilities homepage cards

Verified four homepage cards, one heading and a right-aligned 16–18 px All facilities link at 360, 768 and 1280 px. The link opened all five facilities. Verified four homepage Views, 25 routes, the homepage text comparison, checklist generation and clean Drupal config. Ready for review.

## Facility descriptions

Saved new revisions for Chapel, Reading Room and TV Room. Verified the three detail pages, all five descriptions on the Facilities listing and the first four facilities on the homepage. Extraction, cache rebuild, configuration export and status checks passed. Ready for review.

## Story edit form

Renamed Copy to Text on Feature split blocks. Verified the homepage story form shows Text with the existing value, the public homepage comparison passes and Drupal configuration is clean. Ready for review.

## Reuse review 1 — lists and placements

Captured 85 routes and backed up the database before consolidation. Shared the field-based cards across the archives and combined lists. Disabled six standalone headings and three duplicate Leadership placements. All 25 layouts and four homepage lists passed. Only /news, /events, /announcements and /news-events changed main text as expected from richer cards. Export and config status passed. Next, consolidate block types while retaining revisions.

## Reuse review 2 — fewer types

Moved 21 blocks into two reusable types with four view modes. Verified stored fields, UUIDs and revision rows before retiring empty definitions. All 96 nodes and 95 block records remain. Node types went from 13 to 11 and block types from 17 to 12, including one and two archive types respectively. Verified 25 page layouts, the editor draft test, view modes, homepage cards and clean config. Next, cross-page and rebuild QA.

## Reuse review 3 — cross-page QA complete

Fixed the News archive link, duplicate Contact forms and shared template output. Passed 85 routes and 59 assets, 61 reference text comparisons with approved changes, and 32 pages at three widths. Administrator and Content editor checks passed on / and /news, including block, View and node links. Both temporary accounts are blocked. The isolated SQLite rebuild of the consolidated model produced identical entity counts and block IDs across two imports. The isolated SQLite config status still flags core.extension even though the export reports no changes and strict comparison of active and sync storage returned identical arrays after restoring the driver order. Main DDEV export and config status are clean. Next, owner review using REVIEW-CHECKLIST.md. Existing Admin Toolbar Extra Tools changes remain separate.

## Standard content types restored

Restored Article and Basic page from the original configuration, bringing the site back to 13 node types. The block consolidation remains in place with 12 block types. Updated the upgrade script to leave node types alone. Verified both draft saves and own-edit access as Content editor with all test writes rolled back. Existing draft checks, cache rebuild, homepage request, config export and config status passed. Both types are ready under Content → Add content.

## About menu hover

Verified green hover underlines on Overview, Our Story, Facilities and Past Hall Masters in Chromium on /about. Cache rebuilt and configuration export clean. Ready for review.

## About profile and motto

Combined the supplied Motto and existing Profile in one Text field. Unpublished the former block and removed its placement. Verified exact rendered HTML, one Motto heading, 25 routes and clean config. Ready for review on /about.

## Overview image positioning

Restored visibility with Image left checked. Verified the saved page and simulated both column positions in Chromium at 360, 768 and 1280 pixels. All 25 placement checks and 61 text comparisons passed. Config export clean. Ready for review on /about.

## Mobile Overview image first

Verified image-first stacking at 360, 390 and 720 pixels and left/right positioning at 721, 768 and 1280 pixels in Chromium. Added a mobile order regression check. Configuration export clean. Ready for review on /about.

## Site-wide Text labels

Renamed 12 Copy labels. Verified all 14 field_copy instances now use Text, including the rendered Facility form widget. No Copy field labels remain. Export and config status clean. Ready for editorial review.

## Past Hall Masters directory

Converted hall_people.page_3 and hall_people.past to Views fields on the shared Person content type. Added an access-checked shortcut with an expanded, prefilled Appointment. Verified both roles can open the shortcut and see node pencils. The Content editor form test verified both year inputs and checked draft exclusion and publication on both displays before rolling back the test. All 20 existing names, dates and links match, with the current uploaded portrait retained. All 20 images loaded at 360, 768 and 1280 pixels. Configuration exported and clean. Ready for editorial review.

## Past Hall Masters cards

Removed the page add button. Verified 20 cards with 19 initials and one current portrait, matching all original links, names and dates. Checked 360, 768 and 1280 px, both signed-in roles and public access. Both roles retain pencil links. All 61 text comparisons passed and configuration is clean. Ready for review.

## Management navigation underline

Verified Hall green on all five tabs in Chromium at /management. Cache rebuilt, configuration exported and clean. Ready for review.

## MariaDB table prefix

Renamed all 279 tables to use `akuafohall_`. Verified the backup before migration. Local recovery files are `.backups/before-akuafohall-prefix-20261223-111159.sql.gz` and `.backups/undo-akuafohall-prefix-20261223-111159.sql`. The inverse rename is specific to this table set and requires removing the corresponding prefix setting. Counts before and after matched for 96 nodes, 95 blocks, 38 media, 5 users, 846 config records and 72 aliases. Drupal bootstrapped, caches rebuilt, homepage and 20 directory cards loaded and configuration status was clean. Migration complete.

## Database prefix across environments

Moved the prefix assignment outside the DDEV include. Confirmed the prefix with the DDEV flag off in an isolated settings check. Local Drupal read 96 nodes and returned HTTP 200 on the homepage. Cache rebuilt and config export clean. No database migration needed.

## Management welcome heading

Removed the line beside Welcome from the Hall Master on /management. Verified at 360 and 1280 pixels in Chromium. Cache rebuilt and configuration export clean. Ready for review.

## Management tab text

Verified green hover text and underlines on all five links and green active text in Chromium. Cache rebuilt and configuration clean. Ready for review.

## Message spotlight text inputs

Migrated both welcome blocks to manual Person and Leadership role fields with separate Media portraits. Verified typing without lookups as administrator and content editor on both forms. Checked home, Management and JCR output. The migration preserved the Hall Master link in revision 127. A later editor revision 129 cleared it and was left intact. Cache rebuilt and config export clean. Ready for review.

## Organogram Basic page

Moved the ten content sections into the Body of Basic page 200 at /management/organogram. Preserved the shared banner and navigation and archived the original blocks. Repeat import reused page 200. Both editor roles reached the page edit form with one image, five unit headings and seven list items. Verified the diagram and active tab at 360, 768 and 1280 pixels. All 61 text comparisons, 25 route checks and config status passed. Ready for review.

## Council review 1

Removed the shared heading line and redundant per-section rules. Council page loaded with 17 existing members, cache rebuilt and configuration clean. Next, Council Views fields and cards.

## Council review 2

Converted the Council page and block to Views fields with the heading in the View. Verified all 17 original names, roles and order, 10 portraits and 7 initials. Confirmed desktop, tablet and phone layouts. Both roles saw 17 pencils and a preselected group with an editable role. Draft and published roster checks passed for both Council and Past Hall Masters. All 61 text comparisons passed and config is clean. Ready for review.

## Council and Past Hall Masters Events cards

Replaced both custom card layouts with the shared Events grid, full-width photos, green role or tenure, and name. Verified matching card widths at 360, 768 and 1280 pixels. All 37 members and 20 profile links remain. Both roles had all 37 pencil controls. All 61 text comparisons passed, configuration clean. Ready for review.

## Hall Council portrait crops

Reviewed all ten portraits against their full photos. Verified top-aligned 4:3 frames on the 17-card Council directory at 360, 768 and 1280 pixels. Added a layout regression check. Cache rebuilt and configuration clean. Ready for review.

## Past Hall Masters portrait check

Extended Council framing and regression coverage to Past Hall Masters. Verified 20 cards and links at 360, 768 and 1280 pixels plus all 17 Council cards. Past Hall Masters currently has 19 initials and one silhouette. Configuration clean. Ready for review.

## Hall Council Message spotlight

Moved the introduction into Message spotlight block 100 and archived the previous block. Confirmed the same public text and 17 cards. Both editor roles reached the correct form with three Message paragraphs and optional name and role fields. Verified the full-width message at 360, 768 and 1280 pixels. All 61 text comparisons, 25 route checks and configuration status passed. Ready for review.

## Management review 1

Converted both Management introduction paragraphs to Message spotlight 101. Verified unchanged page text and clean export. Next, apply the Council directory design and test the editor workflow.

## Management review 2

Verified all seven profile links in order, the published member test, both editor roles, 25 block routes and layouts at 360, 768 and 1280 px. All 61 saved page comparisons passed for main text. Configuration is in sync. Next, raise the portraits slightly on Management.

## Management review 3

Raised the Management portraits and checked all seven images at 360, 768 and 1280 px. Verified visible heads and updated the layout test. Configuration is in sync. Ready for review.

## Directory portrait alignment

Matched Council and Past Hall Masters to Management. Checked all 17 Council and 20 past Master cards at 360, 768 and 1280 px. The past Masters currently use initials and one placeholder image. Configuration is in sync. Ready for review.

## Offices introduction

Migrated the four paragraphs into Message spotlight 102. Two runs reused the same block. Verified the original text and six office links at 360, 768 and 1280 px. All 25 block routes passed and configuration is in sync. Ready for review.

## Offices directory fields

Converted the page and block to Fields. Verified six existing titles, summaries, photos and detail links with green 18px link text at 360, 768 and 1280 px. The Content editor test in `scripts/check-offices.php` verified that a draft stays hidden and publishing adds one row to each display. Test records were rolled back. Export and configuration checks passed. Ready for review.

## Consolidate Text and links into Message spotlight

Backed up the local database, moved 36 blocks with their revisions, verified the migrated values and removed the empty block type. Compared main text, links and image sources on 12 pages before and after retirement. All matched. Editor checks passed and the missing-only import preserved the block ID signature across 25 routes. Configuration is in sync. Ready for review.

## Page banners

Applied the Leadership aerial image to the existing JCR, Events, News and Newsletters Page hero blocks. Compared width, height, heading and overlay with About and Leadership at 360, 768 and 1280 px. Verified the Newsletter introduction and text-only Announcements heading. A second upgrade run made no changes. Configuration is in sync. Ready for review.

## JCR Executives

Converted both JCR displays to Fields and reused the Person directory cards. The president and executive labels are green. Tested the add link, preselected group and card pencils as Content editor and Administrator. Anonymous visitors saw no add link. Draft and publication checks passed with rollback. Verified three cards at 360, 768 and 1280 px and compared 61 snapshots. Configuration is in sync. Ready for review. The three records still need real names and portraits.

## JCR content entry

Removed the directory add link. Verified the standard Person form, manual JCR Executives group selection and existing card pencils as Content editor and Administrator. The draft test kept all three existing cards and publication added a fourth. Rolled back the test record. Configuration is in sync. Ready for review.

## Production preparation

Removed approximately 900 MB of generated QA work, including temporary Drupal installations and browser output, and pruned empty custom code directories. Preserved the QA database backup and local test sources under the ignored .backups directory. The local site and original uploads remain in place.

Built the code archive with scripts/package-production, tested an isolated Composer installation without development packages and verified all 898 final entries against the working tree. The local crawl passed 144 checks including 59 assets. Drupal configuration is in sync. The archive includes the current Admin Toolbar Tools export. See [production instructions](PRODUCTION.md) for the separate database, uploaded files and production settings required for migration. No server deployment was performed.
