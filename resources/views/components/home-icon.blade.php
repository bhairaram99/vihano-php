@props(['name' => 'arrow'])
<svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-14 4h2m3 0h2m3 0h1M7 17h2m3 0h2"/>
            @break
        @case('pen')
            <path d="m14 5 5 5M4 20l5-1L21 7a2 2 0 0 0 0-3l-1-1a2 2 0 0 0-3 0L5 15l-1 5ZM3 22h18"/>
            @break
        @case('letter')
            <rect x="2" y="5" width="20" height="15" rx="2"/><path d="m3 6 9 8 9-8M3 19l6-6m12 6-6-6"/>
            @break
        @case('checklist')
            <rect x="5" y="3" width="15" height="19" rx="2"/><path d="m8 8 1 1 2-2m-3 7 1 1 2-2m-3 6 1 1 2-2M14 8h3m-3 6h3m-3 5h3"/>
            @break
        @case('document')
            <path d="M14 2H5v20h15V8l-6-6Zm0 0v6h6M8 12h9m-9 4h9m-9 3h5"/><circle cx="9" cy="7" r="2"/>
            @break
        @case('bed')
            <path d="M3 17v4m18-4v4M3 13V5h18v8M2 13h20v5H2v-5Z"/><rect x="5" y="8" width="6" height="5" rx="1"/><rect x="13" y="8" width="6" height="5" rx="1"/>
            @break
        @case('key')
            <path d="m3 11 9-8 9 8M5 10v11h14V10"/><circle cx="10" cy="14" r="2"/><path d="M12 14h5m-2 0v2"/>
            @break
        @case('people')
            <circle cx="12" cy="7" r="3"/><path d="M6 21v-4a6 6 0 0 1 12 0v4H6Z"/><path d="M5 5a3 3 0 0 0 0 6m14-6a3 3 0 0 1 0 6M2 20v-4a4 4 0 0 1 3-4m17 8v-4a4 4 0 0 0-3-4"/>
            @break
        @case('heart')
            <path d="M12 21 3 12C-3 4 8-1 12 6c4-7 15-2 9 6l-9 9Z"/><path d="M4 12h4l2-4 3 8 2-4h5"/>
            @break
        @case('scale')
            <path d="M12 3v18m-6 0h12M3 7h18M6 7l-4 8h8L6 7Zm12 0-4 8h8l-4-8Z"/><path d="M2 15a4 4 0 0 0 8 0m4 0a4 4 0 0 0 8 0"/>
            @break
        @case('wallet')
            <path d="M20 8V4L4 2v6m-1 0h18v14H3V8Z"/><path d="M21 12h-6v6h6"/><circle cx="17" cy="15" r=".6"/>
            @break
        @case('luggage')
            <rect x="5" y="6" width="14" height="15" rx="2"/><path d="M9 6V2h6v4M8 21v1m8-1v1M9 10v7m6-7v7"/>
            @break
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
