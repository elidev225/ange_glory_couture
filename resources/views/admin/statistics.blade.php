@extends('layouts.admin')

@section('title', 'Statistiques')

@section('content')
    @php
        $maxDaily = max(1, $daily->max('visits'));
        $deviceLabels = ['mobile' => 'Mobile', 'desktop' => 'Ordinateur', 'tablet' => 'Tablette'];
        $deviceTotal = max(1, $devices->sum('total'));
    @endphp

    <x-admin.page-header title="Statistiques" subtitle="Mesurées directement par le site, sans cookies ni Google Analytics.">
        <x-slot:actions>
            <div role="group" aria-label="Période" class="flex rounded-full bg-white p-1">
                @foreach ($periods as $value => $label)
                    <a href="{{ route('admin.statistics', ['days' => $value]) }}" @if ($days === $value) aria-current="true" @endif @class(['rounded-full px-4 py-2.5 text-[13px]', 'bg-navy text-white' => $days === $value, 'text-ink' => $days !== $value])>{{ $label }}</a>
                @endforeach
            </div>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($kpis as $kpi)
            <section class="card flex flex-col gap-1">
                <span class="text-xs text-muted">{{ $kpi['label'] }}</span>
                <span class="text-3xl font-semibold">{{ number_format($kpi['value'], 0, ',', ' ') }}</span>
                @if ($kpi['change'] !== null)
                    <span @class(['self-start', 'badge-green' => $kpi['change'] >= 0, 'badge-gold' => $kpi['change'] < 0])>{{ $kpi['change'] >= 0 ? '+' : '' }}{{ number_format($kpi['change'], 1, ',', ' ') }} % vs période précédente</span>
                @endif
            </section>
        @endforeach
    </div>

    <section class="card flex flex-col gap-4">
        <h2 class="text-base font-semibold">Visites {{ $days > 90 ? 'par mois' : 'par jour' }}</h2>
        <div class="flex h-56 items-end gap-1 border-b border-dashed border-[#E2DDD4]">
            @foreach ($daily as $point)
                <div class="group relative flex h-full min-w-0 flex-1 items-end">
                    <div role="img" aria-label="{{ $point['label'] }} : {{ $point['visits'] }} visites" class="w-full rounded-t-md bg-lilac-strong transition group-hover:bg-navy" style="height: {{ max(2, round($point['visits'] / $maxDaily * 100)) }}%"></div>
                    <span class="pointer-events-none absolute -top-7 left-1/2 hidden -translate-x-1/2 rounded-full bg-navy px-2 py-0.5 text-[11px] whitespace-nowrap text-white group-hover:block">{{ $point['label'] }} · {{ $point['visits'] }}</span>
                </div>
            @endforeach
        </div>
        <div class="flex justify-between text-[11px] text-muted"><span>{{ $daily->first()['label'] }}</span><span>{{ $daily->last()['label'] }}</span></div>
    </section>

    <div class="grid gap-5 lg:grid-cols-2">
        <section class="card flex flex-col gap-3">
            <h2 class="text-base font-semibold">Modèles les plus consultés</h2>
            @forelse ($topProducts as $product)
                <div class="flex items-center gap-3">
                    <span class="min-w-0 flex-1 truncate font-medium">{{ $product->tr('name', 'fr') }}</span>
                    <span class="text-xs text-muted">{{ $product->period_views }} vues</span>
                    <span class="badge-gold">{{ $product->period_clicks }} clics WhatsApp</span>
                    <span class="badge-navy">{{ $product->period_orders }} commandes</span>
                </div>
            @empty
                <p class="text-muted">Pas encore de données.</p>
            @endforelse
        </section>

        <section class="card flex flex-col gap-3">
            <h2 class="text-base font-semibold">Pages les plus vues</h2>
            @forelse ($topPages as $page)
                <div class="flex items-center justify-between gap-3"><span class="truncate text-ink">{{ $page->label }}</span><span class="font-semibold">{{ $page->total }}</span></div>
            @empty
                <p class="text-muted">Pas encore de données.</p>
            @endforelse
        </section>

        <section class="card flex flex-col gap-3">
            <h2 class="text-base font-semibold">Provenance des visiteurs</h2>
            <p class="-mt-2 text-xs text-muted">Sites d’où arrivent les visiteurs (Google, Facebook, Instagram…). Les accès directs ne sont pas listés.</p>
            @forelse ($referrers as $referrer)
                <div class="flex items-center justify-between gap-3"><span class="truncate text-ink">{{ $referrer->label }}</span><span class="font-semibold">{{ $referrer->total }}</span></div>
            @empty
                <p class="text-muted">Pas encore de données.</p>
            @endforelse
        </section>

        <section class="card flex flex-col gap-4">
            <h2 class="text-base font-semibold">Appareils et pays</h2>
            @foreach ($devices as $device)
                <div class="flex flex-col gap-1.5">
                    <div class="flex justify-between text-sm"><span>{{ $deviceLabels[$device->label] ?? $device->label }}</span><span class="font-semibold">{{ round($device->total / $deviceTotal * 100) }} %</span></div>
                    <div class="h-2 rounded-full bg-canvas"><div class="h-2 rounded-full bg-navy" style="width: {{ round($device->total / $deviceTotal * 100) }}%"></div></div>
                </div>
            @endforeach
            @if ($countries->isNotEmpty())
                <div class="flex flex-wrap gap-2 pt-2">
                    @foreach ($countries as $country)<span class="badge-gray">{{ $country->label }} · {{ $country->total }}</span>@endforeach
                </div>
            @else
                <p class="text-xs text-muted">Le pays s’affiche quand le site passe par Cloudflare.</p>
            @endif
        </section>
    </div>

    <section class="card flex flex-col gap-3">
        <h2 class="text-base font-semibold">Commandes par statut</h2>
        <div class="flex flex-wrap gap-2">
            @foreach ($ordersByStatus as $row)
                <a href="{{ route('admin.orders.index', ['status' => $row['status']->value]) }}"><x-admin.badge :tone="$row['status']->tone()">{{ $row['status']->label() }} · {{ $row['total'] }}</x-admin.badge></a>
            @endforeach
        </div>
    </section>
@endsection
