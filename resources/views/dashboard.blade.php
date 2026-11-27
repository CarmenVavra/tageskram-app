@extends('layouts.app')

@section('title', 'Übersicht')

@section('content')
    <header>
        <p class="text-[15px] font-semibold text-ink2">{{ $dateLabel }}</p>
        <h1 class="font-display text-[30px] leading-[1.1] font-bold tracking-[-0.025em] text-ink desk:text-4xl">{{ $greeting }}</h1>
        <p class="mt-1.5 text-base text-ink2">
            {{ $dueTodos->count() }} {{ $dueTodos->count() === 1 ? 'Todo' : 'Todos' }} heute fällig · {{ $openItemCount }} Artikel auf der Einkaufsliste
        </p>
    </header>

    {{-- Quick-Add --}}
    <section aria-label="Schnell hinzufügen" class="grid grid-cols-3 gap-3">
        @foreach ([
            ['todo', 'todo', 'Neues Todo', 'Todo', 'bg-pri-t text-pri-txt'],
            ['item', 'cart', 'Neuer Artikel', 'Artikel', 'bg-blue-t text-blue-d'],
            ['tx', 'wallet', 'Neue Buchung', 'Buchung', 'bg-amber-t text-amber-d'],
        ] as [$modal, $icon, $label, $short, $circle])
            <button type="button" @click="open('{{ $modal }}')"
                    class="flex h-24 cursor-pointer flex-col items-center justify-center gap-2 rounded-[18px] border border-line bg-surf px-3 text-base font-semibold text-ink outline-none hover:bg-surf2 focus-visible:ring-3 focus-visible:ring-pri-t active:scale-[.98] desk:h-[68px] desk:flex-row desk:justify-start desk:gap-3 desk:px-4">
                <span class="flex size-10 flex-none items-center justify-center rounded-full {{ $circle }}" aria-hidden="true">
                    <x-app-icon :name="$icon" class="size-5" />
                </span>
                <span class="desk:hidden">{{ $short }}</span>
                <span class="hidden desk:inline">{{ $label }}</span>
            </button>
        @endforeach
    </section>

    {{-- Saldo-Karte --}}
    <section class="relative overflow-hidden rounded-3xl bg-hero px-5 py-[22px] text-white desk:px-8 desk:py-7" aria-labelledby="saldo-heading">
        <span class="pointer-events-none absolute -top-20 -right-16 size-60 rounded-full bg-hero-c" aria-hidden="true"></span>
        <div class="relative flex items-center justify-between gap-4">
            <h2 id="saldo-heading" class="text-[15px] font-semibold text-hero-ink">Saldo {{ $monthName }}</h2>
            <a href="{{ route('finances.index') }}" class="inline-flex items-center gap-1.5 rounded-lg text-[15px] font-bold text-white outline-none hover:underline focus-visible:ring-3 focus-visible:ring-white/50">
                Finanzen <x-app-icon name="arrow" class="size-[18px]" />
            </a>
        </div>
        <p class="relative mt-2 font-display text-[42px] leading-tight font-bold tracking-[-0.03em] whitespace-nowrap desk:text-[52px]">
            {{ \App\Support\Money::signed($totals['balance']) }}
        </p>
        <div class="relative mt-4 flex h-2.5 overflow-hidden rounded-full bg-white/15" aria-hidden="true">
            @if ($totals['income'] + $totals['expense'] > 0)
                <span class="h-full bg-hero-in" style="width: {{ $incomeShare }}%"></span>
                <span class="h-full flex-1 bg-hero-out"></span>
            @endif
        </div>
        <dl class="relative mt-3 flex flex-wrap gap-x-6 gap-y-2">
            <div>
                <dt class="flex items-center gap-1.5 text-[13px] font-semibold text-hero-ink"><span class="size-2 rounded-full bg-hero-in" aria-hidden="true"></span>Einnahmen</dt>
                <dd class="text-[19px] font-bold">{{ \App\Support\Money::format($totals['income']) }}</dd>
            </div>
            <div>
                <dt class="flex items-center gap-1.5 text-[13px] font-semibold text-hero-ink"><span class="size-2 rounded-full bg-hero-out" aria-hidden="true"></span>Ausgaben</dt>
                <dd class="text-[19px] font-bold">{{ \App\Support\Money::format($totals['expense']) }}</dd>
            </div>
        </dl>
    </section>

    <div class="grid gap-4 wide:grid-cols-2 wide:gap-6">
        {{-- Fällige Todos: Heute / Diese Woche / Dieses Monat --}}
        @php
            $duePanels = [
                'today' => ['tab' => 'Heute', 'title' => 'Heute fällig', 'todos' => $dueTodos,
                    'empty' => 'Für heute ist nichts mehr offen. Gönn dir eine Pause.'],
                'week' => ['tab' => 'Diese Woche', 'title' => 'Diese Woche', 'todos' => $weekTodos,
                    'empty' => 'Für den Rest der Woche ist nichts geplant.'],
                'month' => ['tab' => 'Dieses Monat', 'title' => 'Dieses Monat', 'todos' => $monthTodos,
                    'empty' => 'Für den Rest des Monats ist nichts geplant.'],
            ];
        @endphp
        <section class="tk-card p-5 desk:p-6" x-data="{ due: 'today' }" aria-labelledby="due-heading">
            <div class="mb-3 flex items-center justify-between gap-3">
                <h2 id="due-heading" class="flex items-center gap-2 font-display text-xl font-bold">
                    @foreach ($duePanels as $key => $panel)
                        <span x-show="due === '{{ $key }}'" @if ($key !== 'today') x-cloak @endif>{{ $panel['title'] }}</span>
                    @endforeach
                </h2>
                <a href="{{ route('todos.index') }}" class="rounded-lg px-2 py-1 text-sm font-bold text-pri-txt hover:underline">Alle Todos</a>
            </div>

            <div class="tk-seg mb-3" role="tablist" aria-label="Zeitraum">
                @foreach ($duePanels as $key => $panel)
                    <button type="button" role="tab" id="due-tab-{{ $key }}" aria-controls="due-panel-{{ $key }}"
                            class="tk-seg-btn gap-1.5 px-2" :class="due === '{{ $key }}' && 'tk-seg-btn-active'"
                            :aria-selected="(due === '{{ $key }}').toString()" aria-selected="{{ $key === 'today' ? 'true' : 'false' }}"
                            @click="due = '{{ $key }}'">
                        {{ $panel['tab'] }}
                        <span class="rounded-full bg-pri-t px-1.5 text-xs font-bold text-pri-d">{{ $panel['todos']->count() }}</span>
                    </button>
                @endforeach
            </div>

            @foreach ($duePanels as $key => $panel)
                <div id="due-panel-{{ $key }}" role="tabpanel" aria-labelledby="due-tab-{{ $key }}"
                     x-show="due === '{{ $key }}'" @if ($key !== 'today') x-cloak @endif>
                    @if ($panel['todos']->isEmpty())
                        <p class="py-4 text-base text-ink2">{{ $panel['empty'] }}</p>
                    @else
                        <ul class="-mx-2 flex flex-col" role="list">
                            @foreach ($panel['todos']->take(5) as $todo)
                                <x-todo-row :todo="$todo" :actions="false" />
                            @endforeach
                        </ul>
                        @if ($panel['todos']->count() > 5)
                            <a href="{{ route('todos.index') }}" class="mt-2 inline-block px-2 text-sm font-bold text-pri-txt hover:underline">
                                + {{ $panel['todos']->count() - 5 }} weitere
                            </a>
                        @endif
                    @endif
                </div>
            @endforeach
        </section>

        {{-- Einkauf offen --}}
        <section class="tk-card p-5 desk:p-6" aria-labelledby="shop-heading">
            <div class="mb-3 flex items-center justify-between gap-3">
                <h2 id="shop-heading" class="flex items-center gap-2 font-display text-xl font-bold">
                    Einkauf offen
                    <span class="rounded-full bg-blue-t px-2 py-0.5 font-sans text-[13px] font-bold text-blue-d">{{ $openItemCount }}</span>
                </h2>
                <a href="{{ route('shopping.index') }}" class="rounded-lg px-2 py-1 text-sm font-bold text-pri-txt hover:underline">Zur Liste</a>
            </div>
            @if ($shoppingRows->isEmpty())
                <p class="py-4 text-base text-ink2">Die Einkaufsliste ist leer.</p>
            @else
                <ul class="-mx-2 flex flex-col" role="list">
                    @foreach ($shoppingRows as $row)
                        @php
                            $titles = $row['items']->pluck('title');
                            $preview = $titles->take(3)->implode(', ').($titles->count() > 3 ? ' +'.($titles->count() - 3) : '');
                        @endphp
                        <li>
                            <a href="{{ route('shopping.index', ['store' => $row['store']?->id ?? 'none']) }}"
                               class="flex min-h-14 items-center gap-3 rounded-xl px-2 outline-none hover:bg-surf2 focus-visible:ring-3 focus-visible:ring-pri-t">
                                <x-store-badge :store="$row['store']" />
                                <span class="min-w-0 flex-1 truncate text-[15px] text-ink2">{{ $preview }}</span>
                                <span class="text-base font-bold text-ink">{{ $row['items']->count() }}</span>
                                <x-app-icon name="chevR" class="size-[18px] text-ink2" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
