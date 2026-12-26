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

## C-LHS-004 · 2026-12-18 · Photo batch 2 and photo-led page headers
Files: images/gallery/ (29 new JPGs, 42 to 138 KB), gallery.html, index.html, about.html, academics.html, admissions.html, contact.html, news.html, student-life.html, css/style.css, brain/PHOTO-SOURCES.md
- gallery.html: 51 photos (was 22). New items are choir and uniform shots (Clubs & Uniform), 2025 and 2026 Sing-off and creative dance (Music, Dance & Drama), MDD and Central Day (Celebrations).
- Every inner page header (.page-hero) now has a school photograph behind a dark green overlay, set per page with an inline --hero-img custom property and a root-relative URL. Phone widths get a flatter, darker overlay.
- CTA banners on about, academics, gallery, news and student-life carry a photo (--band-img).
- index.html: the hero gets a faint choir photo behind the existing split layout; the Achievements band gets the football trophies photo; new full-bleed motto band ("Creativity is the way forward") after the photo mosaic, fixed background on desktop only, off for reduced motion.
- css/style.css: appended the C-LHS-004 block (.has-photo variants, .photo-band).
Rationale: owner asked 2026-12-18 to "flood the website professionally" with the photos, including backgrounds and hero sections, then "Keep going" after the presentation. D-LHS-007.
Risks: R-LHS-006 (minors), R-LHS-007 (photo count short of 100).
Verification: V-LHS-011 (preview), V-LHS-012 (production).

## C-LHS-005 · 2026-12-18 · Photo batch 3, archive removed, school videos, TikTok feed, page loader
Files: images/gallery/ (58 new JPGs, 8 removed), images/logo-192.jpg (new), all 8 pages, css/style.css, js/main.js, brain/PHOTO-SOURCES.md
- Removed the 8 archive photos school-01 to school-08 from the folder and every page.
- 58 new stills (uniform, sports kit, sing-offs, creative dance, Pathfinder parades and drill, choir, Central Day, MDD, netball). Gallery now 101 photos; Sports filter gained the netball and sports-kit shots.
- Page images swapped where an archive photo stood: home hero (Senior Three in uniform, 2026 Sing-off), home welcome (Pathfinder parade), about (choir in uniform), student-life (creative dance in sports kit; Central Day), admissions (Senior One class in uniform).
- gallery.html: "School life on video" section with 9 YouTube cards (tap to play, youtube-nocookie) and a "Latest on TikTok" panel with the official creator feed; if TikTok's script does not render, a styled button links to the account.
- index.html: "See the school in action" strip with 3 videos, linking to gallery.html#videos.
- Page loader on all 8 pages: cream overlay, spinning gold ring around the school crest (logo-192.jpg, preloaded), school name under it. Hides on window load, 4 s after DOMContentLoaded at most, and a CSS failsafe at 7 s; slower spin with reduced motion.
- Neutral label for video QQhhPH6yC-Q (title S.5, on-screen badge S.4).
Rationale: owner's request 2026-12-18 13:36 UTC ("remove all archive images", "100+ images ... uniform plus sports wear", "youtube videos", TikTok, "a page loader ... logo in the center of the spinner", "all activities"). D-LHS-008.
Risks: R-LHS-006 (minors), R-LHS-008 (third-party embeds).
Verification: V-LHS-013 (preview), V-LHS-014 (production).

