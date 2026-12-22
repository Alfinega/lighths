# ARCHITECTURE

## 2026-12-18 (first record)
- Static pages: index, about, academics, admissions, student-life, news, gallery, contact (.html). Shared header (topbar, Bootstrap navbar with dropdowns), footer, mobile call bar, back-to-top button, repeated in each page.
- Libraries from CDNs: Bootstrap 5.3.3, Font Awesome 6.5.1, AOS 2.3.4, GLightbox on the gallery. Google Fonts.
- css/style.css: one stylesheet. Since C-LHS-001 it ends with an "EDITORIAL REFRESH" block that overrides the earlier rules (fonts, colours, shapes, motion). Removing that block restores the earlier look, except for the markup changes listed in C-LHS-001.
- js/main.js: AOS setup, navbar scroll state, counters, gallery filter, form submission to api/*.php.
- PHP: config.php (settings), lib/bootstrap.php (helpers), lib/PHPMailer, api/admissions.php, api/contact.php, api/health.php, admin.php (dashboard), data/ (stored submissions, protected by .htaccess).
- images/logo.jpeg, images/gallery/school-01..08.jpg (real school archive photos).
- brain/: these notes. brain/.htaccess denies web access on Apache.

## 2026-12-21 (C-LHS-009)
- css/style.css: fonts at the top, "POSTER THEME" block near the end is the current look. Colour variables are --navy-*, --gold, --burgundy.
- tools/build-seo.py writes the block between seo:start and seo:end in each page, plus sitemap.xml and robots.txt. Do not edit those by hand. tools/ is not deployed.
- llms.txt is hand-written; update it when fees or contacts change.

## Amendment 2026-12-22 (C-LHS-010, on branch lhs-recolour)
- The "POSTER THEME" block and fonts/ are gone. css/style.css ends with the C-LHS-010 hero block. Colour variables keep --green-* names but hold navy values.
