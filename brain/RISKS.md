# RISKS

## R-LHS-001 (2026-12-18): Visual check on real browsers is pending
No browser was available in the build environment, and the Vercel preview needs a Vercel sign-in. Layout at desktop and phone widths has not been seen on screen. See V-LHS-004.

## R-LHS-002 (2026-12-18): Google Fonts dependency
The new fonts load from Google Fonts. If blocked, the site falls back to Georgia and system sans, which is readable.

## R-LHS-003 (2026-12-18): Gallery photos were recompressed
Originals are in git history (commit d0466f6). Quality 80 should not be visible, but has not been compared on screen.

## R-LHS-004 (2026-12-18): brain/ is readable on Vercel builds
brain/.htaccess only works on Apache (cPanel). The Vercel "lighths" project serves brain/*.md as plain files. The repo is already public and the notes hold no secrets, so the impact is low.

## R-LHS-005 (2026-12-18): Kawowo football photos are not the school's
Three football photos belong to Kawowo Sports (one by David Isabirye). They are credited on the page, but keeping them long term needs Kawowo's permission. Removal: delete the three sports-*football* files and their gallery and student-life entries.

## R-LHS-006 (2026-12-18): Photos of minors
Headteacher's permission was given verbally to the owner. Thumbnails carry the school's own text overlays (event titles, "Light High School Seguku"). If a parent objects, remove the photo and its entries using brain/PHOTO-SOURCES.md.

## R-LHS-007 (2026-12-18): Fewer than 100 good photos
He asked for about 100. After the quality, naming and modesty filters there are 51 on the site (22 + 29). The rest of the YouTube channel is used up or filtered out; TikTok frames failed the quality bar; Facebook and Instagram need a sign-in. More would need the school to share original photos (for example from the school phone or a photographer), which would also be sharper than video stills.

## R-LHS-008 (2026-12-18): Third-party embeds
The TikTok creator feed did not render in the cloud test browser (the styled fallback button showed instead). It may render on real phones and desktops, but this is NOT VERIFIED. If a video is made private or embedding is turned off on YouTube, its card will show YouTube's error after tap; the "Open on YouTube" link still works.

## Amendment to R-LHS-007 (2026-12-18)
Closed for now: batch 3 brought the gallery to 101 photos (after removing the 8 archive photos).

## R-LHS-009 (2026-12-18): Student-life facts come from social captions
The six cards in student-life.html#beyond restate the school's own TikTok and YouTube captions (colour party at Coco Beach on 25 Nov 2025, Western tour 21 to 24 April 2025, elections in June 2025, Prom 2023 and 2024, UCE and UACE results posts). They are the school's claims and were not checked with the school. Ask the headteacher to confirm; remove a card by deleting its feature-card block.

## Amendment to R-LHS-006 (2026-12-18)
Batch 4 rejected several party stills on modesty grounds (strapless and off-shoulder gowns, crop tops, a cut-out top). The choir photo has three names blurred; a parent could still recognise faces, as with every photo.

## R-LHS-010 (2026-12-18): Google Maps is a third-party embed
The contact page now loads the map from Google. Visitors' browsers contact Google (and Google may set cookies) when the map scrolls into view; loading="lazy" delays this until then. If Google changes or removes the place, the map card shows whatever Google returns. The place card currently says "No reviews"; the school can claim the listing on Google to manage it.

## R-LHS-011 (2026-12-21): Canonical domain is a development address
Search tags point to lighths.dev.alfinega.com. If the school gets its own domain, re-run tools/build-seo.py with the new BASE and redirect the old address, or rankings stay with the dev address.

## R-LHS-012 (2026-12-21): Two identifiable students lead the site
The photo comes from the school's own published poster. Written permission from the school (and parents) for website and share-image use is NOT recorded. To remove: images/brand/students-admissions.webp, images/brand/share-card.jpg and the hero figure in index.html.

## R-LHS-013 (2026-12-21): Online forms still do not run on Vercel
Live hosting has no PHP, so SEO traffic would reach a form that cannot submit. SMTP is unset and admin_password is still the public default. Fix before promoting the site.

## R-LHS-014 (2026-12-21): Search and AI visibility is not guaranteed
Tags make the site readable; they do not guarantee ranking, rich results or AI citations. llms.txt is optional and not known to be used by major engines.

## Amendment to R-LHS-002 (2026-12-21)
Closed: fonts are now served from the site.

## Amendment to R-LHS-002 (2026-12-22)
Reopened: C-LHS-010 restored the Google Fonts links.

## R-LHS-015 (2026-12-22): Phone sideways overflow is back
The 12px overflow at 390px (fixed in C-LHS-009) returned with the restore. Left because the owner asked for no other changes.

## R-LHS-016 (2026-12-25): WhatsApp needs Meta's approval
Needs a Meta business account, a dedicated number, two approved templates and a token. Until then WhatsApp is logged as "Not sent".

## R-LHS-017 (2026-12-25): Personal data of minors
The database holds names, birth dates and parents' contacts. Agree with the school who has a login, how long records are kept, and who backs them up.

## R-LHS-018 (2026-12-25): PostgreSQL 10 is old and backups are manual
The host runs version 10.23, which no longer gets fixes from the PostgreSQL project. Ask Namecheap about their upgrade plan.

## R-LHS-019 (2026-12-25): Unused address lighths-api.alfinega.com
Made before the owner chose api.alfinega.com. It points to an empty folder. The tools here cannot delete it; remove it in cPanel > Domains.
