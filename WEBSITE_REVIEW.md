# Website and admin code review

Reviewed on 26 October 2026. This report covers application-owned controllers, middleware, models, services, database definitions and seeders, public/admin rendering paths, frontend entry points, tests, and deployment tools. Third-party dependency internals were not audited. This review updates the earlier findings against the current checkout. The requested database configuration was changed separately; application behavior was not changed.

**Overall assessment**

This is a Laravel 12 education consultancy website with a custom CMS. PHP requires 8.2 or later; Blade renders HTML on the server, Tailwind provides utilities, Alpine handles interactive elements, and Vite builds assets. Eloquent supports the configured SQL database. Tests run against SQLite in memory; the deployment documentation targets MySQL/MariaDB and Hostinger.

The main public and administrative paths are implemented and the existing suite passes. However, authorization inconsistencies, unsafe reseeding, incomplete restoration, and media handling defects mean that passing tests should not be interpreted as production readiness.

**Source map**

| Location | Current inventory and responsibility |
|---|---|
| `app/Http/Controllers` | 19 files: public pages, SEO, CAPTCHA and inquiries; admin authentication, dashboard, pages/content/sections/revisions, media, menus, settings, SEO, redirects, inquiries, users and audit history; base controller |
| `app/Models` | 12 Eloquent entities, including users and the CMS records listed below |
| `app/Services` | 3 services: `Website` for shared rendering/URL helpers, `SeoService` for metadata and diagnostics, `CaptchaService` for session-backed verification |
| `app/Http/Middleware` | Role checks, configured redirects and security response headers |
| `routes/web.php`, `bootstrap/app.php` | 65 application routes from `route:list --except-vendor`, plus Laravel's health route; middleware registration and guest redirects |
| `database` | 4 migrations, 13 seeders and 12 installation-content definition files |
| `resources` | 91 Blade files, including 47 block partials; 11 CSS files and 2 JavaScript entry/support files |
| `deployment`, `deploy.sh` | Environment/build/database validation and Hostinger release orchestration |
| `tests` | Website/admin feature coverage, deployment unit checks and Node-based deployment harnesses |

`vendor` and `node_modules` contain installed dependencies. `public` is the web document root; `storage` holds uploads and runtime files. The `vihaanovers` directory contains additional source assets outside the web root. See [CODE_FLOW.md](CODE_FLOW.md) for the directory-level guide and [WEBSITE_CMS.md](WEBSITE_CMS.md) for editor instructions.

**Request and rendering flow**

```mermaid
flowchart TD
    A[Browser request] --> B[public/index.php]
    B --> C[bootstrap/app.php and Laravel web middleware]
    C --> D[SecurityHeaders and HandleRedirects]
    D --> E[routes/web.php]
    E --> F[Public PageController]
    F --> G[Page with activeSections and SEO]
    G --> H[Publication and preview checks]
    H --> I[SeoService and CaptchaService]
    I --> J[Managed blocks or legacy page template]
    J --> K[layouts.home]
    K --> L[Website view data, header, footer, Vite assets]
    E --> M[Admin authentication and role middleware]
    M --> N[Admin controller]
    N --> O[Validation and database changes]
    O --> P[Revisions where implemented and AuditLog]
```

Real static files can bypass Laravel through the web server. This distinction matters for robots.txt and image availability.

1. `public/index.php` loads Composer and boots the application.
2. `bootstrap/app.php` registers routes, appends security and redirect middleware, registers the `role` middleware alias, and directs guests to `/admin/login`.
3. `routes/web.php` registers utility and admin routes first. `/` and the catch-all `/{slug}` come last, allowing nested slugs such as `/study-abroad/usa`. Explicit coaching redirects take precedence: `/coaching/online/{course?}` sends visitors to the external coaching site, and older coaching URLs redirect to the offline pages.
4. Public `PageController` loads page content, active sections, and SEO. Guests receive published pages whose publication time has arrived. Editors and administrators may preview drafts.
5. `SeoService` produces metadata and structured data. `CaptchaService` creates a session-backed verification image.
6. Managed pages iterate `content_json.blocks` and include an allowlisted block template. Other pages use a selected legacy template, falling back to `pages.default`.
7. `AppServiceProvider` supplies shared website data to `layouts.home` and `pages.managed`. `Website::viewData()` reads settings, published pages, and menus, builds a three-level menu tree, and removes local menu destinations absent from published pages.
8. `layouts.home` outputs the document head, header, notices, content, footer, and WhatsApp link. `layouts.public` includes this layout for older pages.

