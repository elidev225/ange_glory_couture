@extends('layouts.admin')

@section('title', 'Actualités')

@section('content')
    <x-admin.page-header title="Actualités" subtitle="Les événements, défilés et salons où vos créations ont été présentées.">
        <x-slot:actions>
            <a href="{{ route('admin.posts.create') }}" class="a-btn-primary"><x-admin.icon name="plus" :size="16" class="text-gold-light" />Nouvelle actualité</a>
        </x-slot:actions>
    </x-admin.page-header>

    <section class="card">
        @if ($posts->isEmpty())
            <p class="py-8 text-center text-muted">Aucune actualité pour le moment.</p>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead><tr><th scope="col">Titre</th><th scope="col">Date</th><th scope="col">Lieu</th><th scope="col">Photos</th><th scope="col">Statut</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead>
                    <tbody>
                        @foreach ($posts as $post)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="flex items-center gap-3">
                                        @if ($post->cover_path)
                                            <img src="{{ Storage::disk('public')->url($post->cover_path) }}" alt="" class="size-12 rounded-xl object-cover">
                                        @else
                                            <span class="size-12 rounded-xl bg-canvas"></span>
                                        @endif
                                        <span class="font-semibold">{{ $post->tr('title', 'fr') }}</span>
                                    </a>
                                </td>
                                <td>{{ $post->event_date?->locale('fr')->isoFormat('D MMM YYYY') ?? '—' }}</td>
                                <td class="text-ink">{{ $post->location ?: '—' }}</td>
                                <td>{{ $post->images_count }}</td>
                                <td><x-admin.badge :tone="$post->is_published ? 'green' : 'gray'">{{ $post->is_published ? 'Publiée' : 'Brouillon' }}</x-admin.badge></td>
                                <td class="text-right"><a href="{{ route('admin.posts.edit', $post) }}" class="icon-btn ml-auto" aria-label="Modifier"><x-admin.icon name="edit" :size="16" /></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $posts->links() }}</div>
        @endif
    </section>
@endsection
