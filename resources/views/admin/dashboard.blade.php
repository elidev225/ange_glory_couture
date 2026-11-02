@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
    @php
        $max = max(1, $series->max('visits'));
        $niceMax = $max <= 10 ? 10 : (int) (ceil($max / 10 ** (strlen((string) $max) - 1)) * 10 ** (strlen((string) $max) - 1));
        $formatCount = fn (int $value) => $value >= 1000 ? rtrim(rtrim(number_format($value / 1000, 1, ',', ''), '0'), ',').'k' : (string) $value;
        $points = $dailyVisitors->values();
        $peak = max(1, $points->max());
        $step = $points->count() > 1 ? 300 / ($points->count() - 1) : 300;
        $coordinates = $points->map(fn ($value, $index) => round($index * $step, 1).' '.round(100 - ($value / $peak) * 80, 1));
        $line = 'M'.$coordinates->implode(' L');
        $area = $line.' L300 110 L0 110 Z';
        $changeLabel = fn (?float $change) => $change === null ? null : ($change >= 0 ? '+' : '').number_format($change, 1, ',', ' ').' %';
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-4xl font-medium tracking-[-0.01em]">Bon retour, <span class="text-[#8C86A3]">{{ Str::before(auth()->user()->name, ' ') }}</span></h1>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.statistics') }}" class="a-btn-light"><x-admin.icon name="calendar" :size="18" />{{ now()->locale('fr')->isoFormat('D MMMM YYYY') }}</a>
            <a href="{{ route('admin.products.create') }}" class="a-btn-primary"><x-admin.icon name="plus" :size="16" class="text-gold-light" />Nouveau modèle</a>
        </div>
    </div>

    <div class="flex flex-wrap items-start gap-5">
        <div class="flex min-w-0 flex-[3_1_620px] flex-col gap-5">
            <div class="flex flex-wrap items-stretch gap-5">
                <div class="flex min-w-0 flex-[1_1_250px] flex-col gap-5">
                    <section class="card flex flex-col gap-4">
                        <div class="flex items-start justify-between gap-3">
                            <div><h2 class="text-base font-semibold">Commandes</h2><p class="text-xs text-muted">Suivi des commandes en cours</p></div>
                            <a href="{{ route('admin.orders.index') }}" class="icon-btn" aria-label="Ouvrir les commandes"><x-admin.icon name="arrow-up-right" :size="16" /></a>
                        </div>
                        <div class="flex flex-col gap-3.5 rounded-[22px] bg-navy p-5.5 text-white">
                            <div class="flex items-center justify-between"><span class="text-xs font-bold tracking-[0.22em] text-gold-light">ANGE GLORY</span><x-admin.icon name="bag" class="text-gold-light" /></div>
                            <span class="text-[13px] text-[#CFCAE3]">Commandes en cours</span>
                            <span class="text-[46px] leading-none font-semibold">{{ $openOrders }}</span>
                            <div class="flex justify-between gap-3 text-xs text-[#CFCAE3]"><span>{{ $newOrdersThisWeek }} cette semaine</span><span>{{ $ordersInProgress }} en confection</span></div>
                        </div>
                    </section>
                    <section class="card flex items-end justify-between gap-3">
                        <div><p class="text-xs text-muted">Clics « Commander » WhatsApp · 7 jours</p><p class="mt-1 text-[28px] font-semibold">{{ $weekClicks }} {{ Str::plural('clic', $weekClicks) }}</p></div>
                        @if ($changeLabel($weekClicksChange))<span class="badge-gold">{{ $changeLabel($weekClicksChange) }}</span>@endif
                    </section>
                </div>

                <section class="card flex min-w-0 flex-[2_1_400px] flex-col gap-4.5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3"><span class="icon-btn"><x-admin.icon name="eye" :size="18" /></span><h2 class="text-base font-semibold">Visites du site</h2></div>
                        <div class="flex items-center gap-2">
                            <div role="group" aria-label="Période" class="flex rounded-full bg-canvas p-1">
                                <a href="{{ route('admin.dashboard', ['period' => 'month']) }}" @if ($period === 'month') aria-current="true" @endif @class(['rounded-full px-4 py-2.5 text-[13px]', 'bg-navy text-white' => $period === 'month', 'text-ink' => $period !== 'month'])>Mensuel</a>
                                <a href="{{ route('admin.dashboard', ['period' => 'year']) }}" @if ($period === 'year') aria-current="true" @endif @class(['rounded-full px-4 py-2.5 text-[13px]', 'bg-navy text-white' => $period === 'year', 'text-ink' => $period !== 'year'])>Annuel</a>
                            </div>
                            <a href="{{ route('admin.statistics') }}" class="icon-btn" aria-label="Ouvrir les statistiques"><x-admin.icon name="arrow-up-right" :size="16" /></a>
                        </div>
                    </div>
                    <div class="flex h-[260px] gap-3">
                        <div aria-hidden="true" class="flex min-w-7 flex-col justify-between pb-6.5 text-right text-[11px] text-muted"><span>{{ $formatCount($niceMax) }}</span><span>{{ $formatCount(intdiv($niceMax, 2)) }}</span><span>0</span></div>
                        <div class="flex min-w-0 flex-1 items-end justify-between gap-2.5 border-b border-dashed border-[#E2DDD4]">
                            @foreach ($series as $point)
                                <div class="relative flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2">
                                    @if ($loop->last && $changeLabel($seriesChange))
                                        <span class="rounded-full bg-gold px-2 py-0.5 text-[11px] font-bold whitespace-nowrap text-navy">{{ $changeLabel($seriesChange) }}</span>
                                    @endif
                                    <div role="img" aria-label="{{ $point['label'] }} : {{ $point['visits'] }} visites" title="{{ $point['visits'] }} visites" @class(['w-full max-w-14 rounded-full', 'bg-navy' => $loop->last, 'bg-lilac-strong' => ! $loop->last]) style="height: {{ max(6, round($point['visits'] / $niceMax * 200)) }}px"></div>
                                    <span class="absolute -bottom-6 text-[11px] text-muted">{{ $point['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="h-2"></div>
                </section>
            </div>

            <section class="card flex flex-col gap-3">
                <div class="flex items-start justify-between gap-3">
                    <div><h2 class="text-base font-semibold">Dernières commandes</h2><p class="text-xs text-muted">Confirmées par code reçu par e-mail</p></div>
                    <a href="{{ route('admin.orders.index') }}" class="icon-btn" aria-label="Toutes les commandes"><x-admin.icon name="arrow-up-right" :size="16" /></a>
                </div>
                @if ($latestOrders->isEmpty())
                    <p class="rounded-2xl bg-panel p-5 text-muted">Aucune commande pour le moment. Elles apparaîtront ici dès qu’une cliente confirmera un modèle.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="table-admin">
                            <thead><tr><th scope="col">Cliente</th><th scope="col">Modèle</th><th scope="col">Date</th><th scope="col">Statut</th><th scope="col">WhatsApp</th></tr></thead>
                            <tbody>
                                @foreach ($latestOrders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center gap-2.5">
                                                <span aria-hidden="true" class="flex size-9 items-center justify-center rounded-full bg-gold-wash text-xs font-bold">{{ Str::upper(Str::substr($order->customer->displayName(), 0, 2)) }}</span>
                                                <span class="flex flex-col"><span class="font-semibold">{{ $order->customer->name ?: '—' }}</span><span class="text-xs text-muted">{{ $order->customer->email }}</span></span>
                                            </a>
                                        </td>
                                        <td>{{ $order->product?->tr('name', 'fr') ?? '—' }}</td>
                                        <td class="text-ink">{{ $order->created_at->locale('fr')->isoFormat('D MMM YYYY') }}</td>
                                        <td><x-admin.badge :tone="$order->status->tone()">{{ $order->status->label() }}</x-admin.badge></td>
                                        <td class="text-ink">{{ $order->whatsapp_opened_at ? 'Ouvert' : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>

        <div class="flex min-w-0 flex-[1_1_300px] flex-col gap-5">
            <section class="card flex flex-col gap-1.5 overflow-hidden px-0">
                <div class="flex items-start justify-between gap-3 px-5">
                    <div><h2 class="text-base font-semibold">Visiteurs uniques</h2><p class="text-xs text-muted">Depuis le début du mois</p></div>
                    <a href="{{ route('admin.statistics') }}" class="icon-btn" aria-label="Détail des visiteurs"><x-admin.icon name="arrow-up-right" :size="16" /></a>
                </div>
                <div class="pt-1.5 text-center"><p class="text-xs text-muted">Total des visiteurs</p><p class="text-4xl font-semibold tracking-[-0.01em]">{{ number_format($monthVisitors, 0, ',', ' ') }}</p></div>
                <svg role="img" aria-label="Visiteurs par jour sur les 30 derniers jours" viewBox="0 0 300 110" preserveAspectRatio="none" class="block h-[120px] w-full">
                    <path d="{{ $area }}" fill="#E9E6F2"/>
                    <path d="{{ $line }}" fill="none" stroke="#0E0338" stroke-width="2" vector-effect="non-scaling-stroke"/>
                </svg>
                <div class="flex justify-center gap-2 px-5 pt-1.5">
                    <a href="{{ route('admin.statistics') }}" class="a-btn-primary text-[13px]">Voir le rapport<x-admin.icon name="arrow-up-right" :size="14" class="text-gold-light" /></a>
                </div>
            </section>

            <section class="card flex flex-col gap-4">
                <div class="flex items-center gap-3"><span class="icon-btn"><x-admin.icon name="scissors" :size="18" /></span><div><h2 class="text-base font-semibold">Demandes sur mesure</h2><p class="text-xs text-muted">Nouvelles ou en discussion</p></div></div>
                <div class="flex items-center gap-3">
                    <span class="text-[44px] leading-none font-semibold">{{ $openRequests }}</span>
                    @if ($newRequestsThisWeek)<span class="badge-gold">+{{ $newRequestsThisWeek }} cette semaine</span>@endif
                    <a href="{{ route('admin.custom-requests.index') }}" class="ml-auto text-sm font-semibold underline">Voir</a>
                </div>
                <div class="flex flex-col gap-3.5 rounded-[22px] bg-panel p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div><h3 class="font-semibold">Messages non lus</h3><p class="text-xs text-muted">Formulaire de contact</p></div>
                        <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}" class="flex size-11 items-center justify-center rounded-full bg-white" aria-label="Ouvrir les messages"><x-admin.icon name="arrow-up-right" :size="16" /></a>
                    </div>
                    @if ($unreadMessages === 0)
                        <p class="text-sm text-muted">Tout est lu.</p>
                    @else
                        <div class="flex items-center">
                            @foreach ($latestUnread as $message)
                                <a href="{{ route('admin.messages.show', $message) }}" title="{{ $message->name }}" class="-mr-2 flex size-11.5 items-center justify-center rounded-full border-3 border-panel text-[13px] font-bold {{ ['bg-gold-wash', 'bg-lilac', 'bg-sky-wash', 'bg-mint-wash'][$loop->index % 4] }}">{{ Str::upper(Str::substr($message->name, 0, 2)) }}</a>
                            @endforeach
                            @if ($unreadMessages > $latestUnread->count())
                                <span class="flex size-11.5 items-center justify-center rounded-full border-3 border-panel bg-navy text-[13px] font-bold text-gold-light">+{{ $unreadMessages - $latestUnread->count() }}</span>
                            @endif
                        </div>
                    @endif
                </div>
            </section>

            @if ($topProducts->isNotEmpty())
                <section class="card flex flex-col gap-3">
                    <h2 class="text-base font-semibold">Modèles les plus vus · 30 jours</h2>
                    @foreach ($topProducts as $product)
                        <a href="{{ route('admin.products.edit', $product) }}" class="flex items-center gap-3 rounded-2xl p-1.5 hover:bg-panel">
                            @if ($product->primaryImage)
                                <img src="{{ $product->primaryImage->url() }}" alt="" class="size-11 rounded-xl object-cover">
                            @else
                                <span class="size-11 rounded-xl bg-canvas"></span>
                            @endif
                            <span class="min-w-0 flex-1 truncate font-medium">{{ $product->tr('name', 'fr') }}</span>
                            <span class="text-xs text-muted">{{ $product->period_views }} vues · {{ $product->period_clicks }} clics</span>
                        </a>
                    @endforeach
                </section>
            @endif
        </div>
    </div>
@endsection
