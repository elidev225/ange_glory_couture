@extends('layouts.site')

@section('seo', 'contact')
@section('title', __('Contact'))

@section('content')
    <x-site.page-hero :kicker="__('Contact')" :title="__('Parlons de votre projet')">
        {{ __('Une question, une envie, une date à réserver ? Écrivez-nous, nous vous répondons rapidement.') }}
    </x-site.page-hero>

    <section class="container-site grid gap-12 py-20 lg:grid-cols-[1fr_1.4fr] lg:gap-20">
        <div class="flex flex-col gap-8">
            <ul class="flex flex-col gap-6 text-ink">
                <li class="flex gap-4"><x-site.icon name="pin" class="mt-0.5 shrink-0 text-gold-dark" /><span>{{ $settings->text('contact.address') }}</span></li>
                @if ($email = $settings->get('contact.email'))
                    <li class="flex gap-4"><x-site.icon name="mail" class="mt-0.5 shrink-0 text-gold-dark" /><a href="mailto:{{ $email }}" class="hover:text-navy">{{ $email }}</a></li>
                @endif
                @if ($phone = $settings->get('contact.phone'))
                    <li class="flex gap-4"><x-site.icon name="phone" class="mt-0.5 shrink-0 text-gold-dark" /><a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="hover:text-navy">{{ $phone }}</a></li>
                @endif
                <li class="flex gap-4"><x-site.icon name="clock" class="mt-0.5 shrink-0 text-gold-dark" /><span>{{ $settings->text('contact.hours') }}</span></li>
            </ul>
            @if ($whatsapp->isConfigured())
                <a href="{{ route('whatsapp', ['source' => 'contact']) }}" class="btn-navy self-start"><x-site.icon name="whatsapp" :size="16" />{{ __('Écrire sur WhatsApp') }}</a>
            @endif
            <div class="border-t border-line pt-8">
                <p class="font-serif text-2xl">{{ __('Envie d’une création unique ?') }}</p>
                <p class="mt-2 text-ink">{{ __('Utilisez plutôt le formulaire de demande sur mesure : vous pourrez y joindre vos photos d’inspiration.') }}</p>
                <a href="{{ route('process') }}#demande" class="link-underline mt-5 inline-block">{{ __('Demander votre création') }}</a>
            </div>
        </div>

        <form action="{{ route('contact.store') }}" method="POST" class="flex flex-col gap-5 bg-white p-6 sm:p-10">
            @csrf
            <x-site.flash />
            <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="c-name" class="field-label">{{ __('Nom complet') }} *</label>
                    <input id="c-name" name="name" value="{{ old('name') }}" required autocomplete="name" class="field">
                    @error('name')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="c-email" class="field-label">{{ __('E-mail') }} *</label>
                    <input id="c-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="field">
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="c-phone" class="field-label">{{ __('Téléphone') }}</label>
                    <input id="c-phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" class="field">
                </div>
                <div>
                    <label for="c-subject" class="field-label">{{ __('Sujet') }}</label>
                    <input id="c-subject" name="subject" value="{{ old('subject') }}" class="field">
                </div>
            </div>
            <div>
                <label for="c-message" class="field-label">{{ __('Message') }} *</label>
                <textarea id="c-message" name="message" rows="6" required class="field">{{ old('message') }}</textarea>
                @error('message')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-navy mt-2">{{ __('Envoyer le message') }}</button>
        </form>
    </section>
@endsection
