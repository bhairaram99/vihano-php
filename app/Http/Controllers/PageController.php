<?php

namespace App\Http\Controllers;

use App\Models\NavigationMenu;
use App\Models\Page;
use App\Services\CaptchaService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function home(Request $request)
    {
        $page = Page::with(['activeSections', 'seo'])->where('slug', 'home')->first();

        if (!$page) {
            abort(404, 'Home page not found. Please run the seeder or create a home page in CMS.');
        }

        $meta = SeoService::getMeta($page);
        $captcha = CaptchaService::generate();

        return view('pages.home', [
            'page' => $page,
            'sections' => $page->activeSections,
            'meta' => $meta,
            'captcha' => $captcha,
        ]);
    }

    public function show(Request $request, string $slug)
    {
        $cleanSlug = trim($slug, '/');

        $query = Page::with(['activeSections', 'seo'])
            ->where('slug', $cleanSlug);

        // If not logged in as admin/editor, only show published pages
        if (!Auth::check() || !Auth::user()->isEditor()) {
            $query->published();
        }

        $page = $query->first();

        if (!$page) {
            abort(404, 'The page you requested could not be found.');
        }

        $meta = SeoService::getMeta($page);
        $captcha = CaptchaService::generate();

        // Choose template: pages.{template} or fallback to pages.default
        $template = $page->template ?: 'default';
        $view = view()->exists("pages.{$template}") ? "pages.{$template}" : 'pages.default';

        return view($view, [
            'page' => $page,
            'sections' => $page->activeSections,
            'meta' => $meta,
            'captcha' => $captcha,
        ]);
    }
}
