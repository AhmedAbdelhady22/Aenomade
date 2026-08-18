# AGENCY

Premium digital growth platform: website, growth audit, recommendation engine, growth plans, CRM, and CMS.

The brand name is centralized in `config/brand.php` and `site_settings`. Replace `AGENCY` there first — do not hunt through templates.

This repository ships **Phases 1–9**: foundation through SEO, analytics, and production hardening. Phase 10 adds final QA and deployment readiness on `feature/phase-10-final-qa`.

## Stack

- PHP 8.4
- Laravel 13 (current supported release; the original spec named Laravel 12, which has left bug-fix support)
- MySQL / MariaDB
- Blade, Livewire, Alpine.js (via Livewire)
- Tailwind CSS v4
- GSAP (lazy-loaded for reveal, radar, and result sequences)
- Three.js Growth Core (lazy-loaded with SVG fallback)
- Filament 5 admin at `/admin`
- PHPUnit
- Vite

Do not introduce React or Next.js.

## Local setup

1. Clone the repository. Phase branches merge in order; active release prep lives on `feature/phase-10-final-qa`.
2. Copy environment config:

```bash
cp .env.example .env
```

3. Create the database `the_agency` in MySQL/MariaDB (XAMPP: start MySQL, then).

```sql
CREATE DATABASE the_agency CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

4. Install PHP and Node dependencies:

```bash
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed
npm run build
```

5. Serve the app:

```bash
php artisan serve
```

Or use Apache/XAMPP with the document root pointing at `public/`.

Health check: `/up`

### Environment

| Key | Purpose |
| --- | --- |
| `APP_NAME` / `BRAND_NAME` | Public brand name |
| `APP_URL` | Canonical base URL for SEO and links |
| `DB_*` | MySQL connection |
| `SESSION_SECURE_COOKIE` | Set `true` in HTTPS production |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD` | Seeded Filament user |
| `GA4_MEASUREMENT_ID` | Google Analytics 4 (optional) |
| `META_PIXEL_ID` | Meta Pixel (optional) |
| `SEO_DEFAULT_IMAGE` | Default Open Graph image |
| `SEO_TWITTER_HANDLE` | Twitter/X site handle |

Never commit `.env`, API keys, or credentials. Site settings store public brand/contact values only — not secrets.

### Admin seeding

| Environment | `ADMIN_PASSWORD` |
| --- | --- |
| `local` / `testing` | Optional. Falls back to `password` for local development only. |
| Any other environment | Required. Must be at least 12 characters and not a common default (`password`, `admin`, `123456`, `secret`). Seeding refuses to run otherwise. |

Default local Filament login after seeding:

- URL: `/admin`
- Email: `admin@example.com` (or `ADMIN_EMAIL`)
- Password: `ADMIN_PASSWORD`, or `password` in local/testing only

Never use the local fallback in staging or production. The seeder assigns `is_admin` through trusted server-side assignment — it is not mass-assignable.

### Admin configuration that is not live

The scoring engine uses option scores, question weights, category weights, industry overrides, and question dependency rules (`depends_on_*`).

These stored fields are **not** read by `GrowthScoreService` or `QuestionFlowService`:

- `scoring_rules` — reserved for a future overlay. The Filament Scoring Rules resource is hidden and inaccessible so it cannot be mistaken for a live control.
- `audit_options.skip_category` — reserved. Question skipping today uses dependency rules, not this flag. The toggle is hidden from option forms.

FAQ and Testimonial models are **reserved content**. They are seeded and editable, but the public site does not render them. Their Filament navigation entries are hidden until a public FAQ or social-proof section is intentionally launched.

Do not re-enable those UIs until the engine or public pages actually consume the data.

## Database

Migrations live in `database/migrations`. Run:

```bash
php artisan migrate
php artisan db:seed
```

Do not run `migrate:fresh` against any environment that holds real data.

### Seeders

`DatabaseSeeder` runs:

- `AdminUserSeeder`
- `SiteSettingSeeder`
- `IndustrySeeder`
- `ServiceSeeder` (BUILD / ATTRACT / CONVERT / GROW)
- `AuditCategorySeeder` (weighted categories + sample questions)
- `DemoContentSeeder` (clearly labeled demo case study / testimonial)
- `BlogPostSeeder`

## Public routes

| Route | Purpose |
| --- | --- |
| `/` | Homepage + Growth Core |
| `/work`, `/work/{slug}` | Case studies (demo labeled) |
| `/services`, `/services/{slug}` | Service catalog |
| `/process`, `/about` | Positioning and process |
| `/insights`, `/insights/{slug}` | Blog / insights |
| `/contact` | Lead form |
| `/audit` | Growth audit entry |
| `/audit/{id}` | Audit wizard (session-scoped) |
| `/audit/results/{id}` | Score + gated full report |
| `/plan`, `/plan/{id}` | Plan builder + result (session-scoped) |
| `/robots.txt`, `/sitemap.xml` | SEO |
| `/design-system` | Internal gallery (noindex) |

## Filament

Panel provider: `app/Providers/Filament/AdminPanelProvider.php`

Path: `/admin`

Resources are grouped in the panel:

- **CRM** — Leads (activities + plans), Audits, Growth Plans (items)
- **Content** — Services, categories, case studies, blog posts. FAQs and testimonials are reserved (hidden from nav; not on the public site).
- **Growth Engine** — Industries, audit questions (options), audit options, recommendations. Scoring rules exist but are hidden.
- **Settings** — Site settings

