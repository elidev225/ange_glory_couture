@extends('layouts.site')

@section('seo', 'collections')
@section('title', __('Collections'))

@section('content')
    <x-site.page-hero :kicker="__('Nos collections')" :title="__('Une pièce pour chaque grand moment')">
        {{ __('Robes de mariée, tenues de soirée et de cérémonie : chaque modèle est réalisé sur mesure et adapté à vos envies.') }}
    </x-site.page-hero>

    <section class="container-site py-20">
        @if ($collections->isEmpty())
            <p class="text-center text-ink">{{ __('Les collections arrivent très bientôt.') }}</p>
        @else
            <div class="grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($collections as $collection)
                    <a href="{{ route('collections.show', $collection) }}" class="group flex flex-col gap-4" data-reveal>
                        <div class="relative overflow-hidden">
                            <x-site.media :src="$collection->cover_path ? Storage::disk('public')->url($collection->cover_path) : null" :alt="$collection->tr('name')" :label="__('Photo · :name', ['name' => $collection->tr('name')])" class="h-[460px] w-full transition duration-700 group-hover:scale-[1.03]" />
                            @if ($collection->is_highlighted)
                                <span class="absolute top-4 left-4 bg-navy px-3 py-1.5 text-[10px] tracking-[0.24em] text-cream uppercase">{{ __('Nouveau') }}</span>
                            @endif
                        </div>
                        <div class="flex items-baseline justify-between gap-3">
                            <h2 class="font-serif text-3xl">{{ $collection->tr('name') }}</h2>
                            <span class="text-xs tracking-[0.16em] text-muted">{{ trans_choice(':count modèle|:count modèles', $collection->products_count) }}</span>
                        </div>
                        @if ($collection->tr('description'))
                            <p class="line-clamp-2 text-ink">{{ $collection->tr('description') }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
