@extends('layouts.site')

@section('seo', 'posts')
@section('title', __('Actualités'))

@section('content')
    <x-site.page-hero :kicker="__('Actualités')" :title="__('Événements et défilés')">
        {{ __('Défilés, salons, tapis rouges : retrouvez les créations d’Ange Glory dans les plus beaux événements.') }}
    </x-site.page-hero>

    <section class="container-site py-20">
        @if ($posts->isEmpty())
            <p class="text-center text-ink">{{ __('Les premières actualités arrivent très bientôt.') }}</p>
        @else
            <div class="grid gap-x-7 gap-y-14 md:grid-cols-3">
                @foreach ($posts as $post)
                    @include('site.posts._card', ['post' => $post, 'grid' => true])
                @endforeach
            </div>
            <div class="mt-14">{{ $posts->links() }}</div>
        @endif
    </section>
@endsection
