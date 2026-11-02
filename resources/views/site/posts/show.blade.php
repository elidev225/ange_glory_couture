@extends('layouts.site')

@section('title', $post->tr('title'))
@section('description', Str::limit($post->tr('excerpt') ?: $post->tr('body'), 160))
@section('og_image', $post->cover_path ? Storage::disk('public')->url($post->cover_path) : '')

@section('content')
    <article>
        <header class="container-site flex max-w-[900px] flex-col items-center gap-5 py-14 text-center lg:py-20">
            <a href="{{ route('posts.index') }}" class="kicker hover:text-navy">← {{ __('Actualités') }}</a>
            <h1 class="font-serif text-5xl leading-[1.05] font-normal sm:text-6xl">{{ $post->tr('title') }}</h1>
            <p class="text-xs tracking-[0.22em] text-gold-dark uppercase">
                {{ $post->event_date?->locale(app()->getLocale())->isoFormat('LL') }}@if ($post->location) · {{ $post->location }}@endif
            </p>
        </header>

        @if ($post->cover_path)
            <img src="{{ Storage::disk('public')->url($post->cover_path) }}" alt="{{ $post->tr('title') }}" class="mx-auto h-[420px] w-full max-w-[1320px] object-cover sm:h-[640px]">
        @endif

        <div class="mx-auto flex max-w-[760px] flex-col gap-10 px-4 py-14 sm:px-6">
            @if ($post->tr('excerpt'))
                <p class="font-serif text-2xl leading-relaxed">{{ $post->tr('excerpt') }}</p>
            @endif
            <div class="prose-site text-lg">
                @foreach (preg_split("/\n\s*\n/", $post->tr('body')) as $paragraph)
                    @if (trim($paragraph) !== '')<p>{{ $paragraph }}</p>@endif
                @endforeach
            </div>
            @if ($post->video_url)
                <x-site.video :url="$post->video_url" :title="$post->tr('title')" />
            @endif
        </div>

        @if ($post->images->isNotEmpty())
            <div class="container-site grid grid-cols-2 gap-4 pb-20 lg:grid-cols-3">
                @foreach ($post->images as $image)
                    <img src="{{ $image->url() }}" alt="{{ $post->tr('title') }} — {{ __('photo :number', ['number' => $loop->iteration]) }}" loading="lazy" class="h-64 w-full object-cover sm:h-96">
                @endforeach
            </div>
        @endif
    </article>

    @if ($others->isNotEmpty())
        <section class="bg-sand py-20">
            <div class="container-site">
                <h2 class="heading-section mb-12">{{ __('Autres actualités') }}</h2>
                <div class="-mx-4 flex snap-x gap-4 overflow-x-auto px-4 md:mx-0 md:grid md:grid-cols-3 md:gap-7 md:px-0">
                    @foreach ($others as $other)
                        @include('site.posts._card', ['post' => $other])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
