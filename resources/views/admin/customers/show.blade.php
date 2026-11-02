@extends('layouts.admin')

@section('title', $customer->displayName())

@section('content')
    <x-admin.page-header :title="$customer->displayName()" :subtitle="'Cliente depuis le '.$customer->created_at->locale('fr')->isoFormat('D MMMM YYYY')">
        <x-slot:actions><a href="{{ route('admin.customers.index') }}" class="a-btn-light">Retour</a></x-slot:actions>
    </x-admin.page-header>

    <div class="flex flex-wrap items-start gap-5">
        <section class="card flex min-w-0 flex-[1_1_280px] flex-col gap-2">
            <h2 class="text-base font-semibold">Coordonnées</h2>
            <a href="mailto:{{ $customer->email }}" class="text-ink hover:text-navy">{{ $customer->email }}</a>
            <span class="text-ink">{{ $customer->phone ?: 'Pas de téléphone' }}</span>
            <span class="text-ink">Langue : {{ strtoupper($customer->locale) }}</span>
            @if ($customer->phone)
                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $customer->phone) }}" target="_blank" rel="noopener" class="a-btn-primary mt-2"><x-admin.icon name="whatsapp" :size="16" class="text-gold-light" />WhatsApp</a>
            @endif
        </section>
        <div class="flex min-w-0 flex-[2_1_520px] flex-col gap-5">
            <section class="card flex flex-col gap-2">
                <h2 class="text-base font-semibold">Commandes</h2>
                @forelse ($customer->orders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="flex flex-wrap items-center gap-3 rounded-2xl px-3 py-2.5 hover:bg-panel">
                        <span class="font-semibold">{{ $order->reference }}</span>
                        <span class="flex-1 text-ink">{{ $order->product?->tr('name', 'fr') ?? '—' }}</span>
                        <x-admin.badge :tone="$order->status->tone()">{{ $order->status->label() }}</x-admin.badge>
                    </a>
                @empty
                    <p class="text-muted">Aucune commande.</p>
                @endforelse
            </section>
            <section class="card flex flex-col gap-2">
                <h2 class="text-base font-semibold">Demandes sur mesure</h2>
                @forelse ($customer->customRequests as $item)
                    <a href="{{ route('admin.custom-requests.show', $item) }}" class="flex flex-wrap items-center gap-3 rounded-2xl px-3 py-2.5 hover:bg-panel">
                        <span class="flex-1 truncate text-ink">{{ Str::limit($item->description, 80) }}</span>
                        <x-admin.badge :tone="$item->status->tone()">{{ $item->status->label() }}</x-admin.badge>
                    </a>
                @empty
                    <p class="text-muted">Aucune demande.</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection
