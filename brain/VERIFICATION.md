# VERIFICATION

## V-LHS-001 (2026-12-18): Pages serve: VERIFIED
`php -S 127.0.0.1:8099` then curl on all 8 pages and css/style.css: all HTTP 200.

## V-LHS-002 (2026-12-18): Markup balance: VERIFIED
Python HTMLParser tag-balance check on all 8 pages: no unclosed or mismatched tags. style.css braces balanced (487 open, 487 close).

## V-LHS-003 (2026-12-18): JavaScript syntax: VERIFIED
`node --check js/main.js`: no errors.

## V-LHS-004 (2026-12-18): Visual check desktop and phone: NOT VERIFIED
No browser binaries in the environment; Vercel preview is behind Vercel sign-in. Needs a look on the preview or on a phone.

## V-LHS-005 (2026-12-18): Forms (admissions, contact): NOT VERIFIED
Unchanged PHP and form markup; not exercised in this change.

## V-LHS-006 (2026-12-18): Vercel preview build: VERIFIED
Deployment dpl_HNuL3xJSn3NJE9pzNrVUtBJEQ84R for commit 6408138 on ui-refresh reached READY. Branch alias lighths-git-ui-refresh-alffy-alfinega.vercel.app. Behind Vercel sign-in, so not viewed (see V-LHS-004).

## V-LHS-007 · 2026-12-18 · On-screen check of the preview (remote browser, 1440x900)
- Hero, stats band, welcome, why-us cards and programme cards render as intended. VERIFIED (screenshots).
- Stats band showed negative numbers mid-animation and "1,999". FAILED before C-LHS-002, fix pushed; `node --check js/main.js` passes. Re-check on production: see V-LHS-008.
- Production hosting: lighths.dev.alfinega.com points to Vercel (A 216.198.79.1); PHP does not run there before or after this change. No PHP file is changed by C-LHS-001/002. VERIFIED (git diff --name-only shows no .php).

## V-LHS-008 · 2026-12-18 · Production after merge (PR #1, squash de57898)
- Vercel production deployment dpl_2oQLrHZmXhe9TVWwveMjpXD7NDXb READY. VERIFIED.
- https://lighths.dev.alfinega.com/ renders the new design at 1440x900 and 500 wide; stats band shows 1999 / 5 acres / 4 / 2. VERIFIED (remote browser screenshots).
- /brain/README.md returns 404 on production (.vercelignore works). VERIFIED.
- PHP forms: still not run on Vercel production (unchanged, see R-LHS-001). NOT VERIFIED as working; pre-existing.
- Revert path: Vercel rollback to dpl_3Nds7Mk84g53PHX5PgdGG93Fj67k (commit d0466f6), or `git revert de57898` on alffy.

## V-LHS-009 · 2026-12-18 · Photo update (C-LHS-003) on the Vercel preview
Preview: deployment dpl_3VcqPLekgDMdXJzy2MeMtQzNLtEu (branch `photos`, commit 9a97fa8), checked in the remote browser.
- Home "Seen on Seguku Hill" mosaic at 1440x900: 4 photos, captions and credits show, links go to gallery.html. VERIFIED (screenshot).
- gallery.html at 1440x900: 22 items in the grid, new filter buttons show. VERIFIED (snapshot + screenshot).
- Gallery "Sports" filter: shows exactly the 4 sports items, others hidden. VERIFIED (snapshot after click).
- student-life.html sports mosaic (4 photos, Kawowo and YouTube credits) and clubs mosaic (4 photos). VERIFIED (element screenshots).
- Phone width 500: clubs mosaic falls to one column, captions readable. VERIFIED (element screenshot).
- Lightbox opening on the new photos: NOT VERIFIED (not clicked).
- Production (lighths.dev.alfinega.com): unchanged until PR #2 is merged. NOT VERIFIED for this change.

## Amendment · 2026-12-18
- The "Verification: V-LHS-008" line under C-LHS-003 in CHANGES.md and the TASKS.md item "On-screen check on the preview (V-LHS-008)" should read V-LHS-009, because V-LHS-008 was already used for the PR #1 production check.

## V-LHS-010 (2026-12-18, appended)
- Production check after PR #2 squash merge (alffy e49ba99, Vercel dpl_5EvQdaJxAKtFWMmNi7MdHevwqmtm READY).
- Browser load of https://lighths.dev.alfinega.com/gallery.html at 11:15 UTC: page loads, filter bar present, 22 gallery items listed (14 new + 8 older), credit note present. VERIFIED.
- Home mosaic and student life mosaics on production: NOT VERIFIED (only checked on preview, V-LHS-009).

