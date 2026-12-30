# Quick Start Guide

Get up and running with Fluid Font Forge and generate your first fluid CSS `clamp()` typography scale.

## 1. Install and Activate

1. In WordPress admin, go to **Plugins**.
2. Find **Fluid Font Forge** and click **Activate**.
3. Go to **Tools → Fluid Font Forge**. The admin page loads with sensible defaults already in place — you don't need to configure anything to try it out.

## 2. Understand the Defaults

The plugin ships with:

- **Units**: PX (switch to REM with the unit toggle above Settings if you prefer)
- **Viewport range**: 375px (mobile) to 1620px (desktop)
- **Root font size**: 12px at the minimum viewport, 20px at the maximum
- **Scale ratios**: 1.125 (Major Second) at the minimum viewport, 1.333 (Perfect Fourth) at the maximum
- **8 pre-populated sizes** per output format — e.g. the Class tab starts with `xxxlarge` down to `xxsmall`

**Action:** Leave these as-is for your first pass — you can tune them once you see the result.

## 3. How Sizing Actually Works

This is the one thing that isn't obvious from looking at the table: **you don't type in Min/Max sizes.** Only two things are ever hand-entered per row — **Name** and **Line Height** (via the pencil ✎ icon, which opens an edit dialog).

Every row's Min and Max size is *calculated automatically* from:

1. The row you've picked as **Base** (the dropdown above the table) — this row is pinned to your Min/Max Root Size settings exactly.
2. How many rows away from Base a given row sits. Each step multiplies the size by the scale ratio, so rows above Base get larger, rows below get smaller.

Drag rows by the `⋮⋮` handle to reorder them — reordering changes each row's distance from Base and therefore its calculated size.

## 4. Build Your First Scale

1. **Pick your Base row** — the "Base" dropdown above the table. This should be your body text size (defaults to `medium`). Each tab has its own Base, and **Save** keeps your choice.
2. **Add or remove rows** with **Add Size** / the 🗑 delete icon, and rename rows with the ✎ edit icon.
3. **Reorder** by dragging the `⋮⋮` handle if you want a row's calculated size to change.
4. **Skip a row** with the ☑/☐ icon in the Actions column to exclude it from the generated CSS while still letting it occupy a step in the scale — useful for opening up a gap between two sizes.

## 5. Preview It

- **Font Scale** section: side-by-side comparison of your smallest and largest sizes at their respective viewports.
- **Sample Text** section: pick which row drives the "Titles" and "Text" preview, then drag the viewport slider to watch the interpolation in real time.
- **Preview Font**: paste a Google Fonts link or a WordPress Media Library WOFF2 URL to preview in your actual typeface instead of the system font.

## 6. Generate and Copy CSS

Pick an output format from the tabs above the table:

| Tab | Output |
|-----|--------|
| **Class** | CSS classes (`.xxxlarge`, `.medium`, …) |
| **Variables** | CSS custom properties (`--fs-xxxl`, `--fs-md`, …) |
| **Tailwind** | A `fontSize` config object for `tailwind.config.js` |
| **Tags** | Styles applied directly to HTML tags (`h1`–`h6`, `p`, `small`) |

Scroll down to:
- **Selected Class CSS** — the `clamp()` rule for just the row currently selected in the table, with a **Copy** button.
- **Generated CSS (All Classes)** — every non-skipped row for the active tab, with a **Copy All** button.

Paste the result into your stylesheet.

## 7. Save Your Work

- Click **Save** to persist your settings for your next visit, or turn on **Autosave** to save automatically every 30 seconds while you work. Tailwind table edits are the exception: they aren't stored yet, so copy that output before you leave the page.
- For a portable backup, or to keep a separate file per client, use **Export Settings** (downloads a JSON file) and **Import Settings** (JSON only — non-Fluid Font Forge JSON files are rejected). If you fill in **Project / Customer** in the Settings panel, that name is baked into the export filename and into the header comment of every CSS output.

## Example Output

The `medium` row at the default settings, with REM units selected:

```css
.medium {
  font-size: clamp(0.75rem, 0.5994rem + 0.6426vw, 1.25rem);
  line-height: 1.4;
}
```

```css
:root {
  --fs-md: clamp(0.75rem, 0.5994rem + 0.6426vw, 1.25rem);
}
```

## Troubleshooting

**Fonts look too small/large?**
Adjust **Min Viewport Font Size** and **Max Viewport Font Size** in Settings — these pin the size of your Base row.

**Rem fonts not scaling with the screen?**
CSS generated in REM mode before version 5.4.2 had a calculation error that kept fonts at their minimum size. Copy the CSS again and replace the old version in your stylesheet.

**Want more dramatic differences between sizes?**
Raise **Max Viewport Font Scaling** toward 1.333 (Perfect Fourth). The available ratios are 1.067, 1.125, 1.200, 1.250, and 1.333 — there's no custom or Golden Ratio option.

**A size isn't changing when you expect it to?**
Its calculated Min/Max comes from its distance (in rows) from the Base row — reorder rows via drag-and-drop, or change which row is Base.

**Import rejected your file?**
Only JSON files exported from this plugin are accepted (they carry an internal format marker) — a JSON file from another tool or plugin will be rejected with an error.

## Get Help

- **[Full User Manual](user-manual.md)** — every panel and setting explained
- **[Report Issues](https://wordpress.org/support/plugin/fluid-font-forge/)** — found a bug?
- **[Jim R Forge](https://jimrforge.com)** — the wider plugin ecosystem

---

*Generated for Fluid Font Forge v5.4.2*
*© 2025–2026 Jim R Forge, JimRForge.com — All rights reserved*
