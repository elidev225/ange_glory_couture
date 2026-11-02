@extends('layouts.site')

@section('title', $product->tr('name'))
@section('description', Str::limit($product->tr('description'), 160))
@section('og_image', $product->images->first()?->url())

@section('content')
    @php
        $details = collect([
            __('Tissus') => $product->tr('fabrics'),
            __('Couleurs') => $product->tr('colors'),
            __('Délai de confection') => $product->tr('lead_time'),
        ])->filter();
    @endphp

    <section class="container-site grid gap-12 py-10 lg:grid-cols-[1.25fr_1fr] lg:gap-16 lg:py-16">
        <div class="flex flex-col gap-4">
            @forelse ($product->images as $image)
                @if ($loop->first)
                    <img src="{{ $image->url() }}" alt="{{ $product->tr('name') }}" class="h-[520px] w-full object-cover sm:h-[760px]">
                    @if ($loop->count > 1)<div class="grid grid-cols-2 gap-4">@endif
                @else
                    <img src="{{ $image->url() }}" alt="{{ $product->tr('name') }} — {{ __('photo :number', ['number' => $loop->iteration]) }}" loading="lazy" class="h-[260px] w-full object-cover sm:h-[420px]">
                    @if ($loop->last)</div>@endif
                @endif
            @empty
                <x-site.media :alt="$product->tr('name')" :label="__('Photo du modèle')" class="h-[520px] w-full sm:h-[760px]" />
            @endforelse
            @if ($product->video_url)
                <x-site.video :url="$product->video_url" :title="$product->tr('name')" />
            @endif
        </div>

        <div class="flex flex-col gap-8 lg:sticky lg:top-8 lg:self-start">
            <div class="flex flex-col gap-4">
                @if ($product->collections->isNotEmpty())
                    <div class="flex flex-wrap gap-3">
                        @foreach ($product->collections as $collection)
                            <a href="{{ route('collections.show', $collection) }}" class="kicker hover:text-navy">{{ $collection->tr('name') }}</a>
                        @endforeach
                    </div>
                @endif
                <h1 class="font-serif text-5xl leading-[1.05] font-normal sm:text-6xl">{{ $product->tr('name') }}</h1>
                <p class="text-ink italic">{{ __('Sur mesure · prix sur consultation') }}</p>
            </div>

            @if ($product->tr('description'))
                <div class="prose-site">
                    @foreach (preg_split("/\n\s*\n/", $product->tr('description')) as $paragraph)
                        @if (trim($paragraph) !== '')<p>{{ $paragraph }}</p>@endif
                    @endforeach
                </div>
            @endif

            @if ($details->isNotEmpty())
                <dl class="flex flex-col border-t border-line">
                    @foreach ($details as $label => $value)
                        <div class="flex justify-between gap-6 border-b border-line py-4">
                            <dt class="text-xs tracking-[0.2em] text-muted uppercase">{{ $label }}</dt>
                            <dd class="text-right">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            <div class="flex flex-col gap-3">
                <a href="{{ route('orders.create', $product) }}" class="btn-navy w-full"><x-site.icon name="whatsapp" :size="16" />{{ __('Commander ce modèle') }}</a>
                <a href="{{ route('process') }}#demande" class="btn-outline w-full">{{ __('Demander une adaptation sur mesure') }}</a>
                <p class="text-sm leading-relaxed text-muted">{{ __('Vous confirmez votre commande avec un code reçu par e-mail, puis vous poursuivez la discussion avec Ange Glory sur WhatsApp. Aucun paiement en ligne.') }}</p>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="bg-sand py-20">
            <div class="container-site">
                <h2 class="heading-section mb-12">{{ __('Vous aimerez aussi') }}</h2>
                <div class="grid grid-cols-2 gap-x-3 gap-y-12 sm:gap-x-7 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <x-site.product-card :product="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
