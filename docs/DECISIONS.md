# Implementation decisions

- Phase 1 uses the approved model. The Standard profile provided an editor role, Media bundles and Article's file-based image field. Reuse the role and Media bundles. Use field_photo for node Media, leaving Article intact.
- Shared blocks have stable UUIDs. Their final placements depend on the new theme regions. Social links use one menu twice. Landing nodes own the archive paths and embed block displays from the same Views as home.
- Use core responsive image sizing with 768, 1200 and 1920 pixel variants. Keep uncropped originals for charts.
- Explicit aliases are assigned when the corresponding content exists. Reserve numeric source IDs for legacy node detail URLs, and refuse a conflicting allocation.
- Steps 2.9, 2.10 and 2.11 are the import, theme and QA phases respectively. Each combined milestone has its own export and commit.
- The local mirror itself is the raw asset directory. All image and PDF hashes resolve to 36 unique Media items. Three missing gallery references use the crest and remain hidden on the article, as in the reference. The general avatar is shared. Contact and roster placeholders are listed in NEEDS-REVIEW.md.
- The source timestamp for Christmas Around the Fountain is 10 December 2026 at 17:00, interpreted in the configured Africa/Accra timezone. It has passed on the build date. The upcoming display therefore has zero rows. Keep the archive accessible and do not change the date.
- Exact matching names in the management and Council rosters share people, with the specific appointment photo retained. Conflicting honorifics stay separate. Numeric detail IDs are reserved first for stable Drupal paths. Source paragraphs are matched by owner, ordered slot and type on repeated imports.

## Hall theme audit before replacement

The installed Hall clone had no exported Hall block placements. Global CSS and Google Fonts loaded globally. Core layout, region, field, menu, block, front page, node and Views overrides could run, including an incompatible event override. None of the ETS calendars, rentals, projects, support, school admissions, faculty, publication or departmental bundles and Views exists in this model. Remove their templates, six ETS libraries, seven ETS includes, school settings, remote font dependency, inherited screenshot and assets. Replace the front override with the regular landing page pipeline.

Retain content, header and footer responsibilities. Replace the old search, spotlight, publication, information, sidebar, give and numbered footer slots with named navigation and footer columns. Hero and listing sections belong to the editable page. Keep Classy for unmodified Drupal controls. Inter is referenced remotely by the snapshots, with no font binary in the mirror. Use locally served Fontsource Inter Latin and its license. The reference stylesheet supplies component rules, including the green navigation and muted blue palette.

## Installation and QA

- Drupal refused an existing-config installation with Standard because the profile implements hook_install(). A separate profile-free install succeeded. After explicit approval and a verified local database export, the live DDEV project was detached from Standard. Its installed modules, existing content types and editor role remain. The backup is local and ignored. Do not commit database dumps.
- The isolated install used a fresh SQLite database inside the project to avoid touching the DDEV database. Only the database driver entry differed for that test. The committed sync directory targets MySQL. Persisted display and Redirect defaults were normalized after comparing both exports.
- Composer's machine-specific installed package inventories are excluded from Git so a new checkout does not advertise missing contributed modules as installed. The lockfile pins packages. Guzzle and Twig were updated within their existing constraints. Composer still reports PKSA-jny8-frgs-hf8q for Drupal core 10.6.24. A trial core update could not resolve a compatible version under the requested constraints. Resolve this before production deployment.
- Placeholder details retain the original wording. The missing gallery slots share the crest, and the three unlabeled slideshow images use descriptions based on local inspection. The event section keeps its heading and archive link when no date qualifies. The notice carousel has an extra pause control and sizes to the longest notice to avoid mobile overlap.

### Review A1: verify toolbar access and allow editing shared blocks

Administrator inherits all permissions. Editors can update the three existing Hall block types without administering block placement or Views.

### Review A2: preserve Drupal page attachments and toolbar spacing

The inherited Classy template already included top and bottom attachments. Keep these explicit in Hall and let Drupal calculate toolbar displacement with the header in normal flow.

### Review A3: restore contextual regions for blocks, Views and node rows

Each card uses its node render array with per-display context. The editor View action opens the filtered content list while administrators retain Edit view. No Views administration grant was added.

### Review A4: verify authenticated toolbar and contextual actions

Test Drupal Edit mode and count rendered trigger buttons by contextual group, including combined block and block_content groups. Keep single-use logins out of files.

### Review B1: enable core Layout Builder on eight full displays

