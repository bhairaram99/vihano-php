@extends('layouts.admin')

@section('title', 'Page Management')
@section('page_title', 'Page Management')

@section('content')
<div class="space-y-6">

    <!-- Action Bar & Filter -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('admin.pages.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Search pages by title or slug..." 
                   class="px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-1 focus:ring-sky-500 outline-none w-full sm:w-64">
            
            <select name="status" class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs outline-none">
                <option value="">All Statuses</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-xl text-xs transition-colors">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.pages.index') }}" class="px-3 py-2 text-xs font-semibold text-slate-500 hover:text-slate-800">Clear</a>
            @endif
        </form>

        <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-500 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Create New Page</span>
        </a>
    </div>

    <!-- Pages Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                        <th class="py-3 px-4">Title & URL</th>
                        <th class="py-3 px-4">Template</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">SEO Index</th>
                        <th class="py-3 px-4">Last Updated</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pages as $page)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900 text-sm">{{ $page->title }}</div>
                                <div class="text-slate-400 font-mono text-[11px] mt-0.5">/{{ $page->slug }}</div>
                            </td>
                            <td class="py-3.5 px-4 font-medium text-slate-600 capitalize">
                                {{ $page->template }}
                            </td>
                            <td class="py-3.5 px-4">
                                <form action="{{ route('admin.pages.toggle-status', $page) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider transition-colors
                                            {{ $page->status === 'published' ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-amber-100 text-amber-800 hover:bg-amber-200' }}"
                                            title="Click to toggle status">
                                        {{ $page->status }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($page->seo && $page->seo->robots_index)
                                    <span class="inline-flex items-center gap-1 text-emerald-600 font-bold text-[11px]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Indexable
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-rose-500 font-bold text-[11px]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Noindex
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-500">
                                {{ ($page->updated_at ?? now())->format('M d, Y') }}
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-2">
                                <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="p-1.5 text-slate-400 hover:text-sky-600 inline-block" title="View Public Page">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('admin.pages.sections.index', $page) }}" class="p-1.5 text-slate-400 hover:text-indigo-600 inline-block font-bold text-xs" title="Section Builder">
                                    Sections
                                </a>
                                <a href="{{ route('admin.pages.edit', $page) }}" class="p-1.5 text-sky-600 hover:text-sky-800 inline-block font-bold" title="Edit Page & SEO">
                                    Edit
                                </a>
                                <form action="{{ route('admin.pages.duplicate', $page) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-amber-600" title="Duplicate Page">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    </button>
                                </form>
                                @if($page->slug !== 'home')
                                    <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this page? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600" title="Delete Page">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">No pages found matching criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $pages->links() }}
        </div>
    </div>

</div>
@endsection
