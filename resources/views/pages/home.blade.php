@extends('layouts.home')
@section('content')
<section class="vo-page-banner"><div class="vo-container"><h1>{{ $meta['og_site_name'] ?? config('app.name') }}</h1><p>Our next chapter is on its way.</p></div></section>
<section class="vo-section"><div class="vo-container vo-form-shell"><x-consultation-form :captcha="$captcha" /></div></section>
@endsection
