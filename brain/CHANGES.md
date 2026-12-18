# CHANGES

## C-LHS-001 (2026-12-18): Editorial refresh, branch ui-refresh
Files:
- css/style.css: appended EDITORIAL REFRESH block (fonts, colours, buttons, nav, hero split, stats, page headers, cards, news panels, CTA, footer, motion, responsive rules).
- All 8 .html pages: Google Fonts link now loads Fraunces and Hanken Grotesk.
- index.html: hero rebuilt as text plus school-02 photo with caption; hero facts as a definition list. Same words as before, headline set in sentence case. Three news panels now show season and venue text.
- news.html: two news panels now show season and venue text.
- js/main.js: AOS duration 500, offset 40, disabled when the visitor asks for reduced motion.
- images/gallery/*.jpg: recompressed (quality 80, progressive). Same pixel sizes. Total about 3.6 MB down to about 2.6 MB.
- brain/: created (this folder).
Rationale: see D-LHS-002 to D-LHS-005.
Risks: R-LHS-001, R-LHS-002, R-LHS-003.
Verification: V-LHS-001 to V-LHS-004.

## C-LHS-002 · 2026-12-18 · On-screen fixes before going live
Files: js/main.js, index.html, .vercelignore
- js/main.js: counter progress clamped to 0..1. The first animation frame can carry a timestamp earlier than the start time, which made the stats band show minus numbers (seen on the preview at 1440 wide).
- index.html: "Year Established" shows 1999 as plain text (no counting, no thousands comma that read as "1,999").
- index.html: the two programme cards use col-lg-6 without centring, so they line up with the section heading.
- .vercelignore: keeps brain/ and data/ out of Vercel deployments, because Vercel ignores the .htaccess files that block them on Apache.
Rationale: visible defects found during the on-screen check (V-LHS-007).
Risks: none new. R-LHS-001 (PHP forms do not run on Vercel) still stands for production, which is on Vercel.
Verification: V-LHS-007.

## C-LHS-003 · 2026-12-18 · Real school photos: sports, uniform, performing arts
Files: images/gallery/ (14 new JPGs), gallery.html, index.html, student-life.html, css/style.css, brain/PHOTO-SOURCES.md
- 14 photos added: 11 stills from the school's official YouTube channel (maxres thumbnails, 1280x720), 3 football photos from Kawowo Sports coverage of the 2025 Kitende Zone finals. Saved as progressive JPEG, quality 82, 88 to 226 KB each.
- gallery.html: 22 photos (was 8). New filters Sports, Music, Dance & Drama, Clubs & Uniform beside Celebrations and Class & Community Groups. Each new photo has a caption and lightbox credit. Note box now says where photos come from and that the school office can ask for any change or removal.
- index.html: new "Seen on Seguku Hill" photo mosaic (4 photos) before the news preview.
- student-life.html: photo mosaic under Sports (4) and under Clubs, Creativity & Faith (4), each with credits.
- css/style.css: appended .photo-mosaic block (4 columns desktop, 2 tablet, 1 phone).
Rationale: D-LHS-006. Owner's request 2026-12-18 with the headteacher's permission.
Risks: R-LHS-005, R-LHS-006.
Verification: V-LHS-008.

Amendment 2026-12-18: C-LHS-003 verification is recorded as V-LHS-009 (V-LHS-008 was already taken).