Core one-column sections cover the mirror. Editors can override landing pages only. Offices also get a default because every unit uses the same banner, remit and roster.

### Review B1 revision: remove Layout Builder and restore type displays

The latest instruction supersedes B1. Use core entity displays for detail types and an ordered list of reusable content blocks on each landing node. This keeps page ordering in the editor form without site configuration privileges. Theme regions retain global block placements.

### Review B2: create reusable block types and ordered page references

Use a field formatter backed by Drupal’s BlockViewBuilder to preserve plugin access checks, cache metadata, contextual actions and theme hooks. The listing block selects an existing Views block display. Site-wide blocks remain under Block layout.

### Review B3: migrate home to reusable blocks

Preserve the source order and time filter. Keep the second news item compact and use a shared Hall Master block with a home-only link.

### Review B4: migrate About to reusable blocks

Use two feature blocks and a motto callout with the page banner.

### Review B5: migrate Our Story to reusable blocks

Keep each illustrated chapter independently editable as a feature block.

### Review B6: migrate Management to reusable blocks

Reuse the homepage Hall Master block and suppress the self-link on Management.

### Review B7: migrate JCR to reusable blocks

Use the same spotlight type for the JCR president and the people View for executives.

### Review B8: migrate Facilities to reusable blocks

The two facility paths share the same node and full grid display.

### Review B9: migrate Hall Rules to reusable blocks

Keep starter text intact in a reviewable rich text block.

### Review B10: migrate Residential Information to reusable blocks

Reuse the banner and rich text types for residence instructions.

### Review B11: migrate Student Support to reusable blocks

Respect the mirrored copy and keep contact details in the shared footer.

### Review B12: migrate FAQs to reusable blocks

The FAQ listing renders FAQ nodes grouped by category.

### Review B13: migrate leadership directories to reusable blocks

Use one Leadership banner across four pages. Use a figure and individually editable text blocks for the organogram.

### Review B14: migrate archives to reusable blocks

Listing blocks choose the existing live Views displays including the empty downloads list.

### Review B15: migrate utility pages to reusable blocks

Contact references the existing address and enquiry blocks directly. Remove their redundant path placements.

### Regions 1: add Hall section regions and shared social block

No docs/reference-grasag export was present. Public GRASAG markup shows hero, content, footer, nav-main, top-bar, block_1 and page_1. Preserve existing Hall header and footer identifiers. Use hero, welcome, news, master, announcements, events, newsletters, facilities and story in mirror order. The latest brief supersedes ordered references.

### Regions 2: create Homepage slide nodes and a hero View

Use homepage_slide with photo, optional heading, copy, link and weight. Keep the mirrored image descriptions as administrative titles. Editors can publish or reorder slides individually.

### Regions 3: add native page displays and contextual filters

Use the public GRASAG block_1 and page_1 convention within the established hall_ namespace. Keep existing sort, access, roster and date rules. People has additional pages for Council and past Masters.

### Regions 4: switch 25 routes to placed blocks and Views pages

Archive superseded nodes as unpublished revisions to avoid losing editorial history. No landing nodes are imported on clean installs. Real Views page displays render through the Main content block. Other pages use empty routes with path-scoped placements. Reuse the same UUID on shared placements.

### Regions 5: place office staff and related Views with editable return links

Use path-scoped related region placements with current-node filters. Block titles use Views labels. Archive return links use reusable link fields so they remain visible when no related records exist.

### Regions 6: retire section widgets and remove paragraph and listing render shortcuts

Keep pre-migration nodes and blocks unpublished, with former fields hidden to preserve revision data. Public pages render only through theme regions and main content. Only appointment paragraphs participate in current content. Existing source field names remain stable.

### Regions 7: handoff and verification

The checklist now reads the route and placement manifest directly. Each entry names the region and placement ID, the route owner or node type and the relevant Views display. The SQLite test copy used the SQLite driver instead of MySQL. The project export retains the DDEV MySQL configuration. Rebuild tests must use an isolated database.

### Homepage banner

Use the reusable homepage_banner block in the existing hall_home_01 placement. It references ordered Homepage slide nodes directly and stores the rotation interval. The slide records retain their Media, optional copy and links. The independent slide archive still sorts by weight. Its View has no role in rendering the homepage.

### Banner editing and placement permissions

Use Inline Entity Form for ordered slide references with Media thumbnails. Removing a row preserves the underlying slide record. Suppress nested contextual controls only on cards embedded in a homepage banner. Keep Drupal’s placement permissions unchanged so content editing cannot remove a site-wide block.

