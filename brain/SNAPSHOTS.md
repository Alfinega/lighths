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
