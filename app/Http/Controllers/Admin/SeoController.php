<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Services\SeoService;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function index()
    {
        $defaultTitle = SiteSetting::get('default_meta_title');
        $defaultDesc = SiteSetting::get('default_meta_description');
        $defaultOgImage = SiteSetting::get('default_og_image');
        $robotsTxt = SiteSetting::get('robots_txt_content');
        $googleVerification = SiteSetting::get('google_site_verification');
        $bingVerification = SiteSetting::get('bing_site_verification');

        $issues = SeoService::runDiagnostics();

        return view('admin.seo.index', compact(
            'defaultTitle',
            'defaultDesc',
            'defaultOgImage',
            'robotsTxt',
            'googleVerification',
            'bingVerification',
            'issues'
        ));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'default_meta_title' => 'required|string|max:255',
            'default_meta_description' => 'required|string|max:500',
            'default_og_image' => 'nullable|string|max:255',
            'robots_txt_content' => 'required|string',
            'google_site_verification' => 'nullable|string|max:255',
            'bing_site_verification' => 'nullable|string|max:255',
        ]);

        foreach ($validated as $key => $val) {
            SiteSetting::set($key, $val, 'seo');
        }

        AuditLog::record('seo_settings_updated', 'Updated site-wide SEO defaults and robots.txt configuration.');

        return back()->with('success', 'Global SEO settings and robots.txt updated successfully.');
    }

    public function diagnostics()
    {
        $issues = SeoService::runDiagnostics();
        $pages = Page::with('seo')->orderBy('title')->get();

        return view('admin.seo.diagnostics', compact('issues', 'pages'));
    }
}
