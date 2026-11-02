@php
    $user = auth()->user();
    $groups = [
        [null, [
            ['admin.dashboard', 'admin.dashboard', 'dashboard', 'Tableau de bord', null],
            ['admin.statistics', 'admin.statistics', 'stats', 'Statistiques', null],
        ]],
        ['Catalogue', [
            ['admin.products.index', 'admin.products.*', 'dress', 'Modèles', null],
            ['admin.collections.index', 'admin.collections.*', 'layers', 'Collections', null],
            ['admin.posts.index', 'admin.posts.*', 'calendar', 'Actualités', null],
            ['admin.testimonials.index', 'admin.testimonials.*', 'star', 'Témoignages', null],
        ]],
        ['Clientes', [
            ['admin.orders.index', 'admin.orders.*', 'bag', 'Commandes', $adminCounts['orders']],
            ['admin.custom-requests.index', 'admin.custom-requests.*', 'scissors', 'Demandes sur mesure', $adminCounts['requests']],
            ['admin.messages.index', 'admin.messages.*', 'mail', 'Messages', $adminCounts['messages']],
            ['admin.customers.index', 'admin.customers.*', 'users', 'Clientes', null],
        ]],
    ];
    $settingsGroup = array_values(array_filter([
        $user->can('manage-settings') ? ['admin.settings.edit', 'admin.settings.*', 'settings', 'Paramètres', null] : null,
        $user->can('manage-users') ? ['admin.users.index', 'admin.users.*', 'shield', 'Utilisateurs', null] : null,
        $user->can('manage-settings') ? ['admin.activity', 'admin.activity', 'history', 'Journal d’activité', null] : null,
    ]));
    $tabs = [
        ['admin.dashboard', 'Aperçu'],
        ['admin.statistics', 'Rapports'],
        ['admin.orders.index', 'Commandes'],
        ['admin.messages.index', 'Messages'],
    ];
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="translate-url" content="{{ route('admin.translate') }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Tableau de bord') · Admin Ange Glory</title>
    <link rel="icon" type="image/webp" href="{{ asset('img/logo.webp') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=urbanist:400,500,600,700&display=swap">
    <script>
        try {
            if (localStorage.getItem('agc-admin-sidebar') === 'collapsed') {
                document.documentElement.classList.add('sidebar-collapsed');
            }
        } catch (error) {}
    </script>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
    <div class="mx-auto flex max-w-[1440px] flex-col gap-7 p-3 sm:p-6">
        {{-- Top bar --}}
        <header class="flex flex-wrap items-center justify-between gap-4 rounded-[32px] bg-white py-3 pr-3.5 pl-4 lg:rounded-full">
            <button type="button" data-admin-menu-open aria-controls="admin-sidebar" aria-expanded="false" aria-label="Ouvrir le menu" class="flex size-11 items-center justify-center rounded-full border border-line hover:bg-canvas sm:hidden">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="hidden items-center gap-3 sm:flex">
                <img src="{{ asset('img/logo.webp') }}" alt="" class="size-11 rounded-full">
                <span class="flex flex-col leading-tight"><span class="text-[17px] font-bold">Ange Glory</span><span class="text-xs text-muted">Espace admin</span></span>
            </a>
            <nav aria-label="Rubriques" class="order-3 flex w-full gap-1 overflow-x-auto rounded-full bg-canvas p-1.5 lg:order-none lg:w-auto">
                @foreach ($tabs as [$route, $label])
                    <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif
                        @class(['shrink-0 rounded-full px-4.5 py-2.5 font-medium', 'bg-white font-semibold text-navy shadow-[0_1px_2px_rgba(14,3,56,0.08)]' => request()->routeIs($route), 'text-ink hover:text-navy' => ! request()->routeIs($route)])>{{ $label }}</a>
                @endforeach
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex shrink-0 items-center gap-1.5 rounded-full px-4.5 py-2.5 font-medium text-ink hover:text-navy">Voir le site<x-admin.icon name="arrow-up-right" :size="14" /></a>
            </nav>
            <div class="flex items-center gap-2.5">
                <form action="{{ route('admin.products.index') }}" method="GET" role="search" class="hidden items-center gap-2 rounded-full border border-line pr-1 pl-4 md:flex">
                    <label for="admin-search" class="sr-only">Rechercher un modèle</label>
                    <input id="admin-search" type="search" name="q" placeholder="Rechercher un modèle…" class="w-40 bg-transparent py-2.5 outline-none xl:w-52">
                    <button type="submit" class="flex size-9 items-center justify-center rounded-full hover:bg-canvas" aria-label="Rechercher"><x-admin.icon name="search" :size="18" /></button>
                </form>
                <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}" class="relative flex size-11 items-center justify-center rounded-full border border-line hover:bg-canvas" aria-label="Notifications : {{ $adminCounts['messages'] }} message(s) non lu(s)">
                    <x-admin.icon name="bell" :size="19" />
                    @if ($adminCounts['messages'] + $adminCounts['orders'] + $adminCounts['requests'] > 0)
                        <span aria-hidden="true" class="absolute top-2.5 right-2.5 size-2.5 rounded-full border-2 border-white bg-gold"></span>
                    @endif
                </a>
                <details class="relative">
                    <summary class="flex cursor-pointer list-none items-center gap-1.5" aria-label="Mon profil">
                        <span class="flex size-11 items-center justify-center rounded-full bg-navy font-semibold text-gold-light">{{ $user->initials() }}</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#6B6380" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                    </summary>
                    <div class="absolute right-0 z-30 mt-2 w-60 rounded-3xl bg-white p-2 shadow-[0_18px_40px_rgba(14,3,56,0.14)] ring-1 ring-line">
                        <div class="px-3 py-2.5">
                            <p class="font-semibold">{{ $user->name }}</p>
                            <p class="text-xs text-muted">{{ $user->email }} · {{ $user->role->label() }}</p>
                        </div>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 rounded-2xl px-3 py-2.5 text-left font-medium hover:bg-canvas"><x-admin.icon name="logout" :size="18" />Déconnexion</button>
                        </form>
                    </div>
                </details>
            </div>
        </header>

        <div class="flex flex-wrap items-start gap-6">
            {{-- Side menu --}}
            <div data-admin-menu-close class="admin-backdrop fixed inset-0 z-40 hidden bg-navy/40 sm:hidden" aria-hidden="true"></div>
            <aside id="admin-sidebar" class="sidebar fixed inset-y-0 left-0 z-50 flex w-[85%] max-w-[300px] -translate-x-full flex-col gap-3.5 overflow-y-auto bg-canvas p-4 transition-transform duration-300 sm:static sm:z-auto sm:w-[236px] sm:max-w-none sm:translate-x-0 sm:overflow-visible sm:bg-transparent sm:p-0 sm:transition-[width]" aria-label="Menu admin">
                <div class="flex items-center justify-between gap-3 rounded-[28px] bg-white p-2.5 pl-3 sm:hidden">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('img/logo.webp') }}" alt="" class="size-11 rounded-full">
                        <span class="flex flex-col leading-tight"><span class="text-[17px] font-bold">Ange Glory</span><span class="text-xs text-muted">Espace admin</span></span>
                    </a>
                    <button type="button" data-admin-menu-close aria-label="Fermer le menu" class="flex size-11 items-center justify-center rounded-full hover:bg-canvas">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>
                <button type="button" data-sidebar-toggle class="hidden size-11 items-center justify-center self-end rounded-full border border-[#E2DDD4] bg-white hover:bg-panel sm:flex" aria-label="Réduire ou agrandir le menu" title="Réduire / agrandir le menu">
                    <x-admin.icon name="chevrons-left" :size="18" class="toggle-collapse" />
                    <x-admin.icon name="chevrons-right" :size="18" class="toggle-expand hidden" />
                </button>

                @foreach ([...$groups, [null, $settingsGroup]] as [$groupTitle, $items])
                    @continue(empty($items))
                    <nav class="flex flex-col gap-1 rounded-[28px] bg-white p-2.5" @if ($groupTitle) aria-label="{{ $groupTitle }}" @endif>
                        @if ($groupTitle)
                            <span class="side-group-title px-3.5 pt-1.5 pb-1 text-[11px] font-semibold tracking-[0.14em] text-muted uppercase">{{ $groupTitle }}</span>
                        @endif
                        @foreach ($items as [$route, $pattern, $icon, $label, $count])
                            <a href="{{ route($route) }}" title="{{ $label }}" class="side-item relative" @if (request()->routeIs($pattern)) aria-current="page" @endif>
                                <x-admin.icon :name="$icon" />
                                <span class="side-label flex-1 truncate">{{ $label }}</span>
                                @if ($count)
                                    <span class="side-count rounded-full bg-gold-wash px-2.5 py-0.5 text-xs font-semibold text-gold-dark">{{ $count }}</span>
                                    <span aria-hidden="true" class="side-dot absolute top-2 right-2 hidden size-2 rounded-full bg-gold"></span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                @endforeach

                <form action="{{ route('admin.logout') }}" method="POST" class="rounded-[28px] bg-white p-2.5">
                    @csrf
                    <button type="submit" class="side-item w-full" title="Déconnexion"><x-admin.icon name="logout" /><span class="side-label">Déconnexion</span></button>
                </form>
            </aside>

            {{-- Content --}}
            <main class="flex min-w-0 flex-[999_1_560px] flex-col gap-6">
                <x-admin.flash />
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
