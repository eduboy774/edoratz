# edoratz.com Edora Group Website: SRS for Claude Code

Dec 19, 2026 · @Edwin

## 1. Introduction

Edora Group is one brand that brings several businesses together, so that a customer who trusts Edora for one thing can come back to Edora for everything else. G.E Edwin Pantaleo, Edora’s developer, is building edoratz.com, the website that tells this story, with Laravel 11 and an admin panel so the Edora team can update it without a developer.

### 1.1 The idea behind Edora Group

Edora began as a phone accessories shop in Wajenzi, Dodoma. The plan is not to stay one shop, but to grow into a group of companies under one name, each one serving a real everyday need of Tanzanians and Tanzanian businesses:

- **Goods:** phones, computers, electronics, phone and computer accessories (Edora Tonics).
- **Technology for businesses:** hosting for websites and apps (Edora Host), bulk SMS (Edora SMS), and custom systems, websites and apps (Edora Systems).
- **People:** training and internships for graduates who have finished school but have no experience yet (Edora Academy).
- **Lifestyle:** beauty and personal care (Edora Cosmetics) and apartments to rent (Edora Apartments).

Why one group instead of separate businesses:

1. **One trusted name.** Customers already know Edora. A new company starts with that trust instead of from zero.
2. **Companies feed each other.** A shop customer who owns a business can buy SMS, hosting or a system. A business that buys a system needs hosting. A tenant or cosmetics customer also buys phones and accessories.
3. **Companies serve each other.** Edora Systems builds the software the other companies use. Edora Host runs it. Edora SMS sends their promotions and reminders. Edora Tonics supplies their devices.
4. **The group grows its own people.** Edora Academy trains graduates by giving them real work inside the Edora companies, and the best can be hired across the group.
5. **One door for the customer.** One website, one WhatsApp number and one team to talk to, whatever the need.

| Company | What it gives the rest of the group |
| --- | --- |
| Edora Tonics | Devices and accessories for staff and customers; steady daily sales |
| Edora Systems | The software every company runs on |
| Edora Host | Hosting for Edora’s own sites and systems, and for clients Systems builds for |
| Edora SMS | Promotions, reminders and alerts for every company |
| Edora Academy | Trained young staff and interns for every company |
| Edora Cosmetics | A second retail line for the same shop customers |
| Edora Apartments | A long-term, stable income and a base for growth |

The website must make this idea clear in seconds: Edora is one group, with many ways to serve you.

### 1.2 Purpose of the website

The site explains what Edora Group is, presents its seven companies, and turns visitors into enquiries. Each enquiry goes to WhatsApp and is also saved in the admin panel.

### 1.3 Scope

In scope:

- Public pages: Home, About, one page per company, Academy applications, Contact.
- Enquiry and application forms that save to the database and open WhatsApp.
- Admin panel to edit companies, services, pages, settings and to read enquiries and applications.
- English first, with Kiswahili ready to add.

Out of scope for version 1:

- Online payments, a product shop with cart, hosting control panel, SMS sending dashboard. These belong to the separate Edora Tonics shop system and later projects. The site links to them when they exist.

### 1.4 Definitions

| Term | Meaning |
| --- | --- |
| Company | One of Edora Group’s seven businesses, also called a division |
| Enquiry | A message a visitor sends about a company’s service |
| Application | An Edora Academy request from a graduate for training or internship |
| Admin | An Edora staff member who signs in to manage content |
| wa.me link | A WhatsApp link that opens a chat with a prefilled message |

### 1.5 Reference

The approved prototype is the Edora Group website design on Claude (home page, navy, cyan and amber). Match its sections, wording and colours.

## 2. Overall description

Edora Group is a Tanzanian group of companies based in Wajenzi, Dodoma. It started with phone accessories and now runs seven companies under one brand.

### 2.1 Users

| User | What they want | Main pages |
| --- | --- | --- |
| Shop customer | Find phones, accessories, computers; ask availability | Edora Tonics, Contact |
| Business owner | Hosting, bulk SMS, a custom system | Host, SMS, Systems |
| Graduate | Training or an internship | Academy, Apply |
| Cosmetics customer | Ask about beauty products | Cosmetics |
| Tenant | Check apartment availability | Apartments |
| Admin (Edora staff) | Update content, answer enquiries | Admin panel |

