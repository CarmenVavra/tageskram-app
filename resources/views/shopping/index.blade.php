@extends('layouts.app', ['hideTabBar' => $focus])

@section('title', 'Einkaufsliste')
@unless ($focus)
    @section('fab', "open('item')")
    @section('fabLabel', 'Neuer Artikel')
@endunless

@section('content')
    @php
        $filterUrl = fn (string $value, bool $focusMode = false): string => route('shopping.index', array_filter([
            'store' => $value === 'all' ? null : $value,
            'focus' => $focusMode ? 1 : null,
        ]));
        $storeLabel = $list['filterStore']?->name ?? ($filter === 'none' ? 'Ohne Geschäft' : 'Alle Geschäfte');
        $progress = $list['focusTotal'] > 0 ? round($list['focusDone'] / $list['focusTotal'] * 100, 1) : 0;
    @endphp

    @if ($focus)
        {{-- Fokusmodus „Im Geschäft“ --}}
        <section class="relative overflow-hidden rounded-3xl bg-hero px-5 py-6 text-white desk:px-8 desk:py-7" aria-labelledby="focus-title">
            <span class="pointer-events-none absolute -top-16 -right-16 size-60 rounded-full bg-hero-c" aria-hidden="true"></span>
            <div class="relative flex items-start justify-between gap-4">
                <div>
                    <p class="text-[15px] font-semibold text-hero-ink">Im Geschäft</p>
                    <h1 id="focus-title" class="font-display text-[30px] leading-tight font-bold">{{ $storeLabel }}</h1>
                </div>
                <a href="{{ $filterUrl($filter) }}" class="tk-btn border-[1.5px] border-white/80 px-4 text-white hover:bg-white/10">Beenden</a>
            </div>
            <div class="relative mt-5 h-2.5 overflow-hidden rounded-full bg-white/20" role="progressbar"
                 aria-valuemin="0" aria-valuemax="{{ $list['focusTotal'] }}" aria-valuenow="{{ $list['focusDone'] }}" aria-label="Fortschritt">
                <div class="h-full rounded-full bg-hero-in transition-[width] duration-250" style="width: {{ $progress }}%"></div>
            </div>
            <p class="relative mt-3 text-[15px] font-semibold">
                {{ $list['focusDone'] }} von {{ $list['focusTotal'] }} erledigt{{ $filter === 'all' ? ' · Wähle unten dein Geschäft' : '' }}
            </p>
        </section>
    @else
        <x-page-header title="Einkaufsliste" :subtitle="$list['openCount'].' offen · '.$list['doneCount'].' erledigt'">
            <x-slot:actions>
                <button type="button" class="tk-btn tk-btn-secondary px-4" @click="open('stores')">
                    <x-app-icon name="store" class="size-5" /> Geschäfte
                </button>
                <a href="{{ $filterUrl($filter, true) }}" class="tk-btn tk-btn-secondary px-4">
                    <x-app-icon name="pin" class="size-5" /> Im Geschäft
                </a>
                <button type="button" class="tk-btn tk-btn-primary hidden px-4 desk:inline-flex" @click="open('item')">
                    <x-app-icon name="plus" class="size-5" /> Artikel
                </button>
            </x-slot:actions>
        </x-page-header>

        {{-- Schnell-Eingabe --}}
        <form method="POST" action="{{ route('shopping.store') }}" class="flex gap-2.5"
              @submit="if (!$el.elements.title.value.trim()) $event.preventDefault()">
            @csrf
            <input type="hidden" name="store_id" value="{{ $list['filterStore']?->id }}">
            <label for="quick-add" class="sr-only">Neuen Artikel hinzufügen</label>
            <input id="quick-add" name="title" type="text" maxlength="255" autocomplete="off"
                   placeholder="Artikel eintippen, Enter drücken …" class="tk-field">
            <button type="submit" class="tk-btn tk-btn-primary size-12 flex-none px-0" aria-label="Artikel hinzufügen">
                <x-app-icon name="plus" class="size-6" />
            </button>
        </form>
    @endif

    {{-- Filter-Chips --}}
    <nav class="-mx-4 overflow-x-auto px-4 [scrollbar-width:none] desk:mx-0 desk:px-0" aria-label="Nach Geschäft filtern">
        <ul class="flex gap-2 pb-1" role="list">
            @foreach ($list['chips'] as $chip)
                @php($active = $filter === $chip['value'])
                <li>
                    <a href="{{ $filterUrl($chip['value'], $focus) }}" @if ($active) aria-current="true" @endif
                       @class(['tk-chip h-11!', 'tk-chip-active' => $active])>
                        @if ($chip['store'])
                            <span class="hue-dot size-2 rounded-full" style="--h: {{ $chip['store']->hue }}" aria-hidden="true"></span>
                        @endif
                        {{ $chip['label'] }}
                        <span @class([
                            'min-w-6 rounded-full px-1.5 text-center text-xs font-bold',
                            'bg-pri text-white' => $active,
                            'bg-fill text-ink4' => ! $active,
                        ])>{{ $chip['count'] }}<span class="sr-only"> offen</span></span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- Offene Artikel --}}
    @if ($list['openItems']->isEmpty())
        <x-empty-state>Die Einkaufsliste ist leer.</x-empty-state>
    @elseif ($list['groups'] !== null)
        @foreach ($list['groups'] as $group)
            <section aria-label="{{ $group['store']?->name ?? 'Ohne Geschäft' }}">
                <div class="mb-2.5 flex items-center gap-2 px-1">
                    <x-store-badge :store="$group['store']" />
                    <span class="text-sm font-semibold text-ink2">{{ $group['items']->count() }} Artikel</span>
                </div>
                <ul class="tk-list" role="list">
                    @foreach ($group['items'] as $item)
                        <x-shopping-row :item="$item" :focus="$focus" />
                    @endforeach
                </ul>
            </section>
        @endforeach
    @else
        <ul class="tk-list" role="list">
            @foreach ($list['openItems'] as $item)
                <x-shopping-row :item="$item" :focus="$focus" />
            @endforeach
        </ul>
    @endif

    {{-- Verbuchen-Leiste (Budget-Brücke) --}}
    @if ($list['booking'])
        @php($booking = $list['booking'])
        <section class="flex flex-wrap items-center justify-between gap-4 rounded-[18px] border border-blue-b bg-blue-t px-5 py-4" aria-label="Erledigte Artikel verbuchen">
            <div>
                <p class="text-base font-bold text-ink">{{ $booking['count'] }} Artikel erledigt</p>
                <p class="text-sm text-ink2">{{ $booking['sum_label'] }}</p>
            </div>
            <button type="button" class="tk-btn tk-btn-primary" @click="open('book', @js($booking['form'] + ['names' => $booking['names']]))">
                <x-app-icon name="wallet" class="size-5" /> Als Ausgabe verbuchen
            </button>
        </section>
    @endif

    {{-- Erledigt --}}
    @if ($list['doneItems']->isNotEmpty())
        <x-done-section :count="$list['doneItems']->count()" id="done-items">
            <ul class="tk-list" role="list">
                @foreach ($list['doneItems'] as $item)
                    <x-shopping-row :item="$item" :focus="$focus" :show-badge="$filter === 'all'" />
                @endforeach
            </ul>
        </x-done-section>
    @endif
@endsection
