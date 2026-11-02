@extends('emails.layout')

@section('content')
    <h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:24px;font-weight:normal;color:#0E0338;">Nouvelle commande {{ $order->reference }}</h1>
    <p><strong>Cliente :</strong> {{ $order->customer->name }} ({{ $order->customer->email }})<br>
        <strong>Téléphone :</strong> {{ $order->phone ?: '—' }}<br>
        <strong>Modèle :</strong> {{ $order->product?->tr('name', 'fr') ?? '—' }}<br>
        <strong>Date de l’événement :</strong> {{ $order->event_date?->format('d/m/Y') ?? '—' }}</p>
    @if ($order->message)
        <p style="padding:16px;background:#FAF7F2;white-space:pre-line;">{{ $order->message }}</p>
    @endif
    @include('emails._button', ['url' => route('admin.orders.show', $order), 'label' => 'Ouvrir dans l’admin'])
@endsection
