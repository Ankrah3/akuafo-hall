# Akuafo Hall section inventory

Phase 0 · Local source only · [Proposed content model](CONTENT-MODEL.md)

All **61 HTML files** under `docs/reference-site/akuafo-hall.vercel.app/` contain populated main regions. No shell required reconstruction. All 61 paths occur in saved links. After resolving relative links, removing mirror extensions and decoding entities and URL escapes, every internal anchor destination and image source in those pages resolves locally. This is a file check, not a browser test.

**Source key** applies to every row. **H** means the rendered HTML at the page path plus `.html` (use `index.html` for root). **C** means `assets/content-B0vrWjFD.js` decoded as home, routes and nodes. **R** means router and component logic in `assets/index-BDksZDXD.js`. H determines visible order. C supplies field values and references. R distinguishes working paths from dormant data. The final tables distinguish additional bundle routes from snapshots.

Read the global rows once for every page. Local navigation is repeated explicitly. Counts describe the mirror, not future limits. View names below refer to displays in the model. Landing pages place them through `view_embed`.


## Shared header and footer

| Page | Source | Section | What it contains | Repeating items? | Appears on other pages? | Drupal construct chosen | Reason |
|---|---|---|---|---|---|---|---|
| `All` | H + C | Utility bar | University of Ghana external link | No | All pages | `university` | Independent destination |
| `All` | H + C | Social navigation | X, Instagram, TikTok, Facebook | 4 | All pages | `social` | Shared with Connect |
| `All` | H + C | Identity | Skip link, linked Hall crest and name | No | All pages | `Site branding block` | One site identity and accessible main target |
| `All` | H + C | Primary navigation | About, Leadership, JCR, Upcoming Events, Latest News and mobile toggle | 5 | All pages | `main` | Same tree on mobile |
| `All` | H + C | Header action | Newsletter → /newsletters | No | All pages | `header-cta` | Distinct placement |
| `All` | H + C | Footer identity | Linked crest, name and community statement | No | All pages | `brand_tagline` | Share logo and edit copy |
| `All` | H + C | Contact | University of Ghana, Legon, Accra, Ghana · akuafo@ug.edu.gh · +233 30 000 0000 | No | All pages | `contact_info` | Shared with /contact, phone needs review |
| `All` | H + C | Explore | About, Management, JCR, Facilities, News | 5 | All pages | `footer-explore` | Separate link order |
| `All` | H + C | Student Resources | Hall Rules, Forms & Downloads, Residential Information, Student Support, FAQs | 5 | All pages | `footer-student-resources` | Independent resource destinations |
| `All` | H + C | Connect | Four social icons | 4 | All pages | `social` | Reuse header links |
| `All` | H + C | Footer close | More Than a Hall. A Home for Life. and copyright line | No | All pages | `brand_tagline` | One footer record with year supplied at render |

## Homepage in rendered order

| Page | Source | Section | What it contains | Repeating items? | Appears on other pages? | Drupal construct chosen | Reason |
|---|---|---|---|---|---|---|---|
| `/` | H + C | Featured images | 261A9088.jpg, 2.jpg, 3.jpg · dots and pause · 7 seconds · no slide links | 3 | No | `hero_slider → hero_slide` | Ordered media and controls |
| `/` | H + C | Welcome to Akuafo Hall | Leadership, learning and friendships · Discover Our Hall → /about | No | No | `cta_banner` | Copy sits outside slides |
| `/` | H + C | Latest News | New residents lead with image, date, excerpt and story link, then dated Farmers’ Market link. Two archive links. | 2 | /news | `news.latest` | Lead and compact modes from one result |
| `/` | H + C | Welcome from the Hall Master | Dr. George Kodie Frimpong, portrait, role, message and View full message → /management | No | /management | `message_spotlight` | Use one welcome message |
| `/` | H + C | Notice carousel | Registration, meeting, maintenance · excerpts, Read more and dots · 7 seconds | 3 | /announcements | `announcements.home` | Reuse records and ordering |
| `/` | H + C | Upcoming Events | Christmas Around the Fountain · image, date, venue, excerpt, detail and archive links | 1 | /events | `events.upcoming` | Reuse records and ordering |
| `/` | H + C | Latest Newsletters | Series, 8 September 2026, bulletin, summary, issue and archive links | 1 | /newsletters | `newsletters.latest` | Reuse records and ordering |
| `/` | H + C | Explore Our Facilities | Library, IT Lab, Chapel, Reading Room · All facilities → /about/facilities | 4 | Both facilities paths | `facilities.home` | Reuse records and ordering |
| `/` | H + C | The story of Akuafo Hall | Photo, 1955 badge, heritage introduction, Explore our story → /about/our-story | No | About and story layout | `feature_split` | Optional badge belongs with image |

