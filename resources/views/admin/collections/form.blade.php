@extends('layouts.admin')

@section('title', $collection->exists ? 'Modifier la collection' : 'Nouvelle collection')

@section('content')
    <x-admin.page-header :title="$collection->exists ? $collection->tr('name', 'fr') : 'Nouvelle collection'" subtitle="Écrivez dans une langue, l’autre se remplit automatiquement.">
        <x-slot:actions><a href="{{ $collection->exists ? route('admin.collections.show', $collection) : route('admin.collections.index') }}" class="a-btn-light">Retour</a></x-slot:actions>
    </x-admin.page-header>

    <form action="{{ $collection->exists ? route('admin.collections.update', $collection) : route('admin.collections.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-start gap-5">
        @csrf
        @if ($collection->exists) @method('PUT') @endif
        <section class="card flex min-w-0 flex-[2_1_520px] flex-col gap-5">
            <x-admin.translatable name="name" label="Nom" :value="$collection->name" required />
            <x-admin.translatable name="description" label="Description" :value="$collection->description" long :rows="5" />
            <div>
                <label for="cover" class="a-label">Photo de couverture</label>
                @if ($collection->cover_path)
                    <img src="{{ Storage::disk('public')->url($collection->cover_path) }}" alt="" class="mb-3 h-40 rounded-2xl object-cover">
                @endif
                <input id="cover" type="file" name="cover" accept="image/jpeg,image/png,image/webp" data-preview="cover-preview" class="a-input">
                @error('cover')<p class="a-error">{{ $message }}</p>@enderror
                <div id="cover-preview" class="mt-3 flex gap-3"></div>
            </div>
            <div>
                <label for="video_url" class="a-label">Vidéo (lien YouTube, Vimeo ou MP4)</label>
                <input id="video_url" type="url" name="video_url" value="{{ old('video_url', $collection->video_url) }}" class="a-input">
                @error('video_url')<p class="a-error">{{ $message }}</p>@enderror
            </div>
        </section>
        <div class="flex min-w-0 flex-[1_1_280px] flex-col gap-5">
            <section class="card flex flex-col gap-3">
                <x-admin.toggle name="is_published" label="Publiée sur le site" :checked="$collection->is_published" />
                <x-admin.toggle name="is_highlighted" label="Mettre en avant « Nouvelles collections »" :checked="$collection->is_highlighted" help="Affichée dans le grand bloc éditorial de l’accueil. Une seule à la fois." />
                <div>
                    <label for="sort_order" class="a-label">Ordre d’affichage</label>
                    <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $collection->sort_order ?? 0) }}" class="a-input">
                </div>
            </section>
            <button type="submit" class="a-btn-primary">Enregistrer</button>
        </div>
    </form>

    @if ($collection->exists)
        <form action="{{ route('admin.collections.destroy', $collection) }}" method="POST" data-confirm="Supprimer cette collection ? Les modèles ne sont pas supprimés." class="self-start">
            @csrf
            @method('DELETE')
            <button type="submit" class="a-btn-danger"><x-admin.icon name="trash" :size="16" />Supprimer la collection</button>
        </form>
    @endif
@endsection
