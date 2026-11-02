@extends('layouts.site')

@section('title', __('Code de connexion'))

@section('content')
    <section class="flex min-h-[70vh] items-center justify-center bg-sand px-4 py-16">
        <div class="flex w-full max-w-[460px] flex-col gap-7 bg-white p-8 sm:p-12">
            <div class="flex flex-col items-center gap-4 text-center">
                <span class="flex size-14 items-center justify-center rounded-full bg-sand text-gold-dark"><x-site.icon name="check" :size="24" /></span>
                <h1 class="font-serif text-4xl">{{ __('Vérifiez vos e-mails') }}</h1>
                <p class="text-ink">{!! __('Nous avons envoyé un code à <strong class="font-medium text-navy">:email</strong>. Il est valable :minutes minutes.', ['email' => e($email), 'minutes' => config('auth.login_codes.expire_minutes')]) !!}</p>
            </div>
            <form action="{{ route('account.verify.store') }}" method="POST" class="flex flex-col gap-5">
                @csrf
                <div>
                    <label for="code" class="field-label">{{ __('Code reçu par e-mail') }}</label>
                    <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="12" required autofocus class="field text-center font-serif text-3xl tracking-[0.5em]">
                    @error('code')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn-navy">{{ __('Valider') }}</button>
            </form>
            <form action="{{ route('account.login.send') }}" method="POST" class="text-center text-sm text-muted">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                {{ __('Rien reçu ? Vérifiez vos courriers indésirables ou') }}
                <button type="submit" class="underline hover:text-navy">{{ __('renvoyez un code') }}</button>.
            </form>
        </div>
    </section>
@endsection