## V-LHS-011 · 2026-12-18 · Photo batch 2 and photo headers (C-LHS-004) on the Vercel preview
Preview: dpl_FAuqfyxvqFTQzrAc7GhKQFXjVjXe (branch `photos-2`, commit ed8d9fa), remote browser.
- Home at 1440x900: hero shows the choir photo under a dark green overlay, text readable. VERIFIED (screenshot).
- Home motto band ("Creativity is the way forward"): full-width Sing-off photo, overlay, heading, button and credit readable. VERIFIED (element screenshot).
- about.html page header photo at 1440: VERIFIED (screenshot).
- gallery.html: 51 items in the grid, filter bar present, header photo shows, all 51 images load after scrolling (lazy loading), CTA band photo shows. VERIFIED (snapshot + screenshots).
- Phone width 500: student-life.html header photo with readable title; home hero readable; gallery grid falls to one column. VERIFIED (screenshots).
- academics, admissions, contact and news headers: NOT VERIFIED on screen (same CSS class and markup as the checked pages).
- Gallery filters per category after batch 2: NOT VERIFIED (not clicked this time).

## V-LHS-012 · 2026-12-18 · Production after PR #3 squash merge (alffy 17876b5)
- Vercel production deployment dpl_886tGNmu1fr8xxYstAnKjmh5AYoQ READY, aliased to lighths.dev.alfinega.com. VERIFIED.
- https://lighths.dev.alfinega.com/about.html shows the new photo header. VERIFIED (screenshot).
- https://lighths.dev.alfinega.com/gallery.html lists 51 items with the new header photo. VERIFIED (snapshot + screenshot).
- Revert path: Vercel rollback to dpl_8YJG7EB8e4JsT2y49W2CxpK9HnDc (commit 45499c2), or `git revert 17876b5` on alffy.

## V-LHS-013 · 2026-12-18 · Preview checks for photo batch 3 (C-LHS-005, commit 18c349d, preview dpl_A67WhUDUgyj4N8rB3Gp6dXssGGRD)
- Home at 1440x900: new uniform hero, welcome image, mosaic and the three-video strip render. VERIFIED (screenshot).
- Gallery: 101 items in the grid, no school-0X archive files referenced, filters present. VERIFIED (snapshot + grep).
- Video section renders 9 posters; tapping the netball card loads the YouTube player inside the card (2:14). VERIFIED.
- Student Life at 500px width: loader seen mid-fade with the crest inside the ring, then the page and mobile bar. VERIFIED (screenshot).
- TikTok creator feed: did not render in the cloud browser after 13+ s; only the styled fallback button showed. NOT VERIFIED on real devices (see R-LHS-008).
- Commit 65ec8f8 (QQhhPH6yC-Q relabel to a class-neutral caption, fallback button styles) checked on preview dpl_Gcnvx5tadK41fbQg968nGja1S2jc: READY. VERIFIED (deployment state).

## V-LHS-014 · 2026-12-18 · Production after PR #4 squash merge (alffy 5b45ff6)
- Vercel production deployment dpl_3bfyEnKJG15cP7JekfcNXMVi34hb READY. VERIFIED.
- https://lighths.dev.alfinega.com/ shows the Senior Three uniform hero; loader overlay with crest seen fading, then cleared within about 2 s. VERIFIED (two screenshots).
- https://lighths.dev.alfinega.com/gallery.html lists 101 photos, 9 video cards including "Evening Sing-off, 2025", and the TikTok fallback link "Watch the latest posts from @lighthighschoolseguku". VERIFIED (snapshot).
- Home page "See the school in action" strip shows 3 video cards. VERIFIED (snapshot).
- TikTok live feed on production: NOT VERIFIED (same cloud browser limit).
- Revert path: Vercel rollback to dpl_HgkaiuTDDyHFu2TfeBoVWAQLsE1d (commit b93f370), or `git revert 5b45ff6` on alffy.

