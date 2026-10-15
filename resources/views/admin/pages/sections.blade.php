@extends('layouts.admin')

@section('title', 'Sections for ' . $page->title)
@section('page_title', 'Section Builder: ' . $page->title)

@section('content')
<div class="space-y-8">

    <!-- Top Action Header -->
    <div class="flex items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Target Page</div>
            <div class="text-lg font-black text-slate-900">{{ $page->title }} <span class="text-xs font-mono text-slate-400">(/{{ $page->slug }})</span></div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.pages.edit', $page) }}" class="px-3 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                &larr; Back to Page Settings
            </a>
            <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="px-3 py-2 rounded-xl text-xs font-bold text-sky-600 bg-sky-50 hover:bg-sky-100 transition-colors">
                Preview Live Page
            </a>
        </div>
    </div>

    <!-- Add New Section Form -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4">Add Modular Section</h2>
        <form action="{{ route('admin.pages.sections.store', $page) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
            @csrf

            <div class="sm:col-span-5">
                <label for="section_type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Section Type *</label>
                <select name="section_type" id="section_type" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white">
                    <option value="hero">Hero Banner Section</option>
                    <option value="text_image">Text & Image Spotlight</option>
                    <option value="stats_counter">Stats & Trust Counters</option>
                    <option value="destinations_grid">Study Destinations Grid</option>
                    <option value="coaching_highlight">IELTS & PTE Coaching Highlight</option>
                    <option value="testimonials">Student Testimonials & Google Reviews</option>
                    <option value="faqs">FAQs Accordion</option>
                    <option value="cta_banner">Call To Action Banner</option>
                </select>
            </div>

            <div class="sm:col-span-5">
                <label for="section_title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Section Title</label>
                <input type="text" name="section_title" id="section_title" placeholder="e.g. Why Choose Vihaan Overseas" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-none">
            </div>

            <div class="sm:col-span-2">
                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-500 text-white font-bold py-2 px-4 rounded-xl text-xs shadow-sm transition-all">
                    + Add Section
                </button>
            </div>
        </form>
    </div>

    <!-- Existing Sections List -->
    <div class="space-y-4">
        <h2 class="text-base font-bold text-slate-900">Current Page Sections ({{ $sections->count() }})</h2>

        @forelse($sections as $sec)
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-4" x-data="{ expanded: false }">
                <div class="flex items-center justify-between gap-4 flex-wrap">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 font-bold text-xs flex items-center justify-center">
                            {{ $sec->sort_order }}
                        </span>
                        <div>
                            <div class="font-bold text-sm text-slate-900">{{ $sec->section_title ?: ucfirst(str_replace('_', ' ', $sec->section_type)) }}</div>
                            <div class="text-[11px] text-slate-400 uppercase tracking-wider font-mono">Type: {{ $sec->section_type }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $sec->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $sec->is_active ? 'Active' : 'Disabled' }}
                        </span>
                        <button type="button" @click="expanded = !expanded" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">
                            <span x-text="expanded ? 'Close' : 'Configure'"></span>
                        </button>
                        <form action="{{ route('admin.sections.destroy', $sec) }}" method="POST" onsubmit="return confirm('Remove this section?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600" title="Delete section">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Expanded Edit Drawer -->
                <div x-show="expanded" x-cloak class="pt-4 border-t border-slate-100">
                    <form action="{{ route('admin.sections.update', $sec) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Section Title</label>
                                <input type="text" name="section_title" value="{{ old('section_title', $sec->section_title) }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                            </div>
                            <div class="flex items-center pt-6">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" {{ $sec->is_active ? 'checked' : '' }} class="rounded text-sky-600">
                                    <span class="text-xs font-bold text-slate-800">Display this section publicly</span>
                                </label>
                            </div>
                        </div>

                        <!-- Data Fields for known types -->
                        @if(isset($sec->data['heading']))
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Heading</label>
                                <input type="text" name="data[heading]" value="{{ $sec->data['heading'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                            </div>
                        @endif

                        @if(isset($sec->data['description']) || isset($sec->data['content']))
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Content / Description</label>
                                <textarea name="data[{{ isset($sec->data['description']) ? 'description' : 'content' }}]" rows="3" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">{{ $sec->data['description'] ?? $sec->data['content'] }}</textarea>
                            </div>
                        @endif

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="bg-sky-600 hover:bg-sky-500 text-white font-bold py-2 px-5 rounded-xl text-xs shadow-sm">
                                Save Section
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl p-8 border border-slate-200 text-center text-slate-400 text-xs">
                No sections defined for this page yet. Use the form above to add your first modular section.
            </div>
        @endforelse
    </div>

</div>
@endsection
