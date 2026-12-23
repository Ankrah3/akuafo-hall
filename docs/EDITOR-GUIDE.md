# Editing Akuafo Hall

Sign in as a Content editor and open **Content → Add content**. Use the relevant Hall type. Enter the title, choose an existing image in the Media Library or upload one with descriptive alt text, then preview. Leave **Published** unchecked for drafts. Under **Listing and review**, check **Needs review** for incomplete or conflicting details. The flag alone does not hide published content.

**Article** and **Basic page** are also available under **Content → Add content** for standalone posts and simple pages. Choose **News** for items that should appear in the Hall news listings. Keep using Block layout for shared landing page sections.

## Edit the Organogram

Open **Content**, filter by **Basic page** and find **Organogram**, or use the pencil beside the page title on the Organogram tab. Choose **Edit**. The diagram and all text are together in **Body**. Use the image button to replace the diagram and keep the text explanation below it. Save once. Keep the alias `/management/organogram` so the shared Leadership banner and tabs stay visible.

## Publishing and directories

| Choose | Fill in | Where it appears |
|---|---|---|
| News | Publication date, **Text**, photo and optional summary, category and gallery. Mark Featured for priority. | Latest News and /news |
| Event | Start in Accra time, optional end, venue, **Text**, photo and registration link | /events and the homepage Events section for the three latest start dates |
| Newsletter | Issue date, series, summary, **Text**, optional cover and a PDF from Document Media | /newsletters and up to three latest homepage issues |
| Announcement | Publication date, **Text** and optional image. Set optional display start and expiry. Select homepage notices in the block. | /announcements, related notices and the home carousel within the display window |
| Facility | Photo, short description, optional **Text** and weight | The first four appear on home. All appear under About and /facilities. |
| FAQ | Use the question as the title. Enter an answer, choose Common questions and set the order. | /faqs |
| Download | Choose a Document, add a description, optional category, updated date and weight. | /forms-downloads once published |
| Office | Title, directory photo, summary, banner, responsibilities and weight | /management/offices and a detail page |

Lower weights come first. Reuse Media instead of uploading another copy of the same file. Choose an existing category when available. Ask the site manager to add missing taxonomy terms.

### Homepage News, Events, Newsletters and Facilities

Publish **News** to enter the three-card list. Featured articles come first, then the newest publication dates. The homepage Events section shows the first three published events from /events, sorted by start date from latest to earliest. Past events remain eligible. A missing summary falls back to a short excerpt of the text. The lists leave out unused slots.

