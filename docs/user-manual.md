# User Manual — Fluid Font Forge

**Version 5.4.0** · Professional fluid typography for WordPress

Fluid Font Forge is an admin-only WordPress tool that generates CSS `clamp()` values for responsive, fluid font scaling. It lives under **Tools → Fluid Font Forge** in the WordPress admin and requires the `manage_options` capability (Administrator by default).

---

## Table of Contents

1. [What the Plugin Does](#1-what-the-plugin-does)
2. [The Admin Page, Top to Bottom](#2-the-admin-page-top-to-bottom)
3. [Settings Panel](#3-settings-panel)
4. [How Sizes Are Calculated](#4-how-sizes-are-calculated)
5. [The Font Size Table](#5-the-font-size-table)
6. [Output Formats](#6-output-formats)
7. [Preview Tools](#7-preview-tools)
8. [Generated CSS Output](#8-generated-css-output)
9. [Saving, Autosave, and Reset](#9-saving-autosave-and-reset)
10. [Export and Import](#10-export-and-import)
11. [Data Storage](#11-data-storage)
12. [Troubleshooting](#12-troubleshooting)

---

## 1. What the Plugin Does

Fluid Font Forge calculates CSS `clamp(min, preferred, max)` values so font sizes scale smoothly between a minimum and maximum viewport width, instead of jumping at fixed breakpoints.

```css
font-size: clamp(min, preferred, max);
```

- **min** — the size at your minimum viewport width
- **max** — the size at your maximum viewport width
- **preferred** — a fluid calculation (`vw`-based) that interpolates between them

Setting a row's Min equal to its Max produces a static (non-scaling) size — useful for body text you don't want to scale.

The plugin can output the same scale as four different CSS artifacts: utility classes, CSS custom properties, a Tailwind config object, or styles applied directly to HTML tags.

---

## 2. The Admin Page, Top to Bottom

The admin page (**Tools → Fluid Font Forge**) is a single scrolling page, in this order:

1. **Header** — plugin title and current version number.
2. **About Fluid Font Forge** (collapsible) — background on the plugin and credits.
3. **How to Use Fluid Font Forge** (collapsible) — an in-app quick reference plus a callout about the Skip toggle feature.
4. **Header Controls** — Preview Font field, Export/Import Settings buttons, Autosave toggle, Save button, and the Class/Variables/Tailwind/Tags output tabs.
5. **Settings panel** and **Font Size Classes table**, side by side.
6. **Sample Text** (collapsible) — interactive live preview with a viewport slider.
7. **Font Scale** (collapsible) — side-by-side min/max viewport comparison.
8. **Selected Class CSS** — the `clamp()` rule for the row currently selected in the table.
9. **Generated CSS (All Classes)** — the full CSS output for the active tab.
10. **Community & Tools** — links to documentation, related Jim R Forge plugins, and support options.

Every collapsible section (About, How to Use, Sample Text, Font Scale) remembers its expanded/collapsed state between visits.

---

## 3. Settings Panel

| Control | Description |
|---|---|
| **Select Font Units to Use** (PX / REM) | Switches every size field and every generated CSS value between pixels and rem. Default: **PX**. |
| **Min Viewport Font Size** | The root font size, in px, at the minimum viewport width. Range: 1–100px. Default: **12px**. |
| **Min Viewport Width** | The screen width where the minimum size applies. Range: 200–5000px. Default: **375px**. |
| **Max Viewport Font Size** | The root font size, in px, at the maximum viewport width. Default: **20px**. |
| **Max Viewport Width** | The screen width where the maximum size applies. Default: **1620px**. |
| **Min Viewport Font Scaling** | The scale ratio used to calculate other rows at the minimum viewport. Default: **1.125 (Major Second)**. |
| **Max Viewport Font Scaling** | The scale ratio used to calculate other rows at the maximum viewport. Default: **1.333 (Perfect Fourth)**. |
| **Project / Customer** | An optional label, up to 16 characters (letters, numbers, spaces, dashes). Appears in the exported settings filename and in the header comment of every generated CSS output — useful for keeping a named library of settings per client. |
| **Reset** (top of panel) | Resets **all** settings — viewport range, root sizes, scale ratios, unit, and Project/Customer — back to plugin defaults. This does not touch your font size table entries. |

### Scale Ratio Options

Both scale dropdowns offer the same five fixed ratios — there is no free-entry or Golden Ratio (1.618) option:

| Ratio | Name |
|---|---|
| 1.067 | Minor Second |
| 1.125 | Major Second |
| 1.200 | Minor Third |
| 1.250 | Major Third |
| 1.333 | Perfect Fourth |

---

## 4. How Sizes Are Calculated

This is the core mechanic of the plugin and the part that's easiest to misunderstand: **Min and Max sizes are never typed in directly.** The only per-row fields you edit by hand are **Name** and **Line Height**.

Every row's size is derived from:

1. **The Base row** — chosen via the **Base** dropdown above the table. This row's Min/Max is pinned exactly to your Min/Max Viewport Font Size settings.
2. **Its distance from Base**, counted in table rows. For a row `steps` positions away from Base:

   ```
   min = baseMin × (minScale ^ steps)
   max = baseMax × (maxScale ^ steps)
   ```

   Rows above Base in the table get a positive step count (larger); rows below get a negative one (smaller).

Because of this, **row order matters** — dragging a row by its `⋮⋮` handle to a new position changes its distance from Base and recalculates its size immediately. Changing the Base selection, the scale ratios, or the root font sizes recalculates every row in the table.

---

## 5. The Font Size Table

Each output format (Class, Variables, Tailwind, Tags) has its own independent table of up to 8 rows by default, though rows can be added or removed freely (Tag rows are limited to the fixed set of semantic HTML elements).

### Columns

| Column | Description |
|---|---|
| `⋮⋮` drag handle | Grab and drag to reorder the row. |
| Name | The class name / variable name / Tailwind key / tag name for this row. |
| Min | Calculated size at the minimum viewport (read-only in the table; see §4). |
| Max | Calculated size at the maximum viewport (read-only in the table; see §4). |
| Line Height | Editable directly via the row's edit dialog. |
| Actions | Edit (✎), Skip (☑/☐), Delete (🗑). |

### Row Actions

- **Edit (✎)** — opens a dialog with **Name** and **Line Height** fields. On the Tags tab, Name is disabled (tag names are fixed to `h1`–`h6`, `p`, `small`). Press **Enter** to save, **Escape** to cancel.
- **Skip (☑/☐)** — excludes the row from the generated CSS output while it still occupies a step in the scale calculation. Use this to open up a visual gap in your scale without disturbing the math for the rows around it. Skipped rows show a strikethrough and a `[SKIP]` badge.
- **Delete (🗑)** — removes the row entirely.

### Buttons Above the Table

- **Add Size** — adds a new row to the current tab with default Line Height and lets you rename it.
- **Reset** — restores the current tab's rows to plugin defaults (name/line-height only; does not affect other tabs).
- **Clear All** — removes every row from the current tab.

### Base Dropdown

Selects which row is the calculation anchor for the active tab. Defaults: `medium` (Class), `--fs-md` (Variables), `p` (Tags), `base` (Tailwind).

---

## 6. Output Formats

Switch formats using the tabs in the Header Controls row. Each tab has its own independent table, Base selection, and generated CSS.

| Tab | Produces | Default row set |
|---|---|---|
| **Class** | CSS utility classes (`.large { font-size: clamp(...) }`) | `xxxlarge`, `xxlarge`, `xlarge`, `large`, `medium`, `small`, `xsmall`, `xxsmall` |
| **Variables** | CSS custom properties (`--fs-lg: clamp(...)`) | `--fs-xxxl` … `--fs-xxs` |
| **Tailwind** | A `fontSize` object for `tailwind.config.js` | `4xl`, `3xl`, `2xl`, `xl`, `base`, `lg`, `sm`, `xs` |
| **Tags** | Styles applied directly to semantic HTML tags | `h1`–`h6`, `p`, `small` |

---

## 7. Preview Tools

### Sample Text

An interactive live preview with two independent sample blocks, "Titles" and "Text":

- **Titles base** / **Text base** dropdowns — choose which row from the active tab's table drives each sample block's size.
- **Viewport Size slider** — drag to simulate any width between your Min and Max Viewport settings; both sample blocks resize in real time, and a live viewport-width readout and device-type label ("Desktop", etc.) update as you drag.

### Font Scale

Two static side-by-side panels showing the whole scale as it renders at your minimum viewport width and at your maximum viewport width — useful for eyeballing overall hierarchy at a glance rather than one size at a time.

### Preview Font

In the Header Controls row, paste a font URL to preview your actual typeface instead of the system default:

- A Google Fonts CSS link (`https://fonts.googleapis.com/css2?family=...`)
- A WOFF2 file uploaded to the WordPress Media Library, using its URL
- Any publicly reachable HTTPS font URL

Local file paths (`C:\`, `file://`) are blocked by the browser and will not work. Click **Reset** next to the field to return to the system font.

---

## 8. Generated CSS Output

Two read-only output panels sit below the preview sections:

- **Selected Class CSS** — the single `clamp()` rule for whichever row is currently selected in the table, with a **Copy** button.
- **Generated CSS (All Classes)** — the complete CSS for the active tab, one rule per non-skipped row, with a **Copy All** button.

Every generated block includes a header comment: `Generated by Fluid Font Forge`, plus a `Project / Customer:` line if you've filled that field in on the Settings panel.

Copying requires the Clipboard API, which browsers restrict to secure (HTTPS) contexts — if Copy silently fails, check that your WordPress admin is served over HTTPS, or select and copy the text manually.

---

## 9. Saving, Autosave, and Reset

- **Save** (Header Controls row) — persists the current settings and all four tabs' size tables to the WordPress options table so they reload on your next visit.
- **Autosave** toggle — when enabled, automatically triggers a save every 30 seconds while you have unsaved changes.
- Leaving the page with unsaved changes and Autosave off triggers a browser "leave site?" confirmation.
- **Reset** in the Settings panel resets global settings (viewport, root sizes, scales, unit, Project/Customer) to defaults. **Reset** above the table resets only the current tab's size rows to defaults. These are independent — resetting settings does not reset your size tables, and vice versa.

---

## 10. Export and Import

Located in the Header Controls row, next to Preview Font.

### Export Settings

Downloads a timestamped JSON file containing your global settings and all four tabs' size tables. If **Project / Customer** is set, its slug is included in the filename, e.g. `fluid-font-forge-settings-acme-corp-2026-05-10.json`. Useful for backups, migrating between sites, or keeping a per-client settings library.

### Import Settings

Uploads a previously exported JSON file and replaces your current settings and size tables. You'll be asked to confirm first — **this cannot be undone**. Only `.json` files are accepted, and the file must carry this plugin's internal format marker (`fff_format: fluid-font-forge`); JSON exported from anything else is rejected with an error rather than silently corrupting your data.

Import failures (wrong format, invalid JSON, non-JSON file) appear as a blocking dialog, not a dismissible admin notice — you must acknowledge it before continuing.

---

## 11. Data Storage

Fluid Font Forge stores everything in the WordPress Options table — there are no custom database tables:

| Option key | Contents |
|---|---|
| `fluid_font_forge_settings` | Global settings (viewport, root sizes, scales, unit, Project/Customer, panel expand/collapse state) |
| `fluid_font_forge_class_sizes` | Class tab rows |
| `fluid_font_forge_variable_sizes` | Variables tab rows |
| `fluid_font_forge_tag_sizes` | Tags tab rows |
| `fluid_font_forge_tailwind_sizes` | Tailwind tab rows |

Deactivating the plugin preserves all of the above. Uninstalling removes them.

---

## 12. Troubleshooting

**Fonts look too small or too large overall**
Adjust **Min Viewport Font Size** / **Max Viewport Font Size** in Settings — these pin the size of your Base row at each end of the viewport range.

**Sizes aren't as dramatic as you'd like**
Increase **Max Viewport Font Scaling** toward 1.333 (Perfect Fourth) — the highest available ratio. There is no ratio above 1.333.

**A specific row's size didn't change when you expected it to**
Its size is calculated from its distance (in table rows) from the Base row, not typed in directly — reorder rows via drag-and-drop, or reconsider which row is Base. See §4.

**Import rejects your file**
Only JSON exported from this plugin is accepted. A JSON file from another plugin, or hand-edited JSON missing the `fff_format` / `export_info.plugin_version` markers, will be rejected.

**Preview font isn't loading**
Confirm the URL is publicly reachable over HTTPS. Google Fonts links and WordPress Media Library WOFF2 URLs are most reliable. Local file paths are blocked by the browser.

**Copy button doesn't do anything**
The Clipboard API requires HTTPS. Confirm your wp-admin is served over HTTPS, or select and copy the CSS text manually from the output panel.

**Changes aren't persisting between visits**
Either click **Save**, or enable **Autosave** in the Header Controls row.

---

## Get Help

- **[Quick Start Guide](quick-start.md)** — the fastest path to your first scale
- **[Support Forum](https://wordpress.org/support/plugin/fluid-font-forge/)** — report a bug or ask a question
- **[Leave a Review](https://wordpress.org/support/plugin/fluid-font-forge/reviews/#new-post)**
- **[Jim R Forge GitHub](https://github.com/Mij-Strebor/jim-r-forge)** — the wider plugin ecosystem

---

*Fluid Font Forge v5.4.0*
*© 2025–2026 Jim R Forge, JimRForge.com — All rights reserved*
