<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\NavigationMenuController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PageRevisionController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\Admin\RedirectController;
use App\Http\Controllers\Admin\SeoController as AdminSeoController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| System, SEO & Utilities
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/captcha/refresh', [CaptchaController::class, 'refresh'])->name('captcha.refresh');
Route::get('/search', [PageController::class, 'search'])->name('website.search');
Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');

/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Protected Admin CMS Panel (/admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/', fn() => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pages & Builder (Super Admin, Admin, Editor)
    Route::middleware(['role:super_admin,admin,editor'])->group(function () {
        Route::get('/pages/{page}/content', [\App\Http\Controllers\Admin\PageContentController::class, 'edit'])->name('pages.content.edit');
        Route::put('/pages/{page}/content', [\App\Http\Controllers\Admin\PageContentController::class, 'update'])->name('pages.content.update');
        Route::get('/pages', [AdminPageController::class, 'index'])->name('pages.index');
        Route::get('/pages/create', [AdminPageController::class, 'create'])->name('pages.create');
        Route::post('/pages', [AdminPageController::class, 'store'])->name('pages.store');
        Route::get('/pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');
        Route::delete('/pages/{page}', [AdminPageController::class, 'destroy'])->name('pages.destroy');
        Route::post('/pages/{page}/toggle-status', [AdminPageController::class, 'toggleStatus'])->name('pages.toggle-status');
        Route::post('/pages/{page}/duplicate', [AdminPageController::class, 'duplicate'])->name('pages.duplicate');

        // Page Sections
        Route::get('/pages/{page}/sections', [PageSectionController::class, 'index'])->name('pages.sections.index');
        Route::post('/pages/{page}/sections', [PageSectionController::class, 'store'])->name('pages.sections.store');
        Route::put('/sections/{section}', [PageSectionController::class, 'update'])->name('sections.update');
        Route::post('/pages/{page}/sections/reorder', [PageSectionController::class, 'reorder'])->name('pages.sections.reorder');
        Route::delete('/sections/{section}', [PageSectionController::class, 'destroy'])->name('sections.destroy');

        // Revisions
        Route::get('/pages/{page}/revisions', [PageRevisionController::class, 'index'])->name('pages.revisions.index');
        Route::post('/pages/{page}/revisions/{revision}/restore', [PageRevisionController::class, 'restore'])->name('pages.revisions.restore');

        // Media Library
        Route::get('/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [MediaController::class, 'store'])->name('media.store');
        Route::put('/media/{media}', [MediaController::class, 'update'])->name('media.update');
        Route::delete('/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
    });

    // Navigation Menus (Super Admin, Admin)
    Route::middleware(['role:super_admin,admin'])->group(function () {
        Route::get('/menus', [NavigationMenuController::class, 'index'])->name('menus.index');
        Route::get('/menus/{menu}/edit', [NavigationMenuController::class, 'edit'])->name('menus.edit');
        Route::post('/menus/{menu}/items', [NavigationMenuController::class, 'storeItem'])->name('menus.items.store');
        Route::put('/menu-items/{item}', [NavigationMenuController::class, 'updateItem'])->name('menus.items.update');
        Route::delete('/menu-items/{item}', [NavigationMenuController::class, 'destroyItem'])->name('menus.items.destroy');

        // Global Site Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    });

    // SEO & Redirects (Super Admin, Admin, SEO Manager)
    Route::middleware(['role:super_admin,admin,seo_manager'])->group(function () {
        Route::get('/seo', [AdminSeoController::class, 'index'])->name('seo.index');
        Route::post('/seo', [AdminSeoController::class, 'update'])->name('seo.update');
        Route::get('/seo/diagnostics', [AdminSeoController::class, 'diagnostics'])->name('seo.diagnostics');

        Route::get('/redirects', [RedirectController::class, 'index'])->name('redirects.index');
        Route::post('/redirects', [RedirectController::class, 'store'])->name('redirects.store');
        Route::put('/redirects/{redirect}', [RedirectController::class, 'update'])->name('redirects.update');
        Route::post('/redirects/{redirect}/toggle', [RedirectController::class, 'toggle'])->name('redirects.toggle');
        Route::delete('/redirects/{redirect}', [RedirectController::class, 'destroy'])->name('redirects.destroy');
    });

    // Inquiries / Leads (Super Admin, Admin, Editor)
    Route::middleware(['role:super_admin,admin,editor'])->group(function () {
        Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/export', [AdminInquiryController::class, 'export'])->name('inquiries.export');
        Route::get('/inquiries/{inquiry}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
        Route::put('/inquiries/{inquiry}', [AdminInquiryController::class, 'update'])->name('inquiries.update');
        Route::delete('/inquiries/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');
    });

    // User Management (Super Admin only)
    Route::middleware(['role:super_admin'])->group(function () {
        Route::resource('users', UserController::class);
    });

    // Audit Logs (Super Admin, Admin)
    Route::middleware(['role:super_admin,admin'])->group(function () {
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    });
});

/*
|--------------------------------------------------------------------------
| Public Website Pages
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/coaching/online/{course?}', fn () => redirect()->away('https://coaching.vihaaneducation.com/'));
Route::redirect('/coaching/ielts', '/coaching/offline/ielts');
Route::redirect('/coaching/pte-classes', '/coaching/offline/pte');
Route::redirect('/coaching/spoken-english', '/coaching/offline/spoken-english');
Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '.*')->name('page.show');
