@props(['product'])
@php($image = $product->primaryImage)
<article {{ $attributes->merge(['class' => 'group flex flex-col gap-4']) }}>
    <a href="{{ route('products.show', $product) }}" class="block overflow-hidden" aria-label="{{ $product->tr('name') }}">
        <x-site.media :src="$image?->url()" :alt="$product->tr('name')" :label="__('Photo du modèle')"
            class="h-60 w-full transition duration-700 group-hover:scale-[1.03] sm:h-[420px]" />
    </a>
    <div class="flex flex-col gap-1">
        @if ($product->relationLoaded('collections') && $product->collections->isNotEmpty())
            <span class="text-[11px] tracking-[0.22em] text-gold-dark uppercase">{{ $product->collections->first()->tr('name') }}</span>
        @endif
        <h3 class="font-serif text-xl leading-tight font-medium sm:text-2xl">
            <a href="{{ route('products.show', $product) }}" class="hover:text-gold-dark">{{ $product->tr('name') }}</a>
        </h3>
        <span class="hidden text-sm text-muted italic sm:block">{{ __('Sur mesure · prix sur consultation') }}</span>
    </div>
    <div class="flex flex-wrap gap-2.5">
        <a href="{{ route('orders.create', $product) }}" class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 bg-navy sm:flex-none px-4 text-[11px] tracking-[0.16em] text-ivory uppercase hover:bg-navy-soft">
            <x-site.icon name="whatsapp" :size="16" />{{ __('Commander') }}
        </a>
        <a href="{{ route('products.show', $product) }}" class="hidden min-h-11 items-center border border-navy px-4 text-[11px] tracking-[0.16em] uppercase hover:bg-navy hover:text-ivory sm:inline-flex">{{ __('Voir le modèle') }}</a>
    </div>
</article>
