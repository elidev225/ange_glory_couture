@extends('layouts.site')

@section('title', __('Mon compte'))

@section('content')
    <section class="flex min-h-[70vh] items-center justify-center bg-sand px-4 py-16">
        <div class="flex w-full max-w-[460px] flex-col gap-7 bg-white p-8 sm:p-12">
            <div class="flex flex-col items-center gap-4 text-center">
                <span class="flex size-14 items-center justify-center rounded-full bg-sand text-gold-dark"><x-site.icon name="mail" :size="24" /></span>
                <h1 class="font-serif text-4xl">{{ __('Mon compte') }}</h1>
                <p class="text-ink">{{ __('Pas de mot de passe : saisissez votre e-mail et nous vous envoyons un code de connexion.') }}</p>
            </div>
            @if (session('url.intended') && str_contains(session('url.intended'), '/commander'))
                <p class="border border-gold/40 bg-ivory px-4 py-3 text-sm text-ink">{{ __('Connectez-vous pour confirmer votre commande. C’est rapide : un simple code par e-mail.') }}</p>
            @endif
            <form action="{{ route('account.login.send') }}" method="POST" class="flex flex-col gap-5">
                @csrf
                <div>
                    <label for="email" class="field-label">{{ __('Votre e-mail') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="field">
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn-navy">{{ __('Recevoir mon code') }}</button>
            </form>
        </div>
    </section>
@endsection