**Public website coverage**

`database/content/website.php` defines 43 managed pages: home, about, a study-abroad landing page and 11 country pages, online/offline coaching pages, services and seven service detail pages, medical destinations and their landing page, knowledge-center resources, and contact. The legacy seeder also creates pages including privacy policy and terms and conditions.

`Website::BLOCKS` currently allows 46 managed block types. These include general page content and specialized country guides, coaching, spoken English, medical, service, knowledge-document and homepage-service blocks. Their templates live under `resources/views/website/blocks/`. Specialized seeders apply the newer designs after the base installation definitions.

Desktop navigation includes dropdowns and a country mega menu. Mobile navigation uses expandable details. Alpine also handles search visibility, destination carousel movement, CAPTCHA refresh, and administrative form interactions. Search queries published page titles only; it does not search full content.

Accessibility measures in the code include a skip link, navigation labels, form labels, keyboard escape handling, visible carousel item tab order, and native FAQ details. Browser-based checks of focus behavior, contrast, layout, and screen-reader output were not performed.

**The two content systems**

| System | Storage | Editor | Rendering |
|---|---|---|---|
| Current managed pages | `pages.content_json.blocks` | `PageContentController`, visual fields or JSON | `pages.managed` and `website.blocks.*` |
| Legacy pages | `page_sections.data` and template-specific JSON | `PageSectionController` and page settings | `pages.home`, `about`, `country`, `service`, `mbbs`, `coaching`, `contact`, `legal`, `default` |

Managed content saves validate block types, some field shapes, URLs, and image path prefixes. They create a revision and update the page inside a transaction. Saving content also sets the template to `managed`; on a published page, changes become public immediately.

The content-save path is `/admin/pages/{page}/content` -> `PageContentController::update()` -> field/JSON and block validation -> transaction containing `PageRevision`, `Page` update and `AuditLog` -> redirect back. The next public request reads the saved blocks. A separate page-settings form changes the title, slug, publishing date, template and SEO. Those metadata writes do not share the content editor's transaction.

The visual editor edits existing fields and visibility. Adding, removing, or reordering blocks and list entries requires the advanced JSON editor. This is a structured form editor rather than a drag-and-drop page builder.

Legacy section editing redirects managed pages to the content editor. However, several supporting features still inspect only legacy sections, which creates the restoration and media-reference gaps below.

**Admin panel flow and permissions**

Login is at `/admin/login`. `AuthController` validates credentials, applies a five-failure limit per email/IP per minute, checks whether the account is active, regenerates the session, records the login, and redirects to the intended page. Logout invalidates the session and regenerates the CSRF token.

Most admin modules have both `auth` and role middleware. The dashboard has only `auth`.

| Module | Super admin | Admin | Editor | SEO manager |
|---|---|---|---|---|
| Dashboard | Yes | Yes | Yes | Yes |
| Pages, content, sections, revisions | Yes | Yes | Yes | No |
| Media | Yes | Yes | Yes | No |
| Menus and global settings | Yes | Yes | No | No |
| SEO defaults and diagnostics | Yes | Yes | No | Yes |
| Redirects | Yes | Yes | No | Yes |
| Inquiry management and CSV export | Yes | Yes | Yes | No |
| User management | Yes | No | No | No |
| Dedicated audit-log page | Yes | Yes | No | No |

Page administration supports create, edit, publish/draft toggle, duplicate, delete, content editing, and revision restoration. Page settings also contain per-page SEO settings; these routes exclude SEO managers. The home page cannot be deleted, but its slug can be changed.

