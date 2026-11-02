@extends('layouts.site')

@section('title', __('Recherche'))

@section('content')
    <section class="border-b border-line bg-sand">
        <form action="{{ route('search') }}" method="GET" class="container-site flex max-w-[900px] flex-col gap-4 py-14" role="search">
            <label for="q" class="kicker">{{ __('Recherche') }}</label>
            <div class="flex items-center gap-4 border-b border-navy pb-3">
                <input id="q" type="search" name="q" value="{{ $term }}" placeholder="{{ __('Rechercher un modèle, une collection, une actualité…') }}" class="min-w-0 flex-1 bg-transparent font-serif text-3xl outline-none sm:text-4xl">
                <button type="submit" class="flex size-11 items-center justify-center" aria-label="{{ __('Rechercher') }}"><x-site.icon name="search" :size="24" /></button>
            </div>
        </form>
    </section>

    <section class="container-site flex flex-col gap-16 py-16">
        @php($total = $results['products']->count() + $results['collections']->count() + $results['posts']->count())
        @if (mb_strlen($term) < 2)
            <p class="text-ink">{{ __('Saisissez au moins deux lettres.') }}</p>
        @elseif ($total === 0)
            <p class="text-ink">{{ __('Aucun résultat pour « :term ».', ['term' => $term]) }}</p>
        @endif

        @if ($results['collections']->isNotEmpty())
            <div class="flex flex-col gap-6">
                <h2 class="kicker">{{ __('Collections') }}</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach ($results['collections'] as $collection)
                        <a href="{{ route('collections.show', $collection) }}" class="rounded-full border border-line px-5 py-2.5 font-serif text-xl hover:border-navy">{{ $collection->tr('name') }}</a>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($results['products']->isNotEmpty())
            <div class="flex flex-col gap-8">
                <h2 class="kicker">{{ __('Modèles') }}</h2>
                <div class="grid grid-cols-2 gap-x-3 gap-y-12 sm:gap-x-7 lg:grid-cols-4">
                    @foreach ($results['products'] as $product)
                        <x-site.product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        @endif

        @if ($results['posts']->isNotEmpty())
            <div class="flex flex-col gap-8">
                <h2 class="kicker">{{ __('Actualités') }}</h2>
                <div class="grid gap-x-7 gap-y-12 md:grid-cols-3">
                    @foreach ($results['posts'] as $post)
                        @include('site.posts._card', ['post' => $post, 'grid' => true])
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