Dashboard widgets: new leads, audits completed, average score, plans generated, funnel counts.

## Brand configuration

- Defaults: `config/brand.php`
- Runtime overrides: `site_settings` via `SiteSettingService`
- Helper: `App\Support\Brand`

## Scoring architecture

Defaults are in `config/scoring.php`. Category weights are also stored on `audit_categories` so they can change in admin later.

Score labels (deterministic):

| Score | Label |
| --- | --- |
| 0–39 | Needs Attention |
| 40–69 | Growth Opportunity |
| 70–84 | Strong Foundation |
| 85–100 | Growth Ready |

The audit engine lives on `/audit`. Questions, weights, and recommendations are database-driven. Scoring is deterministic.

Services:

- `App\Services\Growth\GrowthAuditService` — start, answer, skip, complete
- `App\Services\Growth\QuestionFlowService` — conditional visibility
- `App\Services\Growth\ContradictionService` — clarification instead of silent conflicts
- `App\Services\Growth\GrowthScoreService` — category + overall + confidence
- `App\Services\Growth\RecommendationService` — priority-ranked opportunities
- `App\Services\Growth\GrowthPlanService` — audit and builder plans; never invents pricing
- `App\Services\Growth\AuditDiagnosisService` — strongest area, opportunity, risk

## SEO and analytics

- `App\Services\Seo\SeoBuilder` — titles, canonical URLs, Open Graph, JSON-LD
- `/robots.txt`, `/sitemap.xml` — crawlable static + published content
- `config/analytics.php` — allow-listed funnel events
- GA4 + Meta Pixel boot from env only (`resources/js/analytics/index.js`)

## Security

- CSRF on all forms; server-side Form Requests
- Rate limiting on public POST routes (`throttle:public-forms`)
- Admin policies via Filament; non-admins forbidden
- Session-scoped audit/plan access (`App\Support\GrowthSession`)
- Security headers middleware on all responses
- Hardened Filament image uploads (type, size, public disk)

## Animation architecture

GSAP + ScrollTrigger load from `resources/js/motion/index.js` only when reveal/radar/result nodes exist.

Motion categories: **reveal**, **transform**, **response**.

`prefers-reduced-motion` disables GSAP, the desktop custom cursor, and the WebGL Growth Core. Essential UI never depends on animation, WebGL, or the cursor.

Desktop cursor: `resources/js/cursor/index.js`. States: default, link, view, drag, explore.

## 3D architecture

`<x-growth-core />` is the reusable signature visual.

- Loader: `resources/js/growth-core/index.js` — lazy-loads Three.js near the viewport
- Scene: `resources/js/growth-core/scene.js` — nodes, connections, and traffic particles
- Quality: high on desktop, medium on tablet, SVG fallback on mobile, coarse pointers, missing WebGL, and `prefers-reduced-motion`
- States: `idle`, `hover`, `scroll`, `audit`, `success`, `loading`
- Rendering pauses when the canvas leaves the viewport

Three.js is a dynamic `import()` so it does not block first paint.

## Frontend

- Layout: `resources/views/components/layouts/public.blade.php`
- Tokens: `resources/css/app.css` (`@theme`)
- Design system: `docs/frontend-design-system.md`
- Accessibility checklist: `docs/frontend-accessibility-checklist.md`
- Architecture: `docs/ARCHITECTURE.md`
- Production checklist: `docs/production-checklist.md`
- Gallery (noindex): `/design-system`
- Fonts: Space Grotesk (display) and Inter (body) via Bunny through Vite
- Reusable Blade components live in `resources/views/components/`

Content is database-driven via content services. Do not invent client results.

## Git workflow

```
main
feature/phase-01-foundation
...
feature/phase-10-final-qa
```

Never commit to `main` directly. Never force-push. Never merge a phase into `main` unless asked.

Conventional commits, for example:

```
feat: build phase 1 foundation
```

## Tests and formatting

```bash
php artisan test
vendor/bin/pint --dirty
npm run build
npm run lighthouse:local   # optional; requires local server + @lhci/cli
```

PHPUnit uses an in-memory SQLite database (`phpunit.xml`). Local `.env` uses MySQL.

Production readiness smoke tests: `tests/Feature/ProductionReadinessTest.php`

## Deployment

See `docs/production-checklist.md` for the full pre/post deploy checklist.

Summary:

- Document root: `public/`
- Run `composer install --no-dev --optimize-autoloader`
- Run `npm ci && npm run build`
- Run `php artisan migrate --force`
- Cache config/routes/views only after secrets are injected by the host
- Set `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, and rotate admin credentials
- Do not deploy `.env` from git

## Phase status

| Phase | Scope | Branch |
| --- | --- | --- |
| 1–5 | Foundation → Growth Audit engine | merged on phase branches |
| 6 | Audit results + growth plan | `feature/phase-06-results-plan` |
| 7 | Filament admin + CRM | `feature/phase-07-filament-crm` |
| 8 | SEO + analytics | `feature/phase-08-seo-analytics` |
| 9 | Performance, security, accessibility | `feature/phase-09-a11y-perf-security` |
| 10 | Final QA + production prep | `feature/phase-10-final-qa` |
