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

## Completed

| Version | Feature |
|---------|---------|
| 5.4.0 | Project / Customer identification field — labels JSON exports and CSS output headers |
| 5.3.4 | Button wrapping fix; controls row restructure; panel width fixes |
| 5.3.3 | Forge header fixed height; missing CSS variables; About panel overflow fix |
| 5.3.2 | WordPress Plugin Check compliance; I18n ordered placeholders; `$_FILES` sanitization |
| 5.3.1 | CSS variable consolidation; PHP 8.2 minimum; WordPress 6.9 tested |
| 5.2.0 | Skip entries feature — exclude sizes from CSS output while preserving scale progression |
| 4.2.0 | Sample Text panel with interactive viewport slider; separate title/body scaling controls |
| 4.0.3 | Initial public release |
