<div class="vo-topbar" x-ref="topbar"><div class="vo-container vo-topbar-inner">
    <div class="vo-booking-bar"><a href="{{ \App\Services\Website::url($site['nav_cta_url'] ?? '/contact-us') }}"><span class="vo-trophy" aria-hidden="true">🏆</span>{{ $site['counselling_label'] ?? '' }}</a>
        @foreach(['contact_phone_1', 'contact_phone_2'] as $key)<a href="tel:{{ preg_replace('/[^+0-9]/', '', $site[$key] ?? '') }}"><x-home-icon name="phone" />{{ $site[$key] ?? '' }}</a>@endforeach
    </div>
    <div class="vo-socials">@foreach(['instagram', 'facebook', 'youtube', 'linkedin'] as $network)@if(!empty($site[$network.'_url']))<a href="{{ \App\Services\Website::url($site[$network.'_url']) }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($network) }}"><x-social-icon :name="$network" /></a>@endif @endforeach</div>
</div></div>
<header class="vo-header vo-site-header" :class="{ 'vo-header-hidden': navHidden }"><div class="vo-container vo-header-inner">
    <a href="{{ route('home') }}" aria-label="{{ $site['site_name'] ?? 'Vihaan Overseas' }} home" class="vo-logo"><img src="{{ \App\Services\Website::image($site['site_logo'] ?? '') }}" alt="{{ $site['site_name'] ?? '' }}" width="240" height="70"></a>
    <nav class="vo-nav" aria-label="Main navigation">
    @foreach($headerItems as $item)
        @php($mega = $item->url === '/study-abroad')
        <div class="vo-nav-item {{ $mega ? 'vo-nav-mega' : '' }} {{ $item->url === '/coaching' ? 'vo-nav-coaching' : '' }}" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape.stop="open = false" @click.outside="open = false" @focusout="if (!$el.contains($event.relatedTarget)) open = false">
        @if($item->children->isEmpty())
            <a href="{{ \App\Services\Website::url($item->url) }}" target="{{ $item->target }}" @if($item->target === '_blank') rel="noopener noreferrer" @endif @if(request()->path() === ltrim($item->url, '/')) aria-current="page" @endif>{{ $item->title }}</a>
        @else
            <button type="button" class="vo-dropdown-toggle" @click="open = !open" :aria-expanded="open" aria-controls="nav-dropdown-{{ $item->id }}">{{ $item->title }}<svg viewBox="0 0 12 8" aria-hidden="true"><path d="m2 2 4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.4"/></svg></button>
            <div id="nav-dropdown-{{ $item->id }}" class="vo-dropdown {{ $mega ? 'vo-country-mega' : '' }}" x-show="open" x-cloak>
                <div class="{{ $mega ? 'vo-container vo-mega-inner' : 'vo-dropdown-inner' }}">
                    <div class="{{ $mega ? 'vo-country-links' : 'vo-dropdown-columns' }}">
                    @foreach($item->children as $child)
                        @if($child->children->isNotEmpty())
                            <div class="vo-dropdown-group"><a class="vo-dropdown-heading" href="{{ \App\Services\Website::url($child->url) }}">{{ $child->title }}</a>
                                @foreach($child->children as $leaf)<a href="{{ \App\Services\Website::url($leaf->url) }}" target="{{ $leaf->target }}" @if($leaf->target === '_blank') rel="noopener noreferrer" @endif><x-home-icon name="graduate" />{{ $leaf->title }}</a>@endforeach
                            </div>
                        @else
                            <a href="{{ \App\Services\Website::url($child->url) }}" target="{{ $child->target }}" @if($child->target === '_blank') rel="noopener noreferrer" @endif>
                                @if($mega && !empty($websitePages->get($child->url)?->content_json['flag']))<img src="{{ \App\Services\Website::image($websitePages->get($child->url)->content_json['flag']) }}" alt="" width="42" height="28">@endif
                                {{ $child->title }}
                            </a>
                        @endif
                    @endforeach
                    </div>
                    @if($mega)<img class="vo-mega-person" src="{{ \App\Services\Website::image($site['menu_image'] ?? '') }}" alt="Explore your study destinations" width="360" height="345">@endif
                </div>
                @if($mega)<div class="vo-mega-stats"><div class="vo-container">
                    @foreach([['stat_universities', 'Universities to explore', 'bank'], ['stat_students_counseled', 'Students counselled', 'chat'], ['stat_students_enrolled', 'Students enrolled', 'graduate'], ['stat_visa_approvals', 'Visa approvals', 'plane']] as [$key, $label, $icon])
                    <div><x-home-icon :name="$icon" /><span><strong>{{ $site[$key] ?? '' }}</strong>{{ $label }}</span></div>@endforeach
                </div></div>@endif
                @if(!in_array($item->url, ['/study-mbbs-abroad', '/knowledge-center'], true))<a class="vo-dropdown-view-all" href="{{ \App\Services\Website::url($item->url) }}">Explore {{ $item->title }} <span>↗</span></a>@endif
            </div>
        @endif
        </div>
    @endforeach
    </nav>
    <a href="{{ \App\Services\Website::url($site['nav_cta_url'] ?? '/contact-us') }}" class="vo-button vo-header-cta">{{ $site['nav_cta_text'] ?? 'Inquire now' }}</a>
    <button class="vo-search-toggle" type="button" @click="searchOpen = !searchOpen; $nextTick(() => { if (searchOpen) $refs.siteSearch.focus() })" :aria-expanded="searchOpen" aria-controls="website-search" aria-label="Search website"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg></button>
    <button type="button" class="vo-menu-toggle" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen" aria-controls="mobile-navigation" aria-label="Toggle navigation"><span x-text="mobileOpen ? 'Close' : 'Menu'">Menu</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
</div>
<div id="website-search" class="vo-search-panel" x-show="searchOpen" x-cloak><form class="vo-container" action="{{ route('website.search') }}" method="get"><label for="site-search">Search pages and programmes</label><div><input x-ref="siteSearch" id="site-search" name="q" type="search" maxlength="100" required placeholder="Try a country, course, or service"><button type="submit" class="vo-button">Search <x-home-icon /></button></div></form></div>
<nav id="mobile-navigation" class="vo-mobile-nav" aria-label="Mobile navigation" x-show="mobileOpen" x-cloak @click="if ($event.target.closest('a')) mobileOpen = false">
    @foreach($headerItems as $item)
        @if($item->children->isEmpty())<a href="{{ \App\Services\Website::url($item->url) }}">{{ $item->title }}</a>
        @else<details><summary>{{ $item->title }}<span>+</span></summary>@if(!in_array($item->url, ['/study-mbbs-abroad', '/knowledge-center'], true))<a href="{{ \App\Services\Website::url($item->url) }}">Explore {{ $item->title }} ↗</a>@endif
            @foreach($item->children as $child)
                @if($child->children->isEmpty())<a href="{{ \App\Services\Website::url($child->url) }}">{{ $child->title }}</a>
                @else<details><summary>{{ $child->title }}<span>+</span></summary><a href="{{ \App\Services\Website::url($child->url) }}">Explore {{ $child->title }} ↗</a>@foreach($child->children as $leaf)<a href="{{ \App\Services\Website::url($leaf->url) }}">{{ $leaf->title }}</a>@endforeach</details>@endif
            @endforeach
        </details>@endif
    @endforeach
    <a href="{{ \App\Services\Website::url($site['nav_cta_url'] ?? '/contact-us') }}">{{ $site['nav_cta_text'] ?? 'Inquire now' }} ↗</a>
</nav></header>
