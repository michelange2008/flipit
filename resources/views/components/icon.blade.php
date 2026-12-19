@props(['name'])
<svg {{ $attributes->merge(['class' => 'icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($name)
@case('play')<path d="m9 5 11 7-11 7Z" fill="currentColor" stroke="none"/>@break
@case('plus')<path d="M12 5v14M5 12h14"/>@break
@case('search')<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/>@break
@case('sort')<path d="M4 6h16M4 12h11M4 18h6"/>@break
@case('edit')<path d="m15 4 5 5M4 20l5-1L21 7a2 2 0 0 0-5-5L4 14Z"/>@break
@case('delete')<path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/>@break
@case('user')<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>@break
@case('close')<path d="m6 6 12 12M6 18 18 6"/>@break
@case('flip')<path d="M3 8a9 9 0 0 1 16-2l2 3M21 3v6h-6M21 16a9 9 0 0 1-16 2l-2-3M3 21v-6h6"/>@break
@case('check')<path d="m5 12 4 4L19 6"/>@break
@case('cards')<rect x="6" y="4" width="14" height="17" rx="3"/><path d="M3 17V4a3 3 0 0 1 3-3h10"/>@break
@endswitch
</svg>