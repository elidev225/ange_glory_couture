@extends('layouts.admin')

@section('title', 'Demandes sur mesure')

@section('content')
    <x-admin.page-header title="Demandes sur mesure" subtitle="Envoyées depuis la page « Le processus », avec les photos d’inspiration." />

    <nav aria-label="Filtrer par statut" class="flex gap-2 overflow-x-auto pb-1">
        <a href="{{ route('admin.custom-requests.index') }}" @class(['a-btn shrink-0', 'bg-navy text-white' => ! $status, 'bg-white text-navy' => $status])>Toutes</a>
        @foreach (\App\Enums\CustomRequestStatus::cases() as $case)
            <a href="{{ route('admin.custom-requests.index', ['status' => $case->value]) }}" @class(['a-btn shrink-0', 'bg-navy text-white' => $status === $case, 'bg-white text-navy' => $status !== $case])>{{ $case->label() }}</a>
        @endforeach
    </nav>

    <section class="card">
        @if ($requests->isEmpty())
            <p class="py-8 text-center text-muted">Aucune demande.</p>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead><tr><th scope="col">Cliente</th><th scope="col">Occasion</th><th scope="col">Événement</th><th scope="col">Photos</th><th scope="col">Statut</th><th scope="col">Reçue</th></tr></thead>
                    <tbody>
                        @foreach ($requests as $item)
                            <tr>
                                <td><a href="{{ route('admin.custom-requests.show', $item) }}" class="flex flex-col"><span class="font-semibold">{{ $item->name }}</span><span class="text-xs text-muted">{{ $item->email }}</span></a></td>
                                <td>{{ $item->occasion ?: '—' }}</td>
                                <td class="text-ink">{{ $item->event_date?->locale('fr')->isoFormat('D MMM YYYY') ?? '—' }}</td>
                                <td>{{ $item->attachments_count }}</td>
                                <td><x-admin.badge :tone="$item->status->tone()">{{ $item->status->label() }}</x-admin.badge></td>
                                <td class="text-ink">{{ $item->created_at->locale('fr')->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $requests->links() }}
        @endif
    </section>
@endsection
