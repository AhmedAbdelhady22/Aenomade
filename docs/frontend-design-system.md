# Frontend design system

Public interface language for AGENCY. Admin (Filament) keeps its own chrome.

Replace the brand name in `config/brand.php` and site settings. Do not restyle components with one-off hex.

## Personality

Bold. Intelligent. Experimental. Premium. Technical.

Avoid generic SaaS cards, heavy gradients, stock photography, and decorative 3D.

## Color

| Token | Hex / value | Use |
| --- | --- | --- |
| `background` | `#08090B` | Page |
| `surface` | `#101216` | Cards, panels |
| `elevated` | `#17191E` | Inputs, raised chrome |
| `ink` | `#F5F5F0` | Primary text |
| `ink-secondary` | `#A7A9AF` | Supporting text |
| `ink-muted` | `#686B72` | Captions |
| `line` | `rgba(255,255,255,0.10)` | Borders |
| `accent` | `#C8FF3D` | CTA, focus, emphasis |
| `accent-hover` | `#D8FF72` | Accent hover |
| `danger` | `#FF6B6B` | Errors |

Lime is strategic. Do not make the whole site green.

## Typography

- **Space Grotesk** (`font-display`): heroes, headings, nav, numbers, buttons
- **Inter** (`font-sans`): body, forms, supporting copy
- **UI monospace** (`type-instrument`): metadata, indexes, diagnostic labels

Utilities: `type-display`, `type-heading`, `type-overline`, `type-instrument`, plus `text-subheading`.

Display type is oversized on purpose. Body stays readable. Lime is reserved for indexes, CTAs, and the growth loop — not gradient text.

The central metaphor is **the growth loop**: BUILD → ATTRACT → CONVERT → GROW. Layout uses numbered index rows (`.index-row`) instead of repeating card grids. The hero Growth Core is a field the type sits in, not a boxed widget.

## Shape

Cards, buttons, and fields are sharp. Do not add large border-radius.

A 72px system grid (`.bg-system-grid`) is available for sections that need structure.

## Motion

| Category | Duration | Use |
| --- | --- | --- |
| Response / micro | 150–250ms | Hover, focus, press |
| UI | 300–500ms | Nav, menus, state |
| Section / reveal | 600–1000ms | `data-reveal` |
| Cinematic | ≤ ~2s | Later phases only, when justified |

GSAP lives in `resources/js/motion/index.js`. Blade does not contain timelines.

`prefers-reduced-motion` disables GSAP and the custom cursor.

## Cursor

Desktop, fine-pointer only. States: `default`, `link`, `view`, `drag`, `explore`.

Set `data-cursor-state` when the default “link” mapping is wrong. The cursor is never required for function.

## Components

Blade components in `resources/views/components/`.

Required states to preserve when editing:

- Button: default, hover, focus, disabled, loading
- Fields: default, focus, error, disabled, hint
- Navigation: initial transparent, scrolled surface, mobile menu, Escape to close
- Modal: overlay, Escape, close control, labelled dialog

Gallery (local/testing only, noindex): `/design-system`. Production returns 404.

Homepage sections live in `resources/views/components/home/`. Growth Core: `<x-growth-core />` with an SVG fallback when WebGL is not used.

## Accessibility

- Semantic landmarks and skip link
- Visible `:focus-visible`
- Labels and `aria-describedby` on fields
- Touch targets at least ~44px on controls
- Essential actions work without mouse, animation, or WebGL
