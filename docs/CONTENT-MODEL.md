# Akuafo Hall content model

[Original section inventory](SECTION-INVENTORY.md) · [Current page and block checklist](REVIEW-CHECKLIST.md)

The mirror supplies the initial content and reading order. The approved review changes replace the original section paragraphs with reusable library blocks. Core Block layout handles global placements. Layout Builder is disabled. Administrators place blocks by path and region. Editors use contextual pencils on reusable blocks and nodes.

## Standard content types

Keep Drupal Standard’s Article (`article`, body, image, tags and comments) and Basic page (`page`, body) available for standalone content. Both retain the original form and display settings. The Hall importer and homepage Views continue to use dedicated Hall content types.

The Organogram at `/management/organogram` is a Basic page. Its Title and Basic HTML Body contain the page heading, introduction, inline diagram, hierarchy explanation, authority section, unit headings and nested lists. It uses the shared Leadership banner and navigation. The diagram reuses the existing Media file with its file UUID. Reimports match the node by UUID and preserve edits.

## Leadership and institutional history

**A person owns their identity. An appointment describes how that person appears in one roster. An office owns its responsibilities.** Editors can change the staff of an office without rewriting its remit, or update a biography without editing each roster.

- Use one `person` type for management, past Hall Masters, Council, JCR and office staff. Each person owns ordered `appointment` paragraphs. Each appointment has exactly one group. Office appointments also reference one `office`. A person can serve in several offices or groups with different roles, order, photos and display names. No reverse staff list is maintained on the office.
- Use a separate `office` type for the six units. Each has a URL, card image, summary, banner, responsibilities and contextual roster. The eight officer records become assignments. Explicit source links map officer 89 → profile 63, 71 → 64, 90 → 82 and 88 → 83. Create card-only identities for 92–94 and 96. Keep the four linked cards pointing at management profiles.
- The 20 past Hall Masters share the portrait, name and profile layout. Put tenure on the appointment so a returning Master could have multiple terms. Store start and end as integer years with the original printed range. Keep 1968–1968 and 1980–1980 as supplied. No invented months, biographies or pictures. Link each historic path to its corresponding profile and term.
- Council starts with 17 Person cards and separate source IDs. Keep group-specific labels and images even for a confirmed match. Reconcile explicit links first. For unlinked Council records, compare full name, role and portrait and retain unresolved identities separately pending review. Examples include Dr. versus Mr. Moses Bediako, Mrs. versus Ms. Jennifer Awusi Bawuah and the two titles for Kwaku Boamah. Keep JCR role placeholders separate from named Council representatives until terms are verified.
- The organogram describes five reporting branches. Its branches do not correspond one-to-one to the six office pages. Preserve its diagram, accessible explanation, authority section and five descriptions in the same Basic page Body field. Do not infer reporting relationships from directory membership.

## Content types

Fields are logical names. `?` means optional, `[]` means multiple in editorial order. Text is plain unless marked formatted. Images and files reference Media. Links contain destination and label. Every type has a title, publication status, revisions, a stable source key for imported records and `field_needs_review` (boolean). Keep original paths in the import mapping independently of Drupal IDs. Use explicit source dates only.

| Type | Fields beyond common metadata | Purpose and displays |
|---|---|---|
| `homepage_slide` | Title for administration, photo, optional heading, formatted Text, link and integer weight | The homepage banner selects and orders these records. Weight controls the separate slide listing. |
| `person` | Title = display name or supplied role placeholder, portrait?, short bio?, bio? (formatted), appointments[] | Full linked profile, static card, linked card and welcome. Bio can be empty. |
| `office` | Title = office name, card image?, banner?, summary, responsibilities (formatted), weight (integer) | Directory card and detail with Officers View. |
| `facility` | Title, image, summary?, body? (formatted), facility type? (term), weight | Grid and detail. Use a short body as the summary fallback. All five facilities have descriptions. |
| `news` | Publication date, summary?, body (formatted), lead image?, gallery[]?, news category? (term), featured (boolean) | Homepage cards, archive and full article. Derive excerpts when absent. |
| `event` | Start, end? (date/time), venue?, summary?, body (formatted), image?, gallery[]?, event type? (term), registration link? | Event card and detail. Keep publication and occurrence dates independent. |
| `announcement` | Publication date, summary?, body (formatted), image?, display start?, expiry?, pin for the standalone View (boolean), weight? | Rotating notice, archive and detail. Use Hall crest fallback for empty card images. |
| `newsletter` | Issue date, series label, summary?, body (formatted), cover?, PDF (document) | Home teaser, branded library card and issue detail use one document. |
| `faq` | Title = question, answer (formatted), category? (term), weight | Two question and answer pairs displayed expanded. |
| `download` | Title, document, description?, category? (term), updated date?, weight | Future resource rows. No form records in this mirror. |

