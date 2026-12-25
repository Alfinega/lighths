# SNAPSHOTS

## 2026-12-18
- main at d0466f6 "Build school website and admissions system": original design (Merriweather and Poppins, stock hero photo, icon cards).
- Branch ui-refresh: editorial refresh (C-LHS-001), waiting for review. Not live.

## 2026-12-18 amendment
- Correction to the record above: the base branch is `alffy` (the repo's default and live branch), at d0466f6. There is no `main` branch. Draft PR #1 targets `alffy`.

## S-LHS-002 · 2026-12-18 · Before merging ui-refresh into alffy (going live)
- Production before merge: deployment dpl_3Nds7Mk84g53PHX5PgdGG93Fj67k, commit d0466f6 on alffy.
- Revert path: roll back to that deployment in Vercel (instant), or `git revert -m 1 <merge commit>` on alffy.
- Approval: his message 2026-12-18 06:41 UTC "Push directly, we shall revert it things don't work out".

## S-LHS-003 · 2026-12-18 · Before the photo update (C-LHS-003)
- alffy at 1ce207c (live). Photo work on branch photos, not live yet.

## S-LHS-004 · 2026-12-18 · Before photo batch 2 (C-LHS-004)
- alffy at 45499c2 (live), production deployment dpl_5EvQdaJxAKtFWMmNi7MdHevwqmtm (e49ba99 content).
- Revert path: roll back to that deployment in Vercel, or `git revert` the batch 2 merge commit on alffy.
- Approval: his standing words 2026-12-18 "Always put everything live" and, after the presentation, "Keep going".

## S-LHS-005 · 2026-12-18 · Before photo batch 3 (C-LHS-005)
Production was dpl_HgkaiuTDDyHFu2TfeBoVWAQLsE1d (alffy b93f370). To revert: promote that deployment in Vercel, or revert commit 5b45ff6 on alffy.

## S-LHS-006 · 2026-12-18 · Before and after photo batch 4 (C-LHS-006)
Before: production dpl_J1NHZEXaKwQwKQ5rBjKK6NP8VNxS (alffy 37de8b7). After: dpl_EovFphMcVauNrENVWuJsPZPjtkB8 (alffy 1b86c09). To revert: promote the "before" deployment in Vercel, or revert commit 1b86c09 on alffy.

## S-LHS-007 · 2026-12-18 · Before and after the stacked cards fix (C-LHS-007)
Before: production dpl_CAfnxYBFyDBTqhtX7HPNDF6mZnMY (alffy 39579da). After: dpl_2ejHLPcx6UDL9xqg83ADnzgHVQef (alffy 8c52b87). To revert: promote the "before" deployment in Vercel, or revert commit 8c52b87 on alffy.

## S-LHS-008 · 2026-12-18 · Before and after the Google Maps embed (C-LHS-008)
Before: production dpl_B4AmidVrwi33PUYgq88emZVTZcDL (alffy 79793ca). After: dpl_NsgwpTVVia2YG3SXn3cddwVThrLc (alffy ece39ce). To revert: promote the "before" deployment in Vercel, or revert commit ece39ce on alffy.

## S-LHS-009 · 2026-12-21 · Before the poster theme (C-LHS-009)
alffy at e7d41af (live). New work on branch poster-theme-seo, not live. To revert after merging: revert the merge commit on alffy.

## Amendment to S-LHS-009 · 2026-12-21
C-LHS-009 is live: dpl_24sMMuw9JNbKaLAHR4r2UUyLGgyg (alffy 802b1b3), fast-forward merge without a pull request. To revert: promote dpl_6UMYnrBb4ZcYmqLh4EtAo8aqfTte in Vercel, or `git revert 802b1b3` on alffy.

## S-LHS-010 · 2026-12-22 · Before C-LHS-010
Production is dpl_6dpK3xwN56DGkyF8E1ThpCzfGxhE (alffy 3f8b393, poster theme). C-LHS-010 is on branch lhs-recolour, not live.

## S-LHS-011 · 2026-12-22 · After C-LHS-010 and C-LHS-011
Live: dpl_8uz46T6MSn1M541u6kKTJLyaRARL (alffy 833e9f2). Before: dpl_6dpK3xwN56DGkyF8E1ThpCzfGxhE (poster theme, 3f8b393). To return: promote the "before" deployment in Vercel, or revert to 3f8b393 on alffy.
- 2026-12-25: C-LHS-012 on branch forms-dashboard; live is still alffy f863e01.

## S-LHS-012 · 2026-12-25 · After C-LHS-012 and C-LHS-013
Live: dpl_4qe3RJPaccZMHZCrqFPZpe19DkL1 (alffy 30f548d). Before: alffy f863e01 (form not working). To return: promote the earlier deployment in Vercel. The database is not affected.
