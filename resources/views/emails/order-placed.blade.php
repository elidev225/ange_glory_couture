@extends('emails.layout')

@section('content')
    <h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:26px;font-weight:normal;color:#0E0338;">{{ __('Merci pour votre commande !') }}</h1>
    <p>{{ __('Bonjour :name,', ['name' => $order->customer->name]) }}</p>
    <p>{!! __('Nous avons bien reçu votre commande <strong>:reference</strong> pour le modèle <strong>« :model »</strong>.', ['reference' => e($order->reference), 'model' => e($order->product?->tr('name', $order->locale))]) !!}</p>
    <p>{{ __('Ange Glory va revenir vers vous pour organiser votre consultation et préciser chaque détail de votre pièce. Le prix vous sera communiqué après cet échange.') }}</p>
    @include('emails._button', ['url' => route('account.orders.show', $order), 'label' => __('Suivre ma commande')])
    <p style="color:#6B6380;font-size:13px;">{{ __('Vous pouvez suivre l’avancement de votre commande à tout moment depuis votre espace cliente.') }}</p>
@endsection