### Carousel controls

Both carousels now use the active navigation dot to pause or resume playback. Its accessible label and tooltip show the available action. Other dots jump to their slide. Keep the unmodified mirror as the comparison source.

### Welcome block

The CTA banner label is Text. Its machine name stays field_copy to preserve stored content and imports. The welcome link uses Hall green on the homepage. The shared 404 template keeps its existing link treatment.

### Homepage news and event cards

Reuse the existing News and Event types, Views and placements. Override the homepage displays only. Keep featured-first news sorting, start-date ordering from today for events and an independent archive link even when a list is empty. Views formats the photo, date, venue, linked title and truncated summary or body. The shared card wrapper uses the result node ID only for contextual editing. Registering it in the module allows Drupal’s contextual preprocessing to run. The two equal news cards replace the mirror’s lead and compact story pair and its duplicate archive link.

### Homepage news sizing

At desktop widths from 1024px, size each news card for a three-card row and center the available stories. Keep the single-event layout scoped to Events.

### Shared News and Events sizing

Both homepage lists now reserve three desktop columns, starting at the left edge of their headings. This supersedes centering the News cards and widening a single Event. Empty columns preserve the same width when fewer items are published.

### Banner dot color

Scope Hall green to the homepage banner placement. A solid dot identifies the selected slide and outlined dots identify the others.

### Welcome message ownership

The block pencil opens the message_spotlight edit form. Store the formatted Message directly on that block so editing the Hall Master welcome from either placement updates both. Resolve identity and portrait through the selected appointment. Preserve previous appointment data for revision history and the existing JCR roster filter. The one-time migration copies the live value and format without overwriting later edits.

### Hall Master welcome colours

Use the theme’s green for the Hall Master role on both welcome placements. Scope the solid green button with white text and darker hover and focus states to the homepage Hall Master section so the shared JCR template keeps its existing styling.

### Homepage Events listing

Show the first three published events in the same descending start-date order as /events, including past dates. Use “Events” for the editable homepage heading so a past event is accurately described. Keep the original import key and UUID to update the existing block in place. Both homepage listing links share right alignment and responsive 16–18 px text.

### News and Event detail pages

Disable the two related lists and two archive link placements in Block layout. Keep the reusable Views and block content available. Homepage links, archives and related blocks for other types stay in place.

### Homepage announcements

Use one reusable Homepage announcements block in hall_home_06. The block references existing Announcement nodes so its inline editor and /announcements share the same text and links. Block order and selection replace automatic pinning on the homepage. Preserve publication and display date checks. Seed the block once by UUID so subsequent imports keep editorial selection and order.

### Homepage announcement background

