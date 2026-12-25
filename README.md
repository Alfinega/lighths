# Light High School Seguku — School Website

A complete, responsive static website for **Light High School Seguku** (Seguku Hill, off Entebbe Road, Wakiso, Uganda), with a working online admissions application and contact form built for plain **cPanel / shared hosting (PHP + Apache)**.

No build step, no database and no Composer required. Upload the files and the site runs.

---

## 1. What is included

| File / folder | Purpose |
| --- | --- |
| `index.html` | Homepage — hero, school overview, programmes, achievements, latest news |
| `about.html` | School story, motto, vision, mission, values, timeline and leadership |
| `academics.html` | O-Level (UCE), A-Level (UACE), 2025 results and learning support |
| `admissions.html` | Admissions steps, fees structure, FAQs and the **online application form** |
| `student-life.html` | Boarding and day life, sports achievements, clubs and faith life |
| `news.html` | Verified school news and sports updates |
| `gallery.html` | Filterable photo gallery using real archive photos in `images/gallery/` |
| `contact.html` | Contact details, school offices, enquiry form and map |
| `.htaccess` | Apache security headers and protection for config/data files |
| `css/style.css`, `js/main.js` | Site styling and interactions (incl. form submission) |
| `images/logo.jpeg`, `images/gallery/` | School crest and authentic school archive photos |

**Requirements:** any standard cPanel hosting account with PHP **7.4 or newer** (PHP 8.x recommended) and the standard `openssl` and `mbstring` extensions. That is all.

---

## 2. Hosting, forms and dashboard
The website is on Vercel. The forms, dashboard, PostgreSQL database and email run on the Namecheap hosting. See [server/README.md](server/README.md).

## 7. Content notes & maintenance

- **Accurate content:** pages use verified school details (founded 1999, SDA-affiliated, Seguku Hill, Wakiso; O-Level & A-Level; EMIS 288060; UNEB centre U1247/655; contacts and office lines; 2023–2026 sports records; 2025 examination figures; published fees).
- **Fees and term dates** change over time — update them on `admissions.html` and confirm current rates with the Accounts office (`0200 940 601`).
- **Photos:** gallery images in `images/gallery/` are authentic school archive photos. Add new photos by placing optimised JPGs in that folder and adding matching `<a class="gallery-item ...">` blocks in `gallery.html`.
- **News:** add new items at the top of the news grid in `news.html`.
- **Admin security:** use a strong `admin_password`; never commit real SMTP passwords publicly. The site is plain static HTML + PHP, so changes can be made directly on the server or re-uploaded.

---