Menus support parent selection, ordering, active state, link targets, and cycle/depth validation. Settings edit existing non-system keys. Media supports uploads, search/filtering, metadata update endpoints, and deletion. Leads support search, status changes, notes, deletion, and CSV export. Audit logs record many administrative actions and login events.

| Admin URL | Controller and main data flow |
|---|---|
| `/admin/dashboard` | `DashboardController`: page/lead/media/redirect counts, recent inquiries/audit activity, SEO diagnostics |
| `/admin/pages` | `PageController`: page lifecycle and per-page SEO; `PageContentController`: managed JSON; `PageSectionController`: legacy sections; `PageRevisionController`: history and restore |
| `/admin/media` | `MediaController`: validated upload -> public filesystem -> `MediaFile` -> audit record |
| `/admin/menus` | `NavigationMenuController`: menu items and hierarchy -> `Website::viewData()` -> shared header/footer |
| `/admin/settings` | `SettingController`: existing non-system keys -> `SiteSetting` -> setting-cache invalidation |
| `/admin/seo`, `/admin/redirects` | Admin `SeoController` and `RedirectController`: defaults/diagnostics and redirect records; public services/middleware consume them |
| `/admin/inquiries` | Admin `InquiryController`: lead filtering, status/notes updates, deletion and CSV export |
| `/admin/users`, `/admin/audit-logs` | `UserController`: super-admin account management; `AuditLogController`: activity filtering |

**Inquiry flow**

`consultation-form.blade.php` posts to `/inquiries` with CSRF token, source page, hidden honeypot, contact fields, and CAPTCHA. `InquiryController` discards honeypot submissions, applies an IP-based limit of five attempts per ten minutes, validates fields, verifies CAPTCHA, strips tags from most text inputs, and creates an inquiry with status `new`. The admin tracks `new`, `in_progress`, `contacted`, and `closed`.

No email notification or CRM delivery is triggered by this controller. Successful submission means database storage and a response to the visitor.

**Database map**

| Entity | Main relationships and purpose |
|---|---|
| User | Role, active state, password, last login; authorship and audit attribution |
| Page | Has sections, revisions, SEO; belongs to an author |
| PageSection | Ordered JSON data for one legacy page |
| PageRevision | JSON snapshot associated with a page and optional user |
| SeoMeta | Metadata and sitemap settings associated with a page |
| MediaFile | File path, MIME, dimensions, caption, alt text, uploader |
| NavigationMenu | Location and menu items |
| NavigationMenuItem | Parent/child tree, destination, ordering, active state |
| SiteSetting | Grouped key/value configuration |
| RedirectRule | Source, target, HTTP status, active state, hit counter |
| Inquiry | Contact data, preferences, workflow status, internal notes |
| AuditLog | Actor, action, entity reference, request details, timestamp |

The CMS migration defines foreign keys and several useful indexes. `seo_metas.page_id` is not unique despite the application treating SEO as a one-to-one relationship. Redirect sources are indexed but are not unique either.

**Migrations and initialization**

| Migration | Tables created by `up()` |
|---|---|
| `0001_01_01_000000_create_users_table.php` | `users`, `password_reset_tokens`, `sessions` |
| `0001_01_01_000001_create_cache_table.php` | `cache`, `cache_locks` |
| `0001_01_01_000002_create_jobs_table.php` | `jobs`, `job_batches`, `failed_jobs` |
| `2026_10_14_000001_create_cms_tables.php` | `pages`, `page_sections`, `page_revisions`, `seo_metas`, `media_files`, `navigation_menus`, `navigation_menu_items`, `site_settings`, `redirect_rules`, `inquiries`, `audit_logs` |

These four migrations create 19 application/framework tables, in addition to Laravel's migration-tracking table. Their `up()` methods create schema; their `down()` methods drop the corresponding tables. Ordinary `migrate` runs pending migrations and does not import local rows, create an administrator or install CMS content. Existing tables without matching migration history can cause a creation conflict; they should be inspected rather than reset.

