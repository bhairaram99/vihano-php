@extends('layouts.home')
@section('content')
@php($blockTypes = collect($page->content_json['blocks'] ?? [])->pluck('type'))
<div @class(['vo-managed', 'vo-homepage' => $page->slug === 'home', 'vo-country' => $blockTypes->contains('country_hero'), 'vo-coaching-page' => $blockTypes->intersect(['coaching_detail', 'spoken_hero', 'medical_hero'])->isNotEmpty(), 'vo-spoken-page' => $blockTypes->contains('spoken_hero'), 'vo-medical-page' => $blockTypes->contains('medical_hero'), 'vo-service-page' => str_starts_with($page->slug, 'services/'), 'vo-document-page' => $blockTypes->contains('knowledge_document')])>
    @foreach(($page->content_json['blocks'] ?? []) as $block)
        @if(($block['enabled'] ?? true) && in_array($block['type'] ?? '', \App\Services\Website::BLOCKS, true))
            @include('website.blocks.'.$block['type'], ['data' => $block['data'] ?? [], 'blockIndex' => $loop->index])
        @endif
    @endforeach
</div>
@endsection
