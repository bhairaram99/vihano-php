@extends('layouts.admin')

@section('title', 'Edit Menu: ' . $menu->name)
@section('page_title', 'Edit Menu: ' . $menu->name)

@section('content')
<div class="space-y-8" x-data="{
    usePageLink: true,
    selectedPageUrl: '',
    selectedPageTitle: '',
    setPage(e) {
        let opt = e.target.options[e.target.selectedIndex];
        this.selectedPageUrl = opt.getAttribute('data-url') || '';
        this.selectedPageTitle = opt.text || '';
    }
}">

    <div class="flex items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Editing Menu</div>
            <div class="text-lg font-black text-slate-900">{{ $menu->name }} <span class="text-xs font-mono text-slate-400">({{ $menu->location }})</span></div>
        </div>

        <a href="{{ route('admin.menus.index') }}" class="px-3 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
            &larr; Back to Menus
        </a>
    </div>

    <!-- Add Item Form -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4">Add Menu Item</h2>
        
        <form action="{{ route('admin.menus.items.store', $menu) }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <!-- Link Type Toggle -->
                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Link From Existing Page</label>
                    <select @change="setPage($event)" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white">
                        <option value="">-- Choose a Page --</option>
                        @foreach($publishedPages as $p)
                            <option value="{{ $p->id }}" data-url="{{ $p->slug === 'home' ? '/' : '/' . $p->slug }}">{{ $p->title }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Label -->
                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Item Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Study in USA" x-model="selectedPageTitle" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-none">
                </div>

                <!-- URL -->
                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Target URL *</label>
                    <input type="text" name="url" required placeholder="/study-abroad/usa" x-model="selectedPageUrl" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono outline-none">
                </div>

                <!-- Target -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Target</label>
                    <select name="target" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white">
                        <option value="_self">Same Window (_self)</option>
                        <option value="_blank">New Tab (_blank)</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-sky-600 hover:bg-sky-500 text-white font-bold py-2 px-6 rounded-xl text-xs shadow-sm transition-all">
                    + Add to Menu
                </button>
            </div>
        </form>
    </div>

    <!-- Items List Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-bold tracking-wider">
                    <th class="py-3 px-4">Order</th>
                    <th class="py-3 px-4">Title</th>
                    <th class="py-3 px-4">URL</th>
                    <th class="py-3 px-4">Target</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($menu->allItems as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-600">{{ $item->sort_order }}</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">
                            @if($item->parent_id)
                                <span class="text-slate-400 font-normal mr-1">↳</span>
                            @endif
                            {{ $item->title }}
                        </td>
                        <td class="py-3.5 px-4 font-mono text-slate-600">{{ $item->url }}</td>
                        <td class="py-3.5 px-4 text-slate-500">{{ $item->target }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $item->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                {{ $item->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <form action="{{ route('admin.menus.items.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Remove this menu item?')">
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
                        <td colspan="6" class="py-8 text-center text-slate-400">No items configured in this menu yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
