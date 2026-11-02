@extends('emails.layout')

@section('content')
    <h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:24px;font-weight:normal;color:#0E0338;">Nouvelle demande sur mesure</h1>
    <p><strong>De :</strong> {{ $customRequest->name }} ({{ $customRequest->email }})<br>
        <strong>Téléphone :</strong> {{ $customRequest->phone ?: '—' }}<br>
        <strong>Occasion :</strong> {{ $customRequest->occasion ?: '—' }}<br>
        <strong>Date de l’événement :</strong> {{ $customRequest->event_date?->format('d/m/Y') ?? '—' }}<br>
        <strong>Photos d’inspiration :</strong> {{ $customRequest->attachments()->count() }}</p>
    <p style="padding:16px;background:#FAF7F2;white-space:pre-line;">{{ $customRequest->description }}</p>
    @include('emails._button', ['url' => route('admin.custom-requests.show', $customRequest), 'label' => 'Ouvrir dans l’admin'])
@endsection
