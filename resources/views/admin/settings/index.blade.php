@extends('layouts.admin')
@section('title', 'Website Settings')
@section('page_title', 'Website Settings')
@section('content')
<div class="space-y-6">
    <div class="vo-admin-help">These settings supply the public header, footer, contact information, social links, statistics, and branding. Changes apply immediately. Page text and photos are managed under Pages → Edit Website Content.</div>
    <form action="{{ route('admin.settings.update') }}" method="post" class="space-y-6">@csrf
    @foreach($settings->toBase()->except(['system', 'scripts']) as $group => $items)
        <details class="bg-white rounded-xl border border-slate-200 p-6" @if($loop->first) open @endif><summary class="font-bold cursor-pointer">{{ ucfirst(str_replace('_', ' ', $group)) }}</summary><div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
        @foreach($items as $setting)
            <label class="block text-xs font-semibold text-slate-600">{{ ucfirst(str_replace('_', ' ', $setting->key)) }}
            @if($setting->type === 'textarea' || $setting->type === 'json' || mb_strlen($setting->value ?? '') > 200)
                <textarea name="{{ $setting->key }}" rows="4" class="w-full mt-2 p-3 border border-slate-200 rounded-lg text-sm font-normal text-slate-800">{{ old($setting->key, $setting->value) }}</textarea>
            @else
                <input type="text" name="{{ $setting->key }}" value="{{ old($setting->key, $setting->value) }}" class="w-full mt-2 p-3 border border-slate-200 rounded-lg text-sm font-normal text-slate-800">
            @endif
            </label>
        @endforeach
        </div></details>
    @endforeach
    <button type="submit" class="bg-sky-700 text-white rounded-xl px-6 py-3 text-sm font-bold">Save website settings</button>
    </form>
</div>
@endsection
