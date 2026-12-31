# Fluid Font Forge — Roadmap

Items are listed roughly in priority order. Nothing here is a commitment — this is a working plan, not a release schedule.

---

## Planned Features

### 1. Font Size Categories

**Status:** Planned  
**Complexity:** High

Today the plugin manages a single flat list of font size entries per output format (CSS classes, custom properties, HTML tags, Tailwind). Every entry in that list competes for the same namespace: `large`, `xlarge`, `--fs-xl`, etc.

The goal is to let the user organize font sizes into named **categories** — each with its own set of entries, its own scaling settings, and its own section of generated CSS output. Entries within a category share a namespace; names must be unique across the entire project (no `large` in both Headings and Text).

#### Default categories

| Category | Purpose | Example entries |
|----------|---------|-----------------|
| **Headings** | Display and heading sizes — tighter line-heights | xlarge, large, medium, small, xsmall |
| **Body** | Body copy and UI text — looser line-heights | large, medium, small, xsmall |

The user can rename, reorder, or delete either default category, and add as many custom categories as needed. Likely additions include **Image Captions** (small, tight sizes for photo and figure captions) and **Display** (oversized hero or pull-quote sizes beyond normal heading scale).

#### UX concept

- A **category selector** (tabs or a dropdown) sits above the font size table.
- Switching categories swaps the table to show only that category's entries.
- Each category stores its own viewport range, root font size, and scaling ratios independently — or optionally inherits from global settings.
- The **CSS output panel** groups generated output by category, with a comment header per group:

```css
/* === Headings === */
.heading-xlarge { font-size: clamp(2.07rem, 1.33rem + 3.7vw, 4.77rem); line-height: 1.2; }
.heading-large  { font-size: clamp(1.56rem, 1.07rem + 2.4vw, 3.16rem); line-height: 1.2; }

/* === Text === */
.text-large  { font-size: clamp(1.13rem, 0.98rem + 0.73vw, 1.42rem); line-height: 1.6; }
.text-medium { font-size: clamp(1.00rem, 0.90rem + 0.49vw, 1.27rem); line-height: 1.6; }
```

#### Name uniqueness rule

Entry names are scoped to their category for display purposes but must be unique across the whole project in generated output. The UI enforces this: attempting to save `large` in Text when `large` already exists in Headings raises a validation error and suggests a prefixed alternative (`text-large`).

#### Data model change

The current data structure is a flat array of size objects per output format. Categories introduce a second dimension:

```
settings
  └── categories[]
        ├── id
        ├── name          ("Headings", "Text", …)
        ├── settings      (viewport range, root size, ratios — or null = inherit global)
        └── sizes[]       (existing size objects: id, className/variableName/tagName, lineHeight, skip)
```

Export/import (JSON) and the autosave system will need to handle the new structure. Backward compatibility: existing saves with no `categories` key load as a single unnamed category preserving all current entries.

---

### 2. Atomic Framework Forge (AFF) Compatible Output

**Status:** Idea — not yet scoped  
**Complexity:** Unknown

Make FFF's generated CSS output (font size classes/variables) directly consumable by Atomic Framework Forge, so the two Jim R Forge plugins interoperate instead of producing independent, disconnected token sets. Needs a scoping pass to define what "compatible" actually means in practice — matching AFF's naming/token conventions, matching its data structure for import, or something else — before this becomes a real spec.

---

### 3. Range Wizard: build the scale from smallest size, largest size and step count

**Status:** Idea, scoped below, not scheduled  
**Complexity:** Medium  
**Source:** Jim, 2026-12-23. The same idea is in Fluid Space Forge's roadmap. Task P-FFF-028.

Today the user picks a base size and ratios, and the table follows. Most people think in end points instead: "my smallest text is 14px on a phone and 16px on a desktop, my biggest heading is 32px on a phone and 64px on a desktop, and I want six sizes." The wizard works backwards from those end points to the ratio and the table.

#### Entry form

A simple form with two panels:

| Panel | Asks for |
|-------|----------|
| **Max viewport** (top) | Smallest font size, largest font size |
| **Min viewport** (bottom) | Smallest font size, largest font size |

Asked once, below both panels: **number of steps** (both columns fill the same rows, so the count is shared) and **steps below medium** (see Naming). Sizes are entered in px or rem, following the plugin's unit switch.

#### Calculation

Each panel is solved separately, giving the min-viewport ratio and the max-viewport ratio:

- **Exact ratio:** r = (largest / smallest)^(1 / (steps − 1)).
- **Best-fit named ratio:** the nearest of the plugin's named ratios (Minor Second 1.067 through Perfect Fourth 1.333).

The wizard shows both and lets the user choose:

- **Named ratio:** keeps the musical ratio. The smallest step stays as entered; the largest lands near the entered value, and the wizard shows the difference.
- **Exact ratio:** hits both end points; the ratio is shown as a custom value. Needed when the exact ratio falls outside the named list. To check: whether FFF's engine already accepts a custom ratio.

Worked example, six steps:

| Viewport | Range | Exact ratio | Nearest named | Named result |
|----------|-------|-------------|---------------|--------------|
| Min | 14 → 32px | 1.180 | Minor Third 1.2 | 14 … 34.8px |
| Max | 16 → 64px | 1.320 | Perfect Fourth 1.333 | 16 … 67.4px |

The wizard then writes the plugin's normal settings (base size, the two ratios) and the step rows. From there the usual table, preview and CSS output take over, so the wizard is a front end and needs no second engine. The base step is medium: smallest × r^(number of steps below medium).

#### Naming

Steps are named outwards from medium:

| Steps | Names |
|-------|-------|
| 3 | small, medium, large |
| 5 | extra small, small, medium, large, extra large |
| 7 | 2xs, xs, s, m, l, xl, 2xl |

**Steps below medium** biases the scale toward the large side, for sites that need many heading sizes and few text sizes. It defaults to the centred value (2 of 5). Example: six steps with 1 below medium gives small, medium, large, extra large, 2xl, 3xl. With an even step count and the default, the extra step goes on the large side (Jim, 2026-12-23). Names follow the current tab's naming scheme (class names, `--fs-*` variables, tags). (Decided 2026-12-23: this field replaces the earlier "bias" idea.)

**Step arrows on the size table:** an up/down arrow pair on the table shifts the whole supplied set one step along the scale, so the user can fine-tune after generating without reopening the wizard. Confirmed by Jim, 2026-12-23:

- The arrows move medium one row.
- The sizes stay; the names re-label. For example, ↑ turns s, m, l, xl, 2xl, 3xl into xs, s, m, l, xl, 2xl.
- Each press updates "steps below medium".

#### Behaviour

- Generating replaces the current table, so the wizard asks first. The JSON export is the way back.
- Later: keep pinned steps (P-FFF-017, P-FFF-018) when the wizard regenerates.
- Viewport widths come from the plugin's existing settings. If FFF and FSF share viewports (P-FSF-004), the two wizards line up.

---

## Completed

| Version | Feature |
|---------|---------|
| 5.4.2 | Rem clamp() scaling fix; Base sizes, Tailwind sizes and panel states saved correctly; documentation corrections |
| 5.4.0 | Project / Customer identification field — labels JSON exports and CSS output headers |
| 5.3.4 | Button wrapping fix; controls row restructure; panel width fixes |
| 5.3.3 | Forge header fixed height; missing CSS variables; About panel overflow fix |
| 5.3.2 | WordPress Plugin Check compliance; I18n ordered placeholders; `$_FILES` sanitization |
| 5.3.1 | CSS variable consolidation; PHP 8.2 minimum; WordPress 6.9 tested |
| 5.2.0 | Skip entries feature — exclude sizes from CSS output while preserving scale progression |
| 4.2.0 | Sample Text panel with interactive viewport slider; separate title/body scaling controls |
| 4.0.3 | Initial public release |
