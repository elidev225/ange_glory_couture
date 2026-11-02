@extends('layouts.site')

@section('seo', 'process')
@section('title', __('Le processus'))

@section('content')
    @php($locale = app()->getLocale())
    <x-site.page-hero :kicker="__('Le processus')" :title="__('De votre idée à la pièce de vos rêves')">
        {{ __('Chaque création naît d’un échange. Voici comment nous travaillons ensemble, de la première consultation au grand jour.') }}
    </x-site.page-hero>

    <section class="container-site py-20 lg:py-28">
        <ol class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($settings->get('process.steps') as $step)
                <li class="flex flex-col gap-4 border-t border-gold pt-6" data-reveal>
                    <span class="font-serif text-5xl leading-none text-gold">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h2 class="font-serif text-[26px] font-medium">{{ $step['title'][$locale] ?: $step['title']['fr'] }}</h2>
                    <p class="leading-relaxed text-ink">{{ $step['text'][$locale] ?: $step['text']['fr'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <section id="demande" class="scroll-mt-8 bg-sand py-20 lg:py-28">
        <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.3fr] lg:gap-20">
            <div class="flex flex-col gap-5">
                <span class="kicker">{{ __('Consultation gratuite') }}</span>
                <h2 class="heading-section">{{ __('Demandez votre création') }}</h2>
                <p class="text-lg leading-relaxed text-ink">{{ __('Parlez-nous de votre événement et de vos envies. Ajoutez des photos d’inspiration si vous en avez : Ange Glory vous recontacte pour fixer votre consultation.') }}</p>
                <ul class="mt-2 flex flex-col gap-3 text-ink">
                    <li class="flex items-center gap-3"><x-site.icon name="check" class="text-gold-dark" />{{ __('Réponse rapide, sans engagement') }}</li>
                    <li class="flex items-center gap-3"><x-site.icon name="check" class="text-gold-dark" />{{ __('À l’atelier ou en visio') }}</li>
                    <li class="flex items-center gap-3"><x-site.icon name="check" class="text-gold-dark" />{{ __('Devis personnalisé après la consultation') }}</li>
                </ul>
            </div>

            <form action="{{ route('custom-requests.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5 bg-white p-6 sm:p-10">
                @csrf
                <x-site.flash />
                <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="cr-name" class="field-label">{{ __('Nom complet') }} *</label>
                        <input id="cr-name" name="name" value="{{ old('name', auth('customer')->user()?->name) }}" required autocomplete="name" class="field">
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="cr-email" class="field-label">{{ __('E-mail') }} *</label>
                        <input id="cr-email" type="email" name="email" value="{{ old('email', auth('customer')->user()?->email) }}" required autocomplete="email" class="field">
                        @error('email')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="cr-phone" class="field-label">{{ __('Téléphone / WhatsApp') }}</label>
                        <input id="cr-phone" type="tel" name="phone" value="{{ old('phone', auth('customer')->user()?->phone) }}" autocomplete="tel" class="field">
                        @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="cr-event" class="field-label">{{ __('Date de l’événement') }}</label>
                        <input id="cr-event" type="date" name="event_date" value="{{ old('event_date') }}" min="{{ now()->toDateString() }}" class="field">
                        @error('event_date')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label for="cr-occasion" class="field-label">{{ __('Occasion') }}</label>
                    <select id="cr-occasion" name="occasion" class="field">
                        <option value="">{{ __('Choisir…') }}</option>
                        @foreach ([__('Mariage'), __('Soirée / gala'), __('Cérémonie'), __('Cocktail'), __('Autre')] as $occasion)
                            <option value="{{ $occasion }}" @selected(old('occasion') === $occasion)>{{ $occasion }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="cr-description" class="field-label">{{ __('Votre idée') }} *</label>
                    <textarea id="cr-description" name="description" rows="5" required class="field" placeholder="{{ __('Style, couleurs, tissus, longueur, ce qui vous fait rêver…') }}">{{ old('description') }}</textarea>
                    @error('description')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="cr-inspirations" class="field-label">{{ __('Photos d’inspiration (5 maximum)') }}</label>
                    <input id="cr-inspirations" type="file" name="inspirations[]" accept="image/jpeg,image/png,image/webp" multiple class="field file:mr-4 file:border-0 file:bg-sand file:px-4 file:py-2 file:text-xs file:tracking-[0.16em] file:uppercase">
                    @error('inspirations')<p class="field-error">{{ $message }}</p>@enderror
                    @error('inspirations.*')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn-navy mt-2">{{ __('Envoyer ma demande') }}</button>
            </form>
        </div>
    </section>

    @if ($faq = $settings->get('faq.items'))
        <section class="mx-auto max-w-[860px] px-4 py-20 sm:px-6 lg:py-28">
            <div class="mb-10 flex flex-col items-center gap-3.5 text-center">
                <span class="kicker">{{ __('Questions fréquentes') }}</span>
                <h2 class="heading-section">{{ __('Bon à savoir') }}</h2>
            </div>
            <div class="flex flex-col border-t border-line">
                @foreach ($faq as $item)
                    <details class="group border-b border-line py-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-6 font-serif text-[22px]">
                            {{ $item['q'][$locale] ?: $item['q']['fr'] }}
                            <span aria-hidden="true" class="text-2xl text-gold transition group-open:rotate-45">+</span>
                        </summary>
                        <p class="pt-3 leading-relaxed text-ink">{{ $item['a'][$locale] ?: $item['a']['fr'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    @endif
@endsection
