# CBDOO — project instructions

Live WordPress/WooCommerce plugins for the client site **cbdoo.fr**. Two shippable plugins:
`plugin-src/cbdoo-fiche-detail/` (product page) and `plugin-src/cbdoo-pro-b2b/` (B2B `/b2b` page).

## CRITICAL RULE — no collateral damage (never skip)

Every change/deploy must be **surgical**. Nothing that works may break, and **no section, page,
template, style, or behavior we did not explicitly set out to change may be touched.** Scope the
edit to exactly what was asked; leave everything else byte-for-byte. Prefer additive/isolated
changes; preserve existing content and page IDs (migrate/rename, never recreate).

This rule is enforced by evidence, not intent — run the deploy gate below before every ship.

## Deploy gate (run in order, every release)

1. **DIFF vs last release — the rule, mechanized.** This is the one non-skippable step:
   ```
   python versions/diff-release.py <plugin>        # cbdoo-pro-b2b | cbdoo-fiche-detail
   ```
   It diffs current source against the previous archived zip. **Read every hunk.** If a single
   line outside the intended change appears → STOP and fix. The diff *is* the change.
2. **Lint** every changed PHP file: `php -l plugin-src/<plugin>/<file>.php`.
3. **Bump the version** in the plugin header (`Version:` in `<plugin>.php`) — the diff script keys
   off it to find the previous release.
4. **Build zips with Python** (never Compress-Archive — it corrupts the upload), matching the
   existing internal structure `<plugin>/...`. Produce two:
   - `versions/<plugin>-v<X.Y.Z>.zip` (archive — keep every release; it's the diff baseline)
   - the unsuffixed deploy zip if that plugin uses one.
   Then **confirm the change is actually inside the built zip**, not just the source tree
   (real past failure: prod stayed on an old build).
5. **Scoped verify on the stack:** load ONLY the target page, cache-busted (`?x=random`) — the
   site is behind NitroPack full-page cache, so changes look "not deployed" until purged. Never
   click around unrelated pages.
6. **Name any required manual step** in the delivery note (e.g. B2B slug change needs the plugin
   deactivated+reactivated so the activation hook renames the page).

## Notes

- Console (Git Bash) mangles UTF-8 accents on display — the files are fine; don't "fix" them.
- Zips built via `python -c "import zipfile ..."`; deps installed → prefer existing tooling.
