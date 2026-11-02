@extends('layouts.site')

@section('seo', 'about')
@section('title', __('À propos'))

@section('content')
    @php($aboutImage = $settings->get('about.image'))
    <section class="container-site grid items-center gap-12 py-16 lg:grid-cols-2 lg:gap-20 lg:py-24">
        <div class="relative">
            <div class="bg-tan pb-6 pl-6">
                <x-site.media :src="$aboutImage ? Storage::disk('public')->url($aboutImage) : null" :alt="'Ange Glory'" :label="__('Photo · Ange Glory dans son atelier')" class="h-[480px] w-full -translate-y-6 sm:h-[640px]" />
            </div>
        </div>
        <div class="flex flex-col gap-6">
            <span class="kicker">{{ __('À propos') }}</span>
            <h1 class="font-serif text-5xl leading-[1.05] font-normal sm:text-6xl">{{ $settings->text('about.title') }}</h1>
            <div class="prose-site text-lg">
                @foreach (preg_split("/\n\s*\n/", $settings->text('about.body')) as $paragraph)
                    @if (trim($paragraph) !== '')<p>{{ $paragraph }}</p>@endif
                @endforeach
            </div>
            <a href="{{ route('process') }}#demande" class="btn-navy self-start">{{ __('Prendre rendez-vous') }}</a>
        </div>
    </section>

    <section class="bg-sand py-20">
        <div class="container-site grid gap-10 text-center sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([[__('Savoir-faire'), __('Chaque pièce est façonnée à la main, avec un souci du détail constant.')], [__('Ponctualité'), __('Votre pièce est prête pour votre grand jour, comme convenu.')], [__('Matières de qualité'), __('Des tissus choisis avec soin pour leur tenue et leur beauté.')], [__('Élégance intemporelle'), __('Des créations pensées pour traverser le temps.')]] as [$title, $text])
                <div class="flex flex-col items-center gap-3" data-reveal>
                    <span aria-hidden="true" class="text-gold">✻</span>
                    <h2 class="font-serif text-2xl">{{ $title }}</h2>
                    <p class="text-ink">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto flex max-w-[1000px] flex-col items-center gap-8 px-6 py-24 text-center">
        <span aria-hidden="true" class="font-serif text-[80px] leading-[0.5] text-gold">“</span>
        <p class="font-serif text-3xl leading-[1.35] sm:text-[40px]">{{ $settings->text('home.quote') }}</p>
        <span class="text-xs tracking-[0.26em] text-ink uppercase">{{ $settings->text('home.quote_author') }}</span>
    </section>
@endsection
