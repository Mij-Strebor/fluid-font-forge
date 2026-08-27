# FFF Recovery Log

---

## 2026-08-27 — v5.4.1 release

**Commit:** `94df1fa`
**Git Tag:** `v5.4.1`
**Zip Backup:** confirmed by Jim (260827 [time] fff-v5.4.1-release-complete.zip, per naming convention) — save to `E:\onedrive\project backups\`
**Branch:** master

**What Works:**
- `refactor/code-review-cleanup` (16 commits) merged to master via fast-forward; `chore/fff-modernization` (fully subsumed) and the stale, already-merged remote branch `feat/button-standardization-v5.2.0` both deleted.
- All 20 commits since v5.4.0 reviewed and released as v5.4.1: dead-code removal, tooltip fixes, AJAX handler bugfixes, accessibility fixes, undefined CSS custom properties fixed, Community/Tools panel reworked to match FSF, project structure modernized to match AFF/FSF conventions.
- Version consistency verified across plugin header, `FLUID_FONT_FORGE_VERSION` constant, `readme.txt` Stable tag, `README.md` badge, and doc "current version" mentions (`docs/index.md`, `docs/user-manual.md`, `docs/quick-start.md`, `.claude/CLAUDE.md`) — all now 5.4.1, old version confirmed absent outside historical references (changelog entries, ROADMAP "Completed" table, one intentional `@deprecated as of v5.4.0` CSS comment).
- `readme.txt` "Tested up to" bumped 6.9 → 7.1 to match the actual local WordPress version; "Requires PHP" left at 8.2 per Jim's explicit choice.
- Standards spot-check found and fixed one HIGH item: `class-fff-import-export.php`'s nonce verification used a hardcoded `'fluid_font_nonce'` literal instead of `FluidFontForge::NONCE_ACTION` — value matched today (not a live bug) but violated FFF's own no-duplication rule. Fixed to reference the constant directly.

**Known Issues:**
- MEDIUM, not fixed this release: `assets/css/forge-header.css` lines 152–156 (decorative gradient) and 165 use raw hex values directly instead of CSS custom properties — pre-existing, violates the standard, noted for a future pass.
- **This release shipped without the mandatory Step 4.5 live AJAX wiring verification** (`/verify-ajax-wiring`). The `novamira-localhost` MCP connection was unavailable for the entire release session — Jim confirmed it as "connected" client-side, but the tool never appeared in this session's tool list (MCP connections are fixed at session start and don't hot-reload). Explicit, informed decision by Jim to release anyway rather than restart the session and lose the in-progress release flow. **Recommended follow-up:** run `/verify-ajax-wiring` against the Local dev site in a fresh session at the next opportunity; hotfix immediately if it finds anything broken.

**What Changed:** See `CHANGELOG.md` `[5.4.1]` entry and the GitHub release notes for the full itemized list.

**Failed Approaches:**
- Attempted `gh release create ... --notes @'...'@` using a PowerShell here-string inside the Bash tool — that syntax doesn't exist in bash and failed immediately. Corrected by writing notes to a scratch file and using `--notes-file` instead.

---

## 2026-08-25 — Structure alignment with AFF/FSF

**Commit:** (pending — see `chore/fff-modernization` branch)
**Branch:** `chore/fff-modernization`

**What Changed:**
- Reorganized docs to match AFF/FSF's established `docs/` (public, GitHub Pages source) +
  `dev-docs/` (internal only) split: `QUICK-START.md`/`USER-MANUAL.md` (+ PDFs) moved to
  `docs/quick-start.md`/`docs/user-manual.md`; `ROADMAP.md` moved to `dev-docs/ROADMAP.md`;
  `docs/screenshots/` renamed to `docs/images/` for naming consistency.
- Removed `USERS-MANUAL.md` and `USERS-MANUAL.pdf` — a stale, abandoned duplicate of
  `USER-MANUAL.md` frozen at v5.3.0 (last touched 2026-05-10) while the real, actively
  maintained manual (`USER-MANUAL.md`, now `docs/user-manual.md`) was already at v5.4.0.
- Fixed every in-repo reference to the moved files: `README.md`'s two `USER-MANUAL.md` links,
  the in-app Community panel's GitHub blob links (`templates/admin/community-panel.php`), and
  the cross-links between `docs/quick-start.md` and `docs/user-manual.md` themselves.
- Added `docs/_config.yml` (Jekyll, `jekyll-theme-cayman`) and `docs/index.md` — GitHub Pages
  was already configured to serve from `/docs` on `master` and reported as "built" via the
  GitHub API, but the live site (`mij-strebor.github.io/fluid-font-forge`) was actually
  returning a 404, since `docs/` only ever contained a `screenshots/` subfolder with no
  index content at all.
- Added `LICENSE` (GPLv2, matching the `readme.txt` declaration — file didn't exist before)
  and this `RECOVERY-LOG.md` (also didn't exist before).
- Added `.distignore` (matching AFF/FSF's list, plus `.wordpress-org/` since FFF has that
  folder and FSF doesn't).
- Added `composer.json` + `.phpcs.xml` (PHPCS + WordPress Coding Standards tooling, ruleset
  name "FFF", text domain `fluid-font-forge`, `testVersion` set to `8.2-` matching FFF's
  actual `Requires PHP: 8.2`, not copied blindly from FSF's stale `7.4-`).
- Added `.claude/hooks/session-start.sh` + `.claude/settings.json` (Composer-install-on-
  remote-session hook, matching AFF/FSF).
- Found and corrected: pre-existing uncommitted changes sitting directly on `master` from an
  earlier session (a ROADMAP.md addition — the "AFF Compatible Output" idea — and a stale
  `.claude/CLAUDE.md` version/namespace note). Moved to this branch and committed properly
  instead of left in place or built on top of directly on master.

- Added a "File Structure" section (ASCII tree) to `.claude/CLAUDE.md`, matching AFF/FSF, and
  corrected its stale "FSF v1.2.4 is the canonical UI prototype" reference to v1.3.0.

**Known Issues:** none introduced.

**Failed Approaches:** none.

---
