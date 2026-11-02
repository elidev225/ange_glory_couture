@extends('layouts.admin')

@section('title', $post->exists ? 'Modifier l’actualité' : 'Nouvelle actualité')

@section('content')
    <x-admin.page-header :title="$post->exists ? $post->tr('title', 'fr') : 'Nouvelle actualité'" subtitle="Écrivez dans une langue, l’autre se remplit automatiquement.">
        <x-slot:actions><a href="{{ route('admin.posts.index') }}" class="a-btn-light">Retour</a></x-slot:actions>
    </x-admin.page-header>

    <form action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-start gap-5">
        @csrf
        @if ($post->exists) @method('PUT') @endif
        <div class="flex min-w-0 flex-[2_1_560px] flex-col gap-5">
            <section class="card flex flex-col gap-5">
                <x-admin.translatable name="title" label="Titre" :value="$post->title" required />
                <x-admin.translatable name="excerpt" label="Résumé (affiché en introduction)" :value="$post->excerpt" long :rows="3" />
                <x-admin.translatable name="body" label="Texte" :value="$post->body" long :rows="10" help="Séparez les paragraphes par une ligne vide." />
            </section>
            <section class="card flex flex-col gap-4">
                <h2 class="text-base font-semibold">Galerie photos</h2>
                @if ($post->exists && $post->images->isNotEmpty())
                    <div class="flex flex-wrap gap-3">
                        @foreach ($post->images as $image)
                            <div class="flex flex-col items-center gap-1.5">
                                <img src="{{ $image->url() }}" alt="" class="size-28 rounded-2xl object-cover">
                                <button type="submit" form="delete-image-{{ $image->id }}" class="text-xs font-semibold text-red-700 hover:underline">Supprimer</button>
                            </div>
                        @endforeach
                    </div>
                @endif
                <input type="file" name="gallery[]" multiple accept="image/jpeg,image/png,image/webp" data-preview="gallery-preview" aria-label="Ajouter des photos à la galerie" class="a-input">
                @error('gallery.*')<p class="a-error">{{ $message }}</p>@enderror
                <div id="gallery-preview" class="flex flex-wrap gap-3"></div>
            </section>
        </div>
        <div class="flex min-w-0 flex-[1_1_280px] flex-col gap-5">
            <section class="card flex flex-col gap-4">
                <x-admin.toggle name="is_published" label="Publiée sur le site" :checked="$post->is_published" />
                <div>
                    <label for="event_date" class="a-label">Date de l’événement</label>
                    <input id="event_date" type="date" name="event_date" value="{{ old('event_date', $post->event_date?->toDateString()) }}" class="a-input">
                </div>
                <div>
                    <label for="location" class="a-label">Lieu</label>
                    <input id="location" name="location" value="{{ old('location', $post->location) }}" placeholder="Montréal, Québec…" class="a-input">
                </div>
                <div>
                    <label for="cover" class="a-label">Photo principale</label>
                    @if ($post->cover_path)
                        <img src="{{ Storage::disk('public')->url($post->cover_path) }}" alt="" class="mb-3 h-36 w-full rounded-2xl object-cover">
                    @endif
                    <input id="cover" type="file" name="cover" accept="image/jpeg,image/png,image/webp" class="a-input">
                    @error('cover')<p class="a-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="video_url" class="a-label">Vidéo (YouTube, Vimeo ou MP4)</label>
                    <input id="video_url" type="url" name="video_url" value="{{ old('video_url', $post->video_url) }}" class="a-input">
                    @error('video_url')<p class="a-error">{{ $message }}</p>@enderror
                </div>
            </section>
            <button type="submit" class="a-btn-primary">Enregistrer</button>
        </div>
    </form>

    @if ($post->exists)
        @foreach ($post->images as $image)
            <form id="delete-image-{{ $image->id }}" action="{{ route('admin.posts.images.destroy', [$post, $image]) }}" method="POST" data-confirm="Supprimer cette photo ?" class="hidden">@csrf @method('DELETE')</form>
        @endforeach
        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" data-confirm="Supprimer définitivement cette actualité ?" class="self-start">
            @csrf
            @method('DELETE')
            <button type="submit" class="a-btn-danger"><x-admin.icon name="trash" :size="16" />Supprimer l’actualité</button>
        </form>
    @endif
@endsection
