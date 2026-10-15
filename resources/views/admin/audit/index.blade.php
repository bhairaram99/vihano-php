@extends('layouts.admin')

@section('title', 'Security Audit Trail')
@section('page_title', 'Security Audit Trail & Administrative Logs')

@section('content')
<div class="space-y-6">

    <!-- Filters Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('admin.audit.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Search audit trail by description, user, IP..." 
                   class="px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-1 focus:ring-sky-500 outline-none w-full sm:w-72">

            <select name="action" class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs outline-none">
                <option value="">All Actions</option>
                @foreach($actions as $act)
                    <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ $act }}</option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-xl text-xs transition-colors">
                Filter
            </button>
            @if(request()->hasAny(['search', 'action']))
                <a href="{{ route('admin.audit.index') }}" class="px-3 py-2 text-xs font-semibold text-slate-500 hover:text-slate-800">Clear</a>
            @endif
        </form>

        <div class="text-xs text-slate-400">
            Immutable log of all administrative actions.
        </div>
    </div>

    <!-- Audit Logs Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-bold tracking-wider">
                    <th class="py-3 px-4">Timestamp</th>
                    <th class="py-3 px-4">Administrator</th>
                    <th class="py-3 px-4">Action</th>
                    <th class="py-3 px-4">Event Description</th>
                    <th class="py-3 px-4">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                            {{ $log->created_at->format('M d, Y H:i:s') }}
                            <span class="text-[10px] text-slate-400 font-normal block">{{ $log->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-slate-800">{{ $log->user_name }}</span>
                            @if($log->user)
                                <span class="text-[10px] text-slate-400 block capitalize">{{ str_replace('_', ' ', $log->user->role) }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                                {{ str_contains($log->action, 'delete') ? 'bg-rose-100 text-rose-700' : (str_contains($log->action, 'login') ? 'bg-sky-100 text-sky-700' : 'bg-slate-100 text-slate-700') }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-700">
                            {{ $log->description }}
                        </td>
                        <td class="py-3.5 px-4 font-mono text-slate-500 text-[11px] whitespace-nowrap">
                            {{ $log->ip_address ?: '127.0.0.1' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400">No audit logs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-slate-100">
            {{ $logs->links() }}
        </div>
    </div>

</div>
@endsection