Keep article prose, biographies and office responsibilities in their dedicated fields. Use Block layout placements with request path visibility. Lists of records always come from Views.

## Repeating children

| Paragraph | Fields | Use |
|---|---|---|
| `appointment` | Group → person_group, role, office? → office, weight, display name override?, portrait override?, start year?, end year?, printed tenure?, welcome message? (formatted), profile link enabled, source key | Person child only. Group and office identify the roster. Overrides preserve context. |

## Page blocks

All page blocks have an editor-facing description, an importer key and a review flag. Block layout stores each plugin UUID, theme, region, weight and path visibility. Changing a shared block affects all its placements. Drupal renders each placement with access checks, cache metadata and contextual links. One Leadership banner placement lists all four leadership paths. A single Hall Master spotlight serves home and Management.

| Type | Fields | Use |
|---|---|---|
| `homepage_announcements` | Announcements[] → announcement, interval in milliseconds | Ordered inline editing of shared notices. Only published notices within their display dates appear. |
| `homepage_banner` | Banner slides[] → homepage_slide, interval in milliseconds | The hero region renders selected slides in block order using their card view mode. |
| `page_hero` | Heading override?, intro?, banner image?, link? | Default to page title. JCR, Events, News and Newsletters each reuse the Leadership aerial photo in an independently editable banner. Announcements retains a text-only heading. |
| Feature and image (`feature_split`) | Heading, Text, image, image side, badge, caption, link | Full for About, Our Story and the homepage story. Profile includes the Motto heading, Latin phrase and explanation in the same Text field. Figure remains available for standalone diagrams. |
| `message_spotlight` | Heading, optional Intro, Person (optional text), Leadership role (optional text), Portrait (optional Image Media), formatted Message, link? | Full displays prose or a named message. Section heading displays a heading and optional link. Call to action displays the homepage welcome and 404 message. The hidden subheading flag preserves archived revisions. The former references are hidden and optional for revision compatibility. Home and Leadership share the same message with an optional homepage link. JCR uses its president. Hall Council, Management and Offices each have their own instance with Heading and Message only. |

Use About navigation before the banner and Leadership navigation after it through menu block placement. Office and current management detail pages have back links instead. Historical profiles retain About navigation. Reuse the same heading and card rendering for matching displays. No separate timeline, statistics, manual card lists or FAQ accordion is needed for the observed layouts.

## Blocks and menus

| Block | Fields or settings | Placement |
|---|---|---|
| Core site branding | Site name, logo, home destination | Header and linked footer identity. |
| `brand_tagline` | Community statement, motto, copyright owner | Footer identity and closing line from one record. Supply current year at render. |
| `contact_info` | Multiline address, email, phone, map link?, review flag | One instance shared by footer and Contact. Student Support currently has prose only. |
| `social_links` | Footer heading and the shared Social menu | One block placed in the header and footer. |
| `enquiry` | Heading, instructions, button label, reference to contact_info | Contact only. Form inputs are required name (120), email, subject (180) and message (10000). Compose a mailto draft in the visitor’s client. No stored submissions or server mail. |

Every menu stores link label, destination, weight, enabled state and optional parent. Use menu block titles for column headings and accessible labels for icons. A single social menu serves both placements because order and destinations match.

