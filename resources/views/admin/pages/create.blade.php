@extends('layouts.admin')

@section('title', 'Create Page')
@section('page_title', 'Create New Page')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200/80 p-8 shadow-sm">
    <form action="{{ route('admin.pages.store') }}" method="POST" class="space-y-6" x-data="{ title: '', slug: '', updateSlug() { this.slug = this.title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''); } }">
        @csrf

        <!-- Page Title -->
        <div>
            <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Page Title *</label>
            <input type="text" 
                   name="title" 
                   id="title" 
                   required 
                   x-model="title"
                   @input="updateSlug()"
                   value="{{ old('title') }}" 
                   placeholder="e.g. Study in Switzerland"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none">
            @error('title') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Slug / URL -->
        <div>
            <label for="slug" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Page Slug / URL *</label>
            <div class="flex items-center">
                <span class="px-3 py-2.5 rounded-l-xl bg-slate-100 border border-r-0 border-slate-200 text-slate-500 text-xs font-mono">
                    {{ url('/') }}/
                </span>
                <input type="text" 
                       name="slug" 
                       id="slug" 
                       required 
                       x-model="slug"
                       value="{{ old('slug') }}" 
                       placeholder="study-in-switzerland"
                       class="w-full px-4 py-2.5 rounded-r-xl border border-slate-200 text-sm font-mono focus:border-sky-500 focus:ring-1 focus:ring-sky-500 outline-none">
            </div>
            @error('slug') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Template -->
        <div>
            <label for="template" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Page Template *</label>
            <select name="template" id="template" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:border-sky-500 outline-none">
                @foreach($templates as $val => $label)
                    <option value="{{ $val }}" {{ old('template') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('template') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Status & Publication Date -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Initial Status *</label>
                <select name="status" id="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:border-sky-500 outline-none">
                    <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Hidden from Public)</option>
                    <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published (Live Immediately)</option>
                </select>
            </div>

            <div>
                <label for="published_at" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Publication Date</label>
                <input type="datetime-local" 
                       name="published_at" 
                       id="published_at" 
                       value="{{ old('published_at') }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.pages.index') }}" class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-xs font-bold">Cancel</a>
            <button type="submit" class="bg-sky-600 hover:bg-sky-500 text-white font-bold px-6 py-2.5 rounded-xl text-xs shadow-sm transition-all">
                Create & Continue to Editor
            </button>
        </div>
    </form>
</div>
@endsection