## About and facilities

| Page | Source | Section | What it contains | Repeating items? | Appears on other pages? | Drupal construct chosen | Reason |
|---|---|---|---|---|---|---|---|
| `/about` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about` | H + C | Overview | Fountain plan and title | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/about` | H + C | Profile | Traditions, farmers, residential life, administration and alumni with entrance photograph | No | Story layout | `feature_split` | Pair prose and image |
| `/about` | H + C | Motto | Laboremus et Sapiamus and its explanation | No | No | `callout` | Separate highlighted phrase |
| `/about` | H + C | Logo | Artwork and meaning, including upload instruction | No | Story layout | `feature_split` | Replace artwork independently |
| `/about/our-story` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/our-story` | H + C | Our Story | Banner image and title | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/about/our-story` | H + C | The Beginning — 1953–1956 | Historical narrative with front image | 1 of 5 | /about | `feature_split` | Ordered illustrated chapter |
| `/about/our-story` | H + C | An Identity Rooted in Work and Wisdom | Historical narrative with plan image | 1 of 5 | /about | `feature_split` | Ordered illustrated chapter |
| `/about/our-story` | H + C | A Growing and Changing Community | Historical narrative with fountain image | 1 of 5 | /about | `feature_split` | Ordered illustrated chapter |
| `/about/our-story` | H + C | Generations of Farmers | Historical narrative with fountain image | 1 of 5 | /about | `feature_split` | Ordered illustrated chapter |
| `/about/our-story` | H + C | Honouring the Past, Inspiring the Future | Historical narrative with plan image | 1 of 5 | /about | `feature_split` | Ordered illustrated chapter |
| `/about/facilities` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/facilities` | H + C | Facilities | Banner image and title | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/about/facilities` | H + C | Facility grid | Library and IT Lab with descriptions, then Chapel, Reading Room and TV Room. All have images, no detail links. | 5 | Other alias and home | `facilities.all` | Same list through both paths |
| `/facilities` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/facilities` | H + C | Facilities | Banner image and title | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/facilities` | H + C | Facility grid | Library and IT Lab with descriptions, then Chapel, Reading Room and TV Room. All have images, no detail links. | 5 | Other alias and home | `facilities.all` | Same list through both paths |
| `/about/past-hall-masters` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters` | H + C | Past Hall Masters | Banner image and title | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/about/past-hall-masters` | H + C | Chronological directory | Portrait, tenure, name and profile link, 1955–2026 | 20 | Individual profiles | `people.past` | Sort by tenure |

## Past Hall Master profiles

