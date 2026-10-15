@extends('layouts.admin')

@section('title', 'Redirect Manager')
@section('page_title', 'URL Redirect Manager (301 / 302)')

@section('content')
<div class="space-y-8">

    <!-- Add Redirect Form -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-1">Create URL Migration / Redirect Rule</h2>
        <p class="text-xs text-slate-500 mb-6">Redirect legacy URLs or outdated paths permanently (301) or temporarily (302) with automatic loop prevention.</p>

        <form action="{{ route('admin.redirects.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
            @csrf

            <div class="sm:col-span-5">
                <label for="source_url" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Source Path (Old URL) *</label>
                <div class="flex items-center">
                    <span class="px-3 py-2 rounded-l-xl bg-slate-100 border border-r-0 border-slate-200 text-slate-500 text-xs font-mono">/</span>
                    <input type="text" 
                           name="source_url" 
                           id="source_url" 
                           required 
                           placeholder="old-study-abroad-page" 
                           class="w-full px-3 py-2 rounded-r-xl border border-slate-200 text-xs font-mono outline-none">
                </div>
            </div>

            <div class="sm:col-span-4">
                <label for="target_url" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Target Destination (New URL) *</label>
                <input type="text" 
                       name="target_url" 
                       id="target_url" 
                       required 
                       placeholder="/study-abroad/usa or https://..." 
                       class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono outline-none">
            </div>

            <div class="sm:col-span-2">
                <label for="status_code" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">HTTP Code</label>
                <select name="status_code" id="status_code" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white">
                    <option value="301">301 (Permanent)</option>
                    <option value="302">302 (Temporary)</option>
                </select>
            </div>

            <div class="sm:col-span-1">
                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-500 text-white font-bold py-2 px-3 rounded-xl text-xs shadow-sm transition-all">
                    Add
                </button>
            </div>
        </form>
    </div>

    <!-- Active Redirects Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-bold tracking-wider">
                    <th class="py-3 px-4">Source URL</th>
                    <th class="py-3 px-4">Target Destination</th>
                    <th class="py-3 px-4">Status Code</th>
                    <th class="py-3 px-4">Hits Counter</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($redirects as $rule)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900">{{ $rule->source_url }}</td>
                        <td class="py-3.5 px-4 font-mono text-sky-600">{{ $rule->target_url }}</td>
                        <td class="py-3.5 px-4 font-bold">
                            <span class="px-2 py-0.5 rounded text-[10px] {{ $rule->status_code === 301 ? 'bg-indigo-100 text-indigo-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $rule->status_code }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-600">{{ number_format($rule->hits_count) }} hits</td>
                        <td class="py-3.5 px-4">
                            <form action="{{ route('admin.redirects.toggle', $rule) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $rule->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $rule->is_active ? 'Active' : 'Disabled' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <form action="{{ route('admin.redirects.destroy', $rule) }}" method="POST" class="inline" onsubmit="return confirm('Delete this redirect rule?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">No redirect rules created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-slate-100">
            {{ $redirects->links() }}
        </div>
    </div>

</div>
@endsection
