<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Page;
use App\Models\PageRevision;
use App\Models\SeoMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $query = Page::with(['author', 'seo']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($template = $request->input('template')) {
            $query->where('template', $template);
        }

        $pages = $query->orderBy('title')->paginate(15)->withQueryString();

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        $templates = [
            'managed' => 'Database-driven Website Page',
            'default' => 'Standard Content Page',
            'home' => 'Home Page Layout',
            'about' => 'About Us Layout',
            'service' => 'Service Detail Layout',
            'country' => 'Study Abroad Country Layout',
            'mbbs' => 'MBBS Abroad Layout',
            'coaching' => 'Coaching Layout',
            'contact' => 'Contact Us Layout',
            'legal' => 'Legal Document Layout',
        ];

        return view('admin.pages.create', compact('templates'));
    }

    public function store(Request $request)
    {
        if (is_string($request->input('slug'))) {
            $request->merge(['slug' => implode('/', array_map(fn ($part) => Str::slug($part), explode('/', trim($request->input('slug'), '/'))))]);
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug',
            'template' => 'required|string|max:50',
            'status' => 'required|in:draft,published,archived',
            'published_at' => 'nullable|date',
        ]);

        $validated['slug'] = implode('/', array_map(fn ($part) => Str::slug($part), explode('/', trim($validated['slug'], '/'))));
        $validated['author_id'] = Auth::id();
        if ($validated['template'] === 'managed') {
            $validated['content_json'] = ['blocks' => [
                ['type' => 'banner', 'enabled' => true, 'data' => ['title' => $validated['title'], 'subtitle' => '', 'eyebrow' => 'VIHAAN OVERSEAS']],
            ]];
        }

        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $page = Page::create($validated);

        // Create default SEO meta
        SeoMeta::create([
            'page_id' => $page->id,
            'seo_title' => $page->title . ' | Vihaan Overseas',
            'meta_description' => 'Learn more about ' . $page->title . ' at Vihaan Overseas Pvt. Ltd., Gandhinagar.',
            'canonical_url' => $page->getUrl(),
            'robots_index' => true,
            'robots_follow' => true,
            'sitemap_include' => true,
            'sitemap_priority' => 0.8,
        ]);

        AuditLog::record('page_created', "Created page: {$page->title} (/ {$page->slug})", $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page created successfully! You can now configure sections and SEO metadata.');
    }

    public function edit(Page $page)
    {
        $page->load(['sections', 'revisions.user', 'seo']);

        $templates = [
            'managed' => 'Database-driven Website Page',
            'default' => 'Standard Content Page',
            'home' => 'Home Page Layout',
            'about' => 'About Us Layout',
            'service' => 'Service Detail Layout',
            'country' => 'Study Abroad Country Layout',
            'mbbs' => 'MBBS Abroad Layout',
            'coaching' => 'Coaching Layout',
            'contact' => 'Contact Us Layout',
            'legal' => 'Legal Document Layout',
        ];

        return view('admin.pages.edit', compact('page', 'templates'));
    }

    public function update(Request $request, Page $page)
    {
        if (is_string($request->input('slug'))) {
            $request->merge(['slug' => implode('/', array_map(fn ($part) => Str::slug($part), explode('/', trim($request->input('slug'), '/'))))]);
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('pages')->ignore($page->id)],
            'template' => 'required|string|max:50',
            'status' => 'required|in:draft,published,archived',
            'published_at' => 'nullable|date',

            // SEO Metadata fields
            'seo_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'canonical_url' => 'nullable|url|max:255',
            'robots_index' => 'boolean',
            'robots_follow' => 'boolean',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_image' => 'nullable|string|max:255',
            'og_type' => 'nullable|string|max:50',
            'twitter_card' => 'nullable|string|max:50',
            'sitemap_include' => 'boolean',
            'sitemap_changefreq' => 'nullable|in:always,hourly,daily,weekly,monthly,yearly,never',
            'sitemap_priority' => 'nullable|numeric|between:0.0,1.0',
            'json_ld_schema' => 'nullable|string',
        ]);

        // Keep slug normalized (except 'home')
        if ($page->slug !== 'home' || $validated['slug'] !== 'home') {
            $validated['slug'] = implode('/', array_map(fn ($part) => Str::slug($part), explode('/', trim($validated['slug'], '/'))));
        }

        // Save revision snapshot before updating
        PageRevision::create([
            'page_id' => $page->id,
            'user_id' => Auth::id(),
            'title' => 'Revision ' . now()->format('Y-m-d H:i:s'),
            'snapshot' => [
                'page' => $page->toArray(),
                'seo' => $page->seo?->toArray(),
                'sections' => $page->sections->toArray(),
            ],
            'created_at' => now(),
        ]);

        // Update Page
        $page->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'template' => $validated['template'],
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' && empty($validated['published_at']) ? now() : ($validated['published_at'] ?? null),
        ]);

        // Parse JSON-LD if provided
        $jsonLdParsed = null;
        if (!empty($validated['json_ld_schema'])) {
            $decoded = json_decode($validated['json_ld_schema'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $jsonLdParsed = $decoded;
            }
        }

        // Update or create SEO
        SeoMeta::updateOrCreate(
            ['page_id' => $page->id],
            [
                'seo_title' => $validated['seo_title'] ?? null,
                'meta_description' => $validated['meta_description'] ?? null,
                'canonical_url' => $validated['canonical_url'] ?? null,
                'robots_index' => $request->boolean('robots_index'),
                'robots_follow' => $request->boolean('robots_follow'),
                'og_title' => $validated['og_title'] ?? null,
                'og_description' => $validated['og_description'] ?? null,
                'og_image' => $validated['og_image'] ?? null,
                'og_type' => ($validated['og_type'] ?? null) ?: 'website',
                'twitter_card' => ($validated['twitter_card'] ?? null) ?: 'summary_large_image',
                'sitemap_include' => $request->boolean('sitemap_include'),
                'sitemap_changefreq' => ($validated['sitemap_changefreq'] ?? null) ?: 'weekly',
                'sitemap_priority' => $validated['sitemap_priority'] ?? 0.8,
                'json_ld_schema' => $jsonLdParsed,
            ]
        );

        AuditLog::record('page_updated', "Updated page: {$page->title} and SEO settings.", $page);

        return back()->with('success', 'Page and SEO settings saved successfully!');
    }

    public function toggleStatus(Page $page)
    {
        $newStatus = $page->status === 'published' ? 'draft' : 'published';
        $page->update([
            'status' => $newStatus,
            'published_at' => $newStatus === 'published' ? ($page->published_at ?? now()) : $page->published_at,
        ]);

        AuditLog::record('page_status_toggled', "Changed status of {$page->title} to {$newStatus}", $page);

        return back()->with('success', "Page status updated to {$newStatus}.");
    }

    public function duplicate(Page $page)
    {
        $page->load(['sections', 'seo']);

        $copyTitle = $page->title . ' (Copy)';
        $copySlug = $page->slug . '-copy-' . Str::random(4);

        $newPage = Page::create([
            'title' => $copyTitle,
            'slug' => $copySlug,
            'template' => $page->template,
            'status' => 'draft',
            'published_at' => null,
            'author_id' => Auth::id(),
            'content_json' => $page->content_json,
        ]);

        // Duplicate sections
        foreach ($page->sections as $sec) {
            $newPage->sections()->create([
                'section_type' => $sec->section_type,
                'section_title' => $sec->section_title,
                'sort_order' => $sec->sort_order,
                'is_active' => $sec->is_active,
                'data' => $sec->data,
            ]);
        }

        // Duplicate SEO
        if ($page->seo) {
            $newPage->seo()->create([
                'seo_title' => $page->seo->seo_title,
                'meta_description' => $page->seo->meta_description,
                'canonical_url' => url('/' . $copySlug),
                'robots_index' => false,
                'robots_follow' => false,
                'sitemap_include' => false,
            ]);
        }

        AuditLog::record('page_duplicated', "Duplicated page {$page->title} into {$newPage->title}", $newPage);

        return redirect()->route('admin.pages.edit', $newPage)->with('success', 'Page duplicated as a draft.');
    }

    public function destroy(Page $page)
    {
        if ($page->slug === 'home') {
            return back()->with('error', 'The home page is a required system page and cannot be deleted.');
        }

        $title = $page->title;
        $page->delete();

        AuditLog::record('page_deleted', "Deleted page: {$title}");

        return redirect()->route('admin.pages.index')->with('success', "Page '{$title}' was deleted successfully.");
    }
}
