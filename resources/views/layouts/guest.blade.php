<!DOCTYPE html>
<html lang="de-AT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
    @include('partials.pwa-head')
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Anmelden') · Tageskram</title>
    {{-- Hell/Dunkel vor dem ersten Rendern setzen (gespeichert oder System) --}}
    <script>
        (function () {
            var t = null;
            try { t = localStorage.getItem('tk-theme'); } catch (e) {}
            var dark = t ? t === 'dark' : window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (dark) document.documentElement.classList.add('dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-bg text-ink">
<a href="#main" class="sr-only z-50 rounded-xl bg-surf px-4 py-3 font-semibold focus:not-sr-only focus:fixed focus:top-3 focus:left-3">Zum Inhalt springen</a>

<main id="main" class="flex flex-1 flex-col items-center px-4 pt-10 pb-8 desk:justify-center desk:pt-8">
    <div class="flex w-full flex-col gap-[22px] @yield('width', 'max-w-[420px]')">
        <div class="mb-1 flex justify-center">
            <x-logo />
        </div>
        @yield('content')
    </div>
</main>

<footer class="flex justify-center gap-4 pb-6 text-[13px] text-ink2">
    <a href="{{ route('legal.imprint') }}" class="rounded underline-offset-2 hover:text-ink hover:underline">Impressum</a>
    <a href="{{ route('legal.privacy') }}" class="rounded underline-offset-2 hover:text-ink hover:underline">Datenschutz</a>
</footer>
</body>
</html>
