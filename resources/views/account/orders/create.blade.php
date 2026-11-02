@extends('layouts.site')

@section('title', __('Commander :model', ['model' => $product->tr('name')]))

@section('content')
    <section class="container-site grid gap-12 py-14 lg:grid-cols-[1fr_1.2fr] lg:gap-20 lg:py-20">
        <div class="flex flex-col gap-5">
            <a href="{{ route('products.show', $product) }}" class="kicker hover:text-navy">← {{ __('Retour au modèle') }}</a>
            <x-site.media :src="$product->primaryImage?->url()" :alt="$product->tr('name')" :label="__('Photo du modèle')" class="h-[420px] w-full sm:h-[560px]" />
            <h1 class="font-serif text-4xl">{{ $product->tr('name') }}</h1>
            <p class="text-ink italic">{{ __('Sur mesure · prix sur consultation') }}</p>
        </div>

        <div class="flex flex-col gap-6">
            <div class="flex flex-col gap-3">
                <span class="kicker">{{ __('Confirmer ma commande') }}</span>
                <h2 class="heading-section">{{ __('Encore une étape') }}</h2>
                <p class="text-ink">{{ __('Votre commande sera enregistrée dans votre espace et vous recevrez une confirmation par e-mail. Vous pourrez ensuite discuter des détails avec Ange Glory sur WhatsApp.') }}</p>
            </div>
            <form action="{{ route('orders.store', $product) }}" method="POST" class="flex flex-col gap-5 bg-white p-6 sm:p-10">
                @csrf
                <p class="text-sm text-muted">{{ __('Connectée avec :email', ['email' => $customer->email]) }}</p>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="o-name" class="field-label">{{ __('Nom complet') }} *</label>
                        <input id="o-name" name="name" value="{{ old('name', $customer->name) }}" required autocomplete="name" class="field">
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="o-phone" class="field-label">{{ __('Téléphone / WhatsApp') }}</label>
                        <input id="o-phone" type="tel" name="phone" value="{{ old('phone', $customer->phone) }}" autocomplete="tel" class="field">
                        @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label for="o-date" class="field-label">{{ __('Date de l’événement') }}</label>
                    <input id="o-date" type="date" name="event_date" value="{{ old('event_date') }}" min="{{ now()->toDateString() }}" class="field">
                    @error('event_date')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="o-message" class="field-label">{{ __('Vos souhaits (couleur, tissu, adaptations…)') }}</label>
                    <textarea id="o-message" name="message" rows="5" class="field">{{ old('message') }}</textarea>
                    @error('message')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn-navy">{{ __('Confirmer ma commande') }}</button>
            </form>
        </div>
    </section>
@endsection