| Page | Source | Section | What it contains | Repeating items? | Appears on other pages? | Drupal construct chosen | Reason |
|---|---|---|---|---|---|---|---|
| `/about/past-hall-masters/103` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/103` | H + C | Profile | Back to Past Hall Masters · Prof. Davis A. Taylor 1955-1959 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/104` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/104` | H + C | Profile | Back to Past Hall Masters · Dr. David Bryant Kimble 1960-1962 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/105` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/105` | H + C | Profile | Back to Past Hall Masters · Prof. Lawrence H. Ofosu-Appiah 1962-1965 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/106` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/106` | H + C | Profile | Back to Past Hall Masters · Mr. Raphael S. Amegashie 1966-1968 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/107` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/107` | H + C | Profile | Back to Past Hall Masters · Dr. Thomas A. Mensah 1968-1968 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/108` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/108` | H + C | Profile | Back to Past Hall Masters · Mr. Herbert C. A. Bulley 1968-1975 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/109` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/109` | H + C | Profile | Back to Past Hall Masters · Rev. Prof. Gilbert Ansre 1975-1979 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/110` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/110` | H + C | Profile | Back to Past Hall Masters · Prof. George C. Clark 1979-1980 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/111` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/111` | H + C | Profile | Back to Past Hall Masters · Prof. Kwamina B. Dickson 1980-1980 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/112` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/112` | H + C | Profile | Back to Past Hall Masters · Prof. Samuel K. Gaisie 1981-1986 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/113` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/113` | H + C | Profile | Back to Past Hall Masters · Mr. Yaw Ofori-Anyinam 1986-1988 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/114` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/114` | H + C | Profile | Back to Past Hall Masters · Prof. Paul A.V. Ansah 1988-1992 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/115` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/115` | H + C | Profile | Back to Past Hall Masters · Prof. Jonathan N. Ayertey 1993-1999 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/116` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/116` | H + C | Profile | Back to Past Hall Masters · Mr. Emmanuel Asiedu Yirenkyi 1999-2003 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/117` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/117` | H + C | Profile | Back to Past Hall Masters · Rev. Prof. Cephas N. Omenyo 2003-2007 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/118` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/118` | H + C | Profile | Back to Past Hall Masters · Rev. Dr. Winfred S. K. Gbewonyo 2007-2010 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/119` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/119` | H + C | Profile | Back to Past Hall Masters · Dr. Vladimir Antwi Danso 2010-2013 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/120` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/120` | H + C | Profile | Back to Past Hall Masters · Prof. George Akanlig-Pare 2013-2019 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/121` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/121` | H + C | Profile | Back to Past Hall Masters · Prof. Clement K. I. Appah 2019-2021 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |
| `/about/past-hall-masters/122` | H + C | About navigation | Overview, Our Story, Facilities, Past Hall Masters | 4 | About family | `about` | Shared active section |
| `/about/past-hall-masters/122` | H + C | Profile | Back to Past Hall Masters · Prof. Kwaku Oppong Asante 2021-2026 · avatar, no biography | No | Past directory | `person + appointment` | Preserve exact term without inferred dates |

## Leadership

| Page | Source | Section | What it contains | Repeating items? | Appears on other pages? | Drupal construct chosen | Reason |
|---|---|---|---|---|---|---|---|
| `/management` | H + C | Overview | Banner image and title | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/management` | H + C | Leadership navigation | Overview, Organogram, Hall Council, Management, Offices | 5 | Leadership family | `leadership` | One submenu |
| `/management` | H + C | Welcome from the Hall Master | Portrait, name, role and same welcome as home, without CTA | No | / | `message_spotlight` | Keep biography separate |
| `/management/organogram` | H + C | Leadership | Banner image and title | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/management/organogram` | H + C | Leadership navigation | Overview, Organogram, Hall Council, Management, Offices | 5 | Leadership family | `leadership` | One submenu |
| `/management/organogram` | H + C | Organogram | The leadership and reporting structure of Akuafo Hall. | No | Pattern only | `rich_text` | Edit this topic independently |
| `/management/organogram` | H + C | Chart | Organogram image | No | No | `figure` | Maintain diagram as Media |
| `/management/organogram` | H + C | Hierarchy | Governing Body through Council and Master to five units | No | Pattern only | `rich_text` | Edit this topic independently |
| `/management/organogram` | H + C | Top-Level Authority | Policy, council decisions and executive oversight | No | Pattern only | `rich_text` | Edit this topic independently |
| `/management/organogram` | H + C | The Five Units Under the Master | Heading for numbered branches | No | No | `section_heading` | Group the five explanations |
| `/management/organogram` | H + C | 1. Senior Common Room (SCR) | President, Fellows and SCR staff | No | Pattern only | `rich_text` | Edit this topic independently |
| `/management/organogram` | H + C | 2. Chapel Facilities | Warden and Steward | No | Pattern only | `rich_text` | Edit this topic independently |
| `/management/organogram` | H + C | 3. Bursar's Office | Accounts, administrative assistants, artisans and cleaners | No | Pattern only | `rich_text` | Edit this topic independently |
| `/management/organogram` | H + C | 4. Tutorial Office | Tutors, Hall Assistants and JCR Senate, Traditional Council, Executives and Junior Members | No | Pattern only | `rich_text` | Edit this topic independently |
| `/management/organogram` | H + C | 5. Library | Librarian and assistants | No | Pattern only | `rich_text` | Edit this topic independently |
| `/management/hall-council` | H + C | Leadership | Banner image and title | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/management/hall-council` | H + C | Leadership navigation | Overview, Organogram, Hall Council, Management, Offices | 5 | Leadership family | `leadership` | One submenu |
| `/management/hall-council` | H + C | Hall Council | Governance, oversight, strategic direction, welfare, development and policy | No | Pattern only | `rich_text` | Edit this topic independently |
| `/management/hall-council` | H + C | Hall Council Members | Portrait, role and name · 7 office holders, 7 elected, staff representative and 2 JCR representatives. See roster below. | 17 | Some in management | `people.council` | Council-specific titles and order |
| `/management/management` | H + C | Leadership | Banner image and title | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/management/management` | H + C | Leadership navigation | Overview, Organogram, Hall Council, Management, Offices | 5 | Leadership family | `leadership` | One submenu |
| `/management/management` | H + C | Management | Administration, services, governance and collaboration | No | Pattern only | `rich_text` | Edit this topic independently |
| `/management/management` | H + C | Akuafo Hall Management | Portrait, role, name, View profile · order 63, 64, 82, 83, 84, 85, 65 | 7 | Profiles, offices | `people.management` | Only linked roles open profiles |
| `/management/offices` | H + C | Leadership | Banner image and title | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/management/offices` | H + C | Leadership navigation | Overview, Organogram, Hall Council, Management, Offices | 5 | Leadership family | `leadership` | One submenu |
| `/management/offices` | H + C | Offices | Administrative functions, operations and community support | No | Pattern only | `rich_text` | Edit this topic independently |
| `/management/offices` | H + C | Hall offices | Image, name, summary and View full details · 66, 67, 68, 87, 91, 95 | 6 | Office details | `offices.all` | One page per unit |

