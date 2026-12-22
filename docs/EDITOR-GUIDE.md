# Editing Akuafo Hall

Sign in as a Content editor and open **Content → Add content**. Use the relevant Hall type. Enter the title, choose an existing image in the Media Library or upload one with descriptive alt text, then preview. Leave **Published** unchecked for drafts. Under **Listing and review**, check **Needs review** for incomplete or conflicting details. The flag alone does not hide published content.

## Publishing and directories

| Choose | Fill in | Where it appears |
|---|---|---|
| News | Publication date, copy, photo and optional summary, category and gallery. Mark Featured for priority. | Latest News and /news |
| Event | Start in Accra time, optional end, venue, copy, photo and registration link | /events and the homepage Events section for the three latest start dates |
| Newsletter | Issue date, series, summary, copy, optional cover and a PDF from Document Media | /newsletters and up to three latest homepage issues |
| Announcement | Publication date, copy and optional image. Set optional display start and expiry. Select homepage notices in the block. | /announcements, related notices and the home carousel within the display window |
| Facility | Photo, short description, optional copy and weight | The first four appear on home. All appear under About and /facilities. |
| FAQ | Use the question as the title. Enter an answer, choose Common questions and set the order. | /faqs |
| Download | Choose a Document, add a description, optional category, updated date and weight. | /forms-downloads once published |
| Office | Title, directory photo, summary, banner, responsibilities and weight | /management/offices and a detail page |

Lower weights come first. Reuse Media instead of uploading another copy of the same file. Choose an existing category when available. Ask the site manager to add missing taxonomy terms.

### Homepage News, Events, Newsletters and Facilities

Publish **News** to enter the three-card list. Featured articles come first, then the newest publication dates. The homepage Events section shows the first three published events from /events, sorted by start date from latest to earliest. Past events remain eligible. A missing summary falls back to a short excerpt of the text. The lists leave out unused slots.

Publish a **Newsletter** with an issue date to enter Latest Newsletters. The three newest issues appear automatically. Without a cover, the card shows the series name. Administrators can use the homepage **Edit view** pencil or open [Hall newsletters → Latest](https://akuafo-hall.ddev.site:8443/admin/structure/views/view/hall_newsletters/edit/block_1). Edit **Title** for the heading, **More link** for the link text and **Link display** for its destination. Keep **Always display the more link** selected. Apply changes to this block only and save the View. The /newsletters page has a separate display with PDF downloads.

The first four published **Facilities** by weight appear on the homepage. Update each Facility’s photo, title and optional description in Content. Administrators can edit **Explore Our Facilities** under **Title** and **All facilities** under **More link** in [Hall facilities → Home (block_1)](https://akuafo-hall.ddev.site:8443/admin/structure/views/view/hall_facilities/edit/block_1). The link uses the full listing display.

Administrators can adjust the **Fields** on the Latest block of Hall news and the Upcoming block of Hall events. Keep changes scoped to the block display so the archive pages stay independent.

## People and assignments

Search Content for the name before creating a Person. Enter the portrait and biography once. Add an **Appointment** for each group, assigning its role and order. Use display name or photo overrides only when the roster requires them. Enable Profile link for public biographies and historic profiles.

- Choose **Officers** and select the office to put a staff member on that office page.
- Choose **Past Hall Masters** and enter the printed tenure plus numeric start and end years. Preserve single-year terms.
- Use **Hall Council Members** for Council cards. A Council role can coexist with a management appointment.
- On the homepage, hover over the announcements below the Hall Master and choose the pencil → **Edit**. You can also open **Content → Blocks → Homepage announcements**. Choose **Edit** beside a notice, update it, then **Save** the block. Changes to a notice also appear on its detail page. Drag to reorder, add existing notices or create new ones. Removing a row keeps the notice in the archive. The interval is in milliseconds. Only published notices within their display dates appear. The Pin checkbox belongs to the old View.
- Hover over **Welcome from the Hall Master** on the homepage or Management page and select the pencil → **Edit**. Edit **Message** and save the block. Both pages use the same text. The Person and Group fields determine the portrait, name and role.
- The JCR President has a separate welcome block with its own **Message**. The older Welcome field on the appointment still identifies the JCR president for the roster filter.

## Edit a page in place

1. Open a public page while signed in. Hover over the section or turn on **Edit** in the toolbar. Use the pencil on a block for text and links, or the pencil on a card to edit the underlying record.
2. For standalone headings and **View all** links outside the Newsletter and Facilities Views, edit the **Section heading** block. Change the heading, link text and destination. News and Event detail pages omit the related list and return link. Newsletter issues also omit the return link. On other detail pages, edit the return link below the related list.
3. Use **Manage listed content** on a View to find records. Administrators also have **Edit view** for filters, ordering and limits.
4. Use the homepage banner pencil and choose **Edit**. The **Banner slides** table shows each picture. Choose **Edit** beside a slide, change its photo using Media Library and update the row. Repeat for other pictures, drag rows to reorder them and **Save** the banner. You can create a slide here or select an existing one. Removing a row keeps the slide and its Media for reuse. The **Interval** is in milliseconds (7000 is seven seconds).
5. Use **Content → Blocks** to find a library block by description. The Hall Master spotlight, Leadership banner, address and social links appear in several places. Check the [placement checklist](REVIEW-CHECKLIST.md) before changing shared material.

Administrators also see **Configure block** and **Remove block** on the banner pencil. These actions change the placement for everyone. To remove a single picture, use **Edit** and remove its row instead.

## Page structure for site managers

Open **Structure → Block layout → Hall** to move a block or place an existing library block or Views block. Select the [region](CONTENT-MODEL.md#stable-hall-regions), set **Visibility → Pages** to the exact paths, adjust weight and save. Use `<front>` and `/home` for homepage sections. Check another page to catch accidental global placement. Preserve Main content on Views pages and node details. Edit a related list title through Configure block. A new URL needs a Views page display or explicit route.

Use **Structure → Menus** for navigation and social destinations. Social links supplies the footer heading. Contact opens an email draft in the visitor’s mail client. Former landing pages are unpublished archive copies. Do not publish them to change public sections.

The importer restores source values for matched records. Back up editorial changes before refreshing.
