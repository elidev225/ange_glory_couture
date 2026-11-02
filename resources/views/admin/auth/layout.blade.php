<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') · Admin Ange Glory</title>
    <link rel="icon" type="image/webp" href="{{ asset('img/logo.webp') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=urbanist:400,500,600,700&display=swap">
    @vite(['resources/css/admin.css'])
</head>
<body>
    <main class="flex min-h-screen items-center justify-center p-4">
        <div class="flex w-full max-w-[420px] flex-col gap-6 rounded-[32px] bg-white p-8 sm:p-10">
            <div class="flex flex-col items-center gap-3 text-center">
                <img src="{{ asset('img/logo.webp') }}" alt="Ange Glory Couture" class="size-16 rounded-full">
                <h1 class="text-2xl font-semibold">@yield('title')</h1>
                @hasSection('subtitle')<p class="text-muted">@yield('subtitle')</p>@endif
            </div>
            @if (session('status'))
                <p role="status" class="rounded-2xl bg-mint-wash px-4 py-3 text-sm font-medium text-mint-ink">{{ session('status') }}</p>
            @endif
            @yield('content')
        </div>
    </main>
</body>
</html>
