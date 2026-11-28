# Website structure and code flow

The current database-driven page layouts, menus, and admin editing workflow are
documented in [WEBSITE_CMS.md](WEBSITE_CMS.md). Public page content now uses saved
`pages.content_json.blocks`; the notes below also describe the retained legacy
controllers, models, and templates.

This project is a Laravel 12 CMS for Vihaan Overseas, using PHP 8.2+, Eloquent,
MySQL as the configured runtime database, Blade, Tailwind CSS, Alpine.js, and Vite.
This is a source-level architecture review, not an exhaustive security audit.
The updated findings, admin permission matrix, schema inventory and remote
connection result are in [WEBSITE_REVIEW.md](WEBSITE_REVIEW.md).

## Request lifecycle

```text
Browser -> public/index.php -> Composer autoloader -> bootstrap/app.php
        -> web middleware (sessions, CSRF, security headers, redirect rules)
        -> routes/web.php -> controller -> Eloquent models/database
        -> Blade page + layout -> HTML response
```

`public/index.php` is the HTTP entry point. `artisan` is the CLI entry point.
`bootstrap/app.php` registers web/console routes, `/up`, custom middleware, the
`role` alias, and the admin login redirect for unauthenticated requests.

## Public page flow

- `/` calls `PageController::home()`, which loads the `home` page, active sections,
  and SEO metadata. Guests can view it only when published and due; editors can
  preview it. It generates a captcha and renders `pages.managed` when saved blocks
  exist, otherwise `pages.home`. When no homepage record exists in a working CMS
  database, the designed homepage still renders using default SEO metadata.
- `/{slug}` is the final catch-all route. `PageController::show()` loads the page
  and relationships. Guests see only published pages whose publication date has
  arrived; editors can preview drafts. Missing pages return 404.
- The controller selects `resources/views/pages/{template}.blade.php`, falling
  back to `pages.default`. Templates extend `layouts/public.blade.php`.
- `SeoService` builds metadata, canonical links, social metadata and JSON-LD.
  Nonproduction environments receive `noindex, nofollow` metadata.
- The public layout supplies navigation, footer, and Vite assets. Specialized
  templates implement home, about, services, country, MBBS, coaching, contact,
  and legal pages. The default template renders section titles and content.
- The redesigned homepage uses `layouts/home.blade.php` and `resources/css/home.css`.
  It includes responsive navigation, destination browsing, a counselling form,
  services, coaching, existing student reviews, and native expandable FAQs.
  Country links prefill the form through `?country=...`; validation errors retain
  the user's previous selection. Alpine handles the carousel, menu and captcha.
- `/sitemap.xml` and `/robots.txt` call the public SEO controller and service.

## Inquiry flow

`components/consultation-form.blade.php` posts to `/inquiries`. The controller
checks the honeypot, limits attempts per IP, validates fields, verifies the
session captcha, sanitizes text, and stores an `Inquiry`. It returns JSON for
JSON requests or redirects back with a success message. Admin inquiry tools
provide filtering, updates, deletion and CSV export.

## Admin flow

`/admin/login` -> credential validation -> login rate limit -> session
authentication -> active-account check -> session regeneration -> dashboard.
Protected routes require `auth`; feature groups additionally use `CheckRole`.
Roles are `super_admin`, `admin`, `editor`, and `seo_manager`.

| Feature | Main controller(s) | Persistence |
| --- | --- | --- |
| Page content and publishing | Admin PageController | Page, SeoMeta |
| Sections and ordering | PageSectionController | PageSection |
| Revision snapshots and restore | PageController, PageRevisionController | PageRevision |
| Media uploads and metadata | MediaController | MediaFile, public storage |
| Navigation | NavigationMenuController | NavigationMenu, NavigationMenuItem |
| Global settings | SettingController | SiteSetting, cached settings |
| SEO and diagnostics | Admin SeoController, SeoService | SeoMeta, SiteSetting |
| Redirect rules | RedirectController, HandleRedirects | RedirectRule |
| Leads | Admin InquiryController | Inquiry |
| Accounts | UserController | User |
| Audit history | AuditLogController | AuditLog |

Page updates snapshot the current page, SEO and sections before saving changes.
SiteSetting reads are cached; setting updates invalidate that cache.

## Files and directories

| Location | Purpose |
| --- | --- |
| app/Http/Controllers | Public and admin request handling |
| app/Http/Middleware | Role checks, redirects, response security headers |
| app/Models | Database entities, relationships, query scopes |
| app/Services | SEO generation/diagnostics and captcha logic |
| routes/web.php | Public, authentication and admin URL mapping |
| routes/console.php | Console route definitions |
| config | Application, database, sessions, mail, storage and other configuration |
| database/migrations | Schema, indexes and relationships |
| database/seeders | Initial CMS content, navigation, settings and accounts |
| resources/views | Blade layouts, pages, admin screens and components |
| resources/css, resources/js | Tailwind styles, Alpine and JavaScript entry points |
| public | Web document root, assets and compiled frontend output |
| storage | Runtime logs, caches, compiled views and uploaded files |
| tests | PHPUnit unit and feature coverage |
| vendor, node_modules | Installed Composer and npm dependencies |
| vihaanovers | Additional image asset directory outside the web document root |
| composer.json, composer.lock | PHP dependencies and development scripts |
| package.json, package-lock.json, vite.config.js | Frontend dependencies and build configuration |
| .env | Runtime configuration; currently selects remote Hostinger MySQL; contains secrets |
| .env.example | Production-oriented configuration template |
| phpunit.xml | Test configuration using an in-memory SQLite database |
| HOSTINGER_DEPLOYMENT.md | Hosting deployment instructions |

## Local port configuration

`.env` now sets `APP_URL=http://127.0.0.1:8001` and `SERVER_PORT=8001`.
`APP_URL` controls generated URLs; `SERVER_PORT` controls Artisan's default
listening port. An explicit `--port` option overrides the environment default.

```sh
php artisan config:clear
php artisan serve --host=127.0.0.1 --port=8001
```

Vite is a separate frontend asset server; its port does not determine the PHP
website port. Existing manually stored canonical URLs are not rewritten by
changing `APP_URL`.

## Verification and observations (26 October 2026)

- `php vendor/bin/phpunit --configuration phpunit.xml`: 79 tests passed,
  1,109 assertions, using SQLite in memory.
- Deployment shell harness: 14 scenarios passed. Committed Vite asset validation
  and Bash syntax validation also passed.
- `home()` now checks `isPublished()`; `show()` applies the published query scope
  for guests. Both enforce publication timing. Editor preview checks roles.
- Tests cover the homepage fallback when there is no `home` record in a working
  CMS schema. This does not provide a fallback for an unreachable database or
  missing tables.
- Original local database credentials are commented in `.env`; the active values
  select the supplied Hostinger database. The Laravel configuration cache was
  cleared. Passwords remain outside version control.
- The remote migration command was attempted but failed with MySQL error 1045
  (access denied). IPv4 and IPv6 retries also failed. No remote schema/data was
  changed; current migration status and CMS content could not be inspected.
- The replacement restaurant-database login later succeeded. That account is
  restricted to its populated restaurant database; creating a separate
  `u881794817_vihano` database failed with error 1044. Its existing 32 tables were
  left unchanged. The replacement project connection requires a database/user
  created through Hostinger Databases Management before migrations can proceed.
- Automated test success does not establish remote MySQL connectivity or confirm
  that the remote database contains administrator accounts and website content.
