@extends('layouts.admin')

@section('title', 'Student Submissions')
@section('page_title', 'Student Inquiries & Consultation Submissions')

@section('content')
<div class="space-y-6">

    <!-- Counters Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <a href="{{ route('admin.inquiries.index') }}" class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-sm block hover:border-sky-300 transition-colors">
            <span class="text-xs font-bold text-slate-500 uppercase">Total Leads</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $counts['total'] }}</div>
        </a>
        <a href="{{ route('admin.inquiries.index', ['status' => 'new']) }}" class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-sm block hover:border-rose-300 transition-colors">
            <span class="text-xs font-bold text-rose-500 uppercase">New / Unread</span>
            <div class="text-2xl font-black text-rose-600 mt-1">{{ $counts['new'] }}</div>
        </a>
        <a href="{{ route('admin.inquiries.index', ['status' => 'in_progress']) }}" class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-sm block hover:border-amber-300 transition-colors">
            <span class="text-xs font-bold text-amber-500 uppercase">In Progress</span>
            <div class="text-2xl font-black text-amber-600 mt-1">{{ $counts['in_progress'] }}</div>
        </a>
        <a href="{{ route('admin.inquiries.index', ['status' => 'contacted']) }}" class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-sm block hover:border-sky-300 transition-colors">
            <span class="text-xs font-bold text-sky-500 uppercase">Contacted</span>
            <div class="text-2xl font-black text-sky-600 mt-1">{{ $counts['contacted'] }}</div>
        </a>
        <a href="{{ route('admin.inquiries.index', ['status' => 'closed']) }}" class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-sm block hover:border-emerald-300 transition-colors">
            <span class="text-xs font-bold text-emerald-500 uppercase">Closed / Enrolled</span>
            <div class="text-2xl font-black text-emerald-600 mt-1">{{ $counts['closed'] }}</div>
        </a>
    </div>

    <!-- Filters & CSV Export Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('admin.inquiries.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Search student, email, phone, city..." 
                   class="px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-1 focus:ring-sky-500 outline-none w-full sm:w-64">

            <select name="status" class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs outline-none">
                <option value="">All Statuses</option>
                <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="contacted" {{ request('status') === 'contacted' ? 'selected' : '' }}>Contacted</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-xl text-xs transition-colors">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.inquiries.export') }}" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>Export CSV</span>
        </a>
    </div>

    <!-- Inquiries Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-bold tracking-wider">
                    <th class="py-3 px-4">Date</th>
                    <th class="py-3 px-4">Student Details</th>
                    <th class="py-3 px-4">Target Country</th>
                    <th class="py-3 px-4">Education & Intake</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($inquiries as $inq)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-4 font-bold text-slate-900">
                            {{ $inq->created_at->format('M d, Y') }}
                            <span class="text-[10px] text-slate-400 font-normal block">{{ $inq->created_at->format('H:i') }}</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-bold text-slate-900 text-sm">{{ $inq->name }}</div>
                            <div class="text-slate-500 text-[11px]">{{ $inq->email }} • {{ $inq->phone }}</div>
                            @if($inq->city)
                                <div class="text-[10px] text-slate-400">City: {{ $inq->city }}</div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-700">
                            {{ $inq->preferred_country ?: 'General Consultation' }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">
                            <div>{{ $inq->latest_education ?: 'N/A' }}</div>
                            <div class="text-[11px] text-slate-400">{{ $inq->preferred_intake ?: 'Any intake' }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                {{ $inq->status === 'new' ? 'bg-rose-100 text-rose-700' : ($inq->status === 'in_progress' ? 'bg-amber-100 text-amber-700' : ($inq->status === 'contacted' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700')) }}">
                                {{ str_replace('_', ' ', $inq->status) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right space-x-2">
                            <a href="{{ route('admin.inquiries.show', $inq) }}" class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 hover:bg-sky-100 font-bold text-xs inline-block">
                                View & Note
                            </a>
                            <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" class="inline" onsubmit="return confirm('Delete this inquiry record?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1 text-slate-400 hover:text-rose-600" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">No submissions found matching criteria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-slate-100">
            {{ $inquiries->links() }}
        </div>
    </div>

</div>
@endsection
