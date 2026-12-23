# Moving the existing Akuafo Hall site

Use the code archive, a current database export and the original uploaded files together. The code archive alone cannot reproduce edits made in Drupal.

## Prepare a code archive

From the project root, check that new custom files are tracked by Git. Run these commands to package the checkout.

```sh
ddev drush cex -y
ddev drush config:status
scripts/package-production
```

The output is `dist/akuafo-hall-code.tar.gz`. It includes the current configuration export, tracked custom modules and themes, Composer files, license and web server files. It uses the working copies of those files. The package excludes local settings, Git history, development tools, backups, the reference mirror, import scripts, uploaded content and installed dependencies. Rebuild the archive after changes.

## Move the current content

- Take a final database export after the last content edit. Keep it private and transfer it separately. Use the current database with the `akuafohall_` table prefix. Older backups in this checkout are historical.
- Transfer `web/sites/default/files/` including hidden protection files and original uploads. This site has originals in both `hall/` and dated directories. Skip generated `css/`, `js/`, `php/` and `styles/` caches. Include any separately configured private files if used.
- Extract the code archive into a fresh release directory. Use Composer on the build host or server to run `composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction` from that directory. The Drupal scaffold supplies core entry points and the default settings template.
- Configure the server document root as `web/`. Provide production `web/sites/default/settings.php` using the host's database credentials, a persistent private hash salt, trusted domains, database prefix `akuafohall_` and configuration sync directory `../config/sync`. Keep the settings and database export out of version control.
- Restore the database into the intended empty destination, connect the uploads, and rebuild Drupal caches. Check configuration differences before importing any configuration. Do not run site installation or the reference importer on the restored site.
- Verify the homepage, menu links, original photos, newsletter PDF, office details and editor sign-in before switching traffic. Retain the previous site and backups until review is complete.
