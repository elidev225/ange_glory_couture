@php
    $seoPage = trim($__env->yieldContent('seo'));
    $seo = $seoPage !== '' ? ($settings->get('seo')[$seoPage] ?? []) : [];
    $locale = app()->getLocale();
    $pageTitle = trim($__env->yieldContent('title')) ?: ($seo['title'][$locale] ?? null);
    $pageTitle = $pageTitle ? $pageTitle.' · Ange Glory Couture' : 'Ange Glory Couture · '.__('Couture sur mesure');
    $pageDescription = trim($__env->yieldContent('description')) ?: (($seo['description'][$locale] ?? null) ?: $settings->text('home.hero_text'));
    $socials = collect(['facebook', 'instagram', 'tiktok', 'youtube', 'pinterest'])
        ->mapWithKeys(fn ($network) => [$network => $settings->get('social.'.$network)])
        ->filter();
    $customer = auth('customer')->user();
    $nav = [
        ['route' => 'collections.index', 'label' => __('Collections'), 'active' => 'collections.*'],
        ['route' => 'process', 'label' => __('Le processus'), 'active' => 'process'],
        ['route' => 'posts.index', 'label' => __('Actualités'), 'active' => 'posts.*'],
        ['route' => 'about', 'label' => __('À propos'), 'active' => 'about'],
        ['route' => 'contact', 'label' => __('Contact'), 'active' => 'contact'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ Str::limit(strip_tags($pageDescription), 160) }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($pageDescription), 160) }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ url(trim($__env->yieldContent('og_image')) ?: 'img/logo.webp') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @foreach (config('app.supported_locales') as $alternate)
        <link rel="alternate" hreflang="{{ $alternate }}" href="{{ route('locale', $alternate) }}">
    @endforeach
    <link rel="icon" type="image/webp" href="{{ asset('img/logo.webp') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=cormorant-garamond:400,400i,500,500i,600|jost:300,400,500&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#contenu" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:p-3">{{ __('Aller au contenu') }}</a>

    @if ($settings->text('home.announcement') !== '')
        <div class="bg-navy px-4 py-2.5 text-center text-[11px] tracking-[0.22em] text-cream uppercase sm:text-xs">{{ $settings->text('home.announcement') }}</div>
    @endif

    <header data-site-header data-scrolled="false" class="group/header sticky top-0 z-30 border-b border-line bg-ivory/95 backdrop-blur-md transition-shadow duration-300 data-[scrolled=true]:shadow-[0_8px_30px_rgba(14,3,56,0.08)]">
        {{-- Desktop --}}
        <div class="container-site hidden items-center justify-between gap-6 py-4 transition-[padding] duration-300 group-data-[scrolled=true]/header:py-2 lg:flex">
            <nav aria-label="{{ __('Navigation principale') }}" class="flex flex-1 gap-8 text-xs tracking-[0.2em] uppercase">
                @foreach (array_slice($nav, 0, 3) as $item)
                    <a href="{{ route($item['route']) }}" @class(['hover:text-gold-dark', 'border-b border-gold' => request()->routeIs($item['active'])])>{{ $item['label'] }}</a>
                @endforeach
            </nav>
            <a href="{{ route('home') }}" class="flex shrink-0 flex-col items-center gap-1.5 transition-all duration-300 group-data-[scrolled=true]/header:gap-0" aria-label="Ange Glory Couture — {{ __('accueil') }}">
                <img src="{{ asset('img/logo.webp') }}" alt="" class="size-16 transition-all duration-300 group-data-[scrolled=true]/header:size-11">
                <span class="max-h-6 overflow-hidden font-serif text-[13px] tracking-[0.42em] uppercase transition-all duration-300 group-data-[scrolled=true]/header:max-h-0 group-data-[scrolled=true]/header:opacity-0">Ange Glory Couture</span>
            </a>
            <div class="flex flex-1 items-center justify-end gap-7 text-xs tracking-[0.2em] uppercase">
                @foreach (array_slice($nav, 3) as $item)
                    <a href="{{ route($item['route']) }}" @class(['hover:text-gold-dark', 'border-b border-gold' => request()->routeIs($item['active'])])>{{ $item['label'] }}</a>
                @endforeach
                <div class="flex items-center gap-2">
                    @foreach (config('app.supported_locales') as $language)
                        @if (! $loop->first)<span aria-hidden="true" class="text-[#B8AC9C]">|</span>@endif
                        <a href="{{ route('locale', $language) }}" @if ($language === $locale) aria-current="true" class="border-b border-gold font-medium" @else class="text-muted hover:text-navy" @endif hreflang="{{ $language }}">{{ strtoupper($language) }}</a>
                    @endforeach
                </div>
                <button type="button" data-toggle="search-panel" aria-expanded="false" aria-controls="search-panel" aria-label="{{ __('Rechercher') }}" class="flex size-11 items-center justify-center rounded-full border border-line hover:border-navy">
                    <x-site.icon name="search" :size="19" />
                </button>
                <a href="{{ $customer ? route('account.index') : route('account.login') }}" aria-label="{{ __('Mon compte') }}" title="{{ __('Mon compte') }}" class="relative flex size-11 items-center justify-center rounded-full border border-line hover:border-navy">
                    <x-site.icon name="user" />
                    @if ($customer)<span class="absolute top-2 right-2 size-2 rounded-full bg-gold" aria-hidden="true"></span>@endif
                </a>
            </div>
        </div>

        {{-- Mobile --}}
        <div class="flex items-center justify-between px-3 py-3 transition-[padding] duration-300 group-data-[scrolled=true]/header:py-1.5 lg:hidden">
            <button type="button" data-toggle="mobile-menu" aria-expanded="false" aria-controls="mobile-menu" aria-label="{{ __('Ouvrir le menu') }}" class="flex size-11 items-center justify-center">
                <x-site.icon name="menu" :size="24" />
            </button>
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 transition-all duration-300 group-data-[scrolled=true]/header:gap-0" aria-label="Ange Glory Couture — {{ __('accueil') }}">
                <img src="{{ asset('img/logo.webp') }}" alt="" class="size-11 transition-all duration-300 group-data-[scrolled=true]/header:size-9">
                <span class="max-h-5 overflow-hidden font-serif text-[10px] tracking-[0.36em] uppercase transition-all duration-300 group-data-[scrolled=true]/header:max-h-0 group-data-[scrolled=true]/header:opacity-0">Ange Glory Couture</span>
            </a>
            <a href="{{ $customer ? route('account.index') : route('account.login') }}" aria-label="{{ __('Mon compte') }}" class="flex size-11 items-center justify-center">
                <x-site.icon name="user" :size="22" />
            </a>
        </div>

        <nav id="mobile-menu" data-panel hidden aria-label="{{ __('Menu') }}" class="max-h-[calc(100dvh-4rem)] overflow-y-auto border-t border-line bg-ivory px-6 pt-2 pb-6 lg:hidden">
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}" class="block border-b border-[#EEE6DB] py-3.5 font-serif text-2xl">{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ $customer ? route('account.index') : route('account.login') }}" class="block border-b border-[#EEE6DB] py-3.5 font-serif text-2xl">{{ __('Mon compte') }}</a>
            <button type="button" data-toggle="search-panel" aria-controls="search-panel" class="flex w-full items-center justify-between border-b border-[#EEE6DB] py-3.5 text-left font-serif text-2xl">
                {{ __('Recherche') }}<x-site.icon name="search" />
            </button>
            <div class="flex items-center gap-3 pt-5 text-sm tracking-[0.16em]">
                @foreach (config('app.supported_locales') as $language)
                    @if (! $loop->first)<span aria-hidden="true" class="text-[#B8AC9C]">|</span>@endif
                    <a href="{{ route('locale', $language) }}" @class(['font-medium' => $language === $locale, 'text-muted' => $language !== $locale]) hreflang="{{ $language }}">{{ strtoupper($language) }}</a>
                @endforeach
            </div>
            <a href="{{ route('process') }}#demande" class="btn-navy mt-5 w-full">{{ __('Prendre rendez-vous') }}</a>
        </nav>

        {{-- Search panel --}}
        <div id="search-panel" data-panel hidden role="search" class="absolute inset-x-0 top-full border-b border-line bg-white shadow-[0_18px_40px_rgba(14,3,56,0.08)]">
            <form action="{{ route('search') }}" method="GET" class="mx-auto flex max-w-[1000px] flex-col gap-6 px-5 py-8 sm:px-10 sm:py-10">
                <div class="flex items-center gap-4 border-b border-navy pb-3">
                    <x-site.icon name="search" :size="24" class="hidden sm:block" />
                    <label for="search-input" class="sr-only">{{ __('Rechercher') }}</label>
                    <input id="search-input" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Rechercher un modèle, une collection, une actualité…') }}" class="min-w-0 flex-1 bg-transparent font-serif text-2xl outline-none sm:text-3xl">
                    <button type="button" data-toggle="search-panel" aria-label="{{ __('Fermer la recherche') }}" class="flex size-11 items-center justify-center"><x-site.icon name="close" /></button>
                </div>
                @if ($suggestions = $settings->list('search.suggestions'))
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="mr-1.5 text-[11px] tracking-[0.24em] text-muted uppercase">{{ __('Suggestions') }}</span>
                        @foreach ($suggestions as $suggestion)
                            <a href="{{ route('search', ['q' => $suggestion]) }}" class="rounded-full border border-line px-4 py-2 text-sm hover:border-navy">{{ $suggestion }}</a>
                        @endforeach
                    </div>
                @endif
            </form>
        </div>
    </header>

    <main id="contenu">
        @yield('content')
    </main>

    <footer class="bg-navy-deep pt-20 pb-8 text-[15px] text-lilac">
        <div class="container-site grid gap-12 sm:grid-cols-2 lg:grid-cols-4">
            <div class="flex flex-col gap-4">
                <span class="font-serif text-2xl tracking-[0.24em] text-cream uppercase">Ange Glory</span>
                <p class="leading-relaxed">{{ __('Pièces sur mesure pour les moments les plus importants de votre vie.') }}</p>
                @if ($socials->isNotEmpty() || $whatsapp->isConfigured())
                    <div class="flex flex-wrap gap-3">
                        @foreach ($socials as $network => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}" class="flex size-11 items-center justify-center border border-[#3D3470] text-cream hover:border-gold-light"><x-site.icon :name="$network" :size="18" /></a>
                        @endforeach
                        @if ($whatsapp->isConfigured())
                            <a href="{{ route('whatsapp', ['source' => 'footer']) }}" aria-label="WhatsApp" class="flex size-11 items-center justify-center border border-[#3D3470] text-cream hover:border-gold-light"><x-site.icon name="whatsapp" :size="18" /></a>
                        @endif
                    </div>
                @endif
            </div>
            <nav aria-label="{{ __('Pied de page') }}" class="flex flex-col gap-3">
                <span class="mb-1.5 text-xs tracking-[0.26em] text-gold-light uppercase">{{ __('Navigation') }}</span>
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}" class="hover:text-white">{{ $item['label'] }}</a>
                @endforeach
            </nav>
            <div class="flex flex-col gap-3">
                <span class="mb-1.5 text-xs tracking-[0.26em] text-gold-light uppercase">{{ __('Contact') }}</span>
                <span>{{ $settings->text('contact.address') }}</span>
                @if ($email = $settings->get('contact.email'))
                    <a href="mailto:{{ $email }}" class="hover:text-white">{{ $email }}</a>
                @endif
                @if ($phone = $settings->get('contact.phone'))
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="hover:text-white">{{ $phone }}</a>
                @endif
                <span>{{ $settings->text('contact.hours') }}</span>
            </div>
            <div class="flex flex-col gap-3">
                <span class="mb-1.5 text-xs tracking-[0.26em] text-gold-light uppercase">{{ __('Rendez-vous') }}</span>
                <p class="leading-relaxed">{{ __('La consultation est gratuite et se fait sur rendez-vous, à l’atelier ou en visio.') }}</p>
                <a href="{{ route('process') }}#demande" class="self-start border-b border-gold pb-1 text-xs tracking-[0.2em] text-cream uppercase">{{ __('Réserver') }} →</a>
            </div>
        </div>
        <div class="container-site mt-16 flex flex-wrap justify-between gap-4 border-t border-[#2A2160] pt-6 text-[13px] text-[#A9A2C6]">
            <span>© {{ now()->year }} Ange Glory Couture. {{ __('Tous droits réservés.') }}</span>
            <a href="{{ route('account.login') }}" class="hover:text-white">{{ __('Espace cliente') }}</a>
        </div>
    </footer>

    @if ($whatsapp->isConfigured())
        <a href="{{ route('whatsapp', ['source' => 'floating']) }}" aria-label="{{ __('Écrire sur WhatsApp') }}" class="fixed right-4 bottom-4 z-40 flex size-14 items-center justify-center rounded-full bg-gold text-navy shadow-[0_6px_18px_rgba(14,3,56,0.25)] transition hover:scale-105 sm:right-6 sm:bottom-6">
            <x-site.icon name="whatsapp" :size="26" stroke-width="1.6" />
        </a>
    @endif
</body>
</html>
