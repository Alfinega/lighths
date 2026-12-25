# DECISIONS

## D-LHS-001 (2026-12-18): Brain folder at brain/
Static site with no build step, so brain/ at the root does not clash with code. brain/.htaccess blocks it on Apache. The repo is public, so these notes hold no secrets.

## D-LHS-002 (2026-12-18): Refresh as a layer, not a rewrite
The redesign is an appended block in css/style.css plus small markup changes, so it is easy to review and easy to roll back before a same-day presentation.

## D-LHS-003 (2026-12-18): Editorial direction
Fraunces (headings) with Hanken Grotesk (text) replace Merriweather with Poppins. Flat paper cards with hairlines and small radii, numbered markers instead of icon badges, solid deep green instead of gradients and decorative blobs, gold used sparingly, short and small scroll motion. Aim: a considered school publication, not a template.

## D-LHS-004 (2026-12-18): Real school photo in the hero
The home hero used a stock photo from Unsplash that is not the school. It now uses images/gallery/school-02.jpg, the school's own class group photo with staff, in a split layout.

## D-LHS-005 (2026-12-18): Typographic news panels instead of icons
News cards had icon placeholders. No photo is known to match each story, so a photo would mislead. The panels now show the season and venue already stated in each story.

## D-LHS-006 (2026-12-18): Which student photos may go on the site
Only the school's own official channels (YouTube, Facebook, Instagram, TikTok) and press coverage of school events. Never students' or parents' personal accounts. No student names anywhere in captions or alt text, even where the source names them. Modest images only. Every photo is listed in brain/PHOTO-SOURCES.md so the headteacher can review or remove it. Press photos are credited on the page.

## D-LHS-007 (2026-12-18): How photos are used as backgrounds
Photos sit behind text only under a dark green overlay (at least 0.82 opacity where the heading sits), so contrast stays readable whatever the photo. Gallery files are reused for backgrounds (no second copy), passed in with an inline custom property so each page can pick its own photo without new CSS. One full-bleed motto band on the home page, not more, to keep the page calm. Names on uniforms are blurred or the photo is left out (extends D-LHS-006).

## D-LHS-008 (2026-12-18): Videos as tap-to-play posters; TikTok as the official feed
YouTube cards show a local still and only load the youtube-nocookie player when tapped, so pages stay fast and nothing from YouTube loads unasked. TikTok frames failed the quality bar for stills (R-LHS-007), so TikTok is shown as the school's own live creator feed, loaded only when its panel nears the screen. A class label is dropped wherever the video title and on-screen badge disagree.

## D-LHS-009 (2026-12-18): TikTok used for facts, not stills; no new party filter
Every TikTok frame checked in batch 4 failed the quality bar (soft, text overlays, watermark, portrait), so TikTok is the source for text only: event names and dates stated in the school's own captions and playlists. Only one party photo (Prom 2023) passed the quality and modesty filters, so it sits under Celebrations rather than a new "Parties" filter with one item. Facts on the site are worded as what the school runs, with no names, phone numbers, view or follower counts.

## D-LHS-010 (2026-12-21): Poster palette replaces the editorial look
Supersedes D-LHS-003 and the green overlay in D-LHS-007. Sampled from the poster: navy #142863, gold #feb916, paper grey; burgundy #a3173a from the uniform tie. Gold carries fills, never small text on white. Bold League Spartan headings match the poster lettering.

## D-LHS-011 (2026-12-21): Structured data is generated from visible text
tools/build-seo.py reads titles, descriptions and FAQs from the pages, so search data cannot say something the page does not. BASE in that script holds the domain; change it (and llms.txt) and re-run when the school's own domain is ready.

## D-LHS-012 (2026-12-22): Owner's look over the C-LHS-009 redesign
Supersedes D-LHS-010 except its colours. The C-LHS-008 design (D-LHS-003 type and layout) stays; only colours follow the poster. SEO data kept because it is not visible.

## D-LHS-013 (2026-12-25): PHP and database on Namecheap, site on Vercel
The owner wants PHP, PostgreSQL on his own hosting (not Neon), and the site kept on Vercel. The hosting's PostgreSQL has no network port, so Vercel cannot reach it. Vercel passes the form and dashboard requests to PHP that runs beside the database. The owner chose api.alfinega.com/lighths as the address.

## D-LHS-014 (2026-12-25): No secrets in Vercel or Git; the owner types passwords himself
setup.sh makes the database password on the server and asks the owner for the mailbox and dashboard passwords. Email goes through the hosting's own mail server, so no SMTP password is stored.

## D-LHS-015 (2026-12-25): An application is saved first, then messages go out
A failed email or WhatsApp never loses an application. Each attempt is logged and can be sent again from the dashboard. Email stays optional on the form because many parents have only a phone.
