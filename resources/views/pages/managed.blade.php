@extends('layouts.home')
@section('content')
<div class="vo-managed">
    @foreach(($page->content_json['blocks'] ?? []) as $block)
        @if(($block['enabled'] ?? true) && in_array($block['type'] ?? '', \App\Services\Website::BLOCKS, true))
            @include('website.blocks.'.$block['type'], ['data' => $block['data'] ?? [], 'blockIndex' => $loop->index])
        @endif
    @endforeach
</div>
@endsection
