@extends('layouts.admin')
@section('title', 'Edit Menu: '.$menu->name)
@section('page_title', 'Edit Menu: '.$menu->name)
@section('content')
<div class="space-y-6">
    <div class="vo-admin-help">These menus appear on the public website. Set a parent to create dropdowns. For Coaching, use a category (Online or Offline) as the parent for programme links. Hidden items stay in the admin panel. Links to unpublished pages are hidden from visitors.</div>
    <a class="text-sky-700 text-sm" href="{{ route('admin.menus.index') }}">← All menus</a>
    <div class="bg-white p-6 rounded-xl border border-slate-200">
        <h2 class="font-bold mb-4">Add a menu item</h2>
        <form action="{{ route('admin.menus.items.store', $menu) }}" method="post" class="space-y-4">
            @csrf
            <label class="block text-xs font-bold">Use a published page
            <select class="w-full mt-2 p-2 border rounded-lg text-sm" onchange="if(this.selectedOptions[0].dataset.url){this.form.elements.url.value=this.selectedOptions[0].dataset.url;this.form.elements.title.value=this.selectedOptions[0].textContent;}">
                <option value="">Choose a page or enter a custom link</option>@foreach($publishedPages as $p)<option data-url="{{ $p->slug === 'home' ? '/' : '/'.$p->slug }}">{{ $p->title }}</option>@endforeach
            </select></label>
            @include('admin.menus.item-fields', ['item' => null])
            <button type="submit" class="bg-sky-700 text-white px-5 py-2 rounded-lg text-sm font-bold">Add menu item</button>
        </form>
    </div>
    <h2 class="font-bold">Current menu items</h2>
    @foreach($menu->allItems->sortBy(fn ($i) => sprintf('%04d-%04d', $i->parent_id ?? 0, $i->sort_order)) as $item)
        <details class="bg-white p-5 rounded-xl border border-slate-200"><summary class="flex items-center gap-3 cursor-pointer font-bold text-sm"><span class="text-slate-400">{{ $item->sort_order }}</span>{{ $item->title }}<span class="text-xs font-normal text-slate-400">{{ $item->parent?->title ? 'under '.$item->parent->title : 'Top level' }}</span><span class="ml-auto text-xs {{ $item->is_active ? 'text-emerald-700' : 'text-slate-400' }}">{{ $item->is_active ? 'Visible' : 'Hidden' }}</span></summary>
            <form method="post" action="{{ route('admin.menus.items.update', $item) }}" class="space-y-4 mt-5">@csrf @method('PUT')@include('admin.menus.item-fields', ['item' => $item])<button type="submit" class="bg-sky-700 text-white px-5 py-2 rounded-lg text-sm font-bold">Save menu item</button></form>
            <form method="post" action="{{ route('admin.menus.items.destroy', $item) }}" class="mt-4" onsubmit="return confirm('Delete this item and its child links?')">@csrf @method('DELETE')<button class="text-rose-700 text-xs" type="submit">Delete menu item</button></form>
        </details>
    @endforeach
</div>
@endsection
