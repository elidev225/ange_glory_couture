@extends('admin.auth.layout')

@section('title', 'Connexion à l’admin')
@section('subtitle', 'Espace de gestion du site Ange Glory Couture')

@section('content')
    <form action="{{ route('admin.login.store') }}" method="POST" class="flex flex-col gap-4">
        @csrf
        <div>
            <label for="email" class="a-label">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="a-input">
            @error('email')<p class="a-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="a-label">Mot de passe</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="a-input">
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="size-4 accent-navy"> Rester connectée</label>
        <button type="submit" class="a-btn-primary">Se connecter</button>
        <a href="{{ route('admin.password.request') }}" class="text-center text-sm text-muted underline hover:text-navy">Mot de passe oublié ?</a>
    </form>
@endsection
