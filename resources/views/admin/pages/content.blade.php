@extends('layouts.admin')
@section('title', 'Website Content: '.$page->title)
@section('page_title', 'Website Content: '.$page->title)
@section('content')
@php($editableContent = array_intersect_key($page->content_json ?? [], array_flip(['blocks', 'country', 'flag'])))
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-5 rounded-xl border border-slate-200"><div><h2 class="text-lg font-bold">{{ $page->title }}</h2><p class="text-xs text-slate-500">{{ $page->getUrl() }} · {{ $page->status }}</p></div><div class="flex gap-4 text-sm"><a class="text-sky-700" href="{{ route('admin.pages.edit', $page) }}">Page & SEO settings</a><a class="text-sky-700" href="{{ $page->getUrl() }}" target="_blank" rel="noopener">Preview page ↗</a></div></div>
    <div class="vo-admin-help">Edit text, image paths, and links below. Disable a section to hide it. Each save creates a revision. Use the advanced editor to add, remove, or reorder sections and list entries. Image paths can come from Media Library or public assets.</div>
    @if(collect($page->content_json['blocks'] ?? [])->contains('type', 'country_videos'))
        <div class="vo-admin-help"><strong>YouTube videos:</strong> Open a country_videos section, then an item under Items, and paste its YouTube link into Url. Watch, share, Shorts, and embed links are supported. Leave Url empty to keep the “Video coming soon” preview.</div>
    @endif
    <form method="POST" action="{{ route('admin.pages.content.update', $page) }}" x-data="{ mode: '{{ old('mode', 'fields') }}' }" class="space-y-6">
        @csrf @method('PUT')
        <div class="flex gap-5 items-center bg-white rounded-xl border border-slate-200 p-4"><label class="text-sm"><input type="radio" name="mode" value="fields" x-model="mode"> Visual fields</label><label class="text-sm"><input type="radio" name="mode" value="json" x-model="mode"> Advanced JSON</label></div>
        <fieldset x-show="mode === 'fields'" :disabled="mode !== 'fields'" class="space-y-5">
            @include('admin.pages.content-fields', ['value' => old('content', $editableContent), 'fieldName' => 'content', 'level' => 0])
        </fieldset>
        <fieldset x-show="mode === 'json'" x-cloak :disabled="mode !== 'json'" class="bg-white p-5 border border-slate-200 rounded-xl"><label class="text-sm font-bold" for="content-raw">Complete page content</label><p class="text-xs text-slate-500 my-2">Sections render in their saved order. Each section needs type, enabled, and data. Supported types: {{ implode(', ', \App\Services\Website::BLOCKS) }}.</p><textarea id="content-raw" name="content_raw" rows="30" class="w-full border border-slate-300 rounded-lg p-4 text-xs font-mono">{{ old('content_raw', json_encode($editableContent, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) }}</textarea></fieldset>
        <button class="bg-sky-700 text-white px-6 py-3 rounded-xl font-bold text-sm" type="submit">Save website content</button>
    </form>
</div>
@endsection