## C-LHS-006 · 2026-12-18 · Photo batch 4: prom and sing-off photos, "Life beyond the timetable" section
Files: images/gallery/ (4 new JPGs: celebrations-prom-2023-v1.jpg, arts-singoff-2025-s6-v3.jpg, arts-singoff-2025-s3-v3.jpg, groups-choir-lubowa-v3.jpg), gallery.html, student-life.html, all 8 pages (nav), brain/PHOTO-SOURCES.md
- gallery.html: 4 new items (105 photos). Prom 2023 first, under Celebrations; Senior Three and Senior Six at the 2025 Sing-off (arts); choir at New Life SDA Church, Lubowa (groups, names on blazers blurred).
- student-life.html: new section #beyond "Life beyond the timetable" with six cards (End-of-Year Colour Party, Western Uganda Study Tour, Student Leadership Elections, Senior Prom, Beyond the Classroom, Celebrating Results), the prom photo, and a note citing the school's TikTok and YouTube.
- Nav dropdown on all 8 pages: "Trips, Parties & Elections" linking to student-life.html#beyond.
- PR #5 (branch photo-batch-4, commit 696adfb), squash-merged to alffy as 1b86c09.
Rationale: owner 2026-12-18 14:00 to 14:06 UTC asked for party and prom photos "mostly from tiktok", "more images about anything and everything", and to check TikTok for "information" too. D-LHS-009.
Risks: R-LHS-006 (minors), R-LHS-009 (facts are the school's own captions).
Verification: V-LHS-015 (preview), V-LHS-016 (production).

## C-LHS-007 · 2026-12-18 · Stacked cards ran past the footer (contact page bug)
Files: css/style.css (rule appended at the end)
- Owner reported at 14:29 UTC with a screenshot of contact.html at desktop width: the sidebar cards overlapped the footer, and the "Follow us" card ran on as a tall empty white box below the footer.
- Cause: .info-panel (and feature, programme, news, quote, result, value, leader and contact cards) set height:100% so cards side by side line up. Where one Bootstrap column holds several of these stacked, each card took the full height of the stretched column, so the stack was several times taller than the section and spilled over the map and footer.
- Fix: cards that share a column with other elements now size to their content: `[class*="col"] > :is(...card classes...):not(:only-child) { height: auto; }`. Cards that are alone in their column keep height:100%, so card rows still line up.
- Places found by scanning all pages: contact.html (3 info panels in the sidebar, the reported bug), admissions.html (help panel in the apply column, same bug), index.html (admissions at a glance panel), academics.html (one programme card, row already aligned to the top).
- PR #6 (branch fix-stacked-panels, commit e15425d), squash-merged to alffy as 8c52b87.
Rationale: owner asked "Fix it, check every page at desktop and phone sizes for the same problem, push live".
Risks: none new; the rule only loosens height on stacked cards.
Verification: V-LHS-017 (preview), V-LHS-018 (production).

## C-LHS-008 · 2026-12-18 · Google Maps embed on the contact page
Files: contact.html (map section and the "Get Directions" link), css/style.css (block appended at the end)
- Owner sent at 14:36 UTC the Google Maps embed for "Light High School Sseguku" with the word "utilise". The OpenStreetMap iframe in the contact page's map section was replaced with his embed. The src is exactly as he gave it.
- The iframe keeps his loading="lazy", allowfullscreen and referrerpolicy, and has a descriptive title for screen readers.
- "Get Directions" in the Find us card now opens Google Maps directions to "Light High School Sseguku" (it pointed at OpenStreetMap).
- CSS: the map card sizes to the iframe; the iframe is full width of its card, 450px tall on desktop and 320px on phones (below 768px).
- Other places: a search of all pages found the map only on contact.html. Other pages give the location as text (address in the top bar and footer), so nothing else changed.
- The "Coordinates 0.2313° N, 32.5384° E" line was kept; Google's own map centre for the place is 0.23144, 32.53819, which agrees to within about 30 m.
- PR #7 (branch google-map, commit 9acb247), squash-merged to alffy as ece39ce.
Rationale: owner's embed and "utilise"; coordinator brief asked for the contact page and anywhere else the location shows.
Risks: R-LHS-010.
Verification: V-LHS-019 (preview), V-LHS-020 (production).

## C-LHS-009 · 2026-12-21 · Poster theme, students in the hero, search and AI-answer layer
Files: css/style.css, all 8 .html pages, admin.php and lib/bootstrap.php (colour values only), fonts/ (new), images/brand/ (new), tools/build-seo.py (new), sitemap.xml (new), llms.txt (new), robots.txt, .vercelignore
- Theme: every green remapped to navy, gold brightened, burgundy added as the accent, all from the school's admissions poster. Headings are League Spartan; Fraunces removed. Fonts are now served from fonts/, not Google Fonts. CSS variables --green-* renamed --navy-*. A "POSTER THEME" block is appended to css/style.css.
- Home hero: the two students cut out of the poster, in front of a gold panel, with "Admissions open now". The hero facts list was removed (same facts are in "Admissions at a glance" and the new questions).
- Home: new "What parents ask us first" section with six questions.
- WhatsApp link (+256 783 304 150, shown as WhatsApp on the poster) in the footer, home note and phone bar.
- Search: canonical, social image and structured data on every page; sitemap; llms.txt. School data corrected (24903 is a P.O. box, not a postcode; region is Wakiso District, not Kampala).
- Wording: "Evidenced subjects include" and "Subjects evidenced in" reworded.
- Fixed a 12px sideways overflow on phones that was there before this change.
Rationale: client said the site is too dull and asked for the poster's colours; owner asked for the students' photo and SEO, AEO and GEO (2026-12-21).
Decisions: D-LHS-010, D-LHS-011. Risks: R-LHS-011 to R-LHS-014. Verification: V-LHS-021.

## C-LHS-010 · 2026-12-22 · Back to the C-LHS-008 look, poster colours only
Files: all 8 .html pages, css/style.css, admin.php, lib/bootstrap.php, .vercelignore, robots.txt; fonts/ removed
- Owner pointed at deployment lighths-h0can76qo (commit e7d41af) and asked to go back to it, change only the theme colours and the home page front image, and make the hero background fade top to bottom on phones and left to right on desktop. Fonts and everything else unchanged.
- Every site file restored to e7d41af. This undoes all visible parts of C-LHS-009: League Spartan, the poster hero layout, "What parents ask us first", WhatsApp buttons, the phone overflow fix and the "Evidenced subjects" rewording.
- Kept because they are not visible: SEO head tags and structured data (tools/build-seo.py re-run), sitemap.xml, llms.txt, robots.txt with sitemap, images/brand/.
- Colours: greens turned to navy by hue (green-900 now #15275e), gold #feb916, gold-dark (eyebrows, small labels) burgundy #a3173a, cream to grey #f0f0ee. Variable names unchanged (--green-*).
- Home hero front image: the students cut out of the poster, standing on the hero base, no frame, no caption.
- Hero overlay fades from the text side: 90deg on desktop, 180deg below 992px.
- Achievement years and icons on the navy band set to gold for contrast.
Rationale: owner's message 2026-12-22. Decision: D-LHS-012. Risks: R-LHS-012, R-LHS-013 open; R-LHS-002 reopened; R-LHS-015. Verification: V-LHS-023.

## C-LHS-011 · 2026-12-22 · Hero fade reversed
Files: css/style.css (block appended at the end)
- Owner corrected C-LHS-010: the hero photo should fade bottom to top on phones and right to left on desktop. Overlay now 270deg on desktop and 0deg below 992px: photo shows behind the text, solid navy behind the students.
- The overlay never goes below .6 opacity, so the white text stays readable over the photo.
Rationale: owner's message 2026-12-22 "sorry i meant bottom to top and right to left". Verification: V-LHS-025.

## C-LHS-012 · 2026-12-25 · Working application form, PostgreSQL, dashboard, email and WhatsApp
Files: server/ (new; api, lib, admin.php and config.php moved in and rewritten), vercel.json (new), admissions.html, .vercelignore, robots.txt, tools/build-seo.py, README.md; data/ removed
- Hosting: database alfiicyt_lighths and address api.alfinega.com created.
- Applications and enquiries are saved in PostgreSQL. The parent and the school each get an email and a WhatsApp message.
- Dashboard at /admin: email and password login, search, filters, status, notes, delivery log with "Send again", enquiries, CSV.
- Form wording: WhatsApp number hint, and consent now names phone, email and WhatsApp.
Rationale: owner's request 2026-12-25. Decisions: D-LHS-013 to 015. Risks: R-LHS-016 to 019. Verification: V-LHS-027.

## C-LHS-013 · 2026-12-25 · lighths-api removed as far as possible; setup.sh fixed for this hosting
Files: server/bin/setup.sh, server/README.md
- Owner asked to delete lighths-api.alfinega.com and its files. Deleted: folder ~/lighths-app (only empty folders) and its 21 DNS records. The entry in cPanel > Domains remains: UAPI has no delete call and the host blocks cpapi2 inside the account.
- setup.sh used the default "php", which is the CGI build here and does not support -r. It now finds a command-line build with PostgreSQL, and re-running after a failed grant works. New: setup.sh migrate.
Risk update: R-LHS-019 stays open only for the cPanel list entry. Verification: V-LHS-029.

## C-LHS-014 · 2026-12-26 · Desktop menus no longer close before the visitor reaches them
Files: css/style.css (block appended at the end)
- Cause: a gap of a few pixels between the menu name and its list, and no delay before closing.
- Fix: an invisible strip covers the gap, and the menu stays open for a quarter of a second after the mouse leaves. Moving to another menu name closes the previous one at once. Phones unchanged.
Rationale: owner's report 2026-12-26. Verification: V-LHS-033.
