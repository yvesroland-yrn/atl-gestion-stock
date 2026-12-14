@props(['tone' => 'blue'])
{{-- Logo ATL Electronics redessiné en SVG. tone="blue" : logo bleu (fond clair) ; tone="white" : logo blanc (fond foncé). --}}
@php($c = $tone === 'white' ? '#ffffff' : '#1800a6')
<svg viewBox="0 0 250 72" role="img" aria-label="ATL Electronics" {{ $attributes->merge(['class' => 'h-11 w-auto']) }}>
    <circle cx="36" cy="36" r="30" fill="none" stroke="{{ $c }}" stroke-width="6"/>
    <path d="M36 13 L58 52 H46.5 L36 32.5 L25.5 52 H14 Z" fill="{{ $c }}"/>
    <text x="80" y="47" fill="{{ $c }}" font-family="'Montserrat','Segoe UI',Arial,sans-serif" font-size="40" font-weight="800" letter-spacing="3">ATL</text>
    <text x="82" y="65" fill="{{ $c }}" font-family="'Montserrat','Segoe UI',Arial,sans-serif" font-size="11.5" font-weight="600" letter-spacing="3.2">Electronics</text>
</svg>
