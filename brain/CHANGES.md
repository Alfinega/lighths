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