Use the theme’s existing hall green (#075b3a) behind the announcements to match the homepage buttons. Keep the white text and carousel controls.

### Navigation and newsletter heading

Use hall green for the main menu underline on hover and for the active page. Remove the decorative rule beside Latest Newsletters and use the same responsive link size and alignment as News and Events.

### Latest Newsletters cards

Keep the existing Hall newsletters View and homepage placement. Use Views fields for block_1 with the same three-card grid and linked title as News and Events. Sort by descending issue date. Show the series name for issues without a cover. Leave the PDF archive on its own page display.

### Newsletter calls to action

Keep View all newsletters on the homepage and disable the archive return block on individual issues. Keep the PDF download and related issues available. Use 18 px green text for Read newsletter and 20 px for the issue download at the default browser font size.

### Academic and Student Life Bulletin cover

Store the supplied courtyard photograph in docs/assets-raw and reference it through the newsletter Photo field. Use the same Media item on the homepage, archive and issue page. Preserve the full square image on the card. The extractor and importer include the supplied file without changing the reference mirror.

### Newsletter heading and archive link

Use the native Title and More link settings of hall_newsletters block_1. Target the page_1 display and keep the link visible even with fewer than three issues. Disable hall_home_09 and preserve its library record and the other placement IDs. The archive retains its independent title.

### Full-width newsletter photo

Use the shared card image crop on the homepage so the photo fills the 16:9 frame. The original square Media file and the archive and issue page displays remain unchanged.

### Facilities homepage View

Keep four facilities in weight order. Replace the staggered photos with equal cards using the View’s Photo, Title and optional Copy fields. Show four columns on wide screens, two on tablets and one on phones. Keep the title and More link in block_1 and disable the separate heading placement. Use page_1 for the All facilities destination.

### Approved facility descriptions

Store the approved Chapel, Reading Room and TV Room text in each existing Facility’s Copy field. Keep the additions in docs/import-data/facility-descriptions.json so extraction preserves them alongside the original mirror content. Retain the homepage limit and display order.

### Story text label

Use Text for the formatted field on the Feature split block type shared by the homepage story, About and Our Story. Keep field_copy as the machine name so existing values and import mappings remain intact.

### Shared listing displays and Leadership banner

Use one set of Views fields per content type across the news, events, facilities and announcement card displays. Keep filters, limits and ordering independent. The announcement carousel and newsletter PDF list retain their specialized rendering. Homepage and combined list headings and More links belong to Views. Use one placement with four paths for the Leadership banner. The Hall Master still needs two placements because the regions differ.

### Consolidate sections by view mode

Retain ten distinct editorial node types. The empty Download type powers Forms and Downloads when documents arrive. An Office holds a remit and associated staff. People use appointments for multiple roles, including former Hall Masters. Keep separate newsletter PDFs, dated events and display-window announcements. The former landing bundle and two old block types preserve unpublished history.

Retire the empty Basic page, Article and Basic block. Move CTA and heading records to Text and links, and figures and callouts to Feature and image. Reuse existing field storage and retain IDs, UUIDs and all revisions. Select presentation in Block layout. Check the stored data before removing the empty source definitions. Dedicated contact, enquiry, branding, social, message, announcement and slide forms keep their distinct fields and editing behaviour.

## Shared layout QA

Use the explicit /news URL for the News View's More link. The optional category argument otherwise adds /all and skips the listing banner's path rule. Serve the Hall enquiry page once at /contact using the core route name, preserving links and individual contact form routes. This avoids duplicate forms and mobile overflow. Shared feature and text templates retain captions, formatted paragraphs, introductions and links across display modes.

## Retain Drupal Standard content types

The owner wants the original Article and Basic page options available for future use. This supersedes their retirement in the reuse review. Restore their original fields, displays and editor permissions without reinstalling the Standard profile. Limit the section consolidation script to custom blocks. The shared Hall layouts and listing queries stay unchanged.

## About menu hover

Use the existing Hall green variable for the shared About tab underline so it matches the main navigation.

## About profile and motto

Keep Motto as a second heading within Profile’s formatted Text field. Remove the independent placement and import entry. Preserve the previous block unpublished for revision history.

## Overview image position

Use Image left only to order the Profile columns. Previously it selected the hidden Logo template, hiding the entire Profile. Keep the unfinished Logo block and its content available with its placement disabled in Block layout. Preserve the editor’s saved left alignment in the import data.

## Mobile Overview order

At 720 pixels and below, place the image above the Profile heading and text for either Image left setting. Wider screens retain the editor’s choice of column.

## Text field labels

Use **Text** wherever the formatted field was labeled **Copy**, including Facilities, other content types and paragraphs. Keep the machine name `field_copy` so existing data, imports, Views and templates continue to work.

## Past Hall Masters editing

Keep Person as the content type so a Council member or manager can also have a past Hall Master appointment without duplicating their profile. Use the existing Hall people page and block with Views fields. The editor shortcut starts a new Person and preselects the group, role and profile link. Preserve printed tenure when present and fall back to the numeric years. A shared placeholder image has misleading Media alt text, so portrait thumbnails adjacent to names use empty alt text.

## Past Hall Masters directory cards

Remove the add action from the directory for every role. Keep the prefilled Person URL in the editor guide and retain card pencils. Display initials for missing photos and the imported generic avatar, preserving the Media records. Use the selected portrait for any real photo. Keep names, tenure and links in the same Views fields on both displays.

## Management navigation underline

Use Hall green for the shared hover and active underline on the five Leadership tabs. Preserve the existing label colors and animation.

## MariaDB table prefix

Use `akuafohall_` on the default DDEV connection. Keep this override in tracked settings.php immediately after DDEV loads its generated file so regeneration preserves the setting. Rename the existing tables together in one MariaDB RENAME TABLE statement after checking for collisions and validating a backup. Leave the database name and other connections unchanged.

## Shared database prefix

Apply akuafohall_ to the default connection after the DDEV conditional so the same prefixed dump works across environments. Deployment must provide its own connection details before that assignment.

## Management welcome heading

Hide the decorative line on the Overview welcome heading using the same rule as the newsletter heading. Keep other section decorations unchanged.

## Management tab text

Match the Management tab text to the green underline on hover and on the active tab. Keep the default text color for inactive tabs.

## Manual spotlight names and roles

Person and Leadership role are required single-line text fields on Message spotlight. Keep the portrait as an independent Image Media selection so no directory search is required. Copy the current public name, role and portrait into each block once. Preserve prior revisions by hiding the former optional references. The Hall Master block continues to be shared. JCR uses a separate instance. Directory appointments are unchanged.

## Organogram as a Basic page

The owner requested one Basic page for the entire Organogram. Its ten former content placements are retired. Preserve the original block records unpublished on the existing site. Reuse the chart file in the Basic HTML editor so page text, diagram and lists can be edited together. Retain the shared section banner and navigation. A UUID-scoped edit permission maintains Content editor access without granting edit rights to all Basic pages.

## Section titles

Remove the shared decorative gold line and the old event card side stripe from the Hall theme. Keep navigation underlines and other brand details.

## Hall Council member directory

Keep Person as the content type and use a Hall Council Members appointment for each position. The Hall people page and block both use Views fields. The Council heading now comes from the display title and the previous standalone heading placement is disabled. Reuse the portrait and display name overrides and initials fallback from Past Hall Masters. The Council form shortcut preselects the group, leaving Role for the editor to type. Keep the public directory free of add buttons.

## Shared Events card layout for people

Hall Council and Past Hall Masters now use the same card wrapper, responsive grid and typography as Events. The people fields template puts the role or tenure above the name. Keep full-width photographs with a higher crop for faces, and initials for missing portraits. Maintain the Past Hall Masters profile links and the contextual edit controls for both directories.

## Council portrait framing

Keep the shared Events card styling and use a taller 4:3 image area for Hall Council only. Anchor the crop at the top to preserve heads. Match the height of initials to photos.

## Consistent portrait framing

Use the same top-aligned 4:3 frame for Hall Council and Past Hall Masters, including initials and future portrait uploads. Keep Events unchanged.

## Hall Council introduction

Use the same Message spotlight type as the Hall Master welcome with a separate block instance. Allow an introduction without a named speaker. Empty name, role and portrait fields render no extra elements, and the message fills the available width when there is no portrait. Preserve the previous rich text block unpublished.

## Management introduction

Use the same Message spotlight type and migration as Hall Council, with separate content and an independent placement. Preserve the original rich text record unpublished and retain all paragraphs in Message.

Management and Council share Person appointments and the same Views card template. Management retains profile links. The View controls the directory heading so the separate heading placement is disabled.

Management uses a 12% vertical image position within the shared 4:3 cards. This raises the portraits while leaving space above heads. Council and Past Hall Masters keep their original top alignment.

Management, Hall Council and Past Hall Masters now share one 4:3 portrait rule with 12% vertical positioning. Future portraits inherit the same framing. Initials remain centered.

Offices reuses the Management Message spotlight type in its existing content placement. A separate instance keeps the introductions independently editable. The office directory remains a View.

The Offices directory uses the existing Office content type and its Pathauto pattern. The page and block inherit the same four View fields. Drupal generates the detail URL from the Office record, so existing numeric aliases and newly generated aliases both work.

## One block type for messages and text

Use Message spotlight for all former Text and links blocks. Full, Section heading and Call to action retain the existing layouts. The formatted Text field maps to Message, including text formats and revision history. Preserve original UUIDs, source keys, placement visibility and publication status, including disabled placements and archived introductions. The separate legacy Paragraph type belongs to archived pages and remains unchanged.

JCR, Events, News and Newsletters use the existing Page hero presentation from About and Leadership. Their original image fields were empty, so each references the same aerial Media item as Leadership. The four blocks remain independent to preserve page-specific titles, introductory text and pencil editing. Archive banners sit outside the listing width constraint.

## JCR executive cards

JCR uses Person appointments and the same Views fields, portrait framing and initials as Hall Council. The JCR President welcome remains separate. The Add JCR executive link checks Drupal access to the Person creation route. The shortcut preselects JCR Executives and returns to /jcr after saving. The president label, executive names and roles use Hall green.

JCR editors now add executives through the standard Person form and select the JCR Executives appointment group. The directory keeps its individual edit pencils and omits the add link for all roles. Existing published executives remain in the same View.

## Production cleanup

Keep Composer dependencies available to the running local site and keep the reference assets and import scripts for rebuilds. Package only the files needed to recreate the code release with Composer. Transfer the live database and original uploads separately so a code archive never carries a database dump or environment-specific settings. Generated browser captures and disposable test installations can be discarded.
