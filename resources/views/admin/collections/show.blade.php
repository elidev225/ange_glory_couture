@extends('layouts.admin')

@section('title', $collection->tr('name', 'fr'))

@section('content')
    <x-admin.page-header :title="$collection->tr('name', 'fr')" :subtitle="$products->count().' '.Str::plural('modèle', $products->count()).' · '.$collection->tr('name', 'en')">
        <x-slot:actions>
            <a href="{{ route('admin.collections.index') }}" class="a-btn-light">Toutes les collections</a>
            <a href="{{ route('admin.collections.edit', $collection) }}" class="a-btn-light"><x-admin.icon name="edit" :size="16" />Modifier la collection</a>
            @if ($collection->is_published)
                <a href="{{ route('collections.show', $collection) }}" target="_blank" rel="noopener" class="a-btn-light"><x-admin.icon name="external" :size="16" />Voir sur le site</a>
            @endif
            <a href="{{ route('admin.products.create', ['collection' => $collection->id]) }}" class="a-btn-primary"><x-admin.icon name="plus" :size="16" class="text-gold-light" />Ajouter un modèle</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="flex flex-wrap gap-2">
        <x-admin.badge :tone="$collection->is_published ? 'green' : 'gray'">{{ $collection->is_published ? 'Publiée' : 'Masquée' }}</x-admin.badge>
        @if ($collection->is_highlighted)<x-admin.badge tone="gold">Mise en avant « Nouvelles collections »</x-admin.badge>@endif
    </div>

    <section class="card flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold">Modèles de la collection</h2>
                <p class="text-xs text-muted">Le premier de la liste s’affiche en premier sur le site. Utilisez les flèches ou glissez-déposez, puis enregistrez.</p>
            </div>
        </div>

        @if ($products->isEmpty())
            <div class="flex flex-col items-center gap-3 rounded-[22px] bg-panel py-10 text-center">
                <p class="text-muted">Cette collection ne contient encore aucun modèle.</p>
                <a href="{{ route('admin.products.create', ['collection' => $collection->id]) }}" class="a-btn-primary">Ajouter le premier modèle</a>
            </div>
        @else
            <form action="{{ route('admin.collections.reorder', $collection) }}" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PUT')
                <ol data-sortable class="flex flex-col gap-2">
                    @foreach ($products as $product)
                        <li data-sortable-item draggable="true" class="flex items-center gap-3 rounded-2xl bg-panel p-2.5 pr-3 transition data-[dragging=true]:opacity-40">
                            <input type="hidden" name="products[]" value="{{ $product->id }}">
                            <span data-position class="w-7 text-center text-sm font-bold text-muted">{{ $loop->iteration }}</span>
                            <span class="hidden cursor-grab text-muted sm:block" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><circle cx="9" cy="6" r="1.6"/><circle cx="15" cy="6" r="1.6"/><circle cx="9" cy="12" r="1.6"/><circle cx="15" cy="12" r="1.6"/><circle cx="9" cy="18" r="1.6"/><circle cx="15" cy="18" r="1.6"/></svg>
                            </span>
                            @if ($product->primaryImage)
                                <img src="{{ $product->primaryImage->url() }}" alt="" class="h-16 w-12 shrink-0 rounded-xl object-cover">
                            @else
                                <span class="h-16 w-12 shrink-0 rounded-xl bg-white"></span>
                            @endif
                            <span class="flex min-w-0 flex-1 flex-col">
                                <a href="{{ route('admin.products.edit', [$product, 'collection' => $collection->id]) }}" class="truncate font-semibold hover:underline">{{ $product->tr('name', 'fr') }}</a>
                                <span class="flex flex-wrap items-center gap-1.5 pt-1">
                                    <x-admin.badge :tone="$product->is_published ? 'green' : 'gray'">{{ $product->is_published ? 'Publié' : 'Brouillon' }}</x-admin.badge>
                                    <span class="text-xs text-muted">{{ $product->views_count }} vues · {{ $product->orders_count }} commandes</span>
                                </span>
                            </span>
                            <span class="flex shrink-0 items-center gap-1">
                                <button type="button" data-move="up" class="icon-btn bg-white" aria-label="Monter {{ $product->tr('name', 'fr') }}"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 15l6-6 6 6"/></svg></button>
                                <button type="button" data-move="down" class="icon-btn bg-white" aria-label="Descendre {{ $product->tr('name', 'fr') }}"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></button>
                                <button type="submit" form="detach-{{ $product->id }}" class="icon-btn bg-white text-red-700" aria-label="Retirer {{ $product->tr('name', 'fr') }} de la collection" title="Retirer de la collection"><x-admin.icon name="trash" :size="16" /></button>
                            </span>
                        </li>
                    @endforeach
                </ol>
                <button type="submit" class="a-btn-primary self-start">Enregistrer l’ordre</button>
            </form>
            @foreach ($products as $product)
                <form id="detach-{{ $product->id }}" action="{{ route('admin.collections.products.detach', [$collection, $product]) }}" method="POST" data-confirm="Retirer « {{ $product->tr('name', 'fr') }} » de cette collection ? Le modèle n’est pas supprimé." class="hidden">@csrf @method('DELETE')</form>
            @endforeach
        @endif
    </section>

    @if ($availableProducts->isNotEmpty())
        <form action="{{ route('admin.collections.products.attach', $collection) }}" method="POST" class="card flex flex-col gap-3">
            @csrf
            <h2 class="text-base font-semibold">Ajouter des modèles existants</h2>
            <p class="-mt-2 text-xs text-muted">Cochez les modèles déjà créés à ranger aussi dans cette collection. Ils sont ajoutés à la fin de la liste.</p>
            <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 xl:grid-cols-8">
                @foreach ($availableProducts as $product)
                    <label class="group relative flex cursor-pointer flex-col gap-1.5 rounded-2xl bg-panel p-1.5 ring-2 ring-transparent transition hover:ring-lilac has-[:checked]:bg-lilac has-[:checked]:ring-navy">
                        <input type="checkbox" name="products[]" value="{{ $product->id }}" class="peer absolute top-2.5 right-2.5 z-10 size-4 accent-navy">
                        @if ($product->primaryImage)
                            <img src="{{ $product->primaryImage->url() }}" alt="" loading="lazy" class="aspect-[3/4] w-full rounded-xl object-cover">
                        @else
                            <span class="flex aspect-[3/4] w-full items-center justify-center rounded-xl bg-white text-[10px] text-muted">Pas de photo</span>
                        @endif
                        <span class="flex flex-col px-0.5 pb-0.5">
                            <span class="truncate text-xs font-semibold">{{ $product->tr('name', 'fr') }}</span>
                            <span class="text-[10px] text-muted">{{ $product->is_published ? 'Publié' : 'Brouillon' }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            <button type="submit" class="a-btn-light self-start">Ajouter à la collection</button>
        </form>
    @endif
@endsection
