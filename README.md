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
| `admin.php` | Password-protected dashboard to view applications and enquiries, with CSV export |
| `api/admissions.php` | Receives and validates online applications, stores them and emails the school |
| `api/contact.php` | Receives and validates contact messages, stores them and emails the school |
| `api/health.php` | JSON health check (shows whether SMTP is configured) |
| `config.php` | **Your settings** — school email, SMTP login, admin password |
| `lib/PHPMailer/` | Bundled PHPMailer 6.10.0 (no Composer needed) |
| `lib/bootstrap.php` | Shared PHP helpers (validation, storage, email templates) |
| `data/` | Protected folder where applications and messages are stored |
| `.htaccess` | Apache security headers and protection for config/data files |
| `css/style.css`, `js/main.js` | Site styling and interactions (incl. form submission) |
| `images/logo.jpeg`, `images/gallery/` | School crest and authentic school archive photos |

**Requirements:** any standard cPanel hosting account with PHP **7.4 or newer** (PHP 8.x recommended) and the standard `openssl` and `mbstring` extensions. That is all.

---

## 2. Upload to cPanel

1. Log in to **cPanel → File Manager**.
2. Open `public_html` (or the folder for your domain/subdomain).
3. Delete any old placeholder `index.html` if present, then upload all files and folders from this project **preserving the folder structure** (`api/`, `lib/`, `data/`, `css/`, `js/`, `images/`).
   - To upload a zip: select all project files (not the parent folder), compress them, upload the zip, then use **Extract** in File Manager.
4. Make sure the `data/` folder is writable by PHP (in File Manager: right-click `data/` → **Change Permissions** → `755`; if submissions fail, try `775` or `777` temporarily, then ask your host for the correct PHP user permissions).
5. Visit `https://yourdomain.com/api/health.php` — you should see JSON with `"ok": true`.

> **Important:** Keep `.htaccess`, `data/.htaccess`, `api/`, `lib/` and `config.php` in place. They protect stored applications and block direct browsing of private files.

---

## 3. Configure email (SMTP) in `config.php`

Open `config.php` in cPanel File Manager (or edit locally and re-upload). Fill in the `smtp` section:

```php
'school_email' => 'lighthighschoolseguku@gmail.com', // receives applications & enquiries

'smtp' => [
    'host'       => 'smtp.gmail.com',
    'port'       => 587,
    'secure'     => 'tls',
    'username'   => 'your-address@gmail.com',
    'password'   => 'your-16-character-app-password',
    'from_email' => 'your-address@gmail.com',
    'from_name'  => 'Light High School Seguku Website',
],
```

### Option A — Gmail / Google Workspace (recommended)
- `host`: `smtp.gmail.com`
- `port`: `587`, `secure`: `'tls'` (or port `465`, `secure`: `'ssl'`)
- `username`: your full Gmail address
- `password`: a **Google App Password** (16 characters). You must have 2-Step Verification turned on in your Google Account, then create an App Password at <https://myaccount.google.com/apppasswords>. Your normal Gmail password will not work.
- `from_email`: same as `username`

### Option B — cPanel email account (e.g. `info@yourdomain.com`)
- `host`: `mail.yourdomain.com` (check cPanel → Email Accounts → **Connect Devices** for the exact server name)
- `port`: `465`, `secure`: `'ssl'` (or `587` with `'tls'`)
- `username`: full email address
- `password`: that mailbox's password
- `from_email`: full email address

If you leave `host`/`username`/`password` empty, the site **still works**: applications and messages are saved in `data/` and visible in `admin.php`, and the API reports `email_sent: false`. Once SMTP is filled in, both the notification email to the school and the optional confirmation auto-reply to parents are sent automatically.

Check that SMTP is detected by opening `https://yourdomain.com/api/health.php` — it should show `"smtp_configured": true`.

### Auto-reply and limits
- `send_auto_reply` (`true`/`false`): sends parents who provide an email address a confirmation with the application reference number.
- `rate_limit` (default `8`): maximum form submissions per IP address in 10 minutes.

