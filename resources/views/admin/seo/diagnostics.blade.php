@extends('layouts.admin')

@section('title', 'SEO Technical Diagnostics')
@section('page_title', 'SEO Technical Diagnostics & Audit Checklist')

@section('content')
<div class="space-y-8">

    <div class="flex items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Health Scanner</div>
            <div class="text-lg font-black text-slate-900">Search Engine Optimization Audit Report</div>
        </div>

        <a href="{{ route('admin.seo.index') }}" class="px-3 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
            &larr; Back to SEO Defaults
        </a>
    </div>

    <!-- Issues Summary Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-4">
        <h2 class="text-base font-bold text-slate-900">Identified Technical Issues & Recommendations</h2>

        @if(count($issues) > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-bold tracking-wider">
                            <th class="py-3 px-4">Severity</th>
                            <th class="py-3 px-4">Page Title</th>
                            <th class="py-3 px-4">Detected Problem</th>
                            <th class="py-3 px-4">Recommendation</th>
                            <th class="py-3 px-4 text-right">Fix</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($issues as $issue)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                                        {{ $issue['severity'] === 'danger' ? 'bg-rose-100 text-rose-700' : ($issue['severity'] === 'warning' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700') }}">
                                        {{ $issue['severity'] }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-900">{{ $issue['page_title'] }}</td>
                                <td class="py-3 px-4 text-slate-700 font-medium">{{ $issue['issue'] }}</td>
                                <td class="py-3 px-4 text-slate-500">{{ $issue['recommendation'] }}</td>
                                <td class="py-3 px-4 text-right">
                                    <a href="{{ route('admin.pages.edit', $issue['page_id']) }}" class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 hover:bg-sky-100 font-bold text-xs">
                                        Edit Page
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6 bg-emerald-50 rounded-2xl border border-emerald-200 text-emerald-800 text-xs font-semibold">
                ✓ Fantastic! Zero technical SEO errors detected across all pages.
            </div>
        @endif
    </div>

    <!-- Complete Page-by-Page Audit Inventory -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-4">
        <h2 class="text-base font-bold text-slate-900">Complete Page Inventory Audit ({{ $pages->count() }} Pages)</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-bold tracking-wider">
                        <th class="py-3 px-4">Page Title</th>
                        <th class="py-3 px-4">SEO Title</th>
                        <th class="py-3 px-4">Meta Description Length</th>
                        <th class="py-3 px-4">Canonical URL</th>
                        <th class="py-3 px-4">Robots</th>
                        <th class="py-3 px-4">Sitemap</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($pages as $page)
                        @php $seo = $page->seo; @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 font-bold text-slate-900">
                                <a href="{{ route('admin.pages.edit', $page) }}" class="hover:text-sky-600">{{ $page->title }}</a>
                                <span class="block text-[10px] text-slate-400 font-mono">/{{ $page->slug }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-600 max-w-xs truncate font-mono text-[11px]">
                                {{ $seo?->seo_title ?: 'Not set (using default)' }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                @if(!empty($seo?->meta_description))
                                    <span class="{{ strlen($seo->meta_description) < 70 ? 'text-amber-600' : 'text-emerald-600' }} font-bold">
                                        {{ strlen($seo->meta_description) }} chars
                                    </span>
                                @else
                                    <span class="text-rose-500 font-bold">Missing</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-500 text-[11px] max-w-xs truncate">
                                {{ $seo?->canonical_url ?: $page->getUrl() }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $seo?->robots_index ?? true ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $seo?->robots_index ?? true ? 'INDEX' : 'NOINDEX' }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $seo?->sitemap_include ?? true ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $seo?->sitemap_include ?? true ? 'Included' : 'Excluded' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
