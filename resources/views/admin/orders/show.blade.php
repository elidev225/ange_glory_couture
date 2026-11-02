@extends('layouts.admin')

@section('title', 'Commande '.$order->reference)

@section('content')
    @php($whatsappNumber = $order->phone ?: $order->customer->phone)
    <x-admin.page-header :title="'Commande '.$order->reference" :subtitle="'Reçue le '.$order->created_at->locale('fr')->isoFormat('D MMMM YYYY à HH:mm')">
        <x-slot:actions><a href="{{ route('admin.orders.index') }}" class="a-btn-light">Retour</a></x-slot:actions>
    </x-admin.page-header>

    <div class="flex flex-wrap items-start gap-5">
        <div class="flex min-w-0 flex-[2_1_520px] flex-col gap-5">
            <section class="card flex flex-wrap items-center gap-5">
                @if ($order->product?->primaryImage)
                    <img src="{{ $order->product->primaryImage->url() }}" alt="" class="h-32 w-24 rounded-2xl object-cover">
                @endif
                <div class="flex flex-1 flex-col gap-1">
                    <span class="text-xs text-muted">Modèle commandé</span>
                    <h2 class="text-xl font-semibold">{{ $order->product?->tr('name', 'fr') ?? 'Modèle supprimé' }}</h2>
                    <p class="text-ink">Événement : {{ $order->event_date?->locale('fr')->isoFormat('D MMMM YYYY') ?? 'non précisé' }}</p>
                    <p class="text-ink">WhatsApp : {{ $order->whatsapp_opened_at ? 'ouvert par la cliente le '.$order->whatsapp_opened_at->locale('fr')->isoFormat('D MMM à HH:mm') : 'pas encore ouvert' }}</p>
                </div>
                <x-admin.badge :tone="$order->status->tone()">{{ $order->status->label() }}</x-admin.badge>
            </section>

            <section class="card flex flex-col gap-2">
                <h2 class="text-base font-semibold">Souhaits de la cliente</h2>
                <p class="whitespace-pre-line text-ink">{{ $order->message ?: 'Aucun message.' }}</p>
            </section>

            <section class="card flex flex-col gap-3">
                <h2 class="text-base font-semibold">Historique</h2>
                <ol class="flex flex-col gap-3">
                    @foreach ($order->statusChanges as $change)
                        <li class="flex flex-wrap items-center gap-3 rounded-2xl bg-panel px-4 py-3">
                            <x-admin.badge :tone="$change->to_status->tone()">{{ $change->to_status->label() }}</x-admin.badge>
                            <span class="text-ink">{{ $change->created_at->locale('fr')->isoFormat('D MMM YYYY HH:mm') }} · {{ $change->user?->name ?? 'Cliente' }}</span>
                            @if ($change->customer_notified)<span class="text-xs font-semibold text-mint-ink">Cliente prévenue par e-mail</span>@endif
                            @if ($change->note)<p class="w-full text-ink">{{ $change->note }}</p>@endif
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        <div class="flex min-w-0 flex-[1_1_300px] flex-col gap-5">
            <section class="card flex flex-col gap-2">
                <h2 class="text-base font-semibold">Cliente</h2>
                <a href="{{ route('admin.customers.show', $order->customer) }}" class="font-semibold underline-offset-2 hover:underline">{{ $order->customer->name ?: $order->customer->email }}</a>
                <a href="mailto:{{ $order->customer->email }}" class="text-ink hover:text-navy">{{ $order->customer->email }}</a>
                @if ($whatsappNumber)
                    <span class="text-ink">{{ $whatsappNumber }}</span>
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsappNumber) }}?text={{ rawurlencode('Bonjour '.$order->customer->name.', c’est Ange Glory au sujet de votre commande '.$order->reference.'.') }}" target="_blank" rel="noopener" class="a-btn-primary mt-2"><x-admin.icon name="whatsapp" :size="16" class="text-gold-light" />Écrire sur WhatsApp</a>
                @endif
            </section>

            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="card flex flex-col gap-4">
                @csrf
                @method('PUT')
                <h2 class="text-base font-semibold">Mettre à jour</h2>
                <div>
                    <label for="status" class="a-label">Statut</label>
                    <select id="status" name="status" class="a-input">
                        @foreach (\App\Enums\OrderStatus::cases() as $case)
                            <option value="{{ $case->value }}" @selected($order->status === $case)>{{ $case->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="note" class="a-label">Message à la cliente (facultatif)</label>
                    <textarea id="note" name="note" rows="3" class="a-input" placeholder="Ex. : votre premier essayage est prévu le…"></textarea>
                </div>
                <x-admin.toggle name="notify" label="Prévenir la cliente par e-mail" :checked="true" help="Envoyé seulement si le statut change." />
                <div>
                    <label for="admin_notes" class="a-label">Notes internes (non visibles par la cliente)</label>
                    <textarea id="admin_notes" name="admin_notes" rows="4" class="a-input">{{ old('admin_notes', $order->admin_notes) }}</textarea>
                </div>
                <button type="submit" class="a-btn-primary">Enregistrer</button>
            </form>
        </div>
    </div>
@endsection
