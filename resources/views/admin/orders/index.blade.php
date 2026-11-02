@extends('layouts.admin')

@section('title', 'Commandes')

@section('content')
    <x-admin.page-header title="Commandes" subtitle="Confirmées par les clientes avec un code reçu par e-mail." />

    <nav aria-label="Filtrer par statut" class="flex gap-2 overflow-x-auto pb-1">
        <a href="{{ route('admin.orders.index') }}" @class(['a-btn shrink-0', 'bg-navy text-white' => ! $status, 'bg-white text-navy' => $status])>Toutes <span class="opacity-70">{{ $counts->sum() }}</span></a>
        @foreach (\App\Enums\OrderStatus::cases() as $case)
            <a href="{{ route('admin.orders.index', ['status' => $case->value]) }}" @class(['a-btn shrink-0', 'bg-navy text-white' => $status === $case, 'bg-white text-navy' => $status !== $case])>{{ $case->label() }} <span class="opacity-70">{{ $counts[$case->value] ?? 0 }}</span></a>
        @endforeach
    </nav>

    <section class="card flex flex-col gap-4">
        <form method="GET" class="flex gap-2">
            @if ($status)<input type="hidden" name="status" value="{{ $status->value }}">@endif
            <label for="q" class="sr-only">Rechercher</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Référence, nom ou e-mail de la cliente" class="a-input">
            <button type="submit" class="a-btn-light">Rechercher</button>
        </form>
        @if ($orders->isEmpty())
            <p class="py-8 text-center text-muted">Aucune commande.</p>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead><tr><th scope="col">Référence</th><th scope="col">Cliente</th><th scope="col">Modèle</th><th scope="col">Événement</th><th scope="col">Statut</th><th scope="col">Reçue</th></tr></thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="font-semibold underline-offset-2 hover:underline">{{ $order->reference }}</a></td>
                                <td><span class="flex flex-col"><span class="font-medium">{{ $order->customer->name ?: '—' }}</span><span class="text-xs text-muted">{{ $order->customer->email }}</span></span></td>
                                <td>{{ $order->product?->tr('name', 'fr') ?? '—' }}</td>
                                <td class="text-ink">{{ $order->event_date?->locale('fr')->isoFormat('D MMM YYYY') ?? '—' }}</td>
                                <td><x-admin.badge :tone="$order->status->tone()">{{ $order->status->label() }}</x-admin.badge></td>
                                <td class="text-ink">{{ $order->created_at->locale('fr')->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
        @endif
    </section>
@endsection
