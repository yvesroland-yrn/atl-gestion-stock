@props(['slug' => ''])
@php
    $s = (string) $slug;
    $key = match (true) {
        str_contains($s, 'clim') => 'ac',
        str_contains($s, 'tv') || str_contains($s, 'audio') => 'tv',
        str_contains($s, 'menager') => 'fridge',
        str_contains($s, 'info') => 'laptop',
        str_contains($s, 'securite') || str_contains($s, 'video') => 'camera',
        str_contains($s, 'reseau') || str_contains($s, 'telecom') => 'wifi',
        str_contains($s, 'solaire') || str_contains($s, 'energie') => 'sun',
        str_contains($s, 'electri') => 'bolt',
        str_contains($s, 'outil') => 'tool',
        default => 'box',
    };
@endphp
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
@switch($key)
    @case('ac')<rect x="2" y="5" width="20" height="8" rx="2"/><path d="M5 10h14M7 16v1.5M12 16v3M17 16v1.5"/>@break
    @case('tv')<rect x="2" y="4" width="20" height="13" rx="1.5"/><path d="M8 21h8M12 17v4"/>@break
    @case('fridge')<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M5 10h14M8 6v2M8 13v3"/>@break
    @case('laptop')<rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M2 19h20"/>@break
    @case('wifi')<path d="M2 9a15 15 0 0 1 20 0M5 12.5a10 10 0 0 1 14 0M8.5 16a5 5 0 0 1 7 0"/><circle cx="12" cy="19" r="1"/>@break
    @case('sun')<rect x="3" y="11" width="18" height="9" rx="1"/><path d="M3 15.5h18M9 11v9M15 11v9M12 2v2M6.5 4.5 8 6M17.5 4.5 16 6M9 8.5a3 3 0 0 1 6 0"/>@break
    @case('bolt')<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>@break
    @case('camera')<path d="M3 7h12l3 3v4l-3 3H3z"/><circle cx="9" cy="12" r="2.5"/><path d="M18 10l3-2v8l-3-2"/>@break
    @case('tool')<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/>@break
    @default<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>
@endswitch
</svg>
