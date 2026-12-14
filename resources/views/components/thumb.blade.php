@props(['product', 'size' => 'w-11 h-11'])
{{-- Vignette produit : photo si disponible, sinon icône de la catégorie --}}
<span {{ $attributes->merge(['class' => "$size shrink-0 rounded-lg bg-slate-100 ring-1 ring-slate-200 overflow-hidden grid place-items-center text-brand-700"]) }}>
    @if($product->image_url)
        <img src="{{ $product->image_url }}" alt="" loading="lazy" class="w-full h-full object-cover">
    @else
        <x-cat-icon :slug="$product->category?->slug" class="w-1/2 h-1/2" />
    @endif
</span>
