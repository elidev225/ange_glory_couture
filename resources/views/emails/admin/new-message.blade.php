@extends('emails.layout')

@section('content')
    <h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:24px;font-weight:normal;color:#0E0338;">Nouveau message</h1>
    <p><strong>De :</strong> {{ $contactMessage->name }} ({{ $contactMessage->email }})<br>
        <strong>Téléphone :</strong> {{ $contactMessage->phone ?: '—' }}<br>
        <strong>Sujet :</strong> {{ $contactMessage->subject ?: '—' }}</p>
    <p style="padding:16px;background:#FAF7F2;white-space:pre-line;">{{ $contactMessage->message }}</p>
    @include('emails._button', ['url' => route('admin.messages.show', $contactMessage), 'label' => 'Ouvrir dans l’admin'])
@endsection