### 2.2 Constraints

- Most visitors use Android phones on mobile data: pages must be light and fast.
- WhatsApp is the main contact channel. Numbers: 0766 577 780 (primary, wa.me/255766577780) and 0683 917 003.
- Hosting: a normal cPanel or VPS host running PHP 8.2+ and MySQL 8. It can later run on Edora Host itself.
- Domain: edoratz.com with HTTPS.

### 2.3 Assumptions

- Company logos, photos, prices and package details will be supplied later. Until then the site shows clear placeholders, never invented numbers.
- One shared contact email such as info@edoratz.com (to confirm).

## 3. Site map and pages

The site has 6 page types and 7 company pages driven by one template. Every page shares the same header, footer and floating WhatsApp button.

| Route | Page | Main sections |
| --- | --- | --- |
| `/` | Home | Hero with company tiles, About summary, 7 company cards, Academy band, Contact form, Footer |
| `/about` | About Edora Group | Story, mission and vision, values, how the companies fit together |
| `/companies` | All companies | Grid of the 7 company cards |
| `/companies/{slug}` | Company page | Hero, what we offer (services list), why choose us, photos, FAQ, enquiry form |
| `/academy` | Edora Academy | Who it is for, programs, how it works in 3 steps, intake dates, Apply button |
| `/academy/apply` | Academy application | Application form with CV upload |
| `/contact` | Contact | Numbers, email, map of Wajenzi Dodoma, general enquiry form |
| `/privacy` | Privacy policy | How form data is used and stored |
| `/admin` | Admin panel | Sign-in, then content and enquiries (section 6) |

Company slugs: `tonics`, `host`, `sms`, `systems`, `academy` (redirects to `/academy`), `cosmetics`, `apartments`.

Header menu: About, Companies (dropdown of all 7), Academy, Contact, and a “Talk to us” button that jumps to the contact form.

## 4. Functional requirements

Each requirement has an ID so the developer, coding tools and testers can refer to it. Priority: Must = version 1, Should = version 1 if time allows, Could = later.

### 4.1 Public site

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-01 | Home page shows hero, About summary, all active companies as cards (from the database, in admin-set order), Academy band, contact form and footer | Must |
| FR-02 | Each company card shows icon, name, tagline, short description and a link to its company page | Must |
| FR-03 | Company page is one template filled from the database: hero, services list, why-us points, photo gallery, FAQ, enquiry form | Must |
| FR-04 | A company marked “Coming soon” shows a short notice and a “Notify me” form instead of services | Should |
| FR-05 | About page shows story, mission, vision and values, editable in admin | Must |
| FR-06 | Contact page shows both phone numbers as tap-to-call links, WhatsApp link, email, address and an embedded map | Must |
| FR-07 | A floating WhatsApp button on every page opens wa.me/255766577780 with “Hello Edora, “ prefilled | Must |
| FR-08 | Header menu has a Companies dropdown listing active companies; on phones it becomes a slide-down menu | Must |
| FR-09 | Language switch English / Kiswahili; all interface text comes from language files, content fields have both languages | Should |

### 4.2 Enquiries

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-10 | Enquiry form fields: name (required), phone (required, Tanzanian format), email (optional), company (select, preset on company pages), service (optional select of that company’s services), message (required) | Must |
| FR-11 | On submit the enquiry is saved with status New, then the visitor sees a thank-you screen with a “Continue on WhatsApp” button that opens a prefilled message naming the company and service | Must |
| FR-12 | Admins get an email for each new enquiry | Should |
| FR-13 | Spam protection: honeypot field, rate limit of 5 submissions per IP per hour, server-side validation | Must |

### 4.3 Edora Academy

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-14 | Academy page lists programs (title, track, duration, mode, intake date, open or closed), editable in admin | Must |
| FR-15 | Application form: full name, phone, email, gender (optional), region, institution, course studied, graduation year, program choice, short motivation, CV upload (PDF, max 5 MB) | Must |
| FR-16 | Applications are saved with status Received; admin can move them to Shortlisted, Interview, Accepted or Not selected and add notes | Must |
| FR-17 | Applicant sees a confirmation with a reference number such as EA-2027-0012 | Should |
| FR-18 | Closed programs cannot be chosen in the form | Must |