## V-LHS-015 · 2026-12-18 · Preview checks for photo batch 4 (C-LHS-006, commit 696adfb, preview dpl_4FmPqT14cyHGB7Gv35fytmEKj93U)
- HTML tag balance on student-life.html, gallery.html, index.html. VERIFIED (script).
- Student Life dropdown shows "Trips, Parties & Elections"; clicking it lands on student-life.html#beyond. VERIFIED (cloud browser).
- #beyond at 1440x900: six cards in three columns, prom photo with "Prom 2023" badge beside the source note. VERIFIED (screenshot).
- #beyond at 500px width: cards stack in one column. VERIFIED (screenshot).
- Gallery lists the prom item first and the two new sing-off items. VERIFIED (snapshot).
- groups-choir-lubowa-v3.jpg loads at 1280x720 with the blurs subtle. VERIFIED (direct open).
- Broken-image sweep of all 105 gallery files over HTTP: PARTIALLY VERIFIED (shell proxy blocks the preview host; only the snapshot and the direct image check were done; all 105 files exist in the repo).
- Local Playwright: BLOCKED (browsers missing, install failed).

## V-LHS-016 · 2026-12-18 · Production after PR #5 squash merge (alffy 1b86c09)
- Vercel production deployment dpl_EovFphMcVauNrENVWuJsPZPjtkB8 READY. VERIFIED.
- https://lighths.dev.alfinega.com/student-life.html#beyond serves the new section with six cards, the prom photo and the note. VERIFIED (cloud browser).
- https://lighths.dev.alfinega.com/images/gallery/celebrations-prom-2023-v1.jpg loads at 1280x720. VERIFIED.
- Revert path: Vercel rollback to dpl_J1NHZEXaKwQwKQ5rBjKK6NP8VNxS (commit 37de8b7), or `git revert 1b86c09` on alffy.

## V-LHS-017 · 2026-12-18 · Preview checks for the stacked cards fix (C-LHS-007, commit e15425d, preview dpl_9zRzYvRZW7owyeSjZvMD6am189oD)
- HTML scan of all 8 pages for cards that share a column with other elements: 4 places (contact, admissions, index, academics). VERIFIED (script).
- contact.html at 1366x768: sidebar ends with the "Follow us" card sized to its content, before the map; footer clean, nothing below it. VERIFIED (screenshots).
- admissions.html#apply at 1366x768: "Need help applying?" panel sized to content, column ends before the FAQ section. VERIFIED (screenshots).
- index.html at 1366x768: "Admissions at a glance" panel ends inside the admissions section; footer clean. VERIFIED (screenshots).
- contact.html at 500x900 (phone): cards stack in one column, map then footer, nothing after the footer. VERIFIED (screenshots).
- Other pages: academics programme card sits in a row aligned to the top, so it was not visibly broken; no other page has stacked cards. VERIFIED (scan).
- The map shows "WebGL is required" in the cloud test browser only; it is a test browser limit, not a site bug. NOT VERIFIED on a real phone.

## V-LHS-018 · 2026-12-18 · Production after PR #6 squash merge (alffy 8c52b87)
- Vercel production deployment dpl_2ejHLPcx6UDL9xqg83ADnzgHVQef READY. VERIFIED.
- https://lighths.dev.alfinega.com/contact.html at 1366x768: sidebar ends at the "Follow us" card, then the map, then the footer, with no white box below. VERIFIED (cloud browser screenshots).
- Revert path: promote dpl_CAfnxYBFyDBTqhtX7HPNDF6mZnMY in Vercel, or `git revert 8c52b87` on alffy.

## V-LHS-019 · 2026-12-18 · Preview of PR #7 (dpl_37KPsruNF9AKNzecaTzLyX6275DY)
- Preview needed a Vercel share link this time (it redirected to the Vercel login without one).
- contact.html at 1366x768: Google map shows the "Light High School Sseguku" pin with its place card, full width of the card; the footer follows cleanly with nothing below it. VERIFIED (cloud browser screenshots).
- contact.html at 500x900: map full width of the screen at about 320px tall, then the footer. VERIFIED (screenshot).
- "Get Directions" href is https://www.google.com/maps/dir/?api=1&destination=Light%20High%20School%20Sseguku. VERIFIED (page snapshot). Clicking it was not tried. NOT VERIFIED.
- The Google map rendered in the cloud browser (the old OpenStreetMap map needed WebGL and did not). VERIFIED.

