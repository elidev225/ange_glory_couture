@extends('layouts.admin')

@section('title', 'Modèles')

@section('content')
    <x-admin.page-header title="Modèles" subtitle="Les créations affichées sur le site, sans prix.">
        <x-slot:actions>
            <a href="{{ route('admin.products.create') }}" class="a-btn-primary"><x-admin.icon name="plus" :size="16" class="text-gold-light" />Nouveau modèle</a>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="GET" class="card flex flex-wrap items-end gap-3">
        <div class="min-w-48 flex-1">
            <label for="q" class="a-label">Rechercher</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nom du modèle" class="a-input">
        </div>
        <div>
            <label for="collection" class="a-label">Collection</label>
            <select id="collection" name="collection" class="a-input">
                <option value="">Toutes</option>
                @foreach ($collections as $collection)
                    <option value="{{ $collection->id }}" @selected(request('collection') == $collection->id)>{{ $collection->tr('name', 'fr') }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="a-label">Statut</label>
            <select id="status" name="status" class="a-input">
                <option value="">Tous</option>
                <option value="published" @selected(request('status') === 'published')>Publiés</option>
                <option value="draft" @selected(request('status') === 'draft')>Brouillons</option>
            </select>
        </div>
        <button type="submit" class="a-btn-light">Filtrer</button>
    </form>

    <section class="card">
        @if ($products->isEmpty())
            <div class="flex flex-col items-center gap-3 py-10 text-center">
                <p class="text-muted">Aucun modèle pour le moment.</p>
                <a href="{{ route('admin.products.create') }}" class="a-btn-primary">Ajouter le premier modèle</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead><tr><th scope="col">Modèle</th><th scope="col">Collections</th><th scope="col">Statut</th><th scope="col">Vues</th><th scope="col">Commandes</th><th scope="col">Clics WhatsApp</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="flex items-center gap-3">
                                        @if ($product->primaryImage)
                                            <img src="{{ $product->primaryImage->url() }}" alt="" class="h-14 w-11 rounded-xl object-cover">
                                        @else
                                            <span class="h-14 w-11 rounded-xl bg-canvas"></span>
                                        @endif
                                        <span class="flex flex-col"><span class="font-semibold">{{ $product->tr('name', 'fr') }}</span><span class="text-xs text-muted">{{ $product->tr('name', 'en') }}</span></span>
                                    </a>
                                </td>
                                <td class="text-ink">{{ $product->collections->map(fn ($collection) => $collection->tr('name', 'fr'))->implode(', ') ?: '—' }}</td>
                                <td>
                                    <div class="flex flex-wrap gap-1.5">
                                        <x-admin.badge :tone="$product->is_published ? 'green' : 'gray'">{{ $product->is_published ? 'Publié' : 'Brouillon' }}</x-admin.badge>
                                        @if ($product->is_featured)<x-admin.badge tone="gold">À la une</x-admin.badge>@endif
                                    </div>
                                </td>
                                <td>{{ $product->views_count }}</td>
                                <td>{{ $product->orders_count }}</td>
                                <td>{{ $product->whatsapp_clicks_count }}</td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-1.5">
                                        @if ($product->is_published)
                                            <a href="{{ route('products.show', $product) }}" target="_blank" rel="noopener" class="icon-btn" aria-label="Voir sur le site"><x-admin.icon name="external" :size="16" /></a>
                                        @endif
                                        <a href="{{ route('admin.products.edit', $product) }}" class="icon-btn" aria-label="Modifier"><x-admin.icon name="edit" :size="16" /></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        @endif
    </section>
@endsection
