@extends('layouts.admin')

@section('title', $product->exists ? 'Modifier le modèle' : 'Nouveau modèle')

@section('content')
    <x-admin.page-header :title="$product->exists ? $product->tr('name', 'fr') : 'Nouveau modèle'" subtitle="Écrivez en français ou en anglais : l’autre langue se remplit automatiquement.">
        <x-slot:actions>
            @if ($fromCollection)
                <a href="{{ route('admin.collections.show', $fromCollection) }}" class="a-btn-light">← {{ $fromCollection->tr('name', 'fr') }}</a>
            @else
                <a href="{{ route('admin.products.index') }}" class="a-btn-light">Retour</a>
            @endif
            @if ($product->exists && $product->is_published)
                <a href="{{ route('products.show', $product) }}" target="_blank" rel="noopener" class="a-btn-light"><x-admin.icon name="external" :size="16" />Voir sur le site</a>
            @endif
        </x-slot:actions>
    </x-admin.page-header>

    <form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-start gap-5">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        @if ($fromCollection)
            <input type="hidden" name="return_collection" value="{{ $fromCollection->id }}">
        @endif

        <div class="flex min-w-0 flex-[2_1_560px] flex-col gap-5">
            <section class="card flex flex-col gap-5">
                <h2 class="text-base font-semibold">Informations</h2>
                <x-admin.translatable name="name" label="Nom du modèle" :value="$product->name" required />
                <x-admin.translatable name="description" label="Description" :value="$product->description" long :rows="6" help="Séparez les paragraphes par une ligne vide." />
            </section>

            <section class="card flex flex-col gap-5">
                <h2 class="text-base font-semibold">Détails (facultatif)</h2>
                <x-admin.translatable name="fabrics" label="Tissus" :value="$product->fabrics" />
                <x-admin.translatable name="colors" label="Couleurs disponibles" :value="$product->colors" />
                <x-admin.translatable name="lead_time" label="Délai de confection indicatif" :value="$product->lead_time" />
                <div>
                    <label for="video_url" class="a-label">Vidéo (lien YouTube, Vimeo ou fichier MP4)</label>
                    <input id="video_url" type="url" name="video_url" value="{{ old('video_url', $product->video_url) }}" placeholder="https://" class="a-input">
                    @error('video_url')<p class="a-error">{{ $message }}</p>@enderror
                </div>
            </section>

            <section class="card flex flex-col gap-4">
                <h2 class="text-base font-semibold">Photos</h2>
                @if ($product->exists && $product->images->isNotEmpty())
                    <fieldset class="flex flex-wrap gap-3">
                        <legend class="a-label mb-2">Choisissez la photo principale</legend>
                        @foreach ($product->images as $image)
                            <div class="flex flex-col items-center gap-1.5">
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="primary_image_id" value="{{ $image->id }}" @checked($image->is_primary) class="peer sr-only">
                                    <img src="{{ $image->url() }}" alt="" class="h-32 w-24 rounded-2xl object-cover ring-2 ring-transparent peer-checked:ring-navy peer-focus-visible:ring-gold">
                                    @if ($image->is_primary)<span class="absolute top-1.5 left-1.5 rounded-full bg-navy px-2 py-0.5 text-[10px] font-semibold text-white">Principale</span>@endif
                                </label>
                                <button type="submit" form="delete-image-{{ $image->id }}" class="text-xs font-semibold text-red-700 hover:underline">Supprimer</button>
                            </div>
                        @endforeach
                    </fieldset>
                @endif
                <div>
                    <label for="images" class="a-label">Ajouter des photos (JPG, PNG ou WebP, 8 Mo max. chacune)</label>
                    <input id="images" type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" data-preview="images-preview" class="a-input file:mr-3 file:rounded-full file:border-0 file:bg-canvas file:px-4 file:py-1.5 file:font-semibold">
                    @error('images')<p class="a-error">{{ $message }}</p>@enderror
                    @error('images.*')<p class="a-error">{{ $message }}</p>@enderror
                </div>
                <div id="images-preview" class="flex flex-wrap gap-3"></div>
            </section>
        </div>

        <div class="flex min-w-0 flex-[1_1_280px] flex-col gap-5">
            <section class="card flex flex-col gap-3">
                <h2 class="text-base font-semibold">Publication</h2>
                <x-admin.toggle name="is_published" label="Publié sur le site" :checked="$product->is_published" help="Décochez pour garder le modèle en brouillon." />
                <x-admin.toggle name="is_featured" label="Mettre à la une" :checked="$product->is_featured" help="Affiché dans « Nos créations à la une » sur l’accueil." />
                <div>
                    <label for="sort_order" class="a-label">Ordre dans la liste générale (recherche, « Vous aimerez aussi »)</label>
                    <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="a-input">
                    <p class="mt-1 text-xs text-muted">L’ordre dans chaque collection se règle depuis la page de la collection.</p>
                </div>
            </section>

            <section class="card flex flex-col gap-3">
                <h2 class="text-base font-semibold">Collections</h2>
                @forelse ($collections as $collection)
                    <label class="flex items-center gap-3 rounded-2xl px-2 py-1.5 hover:bg-panel">
                        <input type="checkbox" name="collections[]" value="{{ $collection->id }}" @checked(in_array($collection->id, old('collections', $product->exists ? $product->collections->modelKeys() : array_filter([$fromCollection?->id])))) class="size-5 accent-navy">
                        {{ $collection->tr('name', 'fr') }}
                    </label>
                @empty
                    <p class="text-sm text-muted">Créez d’abord une collection.</p>
                @endforelse
            </section>

            <button type="submit" class="a-btn-primary">Enregistrer le modèle</button>
        </div>
    </form>

    @if ($product->exists)
        @foreach ($product->images as $image)
            <form id="delete-image-{{ $image->id }}" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" method="POST" data-confirm="Supprimer cette photo ?" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" data-confirm="Supprimer définitivement ce modèle et ses photos ?" class="self-start">
            @csrf
            @method('DELETE')
            <button type="submit" class="a-btn-danger"><x-admin.icon name="trash" :size="16" />Supprimer le modèle</button>
        </form>
    @endif
@endsection
