@props(['name'])
<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
@switch($name)
@case('instagram')<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2"/>@break
@case('facebook')<path d="M14 22v-9h3l.5-4H14V7c0-1 .3-2 2-2h2V1.5c-1-.2-2-.3-3-.3-3 0-5 2-5 5V9H7v4h3v9h4Z"/>@break
@case('youtube')<rect x="1" y="4" width="22" height="16" rx="4"/><path d="m10 8 6 4-6 4Z" fill="var(--vo-teal)"/>@break
@case('linkedin')<path d="M3 8h4v14H3V8Zm6 0h4v2c1-2 7-4 8 3v9h-4v-8c0-4-4-3-4 0v8H9V8Z"/><circle cx="5" cy="3" r="2"/>@break
@endswitch
</svg>
