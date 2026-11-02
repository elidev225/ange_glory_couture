@props(['src' => null, 'alt' => '', 'label' => null])
@if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div role="img" aria-label="{{ $alt }}" {{ $attributes->merge(['class' => 'media-placeholder']) }}>
        <span class="px-4">{{ $label ?? __('Photo à venir') }}</span>
    </div>
@endif
