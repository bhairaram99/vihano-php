<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Inquiry;
use App\Models\MediaFile;
use App\Models\Page;
use App\Models\RedirectRule;
use App\Services\SeoService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPages = Page::count();
        $publishedPages = Page::where('status', 'published')->count();
        $draftPages = Page::where('status', 'draft')->count();

        $totalInquiries = Inquiry::count();
        $newInquiries = Inquiry::where('status', 'new')->count();

        $totalMedia = MediaFile::count();
        $totalRedirects = RedirectRule::count();

        $recentInquiries = Inquiry::latest()->take(6)->get();
        $recentAuditLogs = AuditLog::latest('created_at')->take(8)->get();

        $seoIssues = SeoService::runDiagnostics();
        $criticalSeoCount = count(array_filter($seoIssues, fn($i) => $i['severity'] === 'danger'));
        $warningSeoCount = count(array_filter($seoIssues, fn($i) => $i['severity'] === 'warning'));

        return view('admin.dashboard', compact(
            'totalPages',
            'publishedPages',
            'draftPages',
            'totalInquiries',
            'newInquiries',
            'totalMedia',
            'totalRedirects',
            'recentInquiries',
            'recentAuditLogs',
            'seoIssues',
            'criticalSeoCount',
            'warningSeoCount'
        ));
    }
}