`DatabaseSeeder` calls `CmsSeeder` followed by `WebsiteContentSeeder`. The older `CmsSeeder` overwrites existing installation accounts/settings and rebuilds sections/menus. The newer content and design seeders generally use first-create logic, revision snapshots and system-version markers to preserve edits after their initial upgrade. They are distinct from schema migrations. No remote seeder, database reset or data import was run during this task.

The active `.env` also uses database-backed sessions, cache and queues. A failed remote connection therefore affects public/admin requests and rate limiting, beyond page-content reads. `phpunit.xml` independently selects SQLite `:memory:`, array sessions/cache and synchronous queues for automated tests.

**Deployment flow**

`deploy.sh` validates its checkout/branch and environment, acquires a deployment lock, pulls with fast-forward only, checks committed frontend assets, installs locked production PHP dependencies with scripts/plugins disabled, verifies real platform requirements, discovers packages directly through Artisan, checks database connectivity/schema/content, verifies storage links and rebuilds Laravel caches. Optional external document-root publishing copies public files through guarded path checks.

The default branch is `new`. Migrations are disabled by default in this deployment script; its migration path explicitly requires both `DEPLOY_RUN_MIGRATIONS=1` and `DEPLOY_BACKUP_CONFIRMED=1`. The direct Artisan command requested for this task does not invoke the deployment script. Deployment does not run seeders or regenerate an existing application key. See [HOSTINGER_DEPLOYMENT.md](HOSTINGER_DEPLOYMENT.md) for hosting layouts and operational details.

**Prioritized findings**

| Priority | Finding and effect | Evidence | Recommended correction |
|---|---|---|---|
| High | Full database seeding resets seeded account passwords, roles, and active states, overwrites settings and page data, and deletes/recreates menu items and sections. This can undo administrator changes. | `database/seeders/CmsSeeder.php:22`, `:104`, `:185`, `:358`, `:416`; `DatabaseSeeder` invokes this before the newer seeder. | Separate initial installation from upgrade/import operations; preserve existing records and credentials. |
| High | Dashboard leaks information across module permissions. SEO managers can see recent student names, cities, phone numbers and lead counts; editors and SEO managers can see recent audit activity. Dedicated module routes deny those roles access. | `routes/web.php:49`; `DashboardController.php:28`; `admin/dashboard.blade.php:139` and `:176` | Gate dashboard queries and widgets by the same permissions as their modules. |
| High | Raw JSON-LD can break out of its script element. JSON encoding leaves closing script tags intact because slashes are unescaped, and the result is rendered raw. Editor-controlled titles, descriptions, or custom schema can reach this context. | `app/Services/SeoService.php:69`; `resources/views/layouts/home.blade.php:24` | Encode HTML-sensitive characters for the script context, including `<`, and validate schema structure. |
| High | Uploaded media receives a broken URL. Upload stores `storage/media/name.ext`; the model then passes that whole string to the public disk URL builder, producing `/storage/storage/media/name.ext`. | `Admin/MediaController.php:82`; `app/Models/MediaFile.php:33`; `config/filesystems.php` | Store disk-relative paths consistently or normalize the public prefix before URL generation. |
| Medium | Revision restore is incomplete: snapshots include sections and publication date, but restore applies neither sections nor `published_at`. Restore has no transaction or pre-restore snapshot. | `Admin/PageRevisionController.php:19` | Restore all versioned fields and sections atomically; snapshot the current version first. |
| Medium | Media deletion checks only legacy section JSON and site settings. It misses managed page JSON and SEO image references, allowing deletion of files still used publicly. | `Admin/MediaController.php:122` | Check managed content and SEO references, preferably through explicit media relationships. |
| Medium | A static `public/robots.txt` allows crawling and can bypass the dynamic route under the supplied Apache rules. Admin robots changes and the non-production disallow rule may therefore have no effect on real HTTP traffic. | `public/robots.txt`; `public/.htaccess:23`; `SeoService::generateRobotsTxt()` | Choose one authoritative robots implementation and verify it through the production web server. |
| Medium | Redirect loop protection only prevents immediate self redirects. A rule A to B and another B to A are accepted. Duplicate sources are also allowed. | `Admin/RedirectController.php`; `Middleware/HandleRedirects.php` | Validate the redirect graph, normalize URLs, enforce source uniqueness, and restrict allowed target formats. |
| Medium | Dashboard does not check active status on each request, unlike role-protected routes. An already authenticated disabled account can still reach it. Public draft preview also checks role without active status. | `routes/web.php:49`; `CheckRole.php`; public `PageController.php` | Apply an active-account check consistently to admin access and draft preview. |
| Medium | User update can disable or demote the last active super administrator. The deletion guard does not protect updates and counts inactive super admins too. | `Admin/UserController.php::update` and `::destroy` | Require at least one active super administrator after every relevant update or deletion. |
| Medium | CSV exports write visitor-controlled text directly into spreadsheet cells. Values beginning with formula characters can be interpreted by spreadsheet software. | `Admin/InquiryController.php::export` | Neutralize formula-leading values during spreadsheet-oriented export. |
| Medium | SVG screening rejects a few text patterns; it is not a comprehensive SVG sanitizer and does not handle the full active-content surface. Publicly served uploaded SVGs need stronger handling. | `Admin/MediaController.php:47` | Disallow SVG or sanitize with a suitable allowlist implementation and serve with appropriate restrictions. |