## V-LHS-020 · 2026-12-18 · Production after PR #7 squash merge (alffy ece39ce)
- Vercel production deployment dpl_NsgwpTVVia2YG3SXn3cddwVThrLc READY. VERIFIED.
- https://lighths.dev.alfinega.com/contact.html at 1366x768: Google map with the school's pin shows above the footer, footer clean. VERIFIED (cloud browser screenshots).
- Revert path: promote dpl_B4AmidVrwi33PUYgq88emZVTZcDL in Vercel, or `git revert ece39ce` on alffy.
- Approval: his standing words 2026-12-18 "Always put everything live", and his embed with "utilise".

## V-LHS-021 · 2026-12-21 · Local checks for C-LHS-009
- All 8 pages rendered in Chrome at 1366 and 390 wide and looked at on desktop; home also on phone. VERIFIED (screenshots, CDN files served locally).
- No sideways overflow on home, admissions and contact at 390. VERIFIED. Others use the same rule: PARTIALLY VERIFIED.
- Structured data parses as JSON on all 8 pages, one canonical and one h1 each; sitemap parses; script gives the same output when run twice. VERIFIED.
- PHP syntax of admin.php and lib/bootstrap.php. VERIFIED. Dashboard and email looks: NOT VERIFIED on screen.
- Google Rich Results Test, Search Console, WhatsApp share preview: NOT VERIFIED (need the live site).
- Google map and TikTok feed: BLOCKED in the build environment; markup not changed.

## V-LHS-022 · 2026-12-21 · Production after merging C-LHS-009 (alffy 802b1b3)
- Vercel production deployment dpl_24sMMuw9JNbKaLAHR4r2UUyLGgyg READY. VERIFIED.
- https://lighths.dev.alfinega.com/ at 1366x850: poster theme, students in the hero, counters finish at 5, 4 and 2. VERIFIED (cloud browser screenshot).
- admissions.html at 500 wide: new header and Call, WhatsApp, Apply bar. VERIFIED (screenshot).
- images/brand/share-card.jpg, sitemap.xml and llms.txt load. VERIFIED.
- Other six pages on production: NOT VERIFIED on screen (checked locally, V-LHS-021). Form submission: not tested, see R-LHS-013.

## V-LHS-023 · 2026-12-22 · Local checks for C-LHS-010
- git diff against e7d41af before recolouring: only the SEO files and images/brand differed. VERIFIED.
- No old green or gold hex left (grep 0d3b26, d4a017). VERIFIED.
- index, about and admissions in Chrome at 1366 and 390: navy and gold, students in the hero, fade left to right on desktop and top to bottom on phone. VERIFIED (screenshots). Fonts showed as Georgia locally because Google Fonts is blocked here: NOT VERIFIED locally.
- Push to alffy (live) BLOCKED by the session's auto-mode safety check on 2026-12-22; pushed to branch lhs-recolour for preview instead.

## V-LHS-024 · 2026-12-22 · Preview of C-LHS-010 (dpl_HpPGYwchWx1DQqr1hZa5nmQxmoYE, commit 81c3749)
- Home at 1366x850 in the cloud browser: Fraunces and Hanken Grotesk load, navy and gold colours, students cut-out on the right, photo fades in from left to right. VERIFIED (screenshot).
- Phone fade on the preview: NOT VERIFIED there (seen locally, V-LHS-023). Production: not live yet.

## V-LHS-025 · 2026-12-22 · Local check for C-LHS-011
- Home rendered in Chrome at 1366 (photo visible on the left, navy on the right) and 390 (photo at the top, navy at the bottom). VERIFIED (screenshots). Production: not live; merge to alffy waits for the owner's yes (auto mode blocked the earlier push).

## V-LHS-026 · 2026-12-22 · Production after C-LHS-010 and C-LHS-011 (alffy 833e9f2)
- Owner said "make live"; lhs-recolour fast-forwarded into alffy. Vercel production dpl_8uz46T6MSn1M541u6kKTJLyaRARL READY. VERIFIED.
- https://lighths.dev.alfinega.com/ at 1366x850: Fraunces headings, navy and gold, students cut-out, photo visible on the left fading to navy on the right. VERIFIED (cloud browser screenshot; the first load showed cached CSS, the reload showed the new fade).
- Phone view on production: NOT VERIFIED (seen locally, V-LHS-025).

