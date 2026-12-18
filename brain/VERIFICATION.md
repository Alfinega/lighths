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
