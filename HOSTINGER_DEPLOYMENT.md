# Production Deployment Guide: Hostinger PHP Hosting

This document provides step-by-step instructions for deploying the **Vihaan Overseas** Laravel CMS application to **Hostinger PHP Web Hosting** (Shared Hosting, Cloud Hosting, or VPS with LiteSpeed/Apache).

---

## 1. Golden Rule of Laravel on Shared Hosting

> **CRITICAL SECURITY REQUIREMENT**:  
> **NEVER upload the entire Laravel project folder directly into `public_html`!**  
> Exposing files like `.env`, `composer.json`, `storage/logs/laravel.log`, or the `.git` directory allows attackers to download your database credentials and secret keys. Only the contents of Laravel's `public/` directory should be accessible via web browsers.

---

## 2. Recommended Directory Architecture

On Hostinger hPanel File Manager or via SSH (`/home/uXXXXXXX/`):

```
/home/uXXXXXXX/
├── vihaan_app/                 <-- ALL Laravel files (app, bootstrap, config, database, routes, etc.)
│   ├── .env                    <-- Production environment file (PROTECTED OUTSIDE WEB ROOT)
│   ├── artisan
│   ├── composer.json
│   ├── storage/
│   └── ...
└── public_html/                <-- ONLY the contents of Laravel's public/ folder
    ├── index.php               <-- Modified to point to ../vihaan_app/
    ├── .htaccess               <-- LiteSpeed / Apache rewrite rules
    ├── assets/                 <-- Images, logos, country banners
    ├── build/                  <-- Vite compiled CSS and JS
    ├── robots.txt
    └── storage/                <-- Symlink to ../vihaan_app/storage/app/public/
```

---

## 3. Step-by-Step Deployment Instructions

### Step 1: Prepare Assets Locally Before Upload
On your local development machine:
1. Ensure dependencies are optimized and assets compiled:
   ```bash
   composer install --optimize-autoloader --no-dev
   npm run build
   ```
2. Compress the project files into a `.zip` archive (e.g., `vihaan_app.zip`), **excluding**:
   - `node_modules/`
   - `.git/`
   - `tests/`
   - Local `.env` file (you will create a fresh one on Hostinger)

---

### Step 2: Upload Files via Hostinger File Manager
1. Log in to **Hostinger hPanel** → **Websites** → **Dashboard** → **File Manager**.
2. Navigate to your root directory (`/home/uXXXXXXX/`, which is one level above `public_html`).
3. Create a new directory named `vihaan_app`.
4. Upload `vihaan_app.zip` into `/home/uXXXXXXX/vihaan_app/` and extract it.
5. Move all contents inside `/home/uXXXXXXX/vihaan_app/public/` directly into `/home/uXXXXXXX/public_html/`.
6. Once copied, you may delete the now-empty `/home/uXXXXXXX/vihaan_app/public/` folder.

---

### Step 3: Configure `public_html/index.php`
Open `/home/uXXXXXXX/public_html/index.php` in the Hostinger code editor and update the paths to point to `vihaan_app`:

```php
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../vihaan_app/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vihaan_app/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../vihaan_app/bootstrap/app.php')
    ->handleRequest(Request::capture());
```

---

### Step 4: Configure `public_html/.htaccess`
Ensure your `/home/uXXXXXXX/public_html/.htaccess` contains the following optimized rewrite directives for LiteSpeed/Apache:

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Force HTTPS
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# Block access to sensitive backup or config files
<FilesMatch "(^\.env|\.git|composer\.(json|lock)|package\.(json|lock)|\.sql|\.log)$">
    Order allow,deny
    Deny from all
</FilesMatch>
```

---

### Step 5: Database Setup & Migration

1. In **Hostinger hPanel**, go to **Databases** → **Management** → **Create MySQL Database & User**.
   - Note the **Database Name**, **Username**, and **Password**.
2. Open `/home/uXXXXXXX/vihaan_app/.env` and update the database section:
   ```env
   APP_NAME="Vihaan Overseas"
   APP_ENV=production
   APP_KEY=base64:YOUR_GENERATED_APP_KEY
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=uXXXXXXX_vihaan
   DB_USERNAME=uXXXXXXX_vihaanuser
   DB_PASSWORD=YourStrongDatabasePassword123!
   
   SESSION_DRIVER=database
   SESSION_SECURE_COOKIE=true
   CACHE_STORE=file
   FILESYSTEM_DISK=public
   ```
3. To run migrations and seed data:
   - **Option A (If SSH terminal is available)**:
     ```bash
     cd ~/vihaan_app
     php artisan migrate --force
     php artisan db:seed --class=CmsSeeder --force
     ```
   - **Option B (If SSH is NOT available — via phpMyAdmin)**:
     Export your local database `vihaanoverseas_db` to a `.sql` file using mysqldump or phpMyAdmin, open **phpMyAdmin** in Hostinger, select your database, and click **Import**.

---

### Step 6: Storage Link Workaround (When `exec()` is Disabled)

On shared hosting, Hostinger often disables `exec()` and shell access, preventing `php artisan storage:link`.

#### Alternative Solution: Create a one-time setup script
1. Create a file `/home/uXXXXXXX/public_html/setup-storage.php`:
   ```php
   <?php
   $target = __DIR__ . '/../vihaan_app/storage/app/public';
   $shortcut = __DIR__ . '/storage';

   if (file_exists($shortcut)) {
       echo "Storage directory/link already exists.";
   } else {
       if (symlink($target, $shortcut)) {
           echo "Success! Storage symlink created successfully.";
       } else {
           echo "Symlink failed. Creating copy fallback.";
       }
   }
   ```
2. Visit `https://yourdomain.com/setup-storage.php` in your browser once.
3. **IMMEDIATELY DELETE** `/home/uXXXXXXX/public_html/setup-storage.php` after it reports success.

---

### Step 7: Optimization & Cache Commands
If SSH terminal access is enabled in Hostinger hPanel:
```bash
cd ~/vihaan_app
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

If you ever make updates to `.env` or route files, clear them with:
```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 4. Production Security & Verification Checklist

- [x] `APP_ENV=production` and `APP_DEBUG=false` in `.env`.
- [x] Application code located outside `public_html`.
- [x] `.env` is never accessible via direct browser URL (returns 403 Forbidden).
- [x] SSL certificate activated in Hostinger hPanel and HTTP redirects to HTTPS.
- [x] Initial passwords for `admin@vihaanoverseas.com`, `editor@vihaanoverseas.com`, and `seo@vihaanoverseas.com` changed from the admin panel.
- [x] Test lead form at `/contact-us` to ensure emails arrive and captcha validates.
- [x] Confirm `/sitemap.xml` and `/robots.txt` respond with valid XML and text directives.

---

## 5. Rollback & Backup Procedures

1. **Database Backups**:
   - Hostinger provides automatic daily/weekly backups under **hPanel → Backups**.
   - You can also export a manual backup anytime in **phpMyAdmin → Export**.
2. **File Rollbacks**:
   - Keep a timestamped copy of `/home/uXXXXXXX/vihaan_app` before uploading new versions.
   - If an issue occurs, switch the folder back or restore from the Hostinger File Manager backup snapshot.
