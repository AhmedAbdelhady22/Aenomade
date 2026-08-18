# Architecture

This is the architecture as it exists today — Laravel MVC with a service layer, Eloquent, Blade, Livewire, and Filament. Do not treat this as a target for extra layers.

## 1. Project overview

AGENCY is a public marketing site plus a growth-audit product. Visitors take an audit, unlock a plan with a lead form, or build a plan directly. Admins manage CRM, content, and audit configuration in Filament at `/admin`.

Business logic lives in `app/Services`. Controllers and Livewire stay thin. There are no repositories, DDD folders, CQRS, or Action classes.

## 2. Request lifecycle

```
HTTP Request
  → routes/web.php
  → Controller or Livewire component
  → Form Request (validation) when writing data
  → Service
  → Eloquent model
  → MySQL
  → Blade view
```

Public POSTs (`/contact`, `/audit`, `/audit/.../lead`, `/plan`) also pass `throttle:public-forms`. Audit and plan **read** routes check `App\Support\GrowthSession` and abort 404 when the session does not own the record.

## 3. Directory structure

| Path | Role |
| --- | --- |
| `app/Http/Controllers` | Thin HTTP entry points. Return views or redirects. |
| `app/Http/Requests` | Validation for public writes. |
| `app/Http/Middleware` | Security headers on every response. |
| `app/Models` | Eloquent models, casts, relations, scopes. |
| `app/Services` | Domain behavior, grouped by area (`Growth`, `Leads`, `Content`, `Seo`, `Settings`, `Admin`). |
| `app/Livewire` | Interactive public UI. Currently `GrowthAudit` (the wizard). |
| `app/Support` | Small cross-cutting helpers (`Brand`, `GrowthSession`, SEO value objects). |
| `app/Policies` | Filament/admin authorization. Almost all admin-only via `AdminOnlyAuthorization`. |
| `app/Filament` | Admin resources, widgets, and form schemas. |
| `app/Observers` | Side effects on Eloquent save/delete (`LeadObserver`, `SiteSettingObserver`). |
| `resources/views` | Blade pages and reusable components. |
| `resources/js` | Vite entry, analytics, motion, cursor, Growth Core. |
| `resources/css` | Tailwind v4 tokens and public styles. |
| `config` | Brand, scoring, plan copy, analytics allow-list, etc. |
| `docs` | Architecture, design system, a11y, production checklist. |

## 4. Business domains

| Domain | Where it lives |
| --- | --- |
| Growth audit | `AuditController`, `Livewire\GrowthAudit`, `GrowthAuditService`, `QuestionFlowService`, `ContradictionService` |
| Scoring | `GrowthScoreService`, `audit_categories.weight`, option `score`, industry `weight_overrides`. Labels via `ScoreLabel`. |
| Recommendations | `RecommendationService` + Filament Recommendation resource |
| Growth plans | `PlanController`, `GrowthPlanService` (`fromAudit`, `fromBuilder`). Never invents pricing. |
| Leads | `ContactLeadService` (`store` from contact, `captureFromAudit` from results) |
| Content | `HomePageService`, `WorkPageService`, `ServicesPageService`, `InsightsPageService` + Filament content resources |
| SEO | `SeoBuilder`, `SitemapBuilder`, `robots.txt` / `sitemap.xml` |
| Settings | `SiteSettingService` (cached) + `SiteSettingObserver` invalidation + `Brand` |

Reserved, not live:

- `ScoringRule` and `AuditOption.skip_category` — not read by the scoring/flow engine. Admin UIs are hidden.
- `Faq` and `Testimonial` — stored and seedable, not rendered on the public site. Filament nav is hidden until a public section is launched.

## 5. Frontend architecture

- **Blade** — all public HTML. Layout: `resources/views/components/layouts/public.blade.php`. Shared `Brand` is injected by a view composer onto the public layout, navigation, footer, logo, and SEO meta — do not call `app(Brand::class)` in those views.
- **Livewire** — audit wizard only (`GrowthAudit`). Ownership is checked on mount, hydrate, and mutations. `QuestionFlowService::catalog()` is memoized for the current request.
- **Alpine** — provided by Livewire. Small client interactions (homepage explorer, nav, accordions).
- **GSAP** — lazy-loaded from `resources/js/motion/index.js` when reveal/radar/result nodes exist.
- **Three.js** — isolated under `resources/js/growth-core/`. Lazy-loaded near the viewport. SVG fallback for mobile, coarse pointers, missing WebGL, and `prefers-reduced-motion`.