### Council roster in display order

From H at `/management/hall-council`. These cards have no profile links.

| Role | Display name |
|---|---|
| Hall Master | Dr. George Kodie Frimpong |
| Senior Hall Tutor | Dr. Margaret Ismaila |
| Deputy Senior Tutor | Very Rev. Dr. Kwaku Boamah |
| Hall Bursar | Mrs. Jennifer Awusi Bawuah |
| SCR President | Dr. Justice Eddie Quainoo |
| Chapel Warden | Rev. Dr. Godfred Nsiah |
| Hall Librarian | Dr. Moses Bediako |
| Elected Member | Ms. Naomi Amofah-Serwaa |
| Elected Member | Dr. Eyram Eric Kwasi Fiagbedzi |
| Elected Member | Mr. Kwesi Sewe |
| Elected Member | Dr. Gabriel Kallah-Dagadu |
| Elected Member | Dr. Peace Korshiwor Amoatey |
| Elected Member | Dr. John Kofie Anoku |
| Elected Member | Mr. Setor Donne Novieto |
| Staff Representative | Mr. Gabriel Amanor |
| JCR President | Mr. Prince Kofi Sarfo |
| JCR General Secretary | Ms. Cassandra A. Ayelazuno |

## Management profiles

| Page | Source | Section | What it contains | Repeating items? | Appears on other pages? | Drupal construct chosen | Reason |
|---|---|---|---|---|---|---|---|
| `/management/63` | H + C | Profile | Portrait, back to /management/management · Dr. George Kodie Frimpong Hall Master | No | Management directory | `person + appointment` | Use linked identity |
| `/management/63` | H + C | Biography | Hall Master, Akuafo Hall &#124; Senior Lecturer, Department of English, University of Ghana · career and service | No | No | `person.bio` | Separate long biography from card |
| `/management/64` | H + C | Profile | Portrait, back to /management/management · Dr. Margaret Ismaila Senior Hall Tutor | No | Management directory | `person + appointment` | Use linked identity |
| `/management/64` | H + C | Biography | Senior Hall Tutor, Akuafo Hall &#124; Senior Lecturer, Department of Theatre Arts, University of Ghana · career and service | No | No | `person.bio` | Separate long biography from card |
| `/management/65` | H + C | Profile | Portrait, back to /management/management · Mr. Moses Bediako Librarian | No | Management directory | `person + appointment` | Use linked identity |
| `/management/65` | H + C | Biography | Hall Librarian, Akuafo Hall &#124; Assistant Librarian, University of Ghana · career and service | No | No | `person.bio` | Separate long biography from card |
| `/management/82` | H + C | Profile | Portrait, back to /management/management · Rev. Dr. Kwaku Boamah Deputy Hall Tutor | No | Management directory | `person + appointment` | Use linked identity |
| `/management/82` | H + C | Biography | Deputy Hall Tutor, Akuafo Hall &#124; Senior Lecturer, Department for the Study of Religions, University of Ghana · career and service | No | No | `person.bio` | Separate long biography from card |
| `/management/83` | H + C | Profile | Portrait, back to /management/management · Ms. Jennifer Awusi Bawuah Bursar | No | Management directory | `person + appointment` | Use linked identity |
| `/management/83` | H + C | Biography | Bursar, Akuafo Hall &#124; Accountant, University of Ghana · career and service | No | No | `person.bio` | Separate long biography from card |
| `/management/84` | H + C | Profile | Portrait, back to /management/management · Rev. Dr. Godfred Nsiah Chapel Warden | No | Management directory | `person + appointment` | Use linked identity |
| `/management/84` | H + C | Biography | Chapel Warden, Akuafo Hall &#124; Senior Lecturer, Department for the Study of Religions, University of Ghana · career and service | No | No | `person.bio` | Separate long biography from card |
| `/management/85` | H + C | Profile | Portrait, back to /management/management · Dr. Justice Eddie Quainoo President, Senior Common Room | No | Management directory | `person + appointment` | Use linked identity |
| `/management/85` | H + C | Biography | President, Senior Common Room, Akuafo Hall &#124; Lecturer, Department of English, University of Ghana · career and service | No | No | `person.bio` | Separate long biography from card |

