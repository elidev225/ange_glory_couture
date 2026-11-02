@extends('layouts.admin')

@section('title', 'Journal d’activité')

@section('content')
    <x-admin.page-header title="Journal d’activité" subtitle="Qui a modifié quoi, et quand." />

    <section class="card flex flex-col gap-1">
        @forelse ($logs as $log)
            <div class="flex flex-wrap items-center gap-3 rounded-2xl px-3 py-2.5 hover:bg-panel">
                <x-admin.badge :tone="['created' => 'green', 'updated' => 'navy', 'deleted' => 'gold', 'login' => 'gray'][$log->action] ?? 'gray'">{{ ['created' => 'Création', 'updated' => 'Modification', 'deleted' => 'Suppression', 'login' => 'Connexion'][$log->action] ?? $log->action }}</x-admin.badge>
                <span class="min-w-0 flex-1 text-ink">{{ $log->description }}</span>
                <span class="text-xs font-semibold">{{ $log->user?->name ?? 'Système' }}</span>
                <span class="text-xs text-muted">{{ $log->created_at->locale('fr')->isoFormat('D MMM YYYY HH:mm') }}</span>
            </div>
        @empty
            <p class="py-8 text-center text-muted">Aucune activité enregistrée.</p>
        @endforelse
        <div class="mt-3">{{ $logs->links() }}</div>
    </section>
@endsection
