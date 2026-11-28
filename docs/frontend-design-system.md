# Frontend design system

Public interface language for AGENCY. Admin (Filament) keeps its own chrome.

Replace the brand name in `config/brand.php` and site settings. Do not restyle components with one-off hex.

## Personality

Editorial. Human. Precise. Expensive. A paper studio, not a neon dashboard.

Avoid generic SaaS cards, lime-on-black “AI agency” chrome, heavy gradients, and decorative 3D.

## Color

| Token | Hex / value | Use |
| --- | --- | --- |
| `background` | `#F2EBE1` | Page |
| `surface` | `#E8DFD2` | Quiet panels |
| `elevated` | `#FFF8EE` | Raised surfaces, never form fields |
| `ink` | `#1A1714` | Primary text, primary buttons, 3D |
| `ink-secondary` | `#5E574E` | Supporting text |
| `ink-muted` | `#8D867B` | Captions |
| `line` | `rgba(26,23,20,0.14)` | Hairlines |
| `accent` | `#D24A2C` | Rare emphasis, lock state |
| `accent-hover` | `#B83D23` | Accent hover |
| `danger` | `#B42318` | Errors |

Oxide is rare. Primary actions are ink on paper. Do not wash the site in accent.

## Typography

- **Fraunces** (`font-display`): heroes, titles, logo, nav. Italic is part of the voice.
- **Inter** (`font-sans`): body, forms, buttons
- **UI monospace** (`type-instrument`): indexes and scan labels only

Utilities: `type-display`, `type-heading`, `type-overline`, `type-instrument`, plus `text-subheading`.

The metaphor is **Signal Lock**: noise becomes a readable operating system. The Growth Core is four incomplete axes plus a scanning line — not a torus.

## Shape

Sharp corners. Hairlines. No glass.

## Motion

| Category | Duration | Use |
| --- | --- | --- |
| Response / micro | 150–250ms | Hover, focus, press |
| UI | 300–500ms | Nav, menus, state, service tabs |
| Section / reveal | 900–1250ms | `data-reveal` clip/shift |
| Scene | ≤ ~1.6s | Hero lock, audit |

GSAP lives in `resources/js/motion/index.js`. Work pages stay mostly still.

The first visit in a session shows a paper intro (`data-intro`): a scan line locks Build → Attract → Convert → Grow in under a second, then the overlay clips away. `prefers-reduced-motion`, JavaScript off, and later pages in the same session skip it. Heavy motion (GSAP, Lenis, the paper field) waits until that overlay is gone or the main thread is idle.

`prefers-reduced-motion` disables GSAP and the custom cursor.

## Cursor

Desktop, fine-pointer only. Ink dot with mix-blend. Never required for function.

## Components

Blade components in `resources/views/components/`.

Forms sit on the paper: `.control` is an underline field, not a filled box. Labels stay above the writing line. Checkboxes (`.control-check`) are index rows with a sharp mark, never native OS boxes.

Gallery (local/testing only, noindex): `/design-system`. Production returns 404.

## Accessibility

- Semantic landmarks and skip link
- Visible `:focus-visible`
- Labels and `aria-describedby` on fields
- Touch targets at least ~44px on controls
- Essential actions work without mouse, animation, or WebGL
