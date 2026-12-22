# Implementation decisions

- Phase 1 uses the approved model. The Standard profile provided an editor role, Media bundles and Article's file-based image field. Reuse the role and Media bundles. Use field_photo for node Media, leaving Article intact.
- Shared blocks have stable UUIDs. Their final placements depend on the new theme regions. Social links use one menu twice. Landing nodes own the archive paths and embed block displays from the same Views as home.
- Use core responsive image sizing with 768, 1200 and 1920 pixel variants. Keep uncropped originals for charts.
- Explicit aliases are assigned when the corresponding content exists. Reserve numeric source IDs for legacy node detail URLs, and refuse a conflicting allocation.
- Steps 2.9, 2.10 and 2.11 are the import, theme and QA phases respectively. Each combined milestone has its own export and commit.
- The local mirror itself is the raw asset directory. All image and PDF hashes resolve to 36 unique Media items. Three missing gallery references use the crest and remain hidden on the article, as in the reference. The general avatar is shared. Contact and roster placeholders are listed in NEEDS-REVIEW.md.
- The source timestamp for Christmas Around the Fountain is 10 December 2026 at 17:00, interpreted in the configured Africa/Accra timezone. It has passed on the build date. The upcoming display therefore has zero rows. Keep the archive accessible and do not change the date.
- Exact matching names in the management and Council rosters share people, with the specific appointment photo retained. Conflicting honorifics stay separate. Numeric detail IDs are reserved first for stable Drupal paths. Source paragraphs are matched by owner, ordered slot and type on repeated imports.