| Menu | Links in source order |
|---|---|
| `university` | University of Ghana → https://www.ug.edu.gh/ |
| `social` | Twitter / X → https://x.com/, Instagram → https://www.instagram.com/, TikTok → https://www.tiktok.com/, Facebook → https://www.facebook.com/ |
| `main` | About → /about, Leadership → /management, JCR → /jcr, Upcoming Events → /events, Latest News → /news |
| `header-cta` | Newsletter → /newsletters |
| `about` | Overview → /about, Our Story → /about/our-story, Facilities → /about/facilities, Past Hall Masters → /about/past-hall-masters |
| `leadership` | Overview → /management, Organogram → /management/organogram, Hall Council → /management/hall-council, Management → /management/management, Offices → /management/offices |
| `footer-explore` | About → /about, Management → /management, JCR → /jcr, Facilities → /facilities, News → /news |
| `footer-student-resources` | Hall Rules → /hall-rules, Forms & Downloads → /forms-downloads, Residential Information → /residential-information, Student Support → /student-support, FAQs → /faqs |

## Taxonomy and Media

All vocabularies use term name, optional description and weight. The proposed `person_group` terms reflect actual rosters. Use **Akuafo Hall Management**, **Hall Council Members**, **Past Hall Masters**, **Officers** and **JCR Executives**. The JCR president belongs to the last group and appears in its spotlight. Keep role labels on appointments.

Use `faq_category` for **Common questions**. Reserve `news_category`, `event_type`, `facility_type` and `download_category` for editorial filtering when values exist. The corresponding source classifications are empty or absent. Seed no invented terms. No distinct announcement classification is evident.

| Media type | Fields and rules |
|---|---|
| `image` | Name, local image file, descriptive alt, optional credit and focal point, source key, review flag. Reuse identical files including the crest and avatar. Supply contextual alt for shared placeholders. |
| `document` | Name, local file, description?, source key, review flag. Newsletter requires PDF. Allow office formats for future downloads. |

Use responsive hero sizes, card, thumbnail, portrait and gallery derivatives. Keep diagrams uncropped with a readable full-size option. Keep source paths for deduplication and copy assets during import.

## Stable Hall regions

| Region | Contents |
|---|---|
| `university`, `networks`, `header`, `action` | University menu, shared Social links, main navigation and newsletter CTA |
| `highlighted`, `section_nav` | Messages and tabs, About or Leadership menu |
| `hero`, `welcome`, `news`, `master` | Homepage banner block, introduction CTA, News heading and View, shared Hall Master spotlight |
| `announcements`, `events`, `newsletters`, `facilities`, `story` | Selected notices, events, newsletters, facilities and illustrated story. Each homepage listing View owns its heading and archive link. |
| `banner`, `content`, `sidebar`, `related` | Inner banner, page blocks and system main content, optional sidebar, staff or related View and return link |
| `footer`, `explore`, `resources`, `connect`, `closing`, `copyright` | Identity and address, menu columns, social menu, motto and copyright |

