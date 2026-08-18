# AGENCY

Premium digital growth platform: website, growth audit, recommendation engine, growth plans, CRM, and CMS.

The brand name is centralized in `config/brand.php` and `site_settings`. Replace `AGENCY` there first — do not hunt through templates.

This repository currently contains **Phase 1–7**: foundation, design system, homepage, core pages, the Growth Audit engine, audit results, growth plan builder, and Filament CRM. Later phases add SEO/analytics and production hardening.

## Stack

- PHP 8.4
- Laravel 13 (current supported release; the original spec named Laravel 12, which has left bug-fix support)
- MySQL / MariaDB
- Blade, Livewire, Alpine.js (via Livewire)
- Tailwind CSS v4
- GSAP (reveal, radar, and a short result sequence; cinematic only on `/audit/results/{id}`)
- Filament 5 admin at `/admin`
- PHPUnit
- Vite

Do not introduce React or Next.js.

## Local setup

1. Clone the repository. Active work lives on phase branches (`feature/phase-04-core-pages`, then later phases).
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

### Environment

| Key | Purpose |
| --- | --- |
| `APP_NAME` / `BRAND_NAME` | Public brand name |
| `DB_*` | MySQL connection |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD` | Seeded Filament user |
| `GA4_MEASUREMENT_ID` | Google Analytics 4 (Phase 8) |
| `META_PIXEL_ID` | Meta Pixel (Phase 8) |

Never commit `.env`, API keys, or credentials. Site settings store public brand/contact values only — not secrets.

Default admin login after seeding:

- URL: `/admin`
- Email: `admin@example.com`
- Password: `password`

Change these before any shared or production environment.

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

## Filament

Panel provider: `app/Providers/Filament/AdminPanelProvider.php`

Path: `/admin`

Phase 1 ships a working login and dashboard shell. Phase 7 adds CRM resources, content management, growth engine configuration, and dashboard metrics.

Resources are grouped in the panel:

- **CRM** — Leads (activities + plans), Audits, Growth Plans (items)
- **Content** — Services, categories, case studies, testimonials, FAQs, blog posts
- **Growth Engine** — Industries, audit questions (options), audit options, scoring rules, recommendations
- **Settings** — Site settings

Dashboard widgets:

- New leads, audits completed, average score, plans generated
- Funnel counts from stored audits/plans/leads (visitors ship in Phase 8)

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

| Score | Label |
| --- | --- |
| 0–39 | Needs Attention |
| 40–69 | Growth Opportunity |
| 70–84 | Strong Foundation |
| 85–100 | Growth Ready |

Services:

- `App\Services\Growth\GrowthAuditService` — start, answer, skip, complete
- `App\Services\Growth\QuestionFlowService` — conditional visibility
- `App\Services\Growth\ContradictionService` — clarification instead of silent conflicts
- `App\Services\Growth\GrowthScoreService` — category + overall + confidence
- `App\Services\Growth\RecommendationService` — priority-ranked opportunities
- `App\Services\Growth\GrowthPlanService` — audit and builder plans; never invents pricing
- `App\Services\Growth\AuditDiagnosisService` — strongest area, opportunity, risk

## Animation architecture

GSAP + ScrollTrigger boot from `resources/js/motion/index.js`.

Motion categories: **reveal**, **transform**, **response**.

`prefers-reduced-motion` disables GSAP, the desktop custom cursor, and the WebGL Growth Core. Essential UI never depends on animation, WebGL, or the cursor.

Desktop cursor: `resources/js/cursor/index.js`. States: default, link, view, drag, explore.

## 3D architecture

`<x-growth-core />` is the reusable signature visual.

- Loader: `resources/js/growth-core/index.js` — lazy-loads Three.js near the viewport
- Scene: `resources/js/growth-core/scene.js` — nodes, connections, and traffic particles (not a globe or blob)
- Quality: high on desktop, medium on tablet, SVG fallback on mobile, coarse pointers, missing WebGL, and `prefers-reduced-motion`
- States: `idle`, `hover`, `scroll`, `audit`, `success`, `loading`
- Rendering pauses when the canvas leaves the viewport

Three.js is a dynamic `import()` so it does not block first paint.

## Frontend

- Layout: `resources/views/components/layouts/public.blade.php`
- Tokens: `resources/css/app.css` (`@theme`)
- Design system: `docs/frontend-design-system.md`
- Gallery (noindex): `/design-system`
- Fonts: Space Grotesk (display) and Inter (body) via Bunny through Vite
- Alpine: provided by Livewire on the public layout
- Reusable Blade components live in `resources/views/components/`

The homepage at `/` is the Phase 3 experience. Phase 4 adds crawlable core pages:

- `/work`, `/work/{slug}` — case studies (demo content labeled)
- `/services`, `/services/{slug}` — service catalog
- `/process`, `/about`, `/insights`, `/insights/{slug}`, `/contact`
- `/audit`, `/audit/{id}`, `/audit/results/{id}` — growth audit and score
- `/plan`, `/plan/{id}` — growth plan builder (custom strategy; no invented prices)

Content is database-driven via content services. Do not invent client results.

## Git workflow

```
main
feature/phase-01-foundation
feature/phase-02-design-system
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
```

PHPUnit uses an in-memory SQLite database (`phpunit.xml`). Local `.env` uses MySQL.

## Deployment notes

- Document root: `public/`
- Run `composer install --no-dev --optimize-autoloader`
- Run `npm run build`
- Run `php artisan migrate --force`
- Cache config/routes/views only after secrets are injected by the host
- Do not deploy `.env` from git

## Phase status

Phase 7 Filament admin and CRM is in progress on `feature/phase-07-filament-crm`. Later phases must not be started until this branch is accepted.
