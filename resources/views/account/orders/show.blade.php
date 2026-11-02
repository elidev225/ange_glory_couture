@extends('layouts.site')

@section('title', __('Commande :reference', ['reference' => $order->reference]))

@section('content')
    <section class="container-site flex max-w-[860px] flex-col gap-10 py-14 lg:py-20">
        <a href="{{ route('account.index') }}" class="kicker hover:text-navy">← {{ __('Mes commandes') }}</a>

        @if (session('order_placed'))
            <div class="flex flex-col items-center gap-5 bg-navy px-6 py-12 text-center text-ivory">
                <span class="flex size-16 items-center justify-center rounded-full border border-gold-light text-gold-light"><x-site.icon name="check" :size="28" /></span>
                <h1 class="font-serif text-4xl sm:text-5xl">{{ __('Merci, votre commande est confirmée !') }}</h1>
                <p class="max-w-lg text-lilac">{{ __('Un e-mail de confirmation vient de vous être envoyé. Poursuivez maintenant la discussion avec Ange Glory pour préciser votre projet.') }}</p>
                @if ($whatsapp->isConfigured())
                    <a href="{{ route('whatsapp', ['order' => $order->reference, 'source' => 'order-confirmation']) }}" class="btn-gold"><x-site.icon name="whatsapp" :size="16" />{{ __('Continuer sur WhatsApp') }}</a>
                @endif
            </div>
        @endif

        <div class="flex flex-col gap-6 bg-white p-6 sm:flex-row sm:items-center sm:p-8">
            <x-site.media :src="$order->product?->primaryImage?->url()" :alt="''" :label="' '" class="h-40 w-full shrink-0 sm:size-32" />
            <div class="flex flex-1 flex-col gap-2">
                <span class="text-xs tracking-[0.16em] text-muted uppercase">{{ $order->reference }} · {{ $order->created_at->locale(app()->getLocale())->isoFormat('LL') }}</span>
                <h2 class="font-serif text-3xl">{{ $order->product?->tr('name') ?? __('Modèle retiré') }}</h2>
                @if ($order->event_date)
                    <p class="text-ink">{{ __('Événement le :date', ['date' => $order->event_date->locale(app()->getLocale())->isoFormat('LL')]) }}</p>
                @endif
            </div>
            @include('account._status', ['status' => $order->status])
        </div>

        @if ($order->message)
            <div class="flex flex-col gap-2">
                <h3 class="kicker">{{ __('Vos souhaits') }}</h3>
                <p class="whitespace-pre-line text-ink">{{ $order->message }}</p>
            </div>
        @endif

        <div class="flex flex-col gap-4">
            <h3 class="kicker">{{ __('Suivi') }}</h3>
            <ol class="flex flex-col border-l border-gold/50 pl-6">
                @foreach ($order->statusChanges as $change)
                    <li class="relative pb-6">
                        <span aria-hidden="true" class="absolute top-1.5 -left-[29px] size-2.5 rounded-full bg-gold"></span>
                        <p class="font-medium">{{ $change->to_status->label() }}</p>
                        <p class="text-sm text-muted">{{ $change->created_at->locale(app()->getLocale())->isoFormat('LLL') }}</p>
                        @if ($change->note && $change->customer_notified)
                            <p class="mt-1 text-ink">{{ $change->note }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>

        @if (! session('order_placed') && $whatsapp->isConfigured())
            <a href="{{ route('whatsapp', ['order' => $order->reference, 'source' => 'order-page']) }}" class="btn-navy self-start"><x-site.icon name="whatsapp" :size="16" />{{ __('Écrire à Ange Glory sur WhatsApp') }}</a>
        @endif
    </section>
@endsection
