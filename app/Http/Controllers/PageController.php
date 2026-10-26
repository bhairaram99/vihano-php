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
    public function search(Request $request)
    {
        $validated = $request->validate(['q' => 'nullable|string|max:100']);
        $query = trim($validated['q'] ?? '');
        $results = Page::published()->with('seo')
            ->when($query === '', fn ($q) => $q->whereRaw('1 = 0'))
            ->where('title', 'like', '%'.$query.'%')
            ->orderBy('title')->paginate(12)->withQueryString();
        $meta = ['title' => 'Search | Vihaan Overseas', 'robots' => 'noindex, follow'];
        return view('pages.search', compact('query', 'results', 'meta'));
    }

    public function home(Request $request)
    {
        $page = Page::with(['activeSections', 'seo'])->where('slug', 'home')->first();

        if ($page && !$page->isPublished() && (!Auth::check() || !Auth::user()->isEditor())) {
            abort(404);
        }

        $meta = SeoService::getMeta($page);
        $captcha = CaptchaService::generate();

        return view(isset($page?->content_json['blocks']) ? 'pages.managed' : 'pages.home', [
            'page' => $page,
            'sections' => $page?->activeSections ?? collect(),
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
