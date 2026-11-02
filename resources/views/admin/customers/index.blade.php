@extends('layouts.admin')

@section('title', 'Clientes')

@section('content')
    <x-admin.page-header title="Clientes" subtitle="Comptes créés en se connectant avec un code reçu par e-mail." />

    <section class="card flex flex-col gap-4">
        <form method="GET" class="flex gap-2">
            <label for="q" class="sr-only">Rechercher</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nom, e-mail ou téléphone" class="a-input">
            <button type="submit" class="a-btn-light">Rechercher</button>
        </form>
        @if ($customers->isEmpty())
            <p class="py-8 text-center text-muted">Aucune cliente pour le moment.</p>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead><tr><th scope="col">Cliente</th><th scope="col">Téléphone</th><th scope="col">Commandes</th><th scope="col">Inscrite</th><th scope="col">Dernière connexion</th></tr></thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td><a href="{{ route('admin.customers.show', $customer) }}" class="flex flex-col"><span class="font-semibold">{{ $customer->name ?: '—' }}</span><span class="text-xs text-muted">{{ $customer->email }}</span></a></td>
                                <td>{{ $customer->phone ?: '—' }}</td>
                                <td>{{ $customer->orders_count }}</td>
                                <td class="text-ink">{{ $customer->created_at->locale('fr')->isoFormat('D MMM YYYY') }}</td>
                                <td class="text-ink">{{ $customer->last_login_at?->locale('fr')->diffForHumans() ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $customers->links() }}
        @endif
    </section>
@endsection