Publish a **Newsletter** with an issue date to enter Latest Newsletters. The three newest issues appear automatically. Without a cover, the card shows the series name. Administrators can use the homepage **Edit view** pencil or open [Hall newsletters → Latest](https://akuafo-hall.ddev.site:8443/admin/structure/views/view/hall_newsletters/edit/block_1). Edit **Title** for the heading, **More link** for the link text and **Link display** for its destination. Keep **Always display the more link** selected. Apply changes to this block only and save the View. The /newsletters page has a separate display with PDF downloads.

The first four published **Facilities** by weight appear on the homepage. Update each Facility’s photo, title and optional description in Content. Administrators can edit **Explore Our Facilities** under **Title** and **All facilities** under **More link** in [Hall facilities → Home (block_1)](https://akuafo-hall.ddev.site:8443/admin/structure/views/view/hall_facilities/edit/block_1). The link uses the full listing display.

For News, Events, Facilities and Announcements, the card displays share **Fields** within each View. An edit for **All displays** changes those cards together. Use **This display** for a deliberate exception. Homepage and combined listing titles and **More link** labels belong to the respective View displays. The JCR executive list uses the People View title.

## Add an office

Go to **Content → Add content → [Office](/node/add/office)**. Enter the office name, directory photo and summary. Add the responsibilities for the detail page and set the weight to control the listing order. Lower weights appear first. Check **Published** and save. The Offices directory automatically displays the new entry with a **View full details** link.

Use the pencil on an individual office to edit its content. The Hall offices View controls the fields and link label shared by all entries.

## Edit the Offices introduction

On **Leadership → Offices**, use the pencil beside **Offices** and select **Edit**. The four paragraphs are in **Message**. Leave Person, Leadership role and Portrait empty for a full-width introduction. Editing this block leaves Management and the six office listings unchanged.

## Edit the Management introduction

On **Leadership → Management**, use the pencil beside **Management** and choose **Edit**. Change the introduction in **Message**. The optional Person, Leadership role and Portrait fields work the same way as on Hall Council. This spotlight is independent of the Council and Hall Master messages.

## Add a JCR executive

1. Open **Content → Add content → [Person](/node/add/person)**. Enter the executive’s name and add a portrait.
2. Under **Appointments**, select **JCR Executives** for **Group**. Enter the **Role** and leave **Welcome** blank. Lower **Weight** values appear first.
3. Select **Published** and save. The new card appears alongside the existing executives on [JCR](/jcr).

Use the pencil on a card to update an existing executive. If the person already has another profile, add a **JCR Executives** appointment to that Person instead of creating a duplicate. Change the Person title and photo to replace the imported role labels and initials.

## Add a Management member

Search **Content** for an existing Person and add an appointment to that profile. For a new person, open the [Management member form](/node/add/person?hall_management=1&destination=/management/management) and enter the name and portrait. The shortcut selects **Akuafo Hall Management** and enables **Profile link**.

Under **Appointments**, use **Akuafo Hall Management** as the group, enter the **Role** and set **Weight** for ordering. Lower numbers appear first. Keep **Profile link** checked for a linked card. Publish and save to show the member automatically. Use the card pencil to edit the profile.

## Edit the Hall Council introduction

On **Management → Hall Council**, use the pencil beside **Hall Council** and select **Edit**. The three paragraphs are in **Message**. The block uses Message spotlight, just like the Hall Master welcome, but has its own content. Leave **Person**, **Leadership role** and **Portrait** empty for a full-width introduction. Adding a portrait places it beside the message on wider screens. The member list is a separate View.

## Add a Hall Council member

Search **Content** for the member’s name first. If they already have a Person profile, edit it and add an Appointment. Otherwise open the [Council member form](/node/add/person?hall_council=1&destination=/management/hall-council) or go to **Content → Add content → Person**.

1. Use **Title** for the full name and **Photo** for the portrait.
2. In **Appointments**, select **Hall Council Members** as the Group and type the leadership role in **Role**. Set **Weight** to control order, with lower numbers first. The shortcut preselects the group.
3. Use the appointment’s **Display name** or **Image** only for Council-specific overrides. Clear the override to use the main name or photo. Cards with no portrait show initials.
4. Mark the Person **Published** and save. The Council View lists the member automatically. Edit a card using its pencil.

## Add a past Hall Master

1. Search **Content** for the name. For a new person, use the [prefilled Person form](/node/add/person?past_hall_master=1&destination=/about/past-hall-masters) or go to **Content → Add content → Person** and add an Appointment manually. If the person already exists, edit that Person and add an Appointment to the **Past Hall Masters** group with role **Hall Master**.
2. Enter the name in **Title**, select a **Photo**, and enter the biography in **Bio**. Expand the Appointment to fill in **Start year** and **End year**. Leave **Tenure** empty to display those years automatically or supply a printed range. Keep **Profile link** checked to link to the biography.
3. Select **Published** and save. The card appears in start-year order. Drafts stay hidden. Use the pencil on an existing card to edit it. Cards show initials when there is no photo or the original placeholder is still selected.

## People and assignments

Search Content for the name before creating a Person. Enter the portrait and biography once. Add an **Appointment** for each group, assigning its role and order. Use display name or photo overrides only when the roster requires them. Enable Profile link for public biographies and historic profiles.

- Choose **Officers** and select the office to put a staff member on that office page.
- Choose **Past Hall Masters** and enter the printed tenure plus numeric start and end years. Preserve single-year terms.
- Use **Hall Council Members** for Council cards. A Council role can coexist with a management appointment.
- On the homepage, hover over the announcements below the Hall Master and choose the pencil → **Edit**. You can also open **Content → Blocks → Homepage announcements**. Choose **Edit** beside a notice, update it, then **Save** the block. Changes to a notice also appear on its detail page. Drag to reorder, add existing notices or create new ones. Removing a row keeps the notice in the archive. The interval is in milliseconds. Only published notices within their display dates appear. The Pin checkbox belongs to the old View.
- Hover over **Welcome from the Hall Master** on the homepage or Management page and select the pencil → **Edit**. Edit **Message** and save the block. Both pages use the same text. Type the name in **Person** and the title in **Leadership role**. Both are plain text. Select **Portrait** separately from the Media Library. These edits do not change directory profiles.
- The JCR President has a separate welcome block with its own **Message**. The older Welcome field on the appointment still identifies the JCR president for the roster filter.

## Edit a page banner

On JCR, Upcoming Events, Latest News or Newsletter, open the banner pencil and choose **Edit**. Use **Heading**, **Intro** and **Image** in the Page hero block. Select a different Media item to change the picture on just that page. Editing the shared aerial photo itself affects every page using it.

## Edit a page in place

1. Open a public page while signed in. Hover over the section or turn on **Edit** in the toolbar. Use the pencil on a block for text and links, or the pencil on a card to edit the underlying record.
2. For a standalone heading or return link, edit its **Message spotlight** block. Change the heading, link text and destination. News and Event detail pages omit the related list and return link. Newsletter issues also omit the return link. On other detail pages, edit the return link below the related list.
3. Use **Manage listed content** on a View to find records. Administrators also have **Edit view** for filters, ordering and limits.
4. Use the homepage banner pencil and choose **Edit**. The **Banner slides** table shows each picture. Choose **Edit** beside a slide, change its photo using Media Library and update the row. Repeat for other pictures, drag rows to reorder them and **Save** the banner. You can create a slide here or select an existing one. Removing a row keeps the slide and its Media for reuse. The **Interval** is in milliseconds (7000 is seven seconds).
5. Use **Content → Blocks** to find a library block by description. The Hall Master spotlight, Leadership banner, address and social links appear in several places. Check the [placement checklist](REVIEW-CHECKLIST.md) before changing shared material.

Administrators also see **Configure block** and **Remove block** on the banner pencil. These actions change the placement for everyone. To remove a single picture, use **Edit** and remove its row instead.

## Page structure for site managers

Check the library for an existing section before creating one. A single placement can list several paths when its region, order and layout match. Use another placement of the same record when the region changes, as with the Hall Master welcome.

| Block type | Choose a view mode under Configure block | Examples |
|---|---|---|
| Feature and image | Full for text beside an image, Figure for a diagram with caption | About, Our Story, homepage story |
| Page hero | Full | Inner page titles and optional banner images. The four Leadership subpages share one placement. |
| Message spotlight | Full | Hall Master, Hall Council, Management, Offices, JCR President, Hall Rules, Student Support, Residential Information, Forms and Downloads, Privacy and Accessibility. Enter the main text in **Message**. Person, Leadership role and Portrait are optional. |
| Message spotlight | Section heading | FAQ heading and archive links. Use Heading, Intro and Link. |
| Message spotlight | Call to action | Homepage welcome and 404. Use Heading, Message and Link. |

Use the dedicated Homepage banner and Homepage announcements forms for their ordered items. The contact, enquiry, social and branding blocks have their own fields. Leave types labelled Legacy for historical records.

Open **Structure → Block layout → Hall** to move a block or place an existing library block or Views block. Select the [region](CONTENT-MODEL.md#stable-hall-regions), set **Visibility → Pages** to the exact paths, adjust weight and save. Use `<front>` and `/home` for homepage sections. Check another page to catch accidental global placement. Preserve Main content on Views pages and node details. Edit a related list title through Configure block. A new URL needs a Views page display or explicit route.

Use **Structure → Menus** for navigation and social destinations. Social links supplies the footer heading. Contact opens an email draft in the visitor’s mail client. Former landing pages are unpublished archive copies. Do not publish them to change public sections.

The importer restores source values for matched records. Back up editorial changes before refreshing.

## Editing the About profile and motto

On **About → Overview**, use the pencil on **Profile** and choose **Edit**. Scroll to the end of **Text** to edit the Motto heading, bold Latin phrase and explanation. Save once for both sections. The previous standalone Motto block is unpublished.

Check **Image left** on Profile to put the image to the left of the text on wider screens. Clear it to move the image to the right. On screens up to 720 pixels wide the image appears above the Profile heading and text with either setting. The separate unfinished Logo placement is disabled in Block layout.
