<!DOCTYPE html>
<html lang="de-AT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
    @include('partials.pwa-head')
    <title>@yield('title', 'Übersicht') · Tageskram</title>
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
@php($route = request()->route()?->getName() ?? '')
<body class="min-h-screen bg-bg text-ink" x-data="tageskram(@js($appConfig))">
<a href="#main" class="sr-only z-50 rounded-xl bg-surf px-4 py-3 font-semibold focus:not-sr-only focus:fixed focus:top-3 focus:left-3">Zum Inhalt springen</a>

<div class="desk:flex desk:h-screen">
    {{-- Sidebar (Desktop) --}}
    <aside class="hidden w-[252px] flex-none flex-col gap-1 border-r border-line bg-surf px-4 pt-[26px] pb-4 desk:flex" aria-label="Hauptnavigation">
        <x-logo class="mb-6 px-1" />
        <nav class="flex flex-col gap-1" aria-label="Bereiche">
            <x-nav-link :href="route('dashboard')" icon="home" :active="$route === 'dashboard'">Übersicht</x-nav-link>
            <x-nav-link :href="route('todos.index')" icon="todo" :active="str_starts_with($route, 'todos.')" :badge="$navTodoBadge ?: null">Todos</x-nav-link>
            <x-nav-link :href="route('shopping.index')" icon="cart" :active="str_starts_with($route, 'shopping.')" :badge="$navShoppingBadge ?: null">Einkaufsliste</x-nav-link>
            <x-nav-link :href="route('finances.index')" icon="wallet" :active="str_starts_with($route, 'finances.')">Finanzen</x-nav-link>
        </nav>
        <hr class="my-3 border-line">
        <button type="button" @click="open('stores')"
                class="flex h-11 items-center gap-3 rounded-xl px-3 text-[15px] font-semibold text-ink2 hover:bg-surf2 focus-visible:ring-3 focus-visible:ring-pri-t outline-none">
            <x-app-icon name="store" class="size-5" /> Geschäfte verwalten
        </button>
        <button type="button" @click="toggleDark()"
                class="flex h-11 items-center gap-3 rounded-xl px-3 text-[15px] font-semibold text-ink2 hover:bg-surf2 focus-visible:ring-3 focus-visible:ring-pri-t outline-none">
            <x-app-icon name="moon" class="size-5" x-show="!dark" />
            <x-app-icon name="sun" class="size-5" x-show="dark" x-cloak />
            <span x-text="dark ? 'Hellmodus' : 'Dunkelmodus'">Dunkelmodus</span>
        </button>
        <x-nav-link :href="route('account.edit')" icon="user" :active="str_starts_with($route, 'account.')">Konto</x-nav-link>
        <div class="mt-auto flex gap-3 px-3 text-[13px] text-ink2">
            <a href="{{ route('legal.imprint') }}" class="hover:text-ink hover:underline">Impressum</a>
            <a href="{{ route('legal.privacy') }}" class="hover:text-ink hover:underline">Datenschutz</a>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        {{-- Top-Bar (mobil) --}}
        @unless ($hideTabBar ?? false)
            <header class="sticky top-0 z-30 flex h-[60px] items-center justify-between border-b border-line bg-surf px-4 desk:hidden">
                <x-logo size="sm" />
                <div class="flex items-center gap-1">
                    <button type="button" class="tk-icon-btn size-11" @click="open('stores')" aria-label="Geschäfte verwalten">
                        <x-app-icon name="store" class="size-[22px]" />
                    </button>
                    <button type="button" class="tk-icon-btn size-11" @click="toggleDark()" :aria-label="dark ? 'Hellmodus einschalten' : 'Dunkelmodus einschalten'" aria-label="Dunkelmodus einschalten">
                        <x-app-icon name="moon" class="size-[22px]" x-show="!dark" />
                        <x-app-icon name="sun" class="size-[22px]" x-show="dark" x-cloak />
                    </button>
                    <a href="{{ route('account.edit') }}" class="tk-icon-btn size-11" aria-label="Konto" @if (str_starts_with($route, 'account.')) aria-current="page" @endif>
                        <x-app-icon name="user" class="size-[22px]" />
                    </a>
                </div>
            </header>
        @endunless

        <main id="main" class="flex-1 desk:overflow-y-auto">
            <div @class([
                'mx-auto flex max-w-[1080px] flex-col gap-[22px] px-4 pt-5 desk:gap-7 desk:px-11 desk:pt-9 desk:pb-14',
                'pb-32' => ! ($hideTabBar ?? false),
                'pb-8' => $hideTabBar ?? false,
            ])>
                @yield('content')

                <footer class="mt-4 flex justify-center gap-4 text-[13px] text-ink2 desk:hidden">
                    <a href="{{ route('legal.imprint') }}" class="underline-offset-2 hover:underline">Impressum</a>
                    <a href="{{ route('legal.privacy') }}" class="underline-offset-2 hover:underline">Datenschutz</a>
                </footer>
            </div>
        </main>
    </div>
</div>

{{-- Tab-Bar (mobil) --}}
@unless ($hideTabBar ?? false)
    <nav class="fixed inset-x-0 bottom-0 z-30 flex h-[68px] border-t border-line bg-surf desk:hidden" aria-label="Bereiche">
        <x-tab-link :href="route('dashboard')" icon="home" :active="$route === 'dashboard'">Übersicht</x-tab-link>
        <x-tab-link :href="route('todos.index')" icon="todo" :active="str_starts_with($route, 'todos.')">Todos</x-tab-link>
        <x-tab-link :href="route('shopping.index')" icon="cart" :active="str_starts_with($route, 'shopping.')">Einkauf</x-tab-link>
        <x-tab-link :href="route('finances.index')" icon="wallet" :active="str_starts_with($route, 'finances.')">Finanzen</x-tab-link>
    </nav>
@endunless

{{-- FAB (mobil, nur Todos / Einkauf / Finanzen) --}}
@hasSection('fab')
    <button type="button" @click="@yield('fab')" aria-label="@yield('fabLabel', 'Neu')"
            class="fixed right-4 bottom-[84px] z-30 flex size-[60px] items-center justify-center rounded-full bg-pri text-white shadow-fab hover:bg-pri-h focus-visible:ring-3 focus-visible:ring-pri-t outline-none desk:hidden">
        <x-app-icon name="plus" class="size-7" />
    </button>
@endif

@include('modals.todo')
@include('modals.item')
@include('modals.transaction')
@include('modals.store')
@include('modals.stores')
@include('modals.book')
<x-confirm-delete-modal />
<x-toast />
</body>
</html>