These are code-review findings. The existing suite confirms ordinary behavior, but does not exercise these failure paths or establish exploitability in a deployed environment.

**Other functional and maintenance gaps**

- `public/hot` is absent in this checkout, and the committed Vite manifest/assets pass the deployment validator. The earlier development-server-marker observation no longer applies.
- The 43 base installation page definitions now reference existing local assets: the inventory found zero missing `assets/` paths there. The earlier 11 missing country-flag references have been corrected. Saved remote database JSON could not be inspected because authentication failed.
- `SeoService::runDiagnostics()` checks title/description presence and length, duplicate titles, indexing flags, sitemap inclusion, and draft status. It does not crawl rendered pages, check canonical validity, broken links, or image alt attributes, despite broader README/dashboard wording.
- The SEO manager can edit global defaults and robots, but cannot edit individual page metadata because those routes belong to the page-editing role group. Dashboard edit links can therefore return 403.
- Legacy section create/update/delete/reorder do not create revision snapshots. Page metadata changes do, and managed content saves do. Version coverage is inconsistent.
- Page metadata update and duplication perform multiple database writes without a transaction, so failures can leave partial results. Invalid custom schema JSON silently becomes null.
- Template names are validated as arbitrary strings rather than an allowlist. Reserved route slugs such as `admin/login`, `search`, and `sitemap.xml` are not rejected, so an administrator can create an unreachable CMS page.
- Changing a page slug does not automatically migrate menu destinations, canonical URLs, or create a redirect. The old local menu item can disappear because the website filters unpublished/nonexistent destinations.
- `Website::viewData()` loads the full JSON content for all published pages and all menus on each composition. Both `pages.managed` and its layout can trigger the composer, so shared reads can repeat. Cache or request-scope reuse would reduce work.
- A CAPTCHA is regenerated for each home/detail request using a single session key. Opening another page in the same session invalidates the code on the first page. There is no explicit CAPTCHA timestamp expiry.
- Images in managed blocks usually use titles/headings as alt text. Updating a MediaFile alt text does not automatically change those rendered alt attributes.
- Schema rating values are hardcoded in `SeoService`; editing visible rating settings does not update that schema.
- README test counts and some feature claims are out of date. The repeatability test runs `WebsiteContentSeeder` twice, not the complete `DatabaseSeeder`, so it does not verify the safety of a full reseed.
- `Route::resource('users', ...)` registers a user-detail `show` route, but `UserController` does not implement `show()`. Restrict the resource routes to implemented actions or supply the missing action.

**Verification performed**