### 4.4 Settings and SEO

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-19 | Site settings in admin: phone numbers, WhatsApp number, email, address, map link, social links (TikTok, Instagram, Facebook), footer text | Must |
| FR-20 | Each page and company has an editable meta title, description and share image | Must |
| FR-21 | Auto-generated sitemap.xml and robots.txt | Must |
| FR-22 | Google Analytics or Plausible ID set in settings | Could |

## 5. Content per company

These are the seed records for the companies table. Services marked \[TBC\] need confirmation from Edora before launch; prices are never shown until Edora supplies them.

| Company | Slug | Tagline | Starting services | Main call to action |
| --- | --- | --- | --- | --- |
| Edora Tonics | tonics | Electronics, phones and computers | Phones; computers and laptops; phone accessories (chargers, cables, earbuds, headphones, power banks, cases); computer accessories (storage, mice, keyboards) | Ask availability on WhatsApp |
| Edora Host | host | Web and app hosting | Website hosting; app hosting; domain registration \[TBC\]; business email \[TBC\] | Get hosting |
| Edora SMS | sms | Bulk SMS for businesses | Bulk SMS bundles; sender ID registration \[TBC\]; SMS API for developers \[TBC\] | Buy SMS |
| Edora Systems | systems | Software and system development | Custom business systems (sales, stock, records); websites; mobile apps; system maintenance | Start a project |
| Edora Academy | academy | Training and internships | Practical training; internships for graduates with no experience; first work experience | Apply now |
| Edora Cosmetics | cosmetics | Beauty and personal care | Skin care, hair care and personal care products \[TBC\] | Ask about products |
| Edora Apartments | apartments | Apartments to rent | Apartments to rent; short stays \[TBC\] | Check availability |

For each company the admin also fills: a 2 to 3 sentence description, 3 to 4 “why choose us” points, up to 8 photos, and 3 to 5 FAQ items.

Group text (About):

- Story: Edora started with phone accessories in Wajenzi, Dodoma, and is growing into a group of companies that each serve one need well.
- Values: Quality (genuine products, honest advice), Technology (tools that help businesses grow), Opportunity (a first step for young talent).
- Mission and vision: \[to be written by Edora\].

## 6. Admin panel requirements

The admin panel lives at `/admin`, built with Filament 3, and only signed-in staff can reach it.

### 6.1 Roles

| Role | Can do |
| --- | --- |
| Super admin | Everything, including users, roles and site settings |
| Editor | Edit companies, services, pages, programs, FAQs, photos |
| Company manager | See and answer enquiries for their assigned companies only |
| Academy officer | See and manage Academy applications only |

### 6.2 Screens

| ID | Screen | Requirement |
| --- | --- | --- |
| AD-01 | Dashboard | Counts of new enquiries (today, this week) per company, new applications, latest 10 enquiries |
| AD-02 | Companies | List, create, edit, reorder by drag, show or hide, mark Coming soon; fields per section 7 |
| AD-03 | Services | Manage services under each company, with order and active flag |
| AD-04 | Pages | Edit About, Privacy and Home hero text with a rich text editor |
| AD-05 | Enquiries | Filter by company, status, date; open one, change status (New, Contacted, Won, Lost), add notes, tap to WhatsApp the visitor; export CSV |
| AD-06 | Academy programs | Create programs, set intake date, open or close |
| AD-07 | Applications | Filter by program and status, download CV, change status, add notes, export CSV |
| AD-08 | Media | Upload photos; images are resized and converted to WebP automatically |
| AD-09 | Settings | Contact details, social links, SEO defaults, analytics ID |
| AD-10 | Users | Invite staff, set role and assigned companies |
| AD-11 | Activity log | Who changed what and when |

## 7. Data model

Nine tables cover version 1. Text fields that visitors read have English and Kiswahili versions stored as JSON (spatie/laravel-translatable).

