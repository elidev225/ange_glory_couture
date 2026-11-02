@extends('admin.auth.layout')

@section('title', 'Nouveau mot de passe')

@section('content')
    <form action="{{ route('admin.password.update') }}" method="POST" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label for="email" class="a-label">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required class="a-input">
            @error('email')<p class="a-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="a-label">Nouveau mot de passe (10 caractères minimum)</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="a-input">
            @error('password')<p class="a-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password_confirmation" class="a-label">Confirmer le mot de passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="a-input">
        </div>
        <button type="submit" class="a-btn-primary">Enregistrer</button>
    </form>
@endsection