## V-LHS-027 · 2026-12-25 · Local test of C-LHS-012
- Real PostgreSQL 16, a test mail server and a stand-in for WhatsApp. 20 checks: valid and invalid applications, spam trap, WhatsApp failure still saves, login lock-out, status, notes, resend, search, CSV formula guard, enquiries, CSRF, sign-out, rate limit. VERIFIED (all passed).
- Dashboard seen at 1200 and 390 wide. VERIFIED.
- Real email delivery, real WhatsApp, PostgreSQL 10 on the hosting: NOT VERIFIED yet.

## V-LHS-028 · 2026-12-25 · Hosting checks and setup rehearsal for C-LHS-012
- PHP on the hosting answers at api.alfinega.com/lighths: dashboard 200, health 503 "database false" (setup not run yet), folder listing blocked. VERIFIED (requests from the server itself, certificate check off).
- No valid certificate for api.alfinega.com and the plan has no AutoSSL. FAILED for live use until setup.sh ssl is run (Let's Encrypt, acme.sh 3.1.8 pinned by commit).
- setup.sh rehearsed with a stand-in for cPanel and a real local PostgreSQL. VERIFIED. The certificate step and real cPanel calls: NOT VERIFIED.
- A repeat run of the 21 checks failed "rate limit" only because the limiter remembered the first run; all pass on a clean database.

## V-LHS-029 · 2026-12-25 · C-LHS-013
- lighths-api: folder deleted, 0 records left in the DNS zone, api.alfinega.com still answers 200. VERIFIED. Still listed in cPanel > Domains: FAILED to remove from here.
- setup.sh rehearsal on the hosting reached the real cPanel by mistake (/tmp cannot run the stand-in). cPanel refused create_user because the name equalled the database name; nothing changed. FAILED, then fixed: the database user is now alfiicyt_lhsapp.

## V-LHS-030 · 2026-12-25 · Database step of setup.sh run on the hosting (owner asked)
- Database user alfiicyt_lhsapp made with a random password that stays in ~/lighths-private/config.php (mode 600, folder 700). Tables created on PostgreSQL 10. health.php answers 200, database true. VERIFIED.
- Script stopped at the mailbox step, as intended: it needs passwords the owner types. Mailboxes, dashboard login, certificate: still to do by the owner.
- cPanel Terminal is off until SSH is enabled in Manage Shell (login shell is noshell). VERIFIED.

## V-LHS-031 · 2026-12-25 · First real end-to-end test of C-LHS-012 (preview dpl_4A1z9ZZ87ZbWK9uQopseEhMiGVCU)
- Owner ran setup.sh: both mailboxes and the dashboard login made. The certificate step failed (/tmp cannot run programs), was fixed, and was finished from here after the owner accepted the terms: Let's Encrypt for api.alfinega.com, valid to 2027-03-25, renewal by cron. VERIFIED.
- Test application LHS-APP-2026-E424CE (made-up details, owner's Gmail) sent through the Vercel preview: saved in PostgreSQL on the hosting; confirmation in the Gmail inbox, not spam; alert in the lighths@ mailbox. VERIFIED.
- WhatsApp to parent and school: skipped, not connected yet. BLOCKED on Meta setup.
- /admin sign-in page loads through Vercel. VERIFIED. Signing in on the hosting: NOT VERIFIED (only the owner has the password).

## V-LHS-032 · 2026-12-25 · Production after C-LHS-012 and C-LHS-013 (alffy 30f548d)
- Owner said "push it"; fast-forwarded into alffy. Vercel dpl_4qe3RJPaccZMHZCrqFPZpe19DkL1 READY. Hosting copy ~/lighths-site moved to alffy, same commit. VERIFIED.
- On https://lighths.dev.alfinega.com: home and admissions 200, api/health.php database true, /admin sign-in page 200, an empty application is refused, server code and brain files are not readable (403/404). VERIFIED.
- Full application with emails: passed on the preview (V-LHS-031), not repeated on production. Dashboard sign-in and contact form on production: NOT VERIFIED.
- Where PHP runs: on the Namecheap hosting, reached through Vercel (D-LHS-013). The owner asked for PHP "on vercel"; the database there has no network port, so PHP on Vercel could not reach it. Explained to the owner.

## V-LHS-033 · 2026-12-26 · Local test of C-LHS-014
- Slow mouse movement from each menu name to its first and last item, then a click, on home and gallery (12 cases). Before: all FAILED. After: all passed. VERIFIED.
- Also passed: switching menus, closing after leaving, keyboard Enter and Escape, no sideways overflow on desktop, phone tap menu. VERIFIED. Tested in Chrome only.
