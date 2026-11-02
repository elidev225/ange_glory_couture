@extends('admin.auth.layout')

@section('title', 'Mot de passe oublié')
@section('subtitle', 'Recevez un lien pour choisir un nouveau mot de passe.')

@section('content')
    <form action="{{ route('admin.password.email') }}" method="POST" class="flex flex-col gap-4">
        @csrf
        <div>
            <label for="email" class="a-label">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="a-input">
            @error('email')<p class="a-error">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="a-btn-primary">Envoyer le lien</button>
        <a href="{{ route('admin.login') }}" class="text-center text-sm text-muted underline hover:text-navy">Retour à la connexion</a>
    </form>
@endsection
