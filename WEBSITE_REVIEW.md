# Website and admin code review

Reviewed on 22 October 2026. This report covers the application-owned PHP, routes, models, services, database definitions and seeders, Blade templates, frontend entry points and styles, tests, and deployment documentation. Third-party dependency internals were not audited. Findings describe the current working tree, including existing image and CSS changes. No application fixes were made.

**Overall assessment**

This is a Laravel 12 education consultancy website with a custom CMS. PHP requires 8.2 or later; Blade renders HTML on the server, Tailwind provides utilities, Alpine handles interactive elements, and Vite builds assets. Eloquent supports the configured SQL database. Tests run against SQLite in memory; the deployment documentation targets MySQL/MariaDB and Hostinger.

The main public and administrative paths are implemented and the existing suite passes. However, authorization inconsistencies, unsafe reseeding, incomplete restoration, and media handling defects mean that passing tests should not be interpreted as production readiness.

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
3. `routes/web.php` registers utility and admin routes first. `/` and the catch-all `/{slug}` come last, allowing nested slugs such as `/coaching/online/ielts`.
4. Public `PageController` loads page content, active sections, and SEO. Guests receive published pages whose publication time has arrived. Editors and administrators may preview drafts.
5. `SeoService` produces metadata and structured data. `CaptchaService` creates a session-backed verification image.
6. Managed pages iterate `content_json.blocks` and include an allowlisted block template. Other pages use a selected legacy template, falling back to `pages.default`.
7. `AppServiceProvider` supplies shared website data to `layouts.home` and `pages.managed`. `Website::viewData()` reads settings, published pages, and menus, builds a three-level menu tree, and removes local menu destinations absent from published pages.
8. `layouts.home` outputs the document head, header, notices, content, footer, and WhatsApp link. `layouts.public` includes this layout for older pages.

**Public website coverage**

`database/content/website.php` defines 43 managed pages: home, about, a study-abroad landing page and 11 country pages, online/offline coaching pages, services and seven service detail pages, medical destinations and their landing page, knowledge-center resources, and contact. The legacy seeder also creates pages including privacy policy and terms and conditions.

The 16 managed block types are hero, banner, pathways, intro, destinations, consultation, stats, cards, features, coaching, reviews, CTA, FAQs, story, founder, and contact. Their templates live under `resources/views/website/blocks/`.

Desktop navigation includes dropdowns and a country mega menu. Mobile navigation uses expandable details. Alpine also handles search visibility, destination carousel movement, CAPTCHA refresh, and administrative form interactions. Search queries published page titles only; it does not search full content.

Accessibility measures in the code include a skip link, navigation labels, form labels, keyboard escape handling, visible carousel item tab order, and native FAQ details. Browser-based checks of focus behavior, contrast, layout, and screen-reader output were not performed.

**The two content systems**

| System | Storage | Editor | Rendering |
|---|---|---|---|
| Current managed pages | `pages.content_json.blocks` | `PageContentController`, visual fields or JSON | `pages.managed` and `website.blocks.*` |
| Legacy pages | `page_sections.data` and template-specific JSON | `PageSectionController` and page settings | `pages.home`, `about`, `country`, `service`, `mbbs`, `coaching`, `contact`, `legal`, `default` |

Managed content saves validate block types, some field shapes, URLs, and image path prefixes. They create a revision and update the page inside a transaction. Saving content also sets the template to `managed`; on a published page, changes become public immediately.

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
| Medium | Installation content currently references 11 missing country assets, corresponding to existing deletions in the working tree. Freshly seeded flags/cards and country menu images will request absent paths. | `database/content/website.php:37`; current `public/assets/country/` | Update references to the replacement assets or restore the expected files; also check saved database JSON. |

These are code-review findings. The existing suite confirms ordinary behavior, but does not exercise these failure paths or establish exploitability in a deployed environment.

**Other functional and maintenance gaps**

- `public/hot` currently points to `http://127.0.0.1:5173`. Vite uses this marker to select a development server even when compiled assets exist. It is valid during active development but must be excluded from a production package.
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

**Verification performed**

- `php artisan test`: **30 tests passed, 214 assertions**, using the configured SQLite in-memory database.
- `npm.cmd run build`: **passed** with Vite 7.3.7; generated CSS approximately 124.50 kB and JavaScript approximately 106.90 kB before gzip.
- Initial `npm run build` was blocked by PowerShell's script execution policy; using the installed `npm.cmd` launcher succeeded without changing that policy.
- Evaluated the installation content definition: **43 managed pages**, **11 distinct missing local asset paths**.
- Reviewed route authorization, controller validation, model relationships, shared rendering, seed behavior, and deployment/static-file interactions.

This was a local source review and automated validation. It did not include a live production inspection, visual browser review, a dependency vulnerability audit, load testing, or verification against a deployed MySQL database. Local environment secrets were not read or copied into this report. Existing user changes were preserved.

**Recommended order of work**

1. Correct dashboard authorization, script-context JSON encoding, and full-seeder behavior.
2. Fix media URL generation, reference checks, and upload handling.
3. Make revision restoration complete and transactional; preserve the last active super admin.
4. Resolve missing assets and production static-file behavior, including robots and the Vite hot marker.
5. Align the two content systems and SEO permissions, then add targeted regression coverage for the identified failures.
