# Vihaan Overseas Pvt. Ltd. — Enterprise Laravel CMS & Public Portal

A complete, production-grade, secure, SEO-ready PHP Laravel application and custom Content Management System (CMS) custom-built for **Vihaan Overseas Pvt. Ltd.** (leading overseas education consultancy & IELTS/PTE coaching center in Gandhinagar, Gujarat).

---

## 1. System Architecture & Tech Stack

- **Framework**: Laravel 12 on PHP 8.2+
- **Database**: MySQL / MariaDB (Eloquent ORM with strict parameterization)
- **Frontend**: Laravel Blade templating
- **Styling**: Tailwind CSS (compiled via Vite)
- **Micro-interactions**: Alpine.js
- **Media Management**: Local filesystem with public symlink / Hostinger direct document root isolation
- **Authentication**: Laravel Session Auth with brute-force throttling (`RateLimiter`), CSRF protection, and session regeneration
- **Authorization**: Role-Based Access Control (`super_admin`, `admin`, `editor`, `seo_manager`) via middleware and policies
- **SEO Engine**: Dynamic meta generation, per-page OpenGraph / Twitter Cards, automated `/sitemap.xml`, dynamic `/robots.txt`, 301/302 Redirect Manager with loop prevention, and JSON-LD schema builder.

---

## 2. Directory Structure & Key Components

```
vihaanoverseas-php/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── PageController.php          # Public frontend routes & dynamic CMS rendering
│   │   │   ├── InquiryController.php       # Lead capture with rate-limiting & SVG captcha
│   │   │   ├── CaptchaController.php       # Dynamic SVG captcha generator
│   │   │   ├── SeoController.php           # Dynamic sitemap.xml and robots.txt
│   │   │   └── Admin/                      # Full suite of CMS administrative controllers
│   │   │       ├── DashboardController.php
│   │   │       ├── PageController.php
│   │   │       ├── PageSectionController.php
│   │   │       ├── PageRevisionController.php
│   │   │       ├── MediaController.php
│   │   │       ├── NavigationMenuController.php
│   │   │       ├── SeoController.php
│   │   │       ├── RedirectController.php
│   │   │       ├── InquiryController.php
│   │   │       ├── SettingController.php
│   │   │       ├── UserController.php
│   │   │       └── AuditLogController.php
│   │   └── Middleware/
│   │       ├── CheckRole.php               # Multi-role access control
│   │       ├── HandleRedirects.php         # DB-backed 301/302 execution with loop guards
│   │       └── SecurityHeaders.php         # Defense-in-depth HTTP security headers
│   ├── Models/                             # Page, PageSection, PageRevision, SeoMeta, MediaFile,
│   │                                       # NavigationMenu, SiteSetting, RedirectRule, Inquiry, AuditLog
│   └── Services/
│       ├── CaptchaService.php              # Math/Character SVG captcha generator (GD/Imagick independent)
│       └── SeoService.php                  # Automated technical SEO scanner & health diagnostics
├── database/
│   ├── migrations/                         # Complete schema with foreign keys, indexes, cascades
│   └── seeders/
│       └── CmsSeeder.php                   # Seeds all authentic content, menus, settings, and initial admin accounts
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── public.blade.php            # Master public layout with header, navigation, and footer
│   │   │   └── admin.blade.php             # Modern administrative dashboard layout
│   │   ├── pages/                          # Specialized Blade templates (home, about, mbbs, service, country, coaching, contact, legal)
│   │   ├── components/                     # Reusable UI components (consultation form, etc.)
│   │   └── admin/                          # Complete CMS views (dashboard, pages, media, menus, seo, etc.)
└── tests/
    └── Feature/
        └── CmsWebsiteTest.php              # Comprehensive automated feature test suite (20 tests, 72 assertions)
```

---

## 3. Pre-Configured Administrative Accounts

The database seeder provisions initial administrator accounts with distinct roles:

| Role | Email | Password | Permissions |
|---|---|---|---|
| **Super Administrator** | `admin@vihaanoverseas.com` | `VihaanAdmin@2026!` | Full system access, User management, Database/Settings |
| **Editor** | `editor@vihaanoverseas.com` | `VihaanEditor@2026!` | Content pages, sections, media library, and leads |
| **SEO Manager** | `seo@vihaanoverseas.com` | `VihaanSeo@2026!` | Metadata, robots.txt, redirects, and SEO diagnostics |

