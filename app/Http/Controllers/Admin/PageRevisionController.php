<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Page;
use App\Models\PageRevision;
use App\Models\SeoMeta;

class PageRevisionController extends Controller
{
    public function index(Page $page)
    {
        $revisions = $page->revisions()->with('user')->paginate(20);
        return view('admin.pages.revisions', compact('page', 'revisions'));
    }

    public function restore(Page $page, PageRevision $revision)
    {
        if ($revision->page_id !== $page->id) {
            abort(404);
        }

        $snapshot = $revision->snapshot;
        if (!empty($snapshot['page'])) {
            $pageData = $snapshot['page'];
            $page->update([
                'title' => $pageData['title'],
                'slug' => $pageData['slug'],
                'template' => $pageData['template'],
                'status' => $pageData['status'],
                'content_json' => $pageData['content_json'] ?? null,
            ]);
        }

        if (!empty($snapshot['seo'])) {
            $seoData = $snapshot['seo'];
            unset($seoData['id'], $seoData['page_id'], $seoData['created_at'], $seoData['updated_at']);
            SeoMeta::updateOrCreate(['page_id' => $page->id], $seoData);
        }

        AuditLog::record('revision_restored', "Restored revision '{$revision->title}' for page {$page->title}", $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', "Page restored to '{$revision->title}'.");
    }
}
