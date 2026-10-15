@extends('layouts.admin')

@section('title', 'Revisions for ' . $page->title)
@section('page_title', 'Revisions: ' . $page->title)

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Version History</div>
            <div class="text-lg font-black text-slate-900">{{ $page->title }}</div>
        </div>

        <a href="{{ route('admin.pages.edit', $page) }}" class="px-3 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
            &larr; Back to Editor
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-bold tracking-wider">
                    <th class="py-3 px-4">Revision Date</th>
                    <th class="py-3 px-4">Author</th>
                    <th class="py-3 px-4">Revision Snapshot Summary</th>
                    <th class="py-3 px-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($revisions as $rev)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-4 font-bold text-slate-900">
                            {{ $rev->created_at->format('M d, Y H:i:s') }}
                            <span class="text-slate-400 font-normal block text-[11px]">{{ $rev->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-medium">
                            {{ $rev->user ? $rev->user->name : 'System' }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 font-mono text-[11px]">
                            @php
                                $snap = $rev->snapshot;
                                $sectionsCount = isset($snap['sections']) ? count($snap['sections']) : 0;
                            @endphp
                            Title: "{{ $snap['page']['title'] ?? '' }}" | {{ $sectionsCount }} sections
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <form action="{{ route('admin.pages.revisions.restore', [$page, $rev]) }}" method="POST" onsubmit="return confirm('Restore this version? Current page content will be overwritten.')">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs transition-colors">
                                    Restore This Snapshot
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-400">
                            No revision history recorded for this page yet. Revisions are created automatically whenever you save page changes.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-slate-100">
            {{ $revisions->links() }}
        </div>
    </div>

</div>
@endsection
