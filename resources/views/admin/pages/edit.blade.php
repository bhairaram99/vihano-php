@extends('layouts.admin')

@section('title', 'Edit Page: ' . $page->title)
@section('page_title', 'Edit Page: ' . $page->title)

@section('content')
<div class="space-y-8" x-data="{
    activeTab: 'general',
    seoTitle: {{ \Illuminate\Support\Js::from(old('seo_title', $page->seo?->seo_title ?? $page->title)) }},
    seoDesc: {{ \Illuminate\Support\Js::from(old('meta_description', $page->seo?->meta_description ?? '')) }}
}">

    <!-- Top Action Header -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center gap-3">
            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider 
                {{ $page->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                {{ $page->status }}
            </span>
            <span class="text-xs text-slate-500 font-mono">{{ $page->getUrl() }}</span>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.pages.content.edit', $page) }}" class="px-4 py-2 rounded-xl bg-sky-700 text-white text-xs font-bold">Edit Website Content</a>
            <a href="{{ route('admin.pages.sections.index', $page) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-bold transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span>Section Builder ({{ $page->sections->count() }})</span>
            </a>

            <a href="{{ route('admin.pages.revisions.index', $page) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-bold transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Revisions ({{ $page->revisions->count() }})</span>
            </a>

            <a href="{{ $page->getUrl() }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sky-50 text-sky-700 hover:bg-sky-100 text-xs font-bold transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Preview Page</span>
            </a>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="border-b border-slate-200 flex gap-4 text-sm font-bold">
        <button type="button" 
                @click="activeTab = 'general'" 
                :class="activeTab === 'general' ? 'border-sky-600 text-sky-600 border-b-2' : 'text-slate-500 hover:text-slate-800'"
                class="pb-3 px-2 transition-all">
            General Configuration
        </button>
        <button type="button" 
                @click="activeTab = 'seo'" 
                :class="activeTab === 'seo' ? 'border-sky-600 text-sky-600 border-b-2' : 'text-slate-500 hover:text-slate-800'"
                class="pb-3 px-2 transition-all flex items-center gap-1.5">
            <span>SEO & Metadata Controls</span>
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
        </button>
        <button type="button" 
                @click="activeTab = 'social'" 
                :class="activeTab === 'social' ? 'border-sky-600 text-sky-600 border-b-2' : 'text-slate-500 hover:text-slate-800'"
                class="pb-3 px-2 transition-all">
            Social Sharing / Open Graph
        </button>
        <button type="button" 
                @click="activeTab = 'schema'" 
                :class="activeTab === 'schema' ? 'border-sky-600 text-sky-600 border-b-2' : 'text-slate-500 hover:text-slate-800'"
                class="pb-3 px-2 transition-all">
            JSON-LD Schema Markup
        </button>
    </div>

    <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')

        <!-- TAB 1: GENERAL CONFIGURATION -->
        <div x-show="activeTab === 'general'" class="space-y-6 bg-white p-8 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Page Title *</label>
                    <input type="text" 
                           name="title" 
                           id="title" 
                           required 
                           value="{{ old('title', $page->title) }}" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">
                </div>

                <!-- Slug -->
                <div>
                    <label for="slug" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Slug / URL Path *</label>
                    <input type="text" 
                           name="slug" 
                           id="slug" 
                           required 
                           {{ $page->slug === 'home' ? 'readonly' : '' }}
                           value="{{ old('slug', $page->slug) }}" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-mono focus:border-sky-500 outline-none {{ $page->slug === 'home' ? 'bg-slate-100' : '' }}">
                    @if($page->slug === 'home')
                        <span class="text-[11px] text-slate-400 mt-1 block">The root homepage slug cannot be changed.</span>
                    @endif
                </div>

                <!-- Template -->
                <div>
                    <label for="template" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Template Layout *</label>
                    <select name="template" id="template" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:border-sky-500 outline-none">
                        @foreach($templates as $val => $label)
                            <option value="{{ $val }}" {{ old('template', $page->template) === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Publication Status *</label>
                    <select name="status" id="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:border-sky-500 outline-none">
                        <option value="draft" {{ old('status', $page->status) === 'draft' ? 'selected' : '' }}>Draft (Private)</option>
                        <option value="published" {{ old('status', $page->status) === 'published' ? 'selected' : '' }}>Published (Publicly Accessible)</option>
                        <option value="archived" {{ old('status', $page->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>

                <!-- Published At -->
                <div class="sm:col-span-2">
                    <label for="published_at" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Publication Schedule Date</label>
                    <input type="datetime-local" 
                           name="published_at" 
                           id="published_at" 
                           value="{{ old('published_at', $page->published_at ? $page->published_at->format('Y-m-d\TH:i') : '') }}"
                           class="w-full sm:w-1/2 px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">
                </div>
            </div>
        </div>

        <!-- TAB 2: SEO & METADATA CONTROLS -->
        <div x-show="activeTab === 'seo'" class="space-y-6 bg-white p-8 rounded-2xl border border-slate-200/80 shadow-sm">
            <!-- Google SERP Live Snippet Simulator -->
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Search Result Live Preview (Google SERP)</span>
                <div class="bg-white p-4 rounded-xl border border-slate-200 space-y-1 shadow-sm font-sans">
                    <div class="text-xs text-emerald-800 flex items-center gap-1">
                        <span>{{ $page->getUrl() }}</span>
                    </div>
                    <div class="text-lg text-blue-700 font-medium hover:underline cursor-pointer truncate" x-text="seoTitle || 'Page Title | Vihaan Overseas'"></div>
                    <div class="text-xs text-slate-600 line-clamp-2" x-text="seoDesc || 'No meta description configured yet. Search engines will generate an automatic snippet from page text.'"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <!-- SEO Title -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="seo_title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">SEO Title Tag</label>
                        <span class="text-[11px] font-mono" :class="seoTitle.length > 60 ? 'text-amber-600 font-bold' : 'text-slate-400'" x-text="seoTitle.length + ' / 60 chars'"></span>
                    </div>
                    <input type="text" 
                           name="seo_title" 
                           id="seo_title" 
                           x-model="seoTitle"
                           value="{{ old('seo_title', $page->seo?->seo_title) }}" 
                           placeholder="Primary Keyword | Secondary Keyword | Vihaan Overseas"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">
                </div>

                <!-- Meta Description -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="meta_description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Meta Description</label>
                        <span class="text-[11px] font-mono" :class="seoDesc.length > 160 ? 'text-amber-600 font-bold' : 'text-slate-400'" x-text="seoDesc.length + ' / 160 chars'"></span>
                    </div>
                    <textarea name="meta_description" 
                              id="meta_description" 
                              rows="3"
                              x-model="seoDesc"
                              placeholder="Provide a compelling 140-160 character description including targeted location and service benefits..."
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">{{ old('meta_description', $page->seo?->meta_description) }}</textarea>
                </div>

                <!-- Canonical URL -->
                <div>
                    <label for="canonical_url" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Canonical URL</label>
                    <input type="url" 
                           name="canonical_url" 
                           id="canonical_url" 
                           value="{{ old('canonical_url', $page->seo?->canonical_url) }}" 
                           placeholder="{{ $page->getUrl() }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">
                    <span class="text-[11px] text-slate-400 mt-1 block">Leave empty to default to this page's primary URL: {{ $page->getUrl() }}</span>
                </div>

                <!-- Directives: Index & Follow -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" 
                               name="robots_index" 
                               value="1" 
                               {{ old('robots_index', $page->seo?->robots_index ?? true) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-sky-600 focus:ring-0 w-4 h-4">
                        <div>
                            <span class="text-xs font-bold text-slate-800 block">Allow Search Engine Indexing (INDEX)</span>
                            <span class="text-[11px] text-slate-500">Uncheck to mark this page as NOINDEX.</span>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" 
                               name="robots_follow" 
                               value="1" 
                               {{ old('robots_follow', $page->seo?->robots_follow ?? true) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-sky-600 focus:ring-0 w-4 h-4">
                        <div>
                            <span class="text-xs font-bold text-slate-800 block">Follow Links on Page (FOLLOW)</span>
                            <span class="text-[11px] text-slate-500">Uncheck to instruct crawlers NOFOLLOW.</span>
                        </div>
                    </label>
                </div>

                <!-- XML Sitemap Settings -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" 
                               name="sitemap_include" 
                               value="1" 
                               {{ old('sitemap_include', $page->seo?->sitemap_include ?? true) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-sky-600 focus:ring-0 w-4 h-4">
                        <div>
                            <span class="text-xs font-bold text-slate-800 block">Include in XML Sitemap (sitemap.xml)</span>
                            <span class="text-[11px] text-slate-500">Page will be listed in automatically generated sitemap.</span>
                        </div>
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label for="sitemap_priority" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Sitemap Priority</label>
                            <select name="sitemap_priority" id="sitemap_priority" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white">
                                <option value="1.0" {{ old('sitemap_priority', $page->seo?->sitemap_priority) == 1.0 ? 'selected' : '' }}>1.0 (Critical / Home)</option>
                                <option value="0.9" {{ old('sitemap_priority', $page->seo?->sitemap_priority) == 0.9 ? 'selected' : '' }}>0.9 (Top Priority)</option>
                                <option value="0.8" {{ old('sitemap_priority', $page->seo?->sitemap_priority) == 0.8 ? 'selected' : '' }}>0.8 (Standard Content)</option>
                                <option value="0.5" {{ old('sitemap_priority', $page->seo?->sitemap_priority) == 0.5 ? 'selected' : '' }}>0.5 (Secondary)</option>
                                <option value="0.3" {{ old('sitemap_priority', $page->seo?->sitemap_priority) == 0.3 ? 'selected' : '' }}>0.3 (Low / Legal)</option>
                            </select>
                        </div>
                        <div>
                            <label for="sitemap_changefreq" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Change Frequency</label>
                            <select name="sitemap_changefreq" id="sitemap_changefreq" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white">
                                <option value="daily" {{ old('sitemap_changefreq', $page->seo?->sitemap_changefreq) === 'daily' ? 'selected' : '' }}>Daily</option>
                                <option value="weekly" {{ old('sitemap_changefreq', $page->seo?->sitemap_changefreq) === 'weekly' ? 'selected' : '' }}>Weekly</option>
                                <option value="monthly" {{ old('sitemap_changefreq', $page->seo?->sitemap_changefreq) === 'monthly' ? 'selected' : '' }}>Monthly</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: SOCIAL SHARING & OPEN GRAPH -->
        <div x-show="activeTab === 'social'" class="space-y-6 bg-white p-8 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="grid grid-cols-1 gap-6">
                <!-- OG Title -->
                <div>
                    <label for="og_title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Open Graph Title (Facebook / WhatsApp / LinkedIn)</label>
                    <input type="text" 
                           name="og_title" 
                           id="og_title" 
                           value="{{ old('og_title', $page->seo?->og_title) }}" 
                           placeholder="Leave empty to use SEO Title"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">
                </div>

                <!-- OG Description -->
                <div>
                    <label for="og_description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Open Graph Description</label>
                    <textarea name="og_description" 
                              id="og_description" 
                              rows="3" 
                              placeholder="Leave empty to use Meta Description"
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none">{{ old('og_description', $page->seo?->og_description) }}</textarea>
                </div>

                <!-- OG Image -->
                <div>
                    <label for="og_image" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Social Sharing Image URL (1200x630 px)</label>
                    <input type="text" 
                           name="og_image" 
                           id="og_image" 
                           value="{{ old('og_image', $page->seo?->og_image) }}" 
                           placeholder="assets/home/Slider-BG.jpg"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-sky-500 outline-none font-mono">
                    <span class="text-[11px] text-slate-400 mt-1 block">Relative path or URL. Defaults to site-wide OG banner if left empty.</span>
                </div>

                <!-- Twitter Card Type -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="twitter_card" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Twitter Card Format</label>
                        <select name="twitter_card" id="twitter_card" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                            <option value="summary_large_image" {{ old('twitter_card', $page->seo?->twitter_card) === 'summary_large_image' ? 'selected' : '' }}>summary_large_image (Large Hero Card)</option>
                            <option value="summary" {{ old('twitter_card', $page->seo?->twitter_card) === 'summary' ? 'selected' : '' }}>summary (Small Thumbnail)</option>
                        </select>
                    </div>

                    <div>
                        <label for="og_type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Open Graph Type</label>
                        <select name="og_type" id="og_type" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                            <option value="website" {{ old('og_type', $page->seo?->og_type) === 'website' ? 'selected' : '' }}>website</option>
                            <option value="article" {{ old('og_type', $page->seo?->og_type) === 'article' ? 'selected' : '' }}>article</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: JSON-LD STRUCTURED DATA SCHEMA -->
        <div x-show="activeTab === 'schema'" class="space-y-6 bg-white p-8 rounded-2xl border border-slate-200/80 shadow-sm">
            <div>
                <label for="json_ld_schema" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Custom JSON-LD Schema (Optional)
                </label>
                <p class="text-xs text-slate-500 mb-3">
                    If empty, Vihaan Overseas automatically generates valid Schema.org markup (<code>EducationalOrganization</code>, <code>WebPage</code>, and <code>BreadcrumbList</code>). You can provide custom JSON-LD schema below if desired.
                </p>
                <textarea name="json_ld_schema" 
                          id="json_ld_schema" 
                          rows="10" 
                          placeholder="{
  &quot;@@context&quot;: &quot;https://schema.org&quot;,
  &quot;@@type&quot;: &quot;Course&quot;,
  &quot;name&quot;: &quot;IELTS Coaching Gandhinagar&quot;
}"
                          class="w-full p-4 rounded-xl border border-slate-200 text-xs font-mono bg-slate-950 text-sky-300 focus:border-sky-500 outline-none">{{ old('json_ld_schema', $page->seo?->json_ld_schema ? json_encode($page->seo->json_ld_schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
            </div>
        </div>

        <!-- Sticky Save Button Bar -->
        <div class="sticky bottom-4 z-40 bg-slate-900/90 backdrop-blur-md text-white p-4 rounded-2xl shadow-2xl flex items-center justify-between gap-4 border border-slate-800">
            <div class="text-xs text-slate-300 flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <span>Changes will automatically record a rollback revision upon saving.</span>
            </div>
            <button type="submit" class="bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-extrabold px-8 py-2.5 rounded-xl text-xs shadow-lg shadow-sky-600/30 transition-all">
                Save Page & SEO Metadata
            </button>
        </div>
    </form>
</div>
@endsection
