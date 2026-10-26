@extends('layouts.home')
@section('content')
<section class="vo-page-banner"><div class="vo-container"><h1>Find your next step.</h1><p>Search our pages, programmes, and destinations.</p></div></section>
<section class="vo-section"><div class="vo-container">
    <form class="vo-search-panel" action="{{ route('website.search') }}" method="get"><label for="results-query">Search the website</label><input id="results-query" type="search" name="q" maxlength="100" value="{{ $query }}" required><button class="vo-button" type="submit">Search</button></form>
    <p>{{ $results->total() }} results @if($query !== '') for “{{ $query }}” @endif</p>
    <div class="vo-search-results">@forelse($results as $result)<article class="vo-search-result"><h2><a href="{{ $result->getUrl() }}">{{ $result->title }} ↗</a></h2><p>{{ $result->seo?->meta_description }}</p></article>@empty<p>No matching pages. Try a country, course, or service name.</p>@endforelse</div>
    {{ $results->links() }}
</div></section>
@endsection
