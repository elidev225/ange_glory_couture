@extends('layouts.site')

@section('seo', 'home')

@section('content')
    @php
        $heroImage = $settings->get('home.hero_image');
        $heroVideo = $settings->get('home.hero_video');
        $marquee = $settings->list('home.marquee');
        $steps = $settings->get('process.steps');
        $studioVideo = $settings->get('home.studio_video_url');
    @endphp

    {{-- Hero --}}
    <section class="container-site grid items-center gap-12 pt-12 pb-20 lg:grid-cols-2 lg:gap-16 lg:pt-18 lg:pb-24">
        <div class="order-2 flex max-w-[560px] flex-col gap-7 lg:order-1">
            <div class="kicker flex items-center gap-3.5"><span aria-hidden="true" class="h-px w-10 bg-gold"></span>{{ $settings->text('home.hero_kicker') }}</div>
            <h1 class="font-serif text-5xl leading-[1.02] font-normal tracking-[-0.01em] sm:text-6xl xl:text-[84px]">{{ $settings->text('home.hero_title') }}</h1>
            <p class="max-w-[500px] text-lg leading-[1.75] text-ink">{{ $settings->text('home.hero_text') }}</p>
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="{{ route('process') }}#demande" class="btn-gold">{{ __('Consultation gratuite') }}</a>
                <a href="{{ route('collections.index') }}" class="btn-outline">{{ __('Voir les collections') }}</a>
            </div>
        </div>
        <div class="relative order-1 h-[470px] lg:order-2 lg:h-[660px]">
            @if ($heroVideo)
                <video src="{{ Storage::disk('public')->url($heroVideo) }}" @if ($heroImage) poster="{{ Storage::disk('public')->url($heroImage) }}" @endif autoplay muted loop playsinline class="size-full object-cover"></video>
            @else
                <x-site.media :src="$heroImage ? Storage::disk('public')->url($heroImage) : null" :alt="__('Robe signature Ange Glory Couture')" :label="__('Photo ou vidéo · Robe signature')" class="size-full" />
            @endif
            <div aria-hidden="true" class="pointer-events-none absolute inset-4 border border-gold/55 sm:inset-[18px]"></div>
            <div class="absolute bottom-14 left-4 hidden flex-col gap-0.5 border border-line bg-ivory px-6 py-4 sm:flex lg:-left-7">
                <span class="font-serif text-[22px] italic">{{ __('Pièce unique') }}</span>
                <span class="text-[11px] tracking-[0.22em] text-muted uppercase">{{ __('Conçue à vos mesures') }}</span>
            </div>
        </div>
    </section>

    {{-- Marquee --}}
    @if ($marquee)
        <div class="overflow-hidden border-y border-line bg-sand py-4 sm:py-5" aria-hidden="true">
            <div class="flex w-max animate-marquee font-serif text-xl whitespace-nowrap italic motion-reduce:animate-none sm:text-[26px]">
                @foreach ([...$marquee, ...$marquee, ...$marquee, ...$marquee] as $word)
                    <span class="flex items-center gap-6 pr-6 sm:gap-9 sm:pr-9">{{ $word }}<span class="text-sm text-gold not-italic sm:text-lg">✻</span></span>
                @endforeach
            </div>
        </div>
    @endif

    {{-- New collection (editorial) --}}
    @if ($highlightedCollection)
        @php($highlightImages = $highlightedCollection->products->map(fn ($product) => $product->primaryImage?->url())->filter()->values())
        <section class="container-site flex flex-wrap items-start gap-12 pt-24 lg:pt-30" data-reveal>
            <div class="min-w-0 flex-[1_1_380px] bg-tan pb-5 pl-5 sm:pb-7 sm:pl-7">
                <x-site.media :src="$highlightedCollection->cover_path ? Storage::disk('public')->url($highlightedCollection->cover_path) : $highlightImages->get(0)" :alt="$highlightedCollection->tr('name')" :label="__('Photo · Nouvelle collection')" class="h-[440px] w-full -translate-y-5 sm:h-[640px] sm:-translate-y-7" />
            </div>
            <div class="flex min-w-0 flex-[1.6_1_560px] flex-col gap-14">
                <div class="flex flex-wrap items-start justify-between gap-6">
                    <div class="flex flex-col gap-3.5">
                        <span class="kicker">{{ $highlightedCollection->tr('name') }}</span>
                        <h2 class="font-serif text-[52px] leading-[0.95] font-normal tracking-[0.02em] uppercase sm:text-7xl xl:text-[92px]">{!! __('Nouvelles<br>collections') !!}</h2>
                    </div>
                    <a href="{{ route('collections.show', $highlightedCollection) }}" class="flex min-h-11 items-center gap-3.5 pt-4 text-xs tracking-[0.22em] uppercase hover:text-gold-dark">
                        {{ __('Voir plus') }}<svg width="48" height="12" viewBox="0 0 48 12" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M0 6h46M41 1l5 5-5 5"/></svg>
                    </a>
                </div>
                <div class="flex flex-wrap items-start gap-10">
                    <x-site.media :src="$highlightImages->get(1) ?? $highlightImages->get(0)" :alt="''" :label="__('Photo · Détail')" class="h-[420px] min-w-0 flex-[1_1_260px]" />
                    <div class="flex min-w-0 flex-[1_1_240px] flex-col gap-5 pt-2 text-ink">
                        @foreach (preg_split("/\n\s*\n/", $highlightedCollection->tr('description')) as $paragraph)
                            @if (trim($paragraph) !== '')<p>{{ $paragraph }}</p>@endif
                        @endforeach
                        <a href="{{ route('process') }}#demande" class="link-underline self-start text-navy">{{ __('Réserver un essayage') }}</a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Collections --}}
    @if ($collections->isNotEmpty())
        <section id="collections" class="container-site pt-24 pb-10 lg:pt-30" data-reveal>
            <div class="mb-12 flex flex-wrap items-end justify-between gap-6">
                <div class="flex flex-col gap-3.5">
                    <span class="kicker">{{ __('Nos collections') }}</span>
                    <h2 class="heading-section">{{ __('Une pièce pour chaque grand moment') }}</h2>
                </div>
                <a href="{{ route('collections.index') }}" class="link-underline">{{ __('Toutes les collections') }} →</a>
            </div>
            <div class="-mx-4 flex snap-x gap-4 overflow-x-auto px-4 pb-2 sm:mx-0 sm:grid sm:grid-cols-2 sm:gap-6 sm:overflow-visible sm:px-0 lg:grid-cols-4">
                @foreach ($collections as $collection)
                    <a href="{{ route('collections.show', $collection) }}" class="group flex w-[250px] shrink-0 snap-start flex-col gap-4 sm:w-auto">
                        <div class="relative overflow-hidden">
                            <x-site.media :src="$collection->cover_path ? Storage::disk('public')->url($collection->cover_path) : null" :alt="$collection->tr('name')" :label="__('Photo · :name', ['name' => $collection->tr('name')])" class="h-[330px] w-full transition duration-700 group-hover:scale-[1.03] sm:h-[440px]" />
                            @if ($collection->is_highlighted)
                                <span class="absolute top-4 left-4 bg-navy px-3 py-1.5 text-[10px] tracking-[0.24em] text-cream uppercase">{{ __('Nouveau') }}</span>
                            @endif
                        </div>
                        <div class="flex items-baseline justify-between gap-3">
                            <span class="font-serif text-2xl sm:text-[28px]">{{ $collection->tr('name') }}</span>
                            <span class="text-xs tracking-[0.16em] text-muted">{{ trans_choice(':count modèle|:count modèles', $collection->products_count) }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Quote --}}
    <section class="mx-auto flex max-w-[1000px] flex-col items-center gap-8 px-6 py-24 text-center lg:py-30" data-reveal>
        <span aria-hidden="true" class="font-serif text-[80px] leading-[0.5] text-gold">“</span>
        <p class="font-serif text-[28px] leading-[1.35] sm:text-[34px] lg:text-[42px]">{{ $settings->text('home.quote') }}</p>
        <div class="flex items-center gap-4 text-xs tracking-[0.26em] text-ink uppercase">
            <span aria-hidden="true" class="h-px w-8 bg-gold"></span>{{ $settings->text('home.quote_author') }}<span aria-hidden="true" class="h-px w-8 bg-gold"></span>
        </div>
        <a href="{{ route('about') }}" class="link-underline">{{ __('Découvrir notre histoire') }}</a>
    </section>

    {{-- Featured pieces --}}
    @if ($featuredProducts->isNotEmpty())
        <section class="bg-sand py-24 lg:py-28">
            <div class="container-site" data-reveal>
                <div class="mb-14 flex flex-col items-center gap-3.5 text-center">
                    <span class="kicker">{{ __('Pièces signature') }}</span>
                    <h2 class="heading-section">{{ __('Nos créations à la une') }}</h2>
                    <p class="max-w-[560px] text-ink">{{ __('Chaque modèle est réalisé sur mesure et peut être adapté à vos envies : couleur, tissu, longueur, détails.') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-x-3 gap-y-10 sm:gap-7 lg:grid-cols-4">
                    @foreach ($featuredProducts as $product)
                        <x-site.product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Process --}}
    <section id="processus" class="container-site grid items-center gap-12 py-24 lg:grid-cols-2 lg:gap-18 lg:py-30" data-reveal>
        <div class="relative h-[300px] sm:h-[620px]">
            <x-site.media :src="$settings->get('about.image') ? Storage::disk('public')->url($settings->get('about.image')) : null" :alt="__('L’atelier Ange Glory Couture')" :label="__('Photo · L’atelier, croquis et tissus')" class="size-full" />
            <div aria-hidden="true" class="pointer-events-none absolute inset-3 border border-gold/55 sm:inset-[18px]"></div>
        </div>
        <div class="flex flex-col gap-9">
            <div class="flex flex-col gap-3.5">
                <span class="kicker">{{ __('Le processus') }}</span>
                <h2 class="heading-section">{{ __('De votre idée à la pièce de vos rêves') }}</h2>
            </div>
            <ol class="flex flex-col">
                @foreach ($steps as $step)
                    <li class="flex gap-5 border-t border-[#E2D8CA] py-5 sm:gap-7">
                        <span class="min-w-9 font-serif text-[28px] leading-none text-gold sm:min-w-12 sm:text-[34px]">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="flex flex-col gap-1">
                            <h3 class="font-serif text-[22px] font-medium sm:text-2xl">{{ $step['title'][app()->getLocale()] ?: $step['title']['fr'] }}</h3>
                            <p class="text-ink">{{ $step['text'][app()->getLocale()] ?: $step['text']['fr'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
            <a href="{{ route('process') }}#demande" class="btn-navy self-stretch sm:self-start">{{ __('Demander votre création') }}</a>
        </div>
    </section>

    {{-- Studio video --}}
    <section class="bg-navy-soft px-6 py-20 text-center text-ivory sm:py-28">
        <div class="mx-auto flex max-w-[860px] flex-col items-center gap-6">
            @if ($studioVideo)
                <x-site.video :url="$studioVideo" :title="__('Coulisses de l’atelier')" />
            @else
                <span class="flex size-20 items-center justify-center rounded-full border border-gold-light text-gold-light"><x-site.icon name="play" :size="24" /></span>
            @endif
            <span class="text-xs tracking-[0.3em] text-gold-light uppercase">{{ __('Dans les coulisses de l’atelier') }}</span>
            <p class="font-serif text-3xl leading-tight italic sm:text-5xl">{{ $settings->text('home.studio_text') }}</p>
        </div>
    </section>

    {{-- Testimonials --}}
    @if ($testimonials->isNotEmpty())
        <section class="container-site py-24 lg:py-30" data-reveal>
            <div class="mb-14 flex flex-col items-center gap-3.5 text-center">
                <span class="kicker">{{ __('Elles nous ont fait confiance') }}</span>
                <h2 class="heading-section">{{ __('Les mots de nos clientes') }}</h2>
            </div>
            <div class="grid gap-7 md:grid-cols-3">
                @foreach ($testimonials as $testimonial)
                    <figure class="flex flex-col gap-6 border border-[#EAE2D6] bg-white px-8 py-10">
                        <span role="img" aria-label="{{ __(':rating étoiles sur 5', ['rating' => $testimonial->rating]) }}" class="text-sm tracking-[0.3em] text-gold">{{ str_repeat('★', $testimonial->rating) }}</span>
                        <blockquote class="font-serif text-[22px] leading-[1.45] italic">« {{ $testimonial->tr('quote') }} »</blockquote>
                        <figcaption class="mt-auto flex items-center gap-3.5">
                            @if ($testimonial->photo_path)
                                <img src="{{ Storage::disk('public')->url($testimonial->photo_path) }}" alt="" class="size-12 rounded-full object-cover">
                            @else
                                <span aria-hidden="true" class="flex size-12 items-center justify-center rounded-full bg-placeholder font-serif text-lg">{{ mb_substr($testimonial->name, 0, 1) }}</span>
                            @endif
                            <span class="flex flex-col"><span class="font-medium">{{ $testimonial->name }}</span><span class="text-xs tracking-[0.16em] text-muted uppercase">{{ $testimonial->tr('occasion') }}</span></span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    {{-- News --}}
    @if ($posts->isNotEmpty())
        <section class="bg-sand py-24 lg:py-28">
            <div class="container-site" data-reveal>
                <div class="mb-12 flex flex-wrap items-end justify-between gap-6">
                    <div class="flex flex-col gap-3.5">
                        <span class="kicker">{{ __('Actualités') }}</span>
                        <h2 class="heading-section">{{ __('Événements et défilés') }}</h2>
                    </div>
                    <a href="{{ route('posts.index') }}" class="link-underline">{{ __('Toutes les actualités') }} →</a>
                </div>
                <div class="-mx-4 flex snap-x gap-4 overflow-x-auto px-4 pb-2 md:mx-0 md:grid md:grid-cols-3 md:gap-7 md:overflow-visible md:px-0">
                    @foreach ($posts as $post)
                        @include('site.posts._card', ['post' => $post])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Consultation CTA --}}
    <section class="bg-navy px-6 py-24 text-center text-ivory lg:py-30">
        <div class="mx-auto flex max-w-[760px] flex-col items-center gap-7">
            <img src="{{ asset('img/logo.webp') }}" alt="" class="size-24 sm:size-26">
            <h2 class="font-serif text-4xl leading-[1.1] font-normal sm:text-5xl lg:text-6xl">{{ __('Créons ensemble la pièce de votre grand jour') }}</h2>
            <p class="max-w-[560px] text-lg text-lilac">{{ __('Mariage, soirée, cérémonie : réservez une consultation gratuite pour parler de votre projet.') }}</p>
            <div class="flex w-full flex-col justify-center gap-4 sm:w-auto sm:flex-row">
                <a href="{{ route('process') }}#demande" class="btn-gold">{{ __('Réserver une consultation') }}</a>
                @if ($whatsapp->isConfigured())
                    <a href="{{ route('whatsapp', ['source' => 'home-cta']) }}" class="btn-outline-light"><x-site.icon name="whatsapp" :size="16" />{{ __('Écrire sur WhatsApp') }}</a>
                @endif
            </div>
        </div>
    </section>
@endsection
