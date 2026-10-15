@extends('layouts.admin')

@section('title', 'Navigation Menus')
@section('page_title', 'Navigation Menu Manager')

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-2">Configured Navigation Menus</h2>
        <p class="text-xs text-slate-500 mb-6">Manage links displayed in the website header, footer destinations, quick links, and services.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($menus as $menu)
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 hover:border-sky-300 transition-colors flex items-center justify-between">
                    <div>
                        <div class="font-bold text-slate-900 text-sm">{{ $menu->name }}</div>
                        <div class="text-xs text-slate-400 font-mono mt-0.5">Location: {{ $menu->location }}</div>
                        <div class="text-xs font-semibold text-sky-600 mt-2">{{ $menu->all_items_count }} Menu Items</div>
                    </div>

                    <a href="{{ route('admin.menus.edit', $menu) }}" class="bg-sky-600 hover:bg-sky-500 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-sm transition-all">
                        Manage Links &rarr;
                    </a>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