## Office details and staff

| Page | Source | Section | What it contains | Repeating items? | Appears on other pages? | Drupal construct chosen | Reason |
|---|---|---|---|---|---|---|---|
| `/management/offices/66` | H + C | Office banner | Hall Master's Office · image and All offices link | No | Office list | `office` | Unit persists across staff changes |
| `/management/offices/66` | H + C | Responsibilities of the Office | The Hall Master’s Office serves as the principal leadership office of Akuafo Hall and provides direction for the overall administration and development of the Hall | No | No | `office.responsibilities` | Unit-specific remit |
| `/management/offices/66` | H + C | Officers | Dr. George Kodie Frimpong — Hall Master · /management/63 | 1 | Office directory pattern | `people.staff` | Filter by current office |
| `/management/offices/67` | H + C | Office banner | Senior Tutor’s Office · image and All offices link | No | Office list | `office` | Unit persists across staff changes |
| `/management/offices/67` | H + C | Responsibilities of the Office | The Senior Tutor’s Office promotes the academic progress, personal development and general wellbeing of residents | No | No | `office.responsibilities` | Unit-specific remit |
| `/management/offices/67` | H + C | Officers | Dr. Margaret Ismaila — Senior Tutor · /management/64 | 1 | Office directory pattern | `people.staff` | Filter by current office |
| `/management/offices/68` | H + C | Office banner | Deputy Hall Tutor · image and All offices link | No | Office list | `office` | Unit persists across staff changes |
| `/management/offices/68` | H + C | Responsibilities of the Office | The Hall Bursary supports the responsible financial administration of Akuafo Hall and helps ensure that the Hall’s resources are managed in accordance with approved University procedures **Review title mismatch** | No | No | `office.responsibilities` | Unit-specific remit |
| `/management/offices/68` | H + C | Officers | Rev. Dr. Kwaku Boamah — Deputy Hall Tutor · /management/82 | 1 | Office directory pattern | `people.staff` | Filter by current office |
| `/management/offices/87` | H + C | Office banner | Bursar's office · image and All offices link | No | Office list | `office` | Unit persists across staff changes |
| `/management/offices/87` | H + C | Responsibilities of the Office | The Bursar’s Office oversees the financial administration and responsible management of Akuafo Hall’s financial resources | No | No | `office.responsibilities` | Unit-specific remit |
| `/management/offices/87` | H + C | Officers | Ms. Jennifer Awusi Bawuah — Bursar · /management/83 | 1 | Office directory pattern | `people.staff` | Filter by current office |
| `/management/offices/91` | H + C | Office banner | Administration · image and All offices link | No | Office list | `office` | Unit persists across staff changes |
| `/management/offices/91` | H + C | Responsibilities of the Office | The Administration of Akuafo Hall plays a key role in coordinating the daily activities and administrative functions of the Hall | No | No | `office.responsibilities` | Unit-specific remit |
| `/management/offices/91` | H + C | Officers | Mr. Kenneth Botchway — Chief Administrative Assistant, Mr. Isaac Baidoo — Senior Administrative Assistant, Lilian Yeboah — National Service Personnel · no profile links | 3 | Office directory pattern | `people.staff` | Filter by current office |
| `/management/offices/95` | H + C | Office banner | Tutorial Office · image and All offices link | No | Office list | `office` | Unit persists across staff changes |
| `/management/offices/95` | H + C | Responsibilities of the Office | The Tutorial Office of Akuafo Hall plays an important role in promoting the welfare and development of students within the Hall | No | No | `office.responsibilities` | Unit-specific remit |
| `/management/offices/95` | H + C | Officers | Mrs Veronica Naa Sakley — Senior Administrative Assistant · no profile links | 1 | Office directory pattern | `people.staff` | Filter by current office |

## Student life and resources

