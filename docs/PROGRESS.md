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
