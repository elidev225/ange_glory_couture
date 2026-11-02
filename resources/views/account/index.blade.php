@extends('layouts.site')

@section('title', __('Mon compte'))

@section('content')
    <section class="border-b border-line bg-sand">
        <div class="container-site flex flex-wrap items-end justify-between gap-6 py-14">
            <div class="flex flex-col gap-3">
                <span class="kicker">{{ __('Mon compte') }}</span>
                <h1 class="font-serif text-5xl">{{ __('Bonjour :name', ['name' => $customer->name ?: '']) }}</h1>
                <p class="text-ink">{{ $customer->email }}</p>
            </div>
            <form action="{{ route('account.logout') }}" method="POST">
                @csrf
                <button type="submit" class="link-underline">{{ __('Se déconnecter') }}</button>
            </form>
        </div>
    </section>

    <section class="container-site grid gap-12 py-16 lg:grid-cols-[1.6fr_1fr]">
        <div class="flex flex-col gap-6">
            <h2 class="font-serif text-3xl">{{ __('Mes commandes') }}</h2>
            <x-site.flash />
            @forelse ($orders as $order)
                <a href="{{ route('account.orders.show', $order) }}" class="flex items-center gap-5 border border-line bg-white p-4 transition hover:border-navy">
                    <x-site.media :src="$order->product?->primaryImage?->url()" :alt="''" :label="' '" class="size-20 shrink-0" />
                    <div class="flex min-w-0 flex-1 flex-col gap-1">
                        <span class="text-xs tracking-[0.16em] text-muted uppercase">{{ $order->reference }} · {{ $order->created_at->locale(app()->getLocale())->isoFormat('LL') }}</span>
                        <span class="truncate font-serif text-xl">{{ $order->product?->tr('name') ?? __('Modèle retiré') }}</span>
                    </div>
                    @include('account._status', ['status' => $order->status])
                </a>
            @empty
                <div class="flex flex-col items-start gap-4 border border-line bg-white p-8">
                    <p class="text-ink">{{ __('Vous n’avez pas encore de commande.') }}</p>
                    <a href="{{ route('collections.index') }}" class="btn-navy">{{ __('Découvrir les collections') }}</a>
                </div>
            @endforelse
        </div>

        <form action="{{ route('account.profile.update') }}" method="POST" class="flex h-fit flex-col gap-5 bg-white p-6 sm:p-8">
            @csrf
            @method('PUT')
            <h2 class="font-serif text-2xl">{{ __('Mes informations') }}</h2>
            <div>
                <label for="name" class="field-label">{{ __('Nom complet') }}</label>
                <input id="name" name="name" value="{{ old('name', $customer->name) }}" autocomplete="name" class="field">
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="field-label">{{ __('Téléphone / WhatsApp') }}</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone', $customer->phone) }}" autocomplete="tel" class="field">
                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-outline">{{ __('Enregistrer') }}</button>
        </form>
    </section>
@endsection