| Page | Source | Section | What it contains | Repeating items? | Appears on other pages? | Drupal construct chosen | Reason |
|---|---|---|---|---|---|---|---|
| `/jcr` | H + C | Junior Common Room | Text title | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/jcr` | H + C | Welcome from the JCR President | Placeholder portrait, role used as name, welcome about representation and welfare | No | Hall Master pattern | `message_spotlight` | Reference president once |
| `/jcr` | H + C | JCR Executives | Vice President, General Secretary, Treasurer · role labels and placeholders | 3 | JCR alias | `people.jcr` | Exclude spotlight president |
| `/hall-rules` | H + C | Hall Rules | Essential standards that support a safe, respectful and disciplined residential community. | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/hall-rules` | H + C | Living responsibly | Residents are expected to respect fellow students, Hall property, University regulations and all safety requirements. Update this page with the approved Hall rules and disciplinary procedures. | No | Pattern only | `rich_text` | Edit this topic independently |
| `/forms-downloads` | H + C | Forms & Downloads | Access residential forms, notices and useful Hall documents. | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/forms-downloads` | H + C | Documents | Add links to current application forms, handbooks, residential documents and official notices here. | No | Pattern only | `rich_text` | Edit this topic independently |
| `/forms-downloads` | H + C | Documents slot | No files or download links. Proposed empty display below starter copy. | 0 | No | `downloads.all` | Hide when empty |
| `/residential-information` | H + C | Residential Information | Practical guidance for residents before arrival and throughout the academic year. | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/residential-information` | H + C | Preparing for residence | Use this page for check-in procedures, room information, permitted items, vacation arrangements and other residential guidance. | No | Pattern only | `rich_text` | Edit this topic independently |
| `/student-support` | H + C | Student Support | Support for welfare, academic progress, health and personal wellbeing. | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/student-support` | H + C | Support when you need it | Residents can contact the Senior Tutor, Hall administration, student leadership and relevant University services for confidential guidance and practical support. | No | Pattern only | `rich_text` | Edit this topic independently |
| `/faqs` | H + C | Frequently Asked Questions | Quick answers to common questions about living and participating in Akuafo Hall. | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/faqs` | H + C | Common questions | Contacting Hall administration and finding residential forms, each with an answer | 2 | No | `faqs.all` | Questions can be reused independently |

## Archives and publication details