The checkout contained no GRASAG config export. The [public GRASAG homepage](https://grasag.ug.edu.gh/) exposes named hero, content, navigation and footer regions and standard Views display identifiers. Hall preserves existing field names, Media references, the theme prefix and header/footer region IDs.

## Views and route ownership

Each View has the `hall_` prefix. The names below describe the underlying list variants. The four homepage Views use `block_1` and their archives use `page_1`. The slides View retains its standalone `page_1` at /homepage-slides. The homepage uses the `homepage_banner` custom block directly. People uses `block_1` for JCR and `page_1`, `page_2`, `page_3` for Management, Council and past Masters. Offices, FAQs and downloads use `page_1`. Related, combined and staff blocks retain descriptive IDs.

The Main content block renders each Views page or detail node. The other pages use named routes in hall_layout.routing.yml with an empty controller. Former landing nodes and section blocks are unpublished. Historical field definitions remain for revision preservation. Clean imports create no legacy content. Only Person appointments are active paragraphs.

| View | Displays, fields and selection |
|---|---|
| `news` | `latest` up to three, featured first then newest, equal cards using Views fields on block_1. `all` at /news newest first with pager and category filter when populated. `combined` on /news-events. Image, title, date, excerpt and link by mode. |
| `events` | `block_1` shows the first three published events by descending start date using Views fields, `all` at /events includes past events, `past` newest past first, `combined` on /news-events. Title, image, date, venue, excerpt and link. Preserve the captured event in the archive after it passes. |
| `announcements` | `home` pinned within optional start and expiry bounds, weight then newest. This display is unplaced. The homepage uses a custom block. `all` at /announcements, `related` and `combined` at /news-events use publication order. Title, date, excerpt, optional image and link. |
| `newsletters` | `block_1` up to three published issues using Views fields in the shared News and Events card grid. The View title and always-visible More link to page_1 render above the cards, `all` at /newsletters by descending issue date. Series, title, cover or branding, date, summary, detail and PDF links by mode. |
| `facilities` | `block_1` first four by weight with the View title, More link to page_1 and equal cards using Views fields, `all` five at /about/facilities, `related` on details. Image, title and optional description. Keep grid cards unlinked. |
| `people` | Join published people to current appointment revisions. `management`, `council`, `jcr`, `past` filter by group. `staff` requires current office ID and Officers group. Sort each by appointment weight, past by start year then node ID. Management (`page_1`, `management`), Hall Council (`page_2`, `council`) and JCR Executives (`block_1`, `jcr`) use Fields. Each display owns its title and uses the Person name and photo plus appointment role and optional name and portrait overrides. Management also uses the appointment profile link flag. Past Hall Masters uses Fields on both hall_people.page_3 and hall_people.past. Person supplies title and portrait. Appointment supplies optional display name and image overrides, tenure, start and end years and profile link. Show contextual name, photo, role or tenure and allowed profile link. Exclude the spotlight president from the JCR grid. |
| `offices` | The `page_1` page at /management/offices and the `all` block share Fields for Photo, Title, Summary and Link to content. Both list published Office nodes by weight then ID. |
| `faqs` | `all` at /faqs grouped by category and ordered by weight, optional category argument for reuse. Question and answer. |
| `downloads` | `all` at /forms-downloads grouped by category then weight. Title, description, updated date and document link. Empty in mirror. |

Related displays exclude the current entity and return up to three same-type cards. News and Event detail pages have their related lists and archive links disabled. Combined displays show linked cards with up to 160 characters of summary. Related excerpts use up to 120 characters.

## URL and import decisions

- Preserve the paths in the inventory explicitly. Use Pathauto patterns /news/[slug], /events/[slug], /announcements/[slug], /facilities/[slug] and /newsletters/[slug] for new records. Retain source slugs where title generation differs, especially /events/christmas-around-fountain.
- Preserve the numeric suffixes under /management, /management/offices and /about/past-hall-masters using source IDs. Use /about/facilities and /jcr as primary destinations with /facilities and /student-life as alternate paths. Keep bundle-only routes out of menus unless already linked.
- Give the bulletin /newsletters/academic-and-student-life-bulletin. Reserve legacy numeric node paths before allocating content IDs. Map the numeric variants in the inventory to their intended entities and check collisions with Drupal’s own /node/{nid} routes before import. Never redirect an unrelated existing node.
- Key records by source type and ID, or stable route and section key for inline material. Maintain a crosswalk for shared people. Import offices before dependent appointments and people before spotlights. Reuse existing assets, library block IDs and repeating child identities on subsequent runs.

## Review before publication

Keep supplied copy and flag affected entities with `field_needs_review`. These are editorial questions, not corrections made during the audit.

| Location | Evidence to verify |
|---|---|
| Footer and Contact | Placeholder phone +233 30 000 0000 and generic social platform homepages. |
| About, leadership and JCR | Logo upload instruction, all 20 historical avatars, Council and staff placeholders, JCR role-only names, generic image alt values and conflicting titles. |
| /management/offices/68 | Deputy Hall Tutor card and officer, but responsibilities describe the Hall Bursary. Keep both pending confirmation. |
| /hall-rules, /forms-downloads, /residential-information, /privacy | Starter instructions, missing approved policies and forms. FAQ references forms that are absent. |
| Three announcements | Registration dates and contacts, meeting logistics and maintenance scope remain unconfirmed. |
| Event and news | Event field gives 2026-12-10T17:00:00 without an offset, while copy says details await confirmation. Verify timezone. Check September news dates against October narratives. Three unrendered residents gallery files are missing. |
| /node/78 | Sample newsletter PDF. Verify final file and issue metadata. |