> **Security Note**: Change these initial passwords immediately upon deploying to production from **Admin → Users**.

---

## 4. Local Installation & Development

### Requirements
- PHP 8.2 or higher (with `pdo_mysql`, `curl`, `mbstring`, `openssl`, `xml`)
- Composer 2.x
- MySQL 8.0+ or MariaDB 10.4+
- Node.js 20.19+ or 22.12+ & npm (build machine only)

### Setup Steps

1. **Clone & Install Dependencies**:
   ```bash
   cd d:/vihaanoverseas-php
   composer install
   npm install
   ```

2. **Environment Configuration**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Edit `.env` to configure your MySQL database credentials (`DB_DATABASE=vihaanoverseas_db`, `DB_USERNAME=root`, `DB_PASSWORD=`).*

3. **Database Migration & Seeding**:
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Storage Link**:
   ```bash
   php artisan storage:link
   ```

5. **Build Assets**:
   ```bash
   npm run build
   ```

6. **Run Development Server**:
   ```bash
   php artisan serve --host=127.0.0.1 --port=8001
   ```
   - Public Website: `http://127.0.0.1:8001`
   - Admin Login: `http://127.0.0.1:8001/admin/login`

   For local development, set `APP_URL=http://127.0.0.1:8001` and
   `SERVER_PORT=8001` in `.env`. `SERVER_PORT` also makes `php artisan serve`
   (including the server launched by `composer dev`) use port 8001 by default.
   After changing `.env`, run `php artisan config:clear` and restart any running
   development server. `APP_URL` controls generated URLs; it does not set the
   server's listening port.

---

## 5. Automated Testing & Verification

For production deployment, use [HOSTINGER_DEPLOYMENT.md](HOSTINGER_DEPLOYMENT.md) and `bash deploy.sh`. Build `public/build` locally and commit it with frontend changes; the Hostinger server does not need Node/npm. Never run the local `migrate:fresh --seed` setup instructions against a production database.

The application includes an extensive suite of automated tests verifying page rendering, role authorization, CSRF protection, malicious SVG/file upload blocks, XSS escaping, sitemap generation, and SEO diagnostics:

```bash
php artisan test
```

Expected output:
```
PASS  Tests\Feature\CmsWebsiteTest
✓ public pages render successfully
✓ seo meta tags rendered correctly
✓ sitemap and robots txt
✓ unpublished draft page cannot be accessed by guests
✓ slug uniqueness is enforced
✓ admin can create and update page
✓ redirect rules work with loop prevention
✓ unauthenticated user redirected to login
✓ admin authentication and logout
✓ editor cannot access super admin user management
✓ inquiry submission succeeds with valid captcha
✓ inquiry submission fails with invalid captcha
✓ dangerous file extensions blocked
✓ malicious script input is escaped
✓ schema json ld validity
✓ seo diagnostics audit
✓ cache invalidation on site setting update
✓ audit logs recorded

Tests: 20 passed (72 assertions)
```

---

## 6. CMS & SEO Capabilities

1. **Section Builder**: Reusable components (`hero`, `rich_text`, `features`, `services_grid`, `destinations_grid`, `coaching_overview`, `testimonials`, `faqs`, `cta`, `stats_counter`, `contact_form`).
2. **Page Revisions**: Automatic snapshot versioning before every page update with one-click restore.
3. **Media Library**: Upload, search, MIME-type validation, executable upload blocking, alt-text and caption management.
4. **Interactive Navigation Menus**: Nested header and footer menu management with custom sorting and labels.
5. **SEO Manager**:
   - Per-page custom title, meta description, canonical URL, robots (`index/noindex`, `follow/nofollow`), OpenGraph, Twitter Cards.
   - Live Google SERP and Facebook share preview in the admin page editor.
   - Technical SEO Health Checklist (`/admin/seo/diagnostics`) auditing missing meta tags, image alt attributes, broken links, and indexing conflicts.
6. **Redirect Manager**: 301 (Permanent) & 302 (Temporary) redirects with circular redirect protection.
7. **Lead Capture**: CSRF, rate-limited, honeypot spam protection, built-in SVG captcha, and CSV export for CRM integration.
8. **Audit Trail**: Non-repudiable audit logs recording all administrative logins, page modifications, settings changes, and media uploads.