| Page | Source | Section | What it contains | Repeating items? | Appears on other pages? | Drupal construct chosen | Reason |
|---|---|---|---|---|---|---|---|
| `/news` | H + C | Archive introduction | News | No | Archive pattern | `page_hero` | Text-only heading |
| `/news` | H + C | Archive cards | Image cards for New Residents, then Farmers’ Market | 2 | Home and detail | `news.all` | Show every issue or item |
| `/news/akuafo-hall-hosts-farmers-market` | H + C | Detail header | Akuafo Hall Hosts Farmers’ Market · 22 September 2026 · lead image | No | Archive and home | `news` | Use item metadata, see date caveat below |
| `/news/akuafo-hall-hosts-farmers-market` | H + C | Story | 22–23 October market, produce, enterprise and community | No | Excerpts | `news.body` | Keep complete text with source item |
| `/news/akuafo-hall-hosts-farmers-market` | H + C | More News | Other news with images, linked titles and excerpts | 1 | Peer details | `news.related` | Exclude current item |
| `/news/akuafo-hall-hosts-farmers-market` | H + C | Archive return | View all news → /news | No | Same type | `news.all` | Generate from archive destination |
| `/news/akuafo-hall-welcomes-new-residents` | H + C | Detail header | Akuafo Hall Welcomes New Residents · 28 September 2026 · lead image | No | Archive and home | `news` | Use item metadata, see date caveat below |
| `/news/akuafo-hall-welcomes-new-residents` | H + C | Story | 19 October return, registration, JCR and tutorial support | No | Excerpts | `news.body` | Keep complete text with source item |
| `/news/akuafo-hall-welcomes-new-residents` | H + C | More News | Other news with images, linked titles and excerpts | 1 | Peer details | `news.related` | Exclude current item |
| `/news/akuafo-hall-welcomes-new-residents` | H + C | Archive return | View all news → /news | No | Same type | `news.all` | Generate from archive destination |
| `/announcements` | H + C | Archive introduction | Announcements | No | Archive pattern | `page_hero` | Text-only heading |
| `/announcements` | H + C | Archive cards | Logo cards for registration, meeting and maintenance | 3 | Home and detail | `announcements.all` | Show every issue or item |
| `/announcements/residential-registration-notice` | H + C | Detail header | Residential Registration Notice · starter notice | No | Archive and home | `announcement` | Use item metadata, see date caveat below |
| `/announcements/residential-registration-notice` | H + C | Body | Replace dates, requirements and contact information | No | Excerpts | `announcement.body` | Keep complete text with source item |
| `/announcements/residential-registration-notice` | H + C | More Announcements | Other announcements with images, linked titles and excerpts | 2 | Peer details | `announcements.related` | Exclude current item |
| `/announcements/residential-registration-notice` | H + C | Archive return | View all announcements → /announcements | No | Same type | `announcements.all` | Generate from archive destination |
| `/announcements/hall-meeting-announcement` | H + C | Detail header | Hall Meeting Announcement · starter notice | No | Archive and home | `announcement` | Use item metadata, see date caveat below |
| `/announcements/hall-meeting-announcement` | H + C | Body | Confirm venue, date and time | No | Excerpts | `announcement.body` | Keep complete text with source item |
| `/announcements/hall-meeting-announcement` | H + C | More Announcements | Other announcements with images, linked titles and excerpts | 2 | Peer details | `announcements.related` | Exclude current item |
| `/announcements/hall-meeting-announcement` | H + C | Archive return | View all announcements → /announcements | No | Same type | `announcements.all` | Generate from archive destination |
| `/announcements/maintenance-and-facilities-update` | H + C | Detail header | Maintenance and Facilities Update · starter notice | No | Archive and home | `announcement` | Use item metadata, see date caveat below |
| `/announcements/maintenance-and-facilities-update` | H + C | Body | Supply affected areas, duration and guidance | No | Excerpts | `announcement.body` | Keep complete text with source item |
| `/announcements/maintenance-and-facilities-update` | H + C | More Announcements | Other announcements with images, linked titles and excerpts | 2 | Peer details | `announcements.related` | Exclude current item |
| `/announcements/maintenance-and-facilities-update` | H + C | Archive return | View all announcements → /announcements | No | Same type | `announcements.all` | Generate from archive destination |
| `/events` | H + C | Archive introduction | Events | No | Archive pattern | `page_hero` | Text-only heading |
| `/events` | H + C | Archive cards | Image, 10 December 2026 and Christmas Around the Fountain | 1 | Home and detail | `events.all` | Show every issue or item |
| `/events/christmas-around-fountain` | H + C | Detail header | Christmas Around the Fountain · 10 December 2026 · Akuafo Hall Quadrangle · lead image | No | Archive and home | `event` | Use item metadata, see date caveat below |
| `/events/christmas-around-fountain` | H + C | Body | Christmas gathering at the fountain, details still to be confirmed | No | Excerpts | `event.body` | Keep complete text with source item |
| `/events/christmas-around-fountain` | H + C | Archive return | View all events → /events | No | Same type | `events.all` | Generate from archive destination |
| `/newsletters` | H + C | Archive introduction | Akuafo Hall Newsletter · Find an edition below and download the newsletter document. | No | Archive pattern | `page_hero` | Text-only heading |
| `/newsletters` | H + C | Archive cards | Branded bulletin card with issue link and direct PDF download | 1 | Home and detail | `newsletters.all` | Show every issue or item |
| `/node/78` | H + C | Detail header | Academic and Student Life Bulletin · 8 September 2026 | No | Archive and home | `newsletter` | Use item metadata, see date caveat below |
| `/node/78` | H + C | Body | Academic support, student life and resident notices | No | Excerpts | `newsletter.body` | Keep complete text with source item |
| `/node/78` | H + C | Download | sample-akuafo-newsletter.pdf | 1 | /newsletters | `document` | Share the same file |
| `/node/78` | H + C | Archive return | View all newsletters → /newsletters | No | Same type | `newsletters.all` | Generate from archive destination |

## Additional bundle paths without saved HTML