| Table | Key fields |
| --- | --- |
| companies | id, name, slug (unique), tagline\*, short\_description\*, description\*, icon, accent\_color, hero\_image, cta\_label\*, whatsapp\_number (nullable, overrides default), is\_active, is\_coming\_soon, sort\_order, meta\_title\*, meta\_description\* |
| services | id, company\_id, title\*, description\*, sort\_order, is\_active |
| company\_points | id, company\_id, title\*, text\*, sort\_order (the “why choose us” items) |
| faqs | id, company\_id (nullable = group FAQ), question\*, answer\*, sort\_order |
| media | handled by spatie/laravel-medialibrary, attached to companies and pages |
| pages | id, key (about, privacy, home), title\*, body\*, meta\_title\*, meta\_description\* |
| enquiries | id, company\_id, service\_id (nullable), name, phone, email, message, status (new, contacted, won, lost), notes, assigned\_to (user id), source\_page, ip, created\_at |
| academy\_programs | id, title\*, track, duration, mode (onsite, online, hybrid), intake\_date, is\_open, description\* |
| academy\_applications | id, reference (EA-YYYY-NNNN), program\_id, full\_name, phone, email, gender, region, institution, course, graduation\_year, motivation, cv\_path, status (received, shortlisted, interview, accepted, not\_selected), notes, created\_at |

\* = translatable field. Also: `users` with roles via spatie/laravel-permission, a `company_user` pivot for company managers, `settings` via spatie/laravel-settings, and `activity_log` via spatie/laravel-activitylog.

CVs are stored on a private disk and downloaded only through an admin route, never by a public URL.

## 8. Design and brand rules

The site follows the approved prototype: dark navy hero and Academy bands, light grey content sections, white cards.

| Token | Value | Use |
| --- | --- | --- |
| Navy | #0B1224 | Header, hero, Academy band, footer, primary dark buttons |
| Navy light | #14213F | Tiles and cards on navy |
| Cyan | #22D3EE | Primary buttons on navy, icons, links on dark |
| Teal text | #0E7490 | Section labels and taglines on light backgrounds (passes contrast) |
| Amber | #F5A623 | “Talk to us” and Academy buttons, highlight words |
| Page grey | #F5F7FB | Light section background |
| Body text | #334155 / #475569 | Paragraphs on light backgrounds |
| Border | #E2E8F0 | Card borders; cyan on hover |

- Font: Poppins (400, 500, 600, 700, 800), self-hosted, `font-display: swap`.
- Headings: H1 54 px desktop / 36 px phone, H2 40 / 30 px, weight 800.
- Corners: cards 24 px, buttons 12 px, pills fully round.
- Icons: one line-icon set (Lucide), 1.8 px stroke; no emoji.
- Logo: the Edora ring-and-E mark with “EDORA GROUP” wordmark; each company uses the same mark with its name.
- Layout: max content width 1200 px; cards in a grid that goes 4 / 2 / 1 columns on desktop / tablet / phone.
- Every text colour must reach 4.5:1 contrast; buttons at least 44 px tall.

## 9. Non-functional requirements

| ID | Area | Requirement |
| --- | --- | --- |
| NF-01 | Speed | Home page under 1 MB on first load; Lighthouse mobile Performance 90+; images lazy-loaded WebP |
| NF-02 | Mobile | Works from 360 px wide; no horizontal scrolling; tap targets 44 px+ |
| NF-03 | Accessibility | Lighthouse Accessibility 95+; labels on all inputs; keyboard navigation; alt text required on uploads |
| NF-04 | SEO | Lighthouse SEO 95+; clean URLs; Open Graph tags; Organization and LocalBusiness schema.org markup |
| NF-05 | Security | HTTPS only; CSRF on forms; validated and escaped input; admin passwords hashed; login rate-limited; optional 2FA for super admin |
| NF-06 | Privacy | Privacy page explains form data; CVs on private storage; enquiries older than 24 months can be purged |
| NF-07 | Reliability | Daily database and uploads backup (spatie/laravel-backup), kept 14 days |
| NF-08 | Maintainability | Laravel conventions; Pest tests for forms, admin access and pages; README with setup and deploy steps |
| NF-09 | Browsers | Latest Chrome, Safari, Firefox, Edge, and Opera Mini basic support (content readable without JavaScript) |

## 10. Tech stack

Use the same stack as the Edora Tonics shop system, so one developer can maintain both.

