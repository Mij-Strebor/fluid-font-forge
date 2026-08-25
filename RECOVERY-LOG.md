# FFF Recovery Log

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
