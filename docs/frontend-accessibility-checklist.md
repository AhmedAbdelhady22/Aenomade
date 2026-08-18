# Frontend accessibility checklist

Use with automated smoke tests in `tests/Feature/AccessibilityTest.php` and manual verification before release.

## Structure

- [ ] One `<h1>` per page; headings do not skip levels without reason
- [ ] Landmarks: `header`, `main`, `footer`, `nav` with accessible names where needed
- [ ] Skip link targets `#main-content`

## Keyboard

- [ ] All interactive controls reachable and operable with keyboard alone
- [ ] Visible `:focus-visible` ring on every focusable control
- [ ] Service explorer tabs support arrow keys and roving tabindex
- [ ] Modal traps focus and closes on Escape

## Forms

- [ ] Every input has a visible `<label for>` or equivalent
- [ ] Errors use `aria-invalid` and `role="alert"`
- [ ] Hints linked with `aria-describedby`

## Motion and visuals

- [ ] `prefers-reduced-motion` disables GSAP, custom cursor, and WebGL
- [ ] Growth Core SVG fallback remains readable without WebGL
- [ ] Muted text meets contrast on dark background (`--color-ink-muted`)

## Screen readers

- [ ] Audit options use `role="radio"` / `aria-checked`
- [ ] Progress bars expose `aria-valuenow` / `aria-valuemax`
- [ ] Decorative visuals marked `aria-hidden="true"`

## Non-negotiable

Essential flows (navigation, contact, audit, plan builder) must never depend on mouse, custom cursor, animation, or WebGL.