| Page | Source | Section | What it contains | Repeating items? | Appears on other pages? | Drupal construct chosen | Reason |
|---|---|---|---|---|---|---|---|
| `/student-life` | C + R | Junior Common Room | Text title | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/student-life` | C + R | Welcome from the JCR President | Placeholder portrait, role used as name, welcome about representation and welfare | No | Hall Master pattern | `message_spotlight` | Reference president once |
| `/student-life` | C + R | JCR Executives | Vice President, General Secretary, Treasurer · role labels and placeholders | 3 | JCR alias | `people.jcr` | Exclude spotlight president |
| `/privacy` | C + R | Privacy | How Akuafo Hall handles information submitted through this website. | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/privacy` | C + R | Privacy notice | This website should collect only information necessary to respond to enquiries and deliver Hall services. Replace this starter text with the approved University privacy notice. | No | Pattern only | `rich_text` | Edit this topic independently |
| `/accessibility` | C + R | Accessibility | Our commitment to an inclusive website and residential community. | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/accessibility` | C + R | Accessibility commitment | Akuafo Hall aims to make its digital information usable by everyone. Contact the Hall if you encounter an accessibility barrier or require information in another format. | No | Pattern only | `rich_text` | Edit this topic independently |
| `/contact` | C + R | Contact Akuafo Hall | Text heading | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/contact` | C + R | Administration | Email, telephone and postal address | No | Footer | `contact_info` | Reuse contact details |
| `/contact` | C + R | Send an enquiry | Name, email, subject, message and Compose email. Opens mail client. | 4 | No | `enquiry` | No server submission |
| `/news-events` | C + R | News & Events | Text heading | No | Interior pages | `page_hero` | Keep title and artwork editable |
| `/news-events` | C + R | Latest News | Linked image, title, summary and archive link | 2 | Home and archives | `news.combined` | Use combined-page card mode |
| `/news-events` | C + R | Events | Linked image, title, summary and archive link | 1 | Home and archives | `events.combined` | Use combined-page card mode |
| `/news-events` | C + R | Announcements | Linked image, title, summary and archive link | 3 | Home and archives | `announcements.combined` | Use combined-page card mode |
| `/facilities/akuafo-hall-library` | C + R | Facility detail | Akuafo Hall Library · lead image and descriptive copy | No | Facility grid | `facility` | Router accepts detail although grid cards are static |
| `/facilities/akuafo-hall-library` | C + R | More from Akuafo Hall | Other facility cards with excerpts where present | 3 | Facility details | `facilities.related` | Exclude current item |
| `/facilities/akuafo-hall-library` | C + R | Return | View all facilities → /about/facilities | No | Facility details | `facilities.all` | Shared destination |
| `/facilities/chapel` | C + R | Facility detail | Chapel · lead image, no body | No | Facility grid | `facility` | Router accepts detail although grid cards are static |
| `/facilities/chapel` | C + R | More from Akuafo Hall | Other facility cards with excerpts where present | 3 | Facility details | `facilities.related` | Exclude current item |
| `/facilities/chapel` | C + R | Return | View all facilities → /about/facilities | No | Facility details | `facilities.all` | Shared destination |
| `/facilities/reading-room` | C + R | Facility detail | Reading Room · lead image, no body | No | Facility grid | `facility` | Router accepts detail although grid cards are static |
| `/facilities/reading-room` | C + R | More from Akuafo Hall | Other facility cards with excerpts where present | 3 | Facility details | `facilities.related` | Exclude current item |
| `/facilities/reading-room` | C + R | Return | View all facilities → /about/facilities | No | Facility details | `facilities.all` | Shared destination |
| `/facilities/it-lab` | C + R | Facility detail | IT Lab · lead image and descriptive copy | No | Facility grid | `facility` | Router accepts detail although grid cards are static |
| `/facilities/it-lab` | C + R | More from Akuafo Hall | Other facility cards with excerpts where present | 3 | Facility details | `facilities.related` | Exclude current item |
| `/facilities/it-lab` | C + R | Return | View all facilities → /about/facilities | No | Facility details | `facilities.all` | Shared destination |
| `/facilities/tv-room` | C + R | Facility detail | TV Room · lead image, no body | No | Facility grid | `facility` | Router accepts detail although grid cards are static |
| `/facilities/tv-room` | C + R | More from Akuafo Hall | Other facility cards with excerpts where present | 3 | Facility details | `facilities.related` | Exclude current item |
| `/facilities/tv-room` | C + R | Return | View all facilities → /about/facilities | No | Facility details | `facilities.all` | Shared destination |

## Route and rendering notes

- R also accepts numeric variants of the detail paths. Each uses the corresponding detail rows above unchanged. News uses `/node/45` (new residents) and `/node/9` (market), events use `/node/49`, and announcements use `/node/79` (registration), `/node/80` (meeting) and `/node/81` (maintenance). Facilities use `/node/34` (library), `/node/35` (chapel), `/node/36` (reading room), `/node/37` (IT lab) and `/node/39` (TV room). The issue already uses `/node/78`.
- Unknown paths render R’s “Page not found” heading, explanation and Return home link inside the shared frame. Use a Drupal 404 landing page with a CTA. A raw node URL alone does not establish a route. Tutorial Board, Site Pages, slide records, statistics and student-life items have no independent rendered pages in this router.
- H shows news and newsletter dates on home. Several archive and detail date slots are empty because C stores node timestamps as strings. The event date is visible. Preserve the data and distinguish publication from event dates.
- C contains three `field_news_story_images` for the residents article. R reads `field_editorial_gallery` and H shows no gallery. All three files are absent from the local mirror. Preserve the references for review without adding a visible section. The newsletter download points to `/media/akuafo/newsletters/documents/sample-akuafo-newsletter.pdf`.
- The homepage puts Latest News before the Hall Master. Its welcome link goes to the same message on Leadership Overview, separate from the biography at `/management/63`. The two facilities paths share the About layout.
