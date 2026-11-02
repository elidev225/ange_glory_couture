@extends('emails.layout')

@section('content')
    <h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:26px;font-weight:normal;color:#0E0338;">{{ __('Votre commande avance') }}</h1>
    <p>{{ __('Bonjour :name,', ['name' => $order->customer->name]) }}</p>
    <p>{!! __('Votre commande <strong>:reference</strong> est maintenant à l’étape : <strong>:status</strong>.', ['reference' => e($order->reference), 'status' => e($order->status->label())]) !!}</p>
    @if ($note)
        <p style="padding:16px;background:#FAF7F2;border-left:3px solid #C2802B;">{{ $note }}</p>
    @endif
    @include('emails._button', ['url' => route('account.orders.show', $order), 'label' => __('Voir ma commande')])
@endsection
