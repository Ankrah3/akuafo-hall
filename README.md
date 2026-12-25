# Akuafo Hall · University of Ghana

The Drupal 10 website for Akuafo Hall brings together hall news, events, newsletters, facilities, leadership profiles and student resources. Editors can update individual sections from the page using Drupal’s pencil links.

[Editor guide](docs/EDITOR-GUIDE.md) · [Local rebuild](docs/REBUILD.md) · [Production migration](docs/PRODUCTION.md) · [Review checklist](docs/REVIEW-CHECKLIST.md)

## Choose a starting point

| Goal | Where to start |
| --- | --- |
| Publish a notice, add an executive or change a banner | [Editor guide](docs/EDITOR-GUIDE.md) |
| Run a local copy with the bundled reference content | [Fresh local installation](#fresh-local-installation) |
| Move the current site and preserve editorial changes | [Production migration](docs/PRODUCTION.md) |
| Understand how fields, blocks and Views fit together | [Content model](docs/CONTENT-MODEL.md) |
| Review placeholder content and missing photos | [Items needing review](docs/NEEDS-REVIEW.md) |

## Fresh local installation

Install Git, Docker and DDEV. The project uses PHP 8.3, MariaDB 10.11 and the Drupal document root `web/`.

**Use an empty database for this procedure.** If you already run a DDEV project named `akuafo-hall`, check which database you are connected to before installing. Running `site:install` on a populated database can erase its contents.

```sh
git clone https://github.com/Ankrah3/akuafo-hall.git
cd akuafo-hall
ddev start
ddev composer install
ddev drush site:install --existing-config --db-prefix=akuafohall_ --account-name=hall-owner
ddev drush php:script ../scripts/import.php
ddev drush cr
ddev launch
```

The importer loads the bundled reference content and media. It matches existing records by stable identifiers. Rerunning it can overwrite editorial changes to mapped fields. See the [rebuild guide](docs/REBUILD.md) for the full workflow.

## How the site is organized

The custom **Hall** theme uses Drupal Block layout to place sections in page regions. Editors manage fixed content through reusable blocks and publish individual records for lists. Drupal Views selects and orders those records. For example, publishing an Office adds it to the Offices directory. A Person can appear in several directories through separate appointments.

| Path | Purpose |
| --- | --- |
| [web/themes/custom/hall](web/themes/custom/hall) | Twig templates, styles, scripts and responsive layout |
| [web/modules/custom/hall_layout](web/modules/custom/hall_layout) | Page routes, block rendering and directory behavior |
| [config/sync](config/sync) | Exported Drupal configuration, including content types, fields, Views and block placements |
| [docs/import-data](docs/import-data) | Structured source records and stable block identifiers |
| [scripts](scripts) | Import, verification and release tools |

## Check a local build

Run these commands from the project root after installation.

```sh
ddev drush status
ddev drush config:status
ddev drush php:script ../scripts/check-blocks.php
ddev drush php:script ../scripts/check-views.php
ddev exec node /var/www/html/scripts/crawl.mjs
```

The [page review checklist](docs/REVIEW-CHECKLIST.md) maps each reference URL to its Drupal page and lists what to compare.

## Production migration

Run `scripts/package-production` to create `dist/akuafo-hall-code.tar.gz`. This archive contains the project code and configuration. **Preserving the current site also requires a recent database export and the original uploaded files** from `web/sites/default/files/`.

Follow the [production guide](docs/PRODUCTION.md) for server settings, dependency installation, the `akuafohall_` database prefix and verification. Keep credentials and database dumps out of Git.
