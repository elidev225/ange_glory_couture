@extends('emails.layout')

@section('content')
    <h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:26px;font-weight:normal;color:#0E0338;">{{ __('Votre code de connexion') }}</h1>
    <p>{{ __('Saisissez ce code sur le site pour accéder à votre espace et confirmer vos commandes :') }}</p>
    <p style="margin:24px 0;padding:18px;background:#FAF7F2;border:1px solid #E8DFD2;text-align:center;font-family:Georgia,serif;font-size:36px;letter-spacing:12px;color:#0E0338;">{{ $code }}</p>
    <p>{{ __('Ce code est valable :minutes minutes. Si vous n’êtes pas à l’origine de cette demande, ignorez simplement cet e-mail.', ['minutes' => config('auth.login_codes.expire_minutes')]) }}</p>
@endsection
