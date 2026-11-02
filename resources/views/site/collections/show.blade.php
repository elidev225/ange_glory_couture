@extends('layouts.site')

@section('title', $collection->tr('name'))
@section('description', Str::limit($collection->tr('description'), 160))

@section('content')
    <section class="border-b border-line bg-sand">
        <div class="container-site grid items-center gap-10 py-14 lg:grid-cols-[1.2fr_1fr] lg:py-20">
            <div class="flex flex-col gap-5">
                <a href="{{ route('collections.index') }}" class="kicker hover:text-navy">← {{ __('Collections') }}</a>
                <h1 class="font-serif text-5xl leading-none font-normal tracking-[0.02em] uppercase sm:text-7xl">{{ $collection->tr('name') }}</h1>
                @foreach (preg_split("/\n\s*\n/", $collection->tr('description')) as $paragraph)
                    @if (trim($paragraph) !== '')<p class="max-w-xl text-lg leading-relaxed text-ink">{{ $paragraph }}</p>@endif
                @endforeach
            </div>
            @if ($collection->cover_path)
                <div class="bg-tan pb-5 pl-5">
                    <img src="{{ Storage::disk('public')->url($collection->cover_path) }}" alt="{{ $collection->tr('name') }}" class="h-[420px] w-full -translate-y-5 object-cover">
                </div>
            @endif
        </div>
    </section>

    @if ($collection->video_url)
        <section class="container-site pt-16"><x-site.video :url="$collection->video_url" :title="$collection->tr('name')" /></section>
    @endif

    <section class="container-site py-20">
        @if ($products->isEmpty())
            <p class="text-center text-ink">{{ __('Les modèles de cette collection arrivent très bientôt.') }}</p>
        @else
            <div class="grid grid-cols-2 gap-x-3 gap-y-12 sm:gap-x-7 lg:grid-cols-4">
                @foreach ($products as $product)
                    <x-site.product-card :product="$product" />
                @endforeach
            </div>
            <div class="mt-14">{{ $products->links() }}</div>
        @endif
    </section>
@endsection
