@extends('layouts.admin')

@section('title', 'Media Library')
@section('page_title', 'Central Media Library')

@section('content')
<div class="space-y-6" x-data="{
    uploadOpen: false,
    selectedFile: null,
    copied: false,
    copyUrl(url) {
        navigator.clipboard.writeText(url);
        this.copied = true;
        setTimeout(() => this.copied = false, 2000);
    }
}">

    <!-- Warning if user attempted to delete a used file -->
    @if(session('warning_used'))
        <div class="bg-amber-50 border border-amber-300 text-amber-900 p-5 rounded-2xl shadow-sm space-y-3">
            <div class="flex items-center gap-2 font-bold text-sm">
                <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Caution: File In Active Use</span>
            </div>
            <p class="text-xs leading-relaxed">{{ session('warning_used')['message'] }}</p>
            <form action="{{ route('admin.media.destroy', session('warning_used')['id']) }}" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="force" value="1">
                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold py-1.5 px-4 rounded-xl text-xs shadow-sm transition-all">
                    I understand the risk — Force Delete Anyway
                </button>
            </form>
        </div>
    @endif

    <!-- Top Action & Filter Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('admin.media.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Search files by name or alt text..." 
                   class="px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-1 focus:ring-sky-500 outline-none w-full sm:w-64">

            <select name="type" class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs outline-none">
                <option value="">All Media Types</option>
                <option value="image" {{ request('type') === 'image' ? 'selected' : '' }}>Images</option>
                <option value="document" {{ request('type') === 'document' ? 'selected' : '' }}>Documents</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-xl text-xs transition-colors">
                Filter
            </button>
        </form>

        <button @click="uploadOpen = !uploadOpen" class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-500 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
            <span>Upload New Asset</span>
        </button>
    </div>

    <!-- Upload Card Drawer -->
    <div x-show="uploadOpen" x-cloak class="bg-white rounded-2xl border border-sky-200 p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">Upload Secure Asset</h2>
            <button @click="uploadOpen = false" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>

        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-1">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Select File *</label>
                    <input type="file" name="file" required class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
                    <span class="text-[10px] text-slate-400 mt-1 block">Max 10MB (JPG, PNG, WebP, SVG, PDF)</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alt Text (For SEO)</label>
                    <input type="text" name="alt_text" placeholder="Descriptive image keywords" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Caption / Notes</label>
                    <input type="text" name="caption" placeholder="Internal caption" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-sky-600 hover:bg-sky-500 text-white font-bold py-2 px-6 rounded-xl text-xs shadow-sm">
                    Upload & Add to Library
                </button>
            </div>
        </form>
    </div>

    <!-- Toast Notification for Copy URL -->
    <div x-show="copied" x-cloak class="fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-4 py-2.5 rounded-xl shadow-xl text-xs font-bold flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <span>Asset URL copied to clipboard!</span>
    </div>

    <!-- Media Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @forelse($files as $media)
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-md transition-shadow group flex flex-col justify-between">
                <div>
                    <!-- Thumbnail Container -->
                    <div class="h-32 bg-slate-100 relative overflow-hidden flex items-center justify-center p-2">
                        @if($media->isImage())
                            <img src="{{ $media->url }}" alt="{{ $media->alt_text }}" class="max-h-full max-w-full object-contain">
                        @else
                            <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @endif

                        <div class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2 p-2">
                            <button type="button" @click="copyUrl('{{ $media->url }}')" class="p-1.5 rounded-lg bg-white/90 text-slate-900 hover:bg-white text-xs font-bold" title="Copy URL">
                                Copy URL
                            </button>
                            <a href="{{ $media->url }}" target="_blank" class="p-1.5 rounded-lg bg-white/90 text-slate-900 hover:bg-white text-xs font-bold" title="View Full">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="p-3 space-y-1">
                        <div class="text-xs font-bold text-slate-900 truncate" title="{{ $media->original_name }}">{{ $media->original_name }}</div>
                        <div class="text-[10px] text-slate-400 flex items-center justify-between">
                            <span>{{ $media->formatted_size }}</span>
                            @if($media->width)
                                <span>{{ $media->width }}x{{ $media->height }}</span>
                            @endif
                        </div>
                        @if($media->alt_text)
                            <div class="text-[10px] text-sky-600 truncate" title="Alt: {{ $media->alt_text }}">Alt: {{ $media->alt_text }}</div>
                        @endif
                    </div>
                </div>

                <!-- Footer Delete Form -->
                <div class="p-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                    <span class="text-slate-400 font-mono">{{ substr($media->mime_type, 6) }}</span>
                    <form action="{{ route('admin.media.destroy', $media) }}" method="POST" onsubmit="return confirm('Delete this media asset?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-slate-400 hover:text-rose-600 font-semibold">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-slate-400 text-xs">
                No media assets found.
            </div>
        @endforelse
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        {{ $files->links() }}
    </div>

</div>
@endsection
