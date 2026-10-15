@extends('layouts.admin')

@section('title', 'Operational Dashboard')
@section('page_title', 'Operational Dashboard')

@section('content')
<div class="space-y-8">

    <!-- KPI STATS CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- 1. Published Pages -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Published Pages</span>
                <div class="text-3xl font-black text-slate-900 mt-1">{{ $publishedPages }}</div>
                <span class="text-xs text-slate-500 mt-1 inline-block">{{ $draftPages }} draft pages</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <!-- 2. Leads / Inquiries -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Submissions</span>
                <div class="text-3xl font-black text-slate-900 mt-1">{{ $totalInquiries }}</div>
                <span class="text-xs font-semibold text-rose-500 mt-1 inline-block">{{ $newInquiries }} pending follow-up</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
        </div>

        <!-- 3. Media Assets -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Media Assets</span>
                <div class="text-3xl font-black text-slate-900 mt-1">{{ $totalMedia }}</div>
                <span class="text-xs text-slate-500 mt-1 inline-block">Images & Documents</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        </div>

        <!-- 4. Active Redirects -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Redirect Rules</span>
                <div class="text-3xl font-black text-slate-900 mt-1">{{ $totalRedirects }}</div>
                <span class="text-xs text-emerald-600 font-semibold mt-1 inline-block">301/302 Active</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
            </div>
        </div>
    </div>

    <!-- SEO HEALTH ALERT WIDGET -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
            <div>
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>SEO Readiness & Health Scanner</span>
                </h2>
                <p class="text-xs text-slate-500">Live technical audit of meta titles, descriptions, canonical URLs, and indexability.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $criticalSeoCount > 0 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                    {{ $criticalSeoCount }} Critical Issues
                </span>
                <a href="{{ route('admin.seo.diagnostics') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700 underline">
                    Full Report &rarr;
                </a>
            </div>
        </div>

        @if(count($seoIssues) > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-500 uppercase tracking-wider">
                            <th class="py-2.5 px-3">Page</th>
                            <th class="py-2.5 px-3">Diagnostic Finding</th>
                            <th class="py-2.5 px-3">Recommended Fix</th>
                            <th class="py-2.5 px-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach(array_slice($seoIssues, 0, 4) as $issue)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-3 font-bold text-slate-800">{{ $issue['page_title'] }}</td>
                                <td class="py-2.5 px-3">
                                    <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $issue['severity'] === 'danger' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $issue['issue'] }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-slate-600">{{ $issue['recommendation'] }}</td>
                                <td class="py-2.5 px-3 text-right">
                                    <a href="{{ route('admin.pages.edit', $issue['page_id']) }}" class="text-sky-600 hover:text-sky-800 font-bold">Edit SEO</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4 bg-emerald-50 rounded-xl text-xs font-semibold text-emerald-800">
                All pages pass core metadata, canonical, and indexability checks!
            </div>
        @endif
    </div>

    <!-- TWO COLUMNS: RECENT INQUIRIES & RECENT ACTIVITY -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Recent Inquiries -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900">Recent Student Inquiries</h2>
                <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700">View All &rarr;</a>
            </div>

            @if($recentInquiries->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-500 uppercase tracking-wider">
                                <th class="py-2 px-3">Student</th>
                                <th class="py-2 px-3">Target Country</th>
                                <th class="py-2 px-3">Phone</th>
                                <th class="py-2 px-3">Status</th>
                                <th class="py-2 px-3 text-right">Manage</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($recentInquiries as $inq)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-2.5 px-3">
                                        <div class="font-bold text-slate-900">{{ $inq->name }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $inq->city ?: 'City not specified' }}</div>
                                    </td>
                                    <td class="py-2.5 px-3 font-semibold text-slate-700">
                                        {{ $inq->preferred_country ?: 'General' }}
                                    </td>
                                    <td class="py-2.5 px-3 text-slate-600">{{ $inq->phone }}</td>
                                    <td class="py-2.5 px-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold capitalize 
                                            {{ $inq->status === 'new' ? 'bg-rose-100 text-rose-700' : ($inq->status === 'contacted' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700') }}">
                                            {{ $inq->status }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 text-right">
                                        <a href="{{ route('admin.inquiries.show', $inq) }}" class="text-sky-600 hover:text-sky-800 font-bold">Details</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-xs text-slate-500 py-4 text-center">No inquiries submitted yet.</p>
            @endif
        </div>

        <!-- Right: Audit Logs Activity -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900">Recent Admin Activity</h2>
                <a href="{{ route('admin.audit.index') }}" class="text-xs font-bold text-sky-600 hover:text-sky-700">View Trail &rarr;</a>
            </div>

            <div class="space-y-3">
                @foreach($recentAuditLogs as $log)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs flex flex-col gap-1">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-900">{{ $log->user_name }}</span>
                            <span class="text-[10px] text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-slate-600 truncate">{{ $log->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</div>
@endsection
