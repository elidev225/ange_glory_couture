@extends('layouts.admin')

@section('title', 'Collections')

@section('content')
    <x-admin.page-header title="Collections" subtitle="Nouveautés, Mariée, Soirée, collections de saison…">
        <x-slot:actions>
            <a href="{{ route('admin.collections.create') }}" class="a-btn-primary"><x-admin.icon name="plus" :size="16" class="text-gold-light" />Nouvelle collection</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($collections as $collection)
            <a href="{{ route('admin.collections.show', $collection) }}" class="card flex flex-col gap-4 transition hover:ring-2 hover:ring-lilac">
                @if ($collection->cover_path)
                    <img src="{{ Storage::disk('public')->url($collection->cover_path) }}" alt="" class="h-44 w-full rounded-[20px] object-cover">
                @else
                    <span class="flex h-44 items-center justify-center rounded-[20px] bg-canvas text-muted">Pas de photo de couverture</span>
                @endif
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold">{{ $collection->tr('name', 'fr') }}</h2>
                        <p class="text-xs text-muted">{{ $collection->tr('name', 'en') }} · {{ $collection->products_count }} {{ Str::plural('modèle', $collection->products_count) }}</p>
                    </div>
                    <div class="flex flex-col items-end gap-1.5">
                        <x-admin.badge :tone="$collection->is_published ? 'green' : 'gray'">{{ $collection->is_published ? 'Publiée' : 'Masquée' }}</x-admin.badge>
                        @if ($collection->is_highlighted)<x-admin.badge tone="gold">Nouvelle collection</x-admin.badge>@endif
                    </div>
                </div>
            </a>
        @empty
            <p class="card text-muted">Aucune collection pour le moment.</p>
        @endforelse
    </div>
@endsection
