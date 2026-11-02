@props(['name', 'size' => 20])
<svg {{ $attributes->merge(['width' => $size, 'height' => $size, 'viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.5', 'aria-hidden' => 'true']) }}>
    @switch($name)
        @case('search')<circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5l5 5"/>@break
        @case('user')<circle cx="12" cy="8.5" r="4"/><path d="M4.5 20.5c1.2-3.6 4.2-5.5 7.5-5.5s6.3 1.9 7.5 5.5"/>@break
        @case('menu')<path d="M3 7h18M3 12h18M3 17h12"/>@break
        @case('close')<path d="M5 5l14 14M19 5L5 19"/>@break
        @case('play')<path d="M7 4.5v15l12-7.5z"/>@break
        @case('arrow')<path d="M4 12h15M14 7l5 5-5 5"/>@break
        @case('whatsapp')<path d="M3.5 20.5l1.3-4.2A8.5 8.5 0 1 1 8 19.4z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.6-2-1-1 1c-1.2-.5-2.4-1.7-2.9-2.9l1-1-1-2z"/>@break
        @case('facebook')<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z"/>@break
        @case('instagram')<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="0.6"/>@break
        @case('tiktok')<path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3c.5 2.8 2.3 4.5 5 4.8"/>@break
        @case('youtube')<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="M10 9.5v5l4.5-2.5z"/>@break
        @case('pinterest')<circle cx="12" cy="12" r="9"/><path d="M10.5 20l1.6-7.2M12 8.5c2.5 0 4 1.5 4 3.5 0 2.4-1.5 4-3.3 4-1.3 0-2-1-1.7-2.3"/>@break
        @case('mail')<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/>@break
        @case('phone')<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>@break
        @case('pin')<path d="M12 21s7-6.2 7-11.5a7 7 0 0 0-14 0C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>@break
        @case('clock')<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>@break
        @case('check')<path d="M5 12.5l4.5 4.5L19 7.5"/>@break
    @endswitch
</svg>
