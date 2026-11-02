@extends('layouts.admin')

@section('title', 'Témoignages')

@section('content')
    <x-admin.page-header title="Témoignages" subtitle="Les mots de vos clientes, affichés sur l’accueil et la page À propos.">
        <x-slot:actions>
            <a href="{{ route('admin.testimonials.create') }}" class="a-btn-primary"><x-admin.icon name="plus" :size="16" class="text-gold-light" />Nouveau témoignage</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($testimonials as $testimonial)
            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="card flex flex-col gap-3 transition hover:ring-2 hover:ring-lilac">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-gold">{{ str_repeat('★', $testimonial->rating) }}</span>
                    <x-admin.badge :tone="$testimonial->is_published ? 'green' : 'gray'">{{ $testimonial->is_published ? 'Publié' : 'Masqué' }}</x-admin.badge>
                </div>
                <p class="line-clamp-4 text-ink italic">« {{ $testimonial->tr('quote', 'fr') }} »</p>
                <p class="mt-auto font-semibold">{{ $testimonial->name }} <span class="font-normal text-muted">· {{ $testimonial->tr('occasion', 'fr') }}</span></p>
            </a>
        @empty
            <p class="card text-muted">Aucun témoignage pour le moment.</p>
        @endforelse
    </div>
@endsection
