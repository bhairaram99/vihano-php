@props(['name' => 'arrow'])
<svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('graduate')
            <path d="m2 9 10-5 10 5-10 5L2 9Z"/><path d="M6 11v6c3 3 9 3 12 0v-6M22 9v7"/>
            @break
        @case('globe')
            <circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18M5 6h14M5 18h14"/>
            @break
        @case('shield')
            <path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z"/><path d="m8 12 3 3 5-6"/>
            @break
        @case('plane')
            <path d="m22 2-7 20-4-9-9-4L22 2ZM11 13 22 2"/>
            @break
        @case('home')
            <path d="m3 10 9-7 9 7M5 9v12h14V9M9 21v-8h6v8"/>
            @break
        @case('bank')
            <path d="m3 7 9-4 9 4v2H3V7ZM5 9v9m5-9v9m4-9v9m5-9v9M3 18h18v3H3v-3Z"/>
            @break
        @case('passport')
            <rect x="5" y="3" width="14" height="18" rx="2"/><circle cx="12" cy="10" r="4"/><path d="M8 10h8m-4-4c-2 2-2 6 0 8 2-2 2-6 0-8ZM9 18h6"/>
            @break
        @case('chat')
            <path d="M21 11a9 9 0 0 1-13 8l-5 2 1-6A9 9 0 1 1 21 11Z"/><path d="M8 10h8M8 14h5"/>
            @break
        @case('phone')
            <path d="m5 3 4 1 1 5-3 2a14 14 0 0 0 6 6l2-3 5 1 1 4c-1 5-9 2-13-2S1 4 5 3Z"/>
            @break
        @case('pin')
            <path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.5"/>
            @break
        @case('book')
            <path d="M12 6c-3-2-6-2-10-1v15c4-1 7-1 10 1 3-2 6-2 10-1V5c-4-1-7-1-10 1Zm0 0v15M5 9l4 1m-4 3 4 1m6-4 4-1m-4 5 4-1"/>
            @break
        @default
            <path d="M4 12h16m-6-6 6 6-6 6"/>
    @endswitch
</svg>