`/design-system` is a local/testing gallery (noindex). It returns 404 in production.

Do not put business rules in Blade or JS.

## 6. Authentication and authorization

- Public site is unauthenticated.
- Filament `/admin` uses Laravel session auth. `User::canAccessPanel()` requires `is_admin`.
- `is_admin` is **not** mass-assignable. Assign it in trusted server code (seeder, factory, direct property).
- Policies use `App\Policies\Concerns\AdminOnlyAuthorization`. Admins may manage records; everyone else is denied.
- Visitor audit/plan access is session-bound (`current_audit_id`, `current_plan_id`), not a policy. Unauthorized IDs 404.

## 7. Database architecture

MySQL in local/production; PHPUnit uses in-memory SQLite.

Important shapes:

- UUID primary keys: `audits`, `growth_plans`
- JSON arrays: service `deliverables` / `process`, question `depends_on_value`, case study `visual_work`
- `growth_plans.digital_presence` is `TEXT` (validation max 2000)
- `audit_questions.key` is unique and required in Filament
- Historical migrations are immutable; schema changes are new migrations

## 8. Testing strategy

PHPUnit 11 in `tests/Feature` and `tests/Unit`. `LazilyRefreshDatabase`. Not Pest.

Cover business-critical paths: audit flow, scoring determinism, session ownership, lead capture, plan generation (no invented prices), Filament admin allow/deny, mass-assignment, settings cache invalidation.

Run `php artisan test` before merging. Run Pint on PHP changes.

## 9. Analytics

- Allow-listed events in `config/analytics.php`
- Boot: `resources/js/analytics/index.js` (GA4 + Meta Pixel from env)
- Server can flash `analytics_events` onto the session; Blade emits them
- Do not send PII or secrets to analytics

## 10. Security principles

- CSRF on every form; validate with Form Requests
- Rate-limit public POSTs
- Security headers middleware (`X-Frame-Options`, `nosniff`, Referrer-Policy, Permissions-Policy, HSTS on HTTPS)
- Hide `User.password` and `Audit.ip_hash` from serialization
- `ADMIN_PASSWORD` is required and must be strong outside `local`/`testing`
- Never commit `.env`, API keys, or credentials
- Filament uploads: image MIME, size, generated paths on the public disk

## 11. Where to modify common features

| Change | Start here |
| --- | --- |
| Audit scoring | `GrowthScoreService` |
| Question visibility / skip logic | `QuestionFlowService` + `AuditQuestion` dependencies |
| Audit questions and options | `AuditQuestion` / `AuditOption` models + Filament resources |
| Contradiction handling | `ContradictionService` |
| Recommendations | `RecommendationService` + Filament Recommendation resource |
| Plan generation | `GrowthPlanService` |
| Plan builder page | `PlanController` + `HomePageService::categories()` |
| Session ownership | `App\Support\GrowthSession` |
| Lead from contact form | `ContactLeadService::store` |
| Lead from audit results | `ContactLeadService::captureFromAudit` |
| Homepage explorer / featured work | `HomePageService` |
| SEO titles / JSON-LD | `SeoBuilder` |
| Brand name / contact details | `SiteSettingService` + `Brand` |
| Filament CRM | `app/Filament/Resources/Leads` (and Audits, GrowthPlans) |
| Growth Core visual | `resources/js/growth-core` + `<x-growth-core />` |
| Motion | `resources/js/motion` |
| Design tokens | `resources/css/app.css` |

## 12. Rules for future developers

- Keep controllers thin. Put behavior in an existing service.
- Keep business logic out of Blade, Alpine, and Three.js.
- Do not introduce repositories, DDD, CQRS, extra interfaces, or Action classes without a concrete, repeated need.
- Reuse `GrowthSession` for audit/plan ownership. Do not copy session key reads.
- Admin-only Filament resources should use `AdminOnlyAuthorization`.
- Do not expose secrets, `ip_hash`, or admin passwords in logs or JSON.
- Add tests for business-critical logic and authorization.
- Keep Three.js isolated in `growth-core`. Preserve the accessibility / reduced-motion fallbacks.
- Do not invent client results, prices, or live-crawl claims.
- Do not enable reserved admin UIs (scoring rules, skip_category, FAQ, testimonials) until the public/engine actually uses them.