- `php vendor/bin/phpunit --configuration phpunit.xml`: **79 tests passed, 1,109 assertions**, using the configured SQLite in-memory database; PHP 8.2.12 and PHPUnit 11.5.57.
- `node tests/deployment/deploy.test.mjs`: **14 scenarios passed**, using temporary repositories and command doubles, without connecting to the application database.
- `php artisan route:list --except-vendor`: **65 application routes** loaded successfully.
- `php deployment/check.php assets` and `bash -n deploy.sh`: **passed**. The frontend was not rebuilt during this review.
- Evaluated the base installation definition: **43 managed pages**, **zero missing local asset paths**; counted **46 allowlisted managed blocks**.
- Reviewed route authorization, controller validation, model relationships, shared rendering, seed behavior, and deployment/static-file interactions.

This was a local source review and automated validation, plus remote database checks. It did not include a live website inspection, visual browser review, dependency vulnerability audit, load testing or a successful connection to a separate project database. Passwords and application keys are omitted from this report.

**Requested remote database switch and migration result**

The six original local database settings are preserved as commented lines in the ignored `.env`. The active connection is MySQL at `srv1402.hstgr.io:3306`, database/user `u674166921_vihona`. The supplied password is quoted in `.env`; Laravel's effective value was verified to match the supplied value without printing it. `php artisan config:clear` completed successfully. Local application URL/environment settings were retained.

The requested command was attempted:

```sh
php artisan migrate --database=mysql --force --no-interaction --no-ansi
```

It failed before accessing migration history with MySQL error `1045: Access denied`. No remote schema or data was changed. Subsequent connection retries after the user's access updates failed over both the configured hostname/IPv6 and resolved IPv4 (`193.203.184.84`). MySQL identified the IPv4 client as `183.82.196.177` and the IPv6 client as `2406:b400:f11:f74:19bd:52e1:104a:ca1b` during these checks; these are observations from this session and may change.

Hostinger's Remote MySQL feature accepts a client IPv4/IPv6 address, or its **Any Host** checkbox, which inserts `%`. Entering `0.0.0.0` is not the documented way to allow all client addresses. The user subsequently enabled Any Host, but authentication remained rejected. The next account-side checks are the exact hostname shown in Remote MySQL, the associated MySQL username/password and the remote user grants for the selected database. See [Hostinger's remote-access instructions](https://www.hostinger.com/support/1583546-how-to-set-up-remote-mysql-access-in-hostinger/) and [MySQL's connection troubleshooting](https://dev.mysql.com/doc/refman/8.4/en/problems-connecting.html).

Once access succeeds, inspect current tables/migration history, run the pending migrations and verify with `php artisan migrate:status`. Whether the remote database already contains administrator accounts and CMS content remains unverified. Migrations alone do not populate those records.

The user subsequently replaced that target with an account for `u881794817_restaurant_cms`, using username `u881794817_abhishekgandhi` on the same server. This replacement login **succeeded**. Read-only inspection found **32 existing restaurant tables**, including `users`, `pages`, `page_sections`, `sessions`, `cache` and `migrations`. Grants show `USAGE ON *.*` and `ALL PRIVILEGES ON u881794817_restaurant_cms.*`; only that application database is visible to the account.

At the user's request to create a separate project database, `CREATE DATABASE u881794817_vihano` was attempted. Hostinger rejected it with **1044: Access denied**. No new database was created, and the restaurant tables were not changed. The next required step is creation of the separate database and assigned database user through [Hostinger Databases Management](https://www.hostinger.com/support/1583542-how-to-create-a-new-mysql-database-in-hostinger/), followed by Remote MySQL access for that database. The restaurant credentials are not being used to run this project's migrations.

**Recommended order of work**

1. Correct dashboard authorization, script-context JSON encoding, and full-seeder behavior.
2. Fix media URL generation, reference checks, and upload handling.
3. Make revision restoration complete and transactional; preserve the last active super admin.
4. Resolve production static-file behavior, particularly the static robots file, and verify saved database asset references.
5. Align the two content systems and SEO permissions, then add targeted regression coverage for the identified failures.
