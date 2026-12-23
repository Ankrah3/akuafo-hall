# Rebuilding Akuafo Hall

Use a new, empty database for the installation command. The populated Akuafo Hall project only needs the import command when intentionally refreshing source data. Never run site installation against the populated database.

The DDEV database is `db` and its Drupal tables use `akuafohall_`. The connection override lives in `web/sites/default/settings.php` after the generated DDEV include. Drupal queries use unprefixed logical names through the Database API. Raw SQL uses the physical names, for example `akuafohall_node`. Outside DDEV, supply the database connection details before the final prefix assignment. The same prefix applies automatically. An older unprefixed dump needs matching table names before Drupal can use it.

From the project root, with DDEV running for this checkout, run the following on a fresh installation.

```sh
ddev composer install
ddev drush site:install --existing-config --db-prefix=akuafohall_ --account-name=hall-owner
ddev drush php:script ../scripts/import.php
ddev drush cr
ddev drush config:status
```

Drupal reads `../config/sync` relative to web. The export is profile-free and uses DDEV's MySQL driver. Site installation imports all structure. The numbered setup scripts are retained as implementation history. Do not rerun them during a normal installation.

The importer reads `docs/import-data/` and copies files from `docs/reference-site/akuafo-hall.vercel.app/`. It seeds terms, copies and deduplicates files by SHA-256, reserves legacy numeric details, builds office and people relationships, and resolves placed block UUIDs, slide nodes, aliases, shared blocks and menus. The home alias is /home and public front path is /. Source IDs, hashes, paths and UUIDs match existing records. Reimporting resets mapped values. Back up editorial changes before a refresh.

To regenerate the content and review manifest from this specific mirror format, run `python3 scripts/extract.py` at the project root. Footer and navigation values are recorded separately in footer.json and menus.json. Run `python3 scripts/checklist.py` to refresh the review table.

## Checks

```sh
ddev drush php:script ../scripts/check-blocks.php
ddev drush php:script ../scripts/check-views.php
ddev drush php:script ../scripts/check-homepage-cards.php
ddev drush php:script ../scripts/editor-check.php
ddev exec node /var/www/html/scripts/crawl.mjs
ddev drush status
ddev drush watchdog:show --count=50
ddev drush config:status
```

The editor check validates and saves drafts through Drupal under the Content editor role in a rolled-back database transaction. The crawler targets only the local DDEV origin. Browser coverage and review exceptions are recorded in [PROGRESS.md](PROGRESS.md) and [NEEDS-REVIEW.md](NEEDS-REVIEW.md).

To compare page text after a fresh source import, run these extra checks. The comparison collapses whitespace and strips tags in the main region. Equal news cards, time filtering and the removal of the separate pause button make the homepage an expected exception.

```sh
mkdir -p .qa/pages
ddev exec env HALL_CAPTURE=1 node /var/www/html/scripts/crawl.mjs
python3 scripts/compare.py
```

For the optional browser check, copy scripts/responsive.mjs to a local QA directory with playwright-core 1.66.1 and @sparticuz/chromium 158.0.1 installed. Run the script there via DDEV Node with Chromium’s runtime libraries available. It checks six pages at three widths, exercises navigation and pause and resume on both active dots and checks a deliberately unknown path for HTTP 404. Screenshots stay in the QA directory.

## Existing sites upgrading from the separate section types

Back up the database before updating a populated copy. Before importing the reduced configuration on a site still using the old bundles, run `ddev drush scr ../scripts/share-lists.php`, then `ddev drush scr ../scripts/consolidate-types.php` and `ddev drush cr`. Check the placements with `ddev drush scr ../scripts/check-blocks.php` and review the affected pages. The second pass `ddev exec 'HALL_RETIRE_EMPTY=1 vendor/bin/drush scr ../scripts/consolidate-types.php'` retires only empty definitions. Import the exported configuration after migration. A fresh installation skips these upgrade steps.

For the shared layout regression check, copy `scripts/check-layout.mjs` into `.qa/` with the browser dependencies above. Run `ddev exec 'cd .qa && LD_LIBRARY_PATH=/var/www/html/.qa/lib node check-layout.mjs'` with runtime libraries in .qa/lib. This covers all page paths in the manifest and a sample of detail pages at three widths.

## Upgrading welcome blocks

On a populated site with the older Message spotlight references, run `ddev drush scr ../scripts/spotlight-text.php` after importing configuration. It copies each current name, appointment role and portrait once. Fresh installations use the import data directly. Reimporting preserves existing welcome blocks.

## Organogram upgrade

Fresh imports seed the Basic page after Media import. To upgrade the former block route on a populated site, deploy the code, run `ddev drush cr`, then `ddev drush scr ../scripts/organogram-upgrade.php` before configuration import. The script reuses an existing Organogram by UUID, unpublishes the old section blocks, removes their placements and refreshes the menu. Later imports preserve edits.

To verify Council editing, run `ddev exec 'HALL_COUNCIL=1 vendor/bin/drush scr ../scripts/check-past-masters.php'`. The roster test checks the prefilled Person form and both displays while rolling back its temporary editor, draft and published record.

On an existing site upgrading the Hall Council introduction, run `ddev drush scr ../scripts/council-spotlight.php` before importing the updated placement. It migrates the current formatted text once and unpublishes the former block. Fresh sites use the normal content import.

For the equivalent Management upgrade, run `ddev drush scr ../scripts/management-spotlight.php` before configuration import. The two spotlight upgrades use the same conversion code. Fresh installs use the normal import.

Run `ddev exec 'HALL_MANAGEMENT=1 vendor/bin/drush scr ../scripts/check-past-masters.php'` to check the Management form and both displays with a temporary Person. The test rolls back its changes.

For the Offices introduction upgrade, run `ddev drush scr ../scripts/offices-spotlight.php` before configuration import. This preserves the live message and archives the old block. Fresh installs use the normal import.

## Consolidating Text and links on a populated site

Fresh installations already have the merged configuration. For an older database, complete the three leadership introduction upgrades above before this step. Back up the database and use the matching theme and manifests. Run the following before importing the new configuration.

```sh
ddev drush scr ../scripts/merge-text-blocks.php
ddev drush cr
ddev drush scr ../scripts/check-blocks.php
```

Check the homepage welcome, FAQ heading, student information pages, privacy, accessibility and 404. After verification run `ddev exec 'HALL_RETIRE_EMPTY=1 vendor/bin/drush scr ../scripts/merge-text-blocks.php'` to remove the empty type. Then import configuration and rebuild caches. Existing source keys are stable identifiers, including those containing `rich_text`. The archived Paragraph type is separate.

To add the aerial banner on a populated site, run `ddev drush scr ../scripts/directory-banners.php` and rebuild caches. This fills only empty image fields on JCR, Events, News and Newsletters. New installations use the import manifest.

Run `ddev exec 'HALL_JCR=1 vendor/bin/drush scr ../scripts/check-past-masters.php'` to verify a manually selected JCR Executives appointment and draft and published results on both displays. The test rolls back its temporary records.
