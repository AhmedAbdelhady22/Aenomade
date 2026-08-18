# Production checklist

Use this before staging or production deploys. Automated coverage lives in `tests/Feature/ProductionReadinessTest.php`.

## Pre-deploy QA

Run locally with a production-like build:

```bash
composer install
npm ci
npm run build
php artisan migrate --force
php artisan db:seed
php artisan test
vendor/bin/pint --dirty
```

Manual checks:

- [ ] Homepage answers **what AGENCY does**, **why it matters**, and **what to do next**
- [ ] Growth audit completes without email; results stay session-scoped
- [ ] Plan builder never shows invented pricing
- [ ] Contact form validates server-side and rate-limits
- [ ] Filament admin login works; non-admins are blocked
- [ ] Demo case studies are labeled; no invented client results
- [ ] Keyboard navigation works on nav, explorer tabs, audit wizard, and forms
- [ ] `prefers-reduced-motion` disables GSAP, cursor, and WebGL
- [ ] `/robots.txt` and `/sitemap.xml` return expected URLs
- [ ] Analytics IDs load only from env when configured

## Environment

Set on the host (never commit `.env`):

| Variable | Production guidance |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | Canonical HTTPS URL |
| `APP_KEY` | Unique per environment |
| `SESSION_SECURE_COOKIE` | `true` on HTTPS |
| `SESSION_ENCRYPT` | `true` recommended |
| `LOG_LEVEL` | `warning` or `error` |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD` | Required. `ADMIN_PASSWORD` must be at least 12 characters and not a common default; seeding refuses to run otherwise. |
| `GA4_MEASUREMENT_ID` / `META_PIXEL_ID` | Set when measurement is approved |
| `SEO_DEFAULT_IMAGE` | Absolute or public path for OG fallback |
| `SEO_TWITTER_HANDLE` | Optional `@handle` |

If the app sits behind a reverse proxy or load balancer, configure trusted proxies in `bootstrap/app.php` so HTTPS and client IPs are detected correctly.

## Deploy steps

1. Point the web server document root to `public/`.
2. Install dependencies:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

3. Run migrations:

```bash
php artisan migrate --force
```

4. Cache only after secrets are present on the server:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

5. Ensure `storage/` and `bootstrap/cache/` are writable.
6. Queue worker (if used): `php artisan queue:work --stop-when-empty` or a supervisor process.
7. Verify `/up` returns 200.

## Post-deploy smoke

- [ ] `/`, `/services`, `/contact`, `/audit`, `/plan`
- [ ] `/admin/login`
- [ ] `/robots.txt`, `/sitemap.xml`
- [ ] Submit test lead in staging only; confirm it appears in Filament
- [ ] Confirm security headers on HTML responses
- [ ] Confirm no secrets in page source or public repos

## Quality bar

Do not ship because tests pass alone. Each major surface should hold up on:

**Function · Design · UX · Performance · Accessibility · Security · SEO · Maintainability · Conversion**

See also `docs/frontend-accessibility-checklist.md` and `docs/frontend-design-system.md`.

## Rollback

- Redeploy the previous release artifact or git tag.
- Run `php artisan migrate:rollback --step=1` only when the release migration is reversible and safe for live data.
- Never run `migrate:fresh` on production.
