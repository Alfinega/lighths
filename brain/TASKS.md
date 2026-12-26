# TASKS

## 2026-12-18
- [x] Create brain/ folder (C-LHS-001)
- [x] Editorial refresh on branch ui-refresh (C-LHS-001)
- [ ] Visual check on desktop and phone (V-LHS-004)
- [ ] Owner's yes before merging to main and uploading to cPanel

## 2026-12-18 amendment
- The merge target is `alffy`, the default branch, not main. Draft PR #1: ui-refresh into alffy.

## 2026-12-18 (photos, C-LHS-003)
- [x] Gather photos from official school channels and press (14)
- [x] Gallery, home and student life photo sections
- [ ] On-screen check on the preview (V-LHS-008)
- [ ] Owner's yes before merging into alffy
- [ ] Headteacher review of brain/PHOTO-SOURCES.md
- [ ] Ask Kawowo Sports for permission to keep their three photos

## Amendment · 2026-12-18
- [x] On-screen check on the preview: done as V-LHS-009 (not V-LHS-008).

## Amendment 2026-12-18 11:15 UTC
- Work stopped at 07:38 UTC (account usage limit) and resumed at 11:14 UTC, after the 13:00 Kampala presentation.
- Not done: TikTok photo batches toward ~100, and photo backgrounds/hero sections across the site (asked 07:37 UTC). Waiting on the owner to say whether to continue now.
- One TikTok frame test worked (video poster element screenshot from the Football playlist); TikTok profile grid needs a login, playlists load without one.

## 2026-12-18 (photos batch 2, C-LHS-004)
- [x] Owner said "Keep going" (13:08 UTC) to more photos and photo backgrounds
- [x] 29 more photos from the school's YouTube channel (gallery 51)
- [x] Photo backgrounds on every page header, CTA bands, home hero, achievements band, new motto band
- [x] Preview check (V-LHS-011) and production check (V-LHS-012); live on lighths.dev.alfinega.com
- [ ] Reach ~100 photos: needs original photos from the school, or Facebook/Instagram access (sign-in), see R-LHS-007
- [ ] Headteacher review of brain/PHOTO-SOURCES.md
- [ ] Ask Kawowo Sports for permission to keep their three photos

## 2026-12-18 (photo batch 3, C-LHS-005)
- [x] Remove the 8 archive photos.
- [x] Reach 100+ photos (101).
- [x] YouTube videos on gallery (9) and home (3).
- [x] TikTok official feed on gallery.
- [x] Page loader with the crest in the spinner.
- [ ] Check the TikTok feed on a real phone (R-LHS-008).
- [ ] Ask the school for original photos for sharper images than video stills.

## 2026-12-18 (photo batch 4, C-LHS-006)
- [x] Look for party and prom photos, mostly TikTok: one prom photo passed; TikTok frames failed quality; other party stills failed the modesty rule.
- [x] More photos of any activity: 3 more (two sing-off, one choir). Gallery 105.
- [x] Use TikTok for information: "Life beyond the timetable" section on Student Life, plus nav link on all pages.
- [x] Preview check (V-LHS-015) and production check (V-LHS-016).
- [ ] Headteacher to confirm the six student-life facts (R-LHS-009).
- [ ] Ask the school for original prom and colour party photos (TikTok stills are too soft).

## 2026-12-18 (contact page bug, C-LHS-007)
- [x] Fix the sidebar cards running past the footer on contact.html.
- [x] Scan every page for the same pattern: also fixed admissions and home.
- [x] Check at desktop (1366) and phone (500) widths on the preview (V-LHS-017).
- [x] Merge to alffy and check production (V-LHS-018).

## 2026-12-18 (Google Maps embed, C-LHS-008)
- [x] Replace the OpenStreetMap map on contact.html with the owner's Google Maps embed (src unchanged).
- [x] Make it full width, 450px desktop and 320px phone, lazy loaded.
- [x] Point "Get Directions" to Google Maps.
- [x] Check other pages for maps: none besides contact.html.
- [x] Check preview (V-LHS-019) and production (V-LHS-020).

## 2026-12-21 (C-LHS-009)
- [x] Poster theme, students in hero, SEO/AEO/GEO layer on branch poster-theme-seo
- [ ] Owner's yes to merge into alffy (goes live)
- [ ] Written permission for the two students' photo (R-LHS-012)
- [ ] Working forms, SMTP and a private admin password (R-LHS-013)
- [ ] School's own domain, then re-run tools/build-seo.py (R-LHS-011)
- [ ] Google Search Console: verify and submit sitemap.xml; claim the Google Business Profile

## Amendment 2026-12-21 (C-LHS-009)
- [x] Owner said "GO LIVE"; merged into alffy and checked on production (V-LHS-022)

## 2026-12-22 (C-LHS-010)
- [x] Restore the e7d41af look with poster colours, students image and hero fade (branch lhs-recolour)
- [ ] Owner's yes to merge lhs-recolour into alffy, then production check

## Amendment 2026-12-22 (C-LHS-010, C-LHS-011)
- [x] Owner said "make live"; merged into alffy and checked on production (V-LHS-026)

## 2026-12-25 (C-LHS-012)
- [x] Build and test the form backend and dashboard; create the database and api.alfinega.com
- [ ] Owner runs setup.sh in cPanel > Terminal (database user, mailboxes, dashboard login)
- [ ] Real test application on the hosting, then merge forms-dashboard into alffy
- [ ] WhatsApp: Meta account, dedicated number, two templates, setup.sh whatsapp
- [ ] Delete lighths-api.alfinega.com in cPanel
- Certificate: setup.sh also gets it (step 4). The live merge waits for it.

## Amendment 2026-12-25 (after V-LHS-031)
- [x] Owner ran setup.sh; certificate installed; real test application passed
- [ ] Owner signs in to /admin; owner's yes to merge forms-dashboard into alffy
- [ ] Delete test application LHS-APP-2026-E424CE before handover

## Amendment 2026-12-25 (live)
- [x] forms-dashboard merged into alffy and checked on production (V-LHS-032)

## Amendment 2026-12-26 (C-LHS-014)
- [x] Desktop menu hover fixed and published