---

## 4. Admissions dashboard (`/admin.php`)

- URL: `https://yourdomain.com/admin.php`
- Default password: `change-this-password` — **change `admin_password` in `config.php` immediately before going live.**
- Features:
  - **Applications** tab: all online applications, newest first, with search.
  - **Enquiries** tab: messages from the contact form, with search.
  - **Download CSV** button: exports applications to a spreadsheet.
- The dashboard is protected by a PHP session and is marked `noindex, nofollow`.

Submissions are stored as one JSON record per line in:
- `data/applications.jsonl`
- `data/messages.jsonl`

Both files are inaccessible from the web thanks to `data/.htaccess`. Back them up occasionally via cPanel File Manager.

---

## 5. Test the forms

1. Open `/api/health.php` → expect `"ok": true`.
2. Open `admissions.html#apply`, fill in the form and submit. You should see a success panel with a reference like `LHS-APP-2026-ABC123`.
3. Log in to `/admin.php` and confirm the application appears; download the CSV to test export.
4. Submit the contact form on `contact.html` and confirm it appears under **Enquiries**.
5. If email was configured, check the school inbox for the notification and the parent inbox for the auto-reply.

To test the API from the command line:

```bash
curl -s https://yourdomain.com/api/health.php

curl -s -X POST https://yourdomain.com/api/admissions.php \
  -H "Content-Type: application/json" \
  -d '{"student_first_name":"Test","student_last_name":"Student","gender":"Girl","class_applying":"S.1","residency":"Day","current_school":"Test Primary School","parent_name":"Test Parent","relationship":"Mother","parent_phone":"+256700000000","consent":"yes"}'
```

---

## 6. Local preview (optional)

You only need PHP for the forms to work locally. From the project folder:

```bash
php -S 127.0.0.1:8080
```

Then open <http://127.0.0.1:8080>. (If PHP is not installed locally, opening the `.html` files directly previews all pages, but form submission requires the PHP server or a live cPanel host.)

---

## 7. Content notes & maintenance

- **Accurate content:** pages use verified school details (founded 1999, SDA-affiliated, Seguku Hill, Wakiso; O-Level & A-Level; EMIS 288060; UNEB centre U1247/655; contacts and office lines; 2023–2026 sports records; 2025 examination figures; published fees).
- **Fees and term dates** change over time — update them on `admissions.html` and confirm current rates with the Accounts office (`0200 940 601`).
- **Photos:** gallery images in `images/gallery/` are authentic school archive photos. Add new photos by placing optimised JPGs in that folder and adding matching `<a class="gallery-item ...">` blocks in `gallery.html`.
- **News:** add new items at the top of the news grid in `news.html`.
- **Admin security:** use a strong `admin_password`; never commit real SMTP passwords publicly. The site is plain static HTML + PHP, so changes can be made directly on the server or re-uploaded.

---

## 8. Troubleshooting

| Symptom | Fix |
| --- | --- |
| Form shows “We could not save your application…” | Make `data/` writable (`755`/`775`) via cPanel File Manager. |
| `health.php` shows `"smtp_configured": false` | Fill `host`, `username` and `password` in `config.php`. |
| `email_sent: false` with SMTP filled in | Check host/port/encryption and credentials. Gmail requires an App Password. Your host may block outbound SMTP ports — try 465/ssl or ask your host. |
| Dashboard password doesn't work | Edit `admin_password` in `config.php`; passwords are case-sensitive. |
| 500 error on PHP pages | Set PHP version to 8.0–8.3 in cPanel → **MultiPHP Manager** (PHP 7.4+ works). |
| Old page still showing after upload | Clear browser cache / cPanel cache, and confirm files were uploaded to the correct document root. |

---

© Light High School Seguku · Seguku Hill, off Entebbe Road, Wakiso · P.O. Box 24903 Kampala (U)  
+256 705 199 900 / +256 783 304 150 · lighthighschoolseguku@gmail.com