| Layer | Choice |
| --- | --- |
| Language and framework | PHP 8.2+, Laravel 11 |
| Public pages | Blade templates, Tailwind CSS 3, Alpine.js for menu and small interactions |
| Admin panel | Filament 3 |
| Database | MySQL 8 (SQLite allowed for local development and tests) |
| Packages | spatie/laravel-translatable, laravel-medialibrary, laravel-permission, laravel-settings, laravel-activitylog, laravel-sitemap, laravel-backup |
| Images | Intervention Image via medialibrary conversions to WebP |
| Mail | SMTP from the host (info@edoratz.com) |
| Tests | Pest |
| Build | Vite |
| Hosting | cPanel or VPS with PHP 8.2, Composer, cron for the scheduler and queue |

Keep public pages server-rendered (no SPA) so they load fast on mobile data and are easy for Google to read.

## 11. Build plan (Claude Code as coding assistant)

Build in 6 phases. Give Claude Code one phase at a time, check the result in the browser, commit, then move on.

### 11.1 Starter CLAUDE.md

Save this as `CLAUDE.md` in the project root before the first prompt.

```markdown
# edoratz.com - Edora Group website

The full specification is in docs/SRS.md. Follow it; requirement IDs (FR-xx, AD-xx, NF-xx) are referenced in commits.

## Stack
Laravel 11, PHP 8.2, Blade + Tailwind 3 + Alpine.js, Filament 3 admin, MySQL 8, Pest, Vite.

## Rules
- Server-rendered Blade pages, no SPA.
- Brand colours: navy #0B1224, navy-light #14213F, cyan #22D3EE, teal #0E7490, amber #F5A623, grey #F5F7FB. Font Poppins.
- All visitor-facing text through translation files or translatable fields (en, sw).
- Never invent prices, statistics or package details; use [TBC] placeholders.
- WhatsApp default number 255766577780.
- Write Pest tests for every form and every admin permission.
- Run `php artisan test` and `npm run build` before saying a phase is done.
```

### 11.2 Phase prompts

1. **Setup.** “Read CLAUDE.md and docs/SRS.md. Create a new Laravel 11 project with Tailwind, Alpine, Filament 3 and the Spatie packages in section 10. Configure en and sw locales. Create the base layout with header, footer and floating WhatsApp button from section 8.”
2. **Data and seed.** “Create migrations, models and factories for every table in section 7. Seed the 7 companies, their services and the About text from section 5. Seed one super admin from .env values.”
3. **Public pages.** “Build Home, About, Companies, Company page template, Contact and Privacy per sections 3 and 4.1, matching the prototype layout. Make them responsive from 360 px.”
4. **Forms.** “Build the enquiry flow FR-10 to FR-13 and the Academy pages and application flow FR-14 to FR-18, with tests.”
5. **Admin panel.** “Build the Filament admin per section 6: roles, all screens AD-01 to AD-11, CSV exports, image conversions.”
6. **Polish and launch.** “Add SEO FR-19 to FR-22, sitemap, schema.org markup, backups, and check NF-01 to NF-09. Write README deploy steps for cPanel.”

Copy this whole document into the project as `docs/SRS.md` so Claude Code can read it.

## 12. Acceptance criteria and open questions

### 12.1 Acceptance criteria

- [ ] All 9 routes in section 3 load without errors on phone and desktop.
- [ ] All 7 companies show on Home and have working company pages from the database.
- [ ] An enquiry from any company page is saved, emails the admin and opens WhatsApp with the company name prefilled.
- [ ] An Academy application with a CV is saved, gets a reference number, and the CV downloads only from admin.
- [ ] An editor can change a company’s text and photos in admin and see it live without code changes.
- [ ] A company manager sees only their companies’ enquiries.
- [ ] Lighthouse mobile: Performance 90+, Accessibility 95+, SEO 95+.
- [ ] `php artisan test` passes; daily backup runs.

### 12.2 Open questions for Edora

- Official email address (info@edoratz.com?) and social media accounts.
- Logo files for the group and each company.
- Hosting plans and prices for Edora Host; SMS bundle sizes and prices for Edora SMS.
- Cosmetics product range and apartment locations, sizes and photos.
- Academy programs, intake dates and whether internships are paid or unpaid.
- Mission and vision text; legal company name and registration details for the footer.
- Is Kiswahili needed at launch or later?
