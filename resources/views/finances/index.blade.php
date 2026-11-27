@extends('layouts.app')

@section('title', 'Finanzen')
@section('fab', "open('tx')")
@section('fabLabel', 'Neue Buchung')

@section('content')
    @php
        $monthLabel = \App\Support\GermanDate::monthYear($month);
        $monthParam = $month->format('Y-m');
        $typeUrl = fn (string $type): string => route('finances.index', array_filter(['month' => $monthParam, 'type' => $type === 'all' ? null : $type]));
    @endphp

    <x-page-header title="Finanzen" subtitle="Einnahmen & Ausgaben im Überblick">
        <x-slot:actions>
            <nav class="flex h-[52px] items-center rounded-[28px] border border-line bg-surf px-1" aria-label="Monat wählen">
                <a href="{{ route('finances.index', ['month' => $prevMonth]) }}" class="tk-icon-btn size-11 rounded-full" aria-label="Vorheriger Monat">
                    <x-app-icon name="chevL" class="size-5" />
                </a>
                <a href="{{ route('finances.index') }}" class="min-w-[136px] rounded-lg px-1 text-center text-base font-bold text-ink hover:underline"
                   @if ($isCurrentMonth) aria-current="date" @endif title="Zum aktuellen Monat">{{ $monthLabel }}</a>
                <a href="{{ route('finances.index', ['month' => $nextMonth]) }}" class="tk-icon-btn size-11 rounded-full" aria-label="Nächster Monat">
                    <x-app-icon name="chevR" class="size-5" />
                </a>
            </nav>
            <button type="button" class="tk-btn tk-btn-primary hidden desk:inline-flex" @click="open('tx')">
                <x-app-icon name="plus" class="size-5" /> Neue Buchung
            </button>
        </x-slot:actions>
    </x-page-header>

    {{-- Summenkarten --}}
    <section class="grid grid-cols-2 gap-3 desk:grid-cols-3 desk:gap-4" aria-label="Summen {{ $monthLabel }}">
        @foreach ([
            ['Einnahmen', 'up', 'bg-blue-t text-blue-d', 'text-blue-d', \App\Support\Money::format($totals['income']), ''],
            ['Ausgaben', 'down', 'bg-neg-t text-neg-d', 'text-neg-d', \App\Support\Money::format($totals['expense']), ''],
            [$isCurrentMonth ? 'Aktueller Saldo' : 'Saldo', 'wallet', 'bg-pri-t text-pri-txt', $totals['balance'] < 0 ? 'text-neg-d' : 'text-ink', \App\Support\Money::signed($totals['balance']), 'col-span-2 desk:col-span-1'],
        ] as [$label, $icon, $circle, $amountClass, $amount, $span])
            <div class="tk-card p-4 desk:p-5 {{ $span }}">
                <div class="flex items-center gap-2.5">
                    <span class="flex size-9 items-center justify-center rounded-full {{ $circle }}" aria-hidden="true"><x-app-icon :name="$icon" class="size-[18px]" /></span>
                    <h2 class="text-[15px] font-semibold text-ink2">{{ $label }}</h2>
                </div>
                <p class="mt-3 font-display text-2xl font-bold whitespace-nowrap desk:text-[28px] {{ $amountClass }}">{{ $amount }}</p>
            </div>
        @endforeach
    </section>

    <div class="grid gap-4 wide:grid-cols-[1fr_1.5fr] wide:items-start wide:gap-6">
        {{-- Ausgaben nach Kategorie / Geschäft --}}
        <section class="tk-card p-5 desk:p-6" x-data="{ by: 'cat' }" aria-labelledby="breakdown-heading">
            <h2 id="breakdown-heading" class="font-display text-xl font-bold">Ausgaben nach</h2>
            <div class="tk-seg mt-3" role="tablist" aria-label="Aufschlüsselung">
                <button type="button" role="tab" class="tk-seg-btn" :class="by === 'cat' && 'tk-seg-btn-active'" :aria-selected="(by === 'cat').toString()" @click="by = 'cat'">Kategorie</button>
                <button type="button" role="tab" class="tk-seg-btn" :class="by === 'store' && 'tk-seg-btn-active'" :aria-selected="(by === 'store').toString()" @click="by = 'store'">Geschäft</button>
            </div>
            @foreach (['cat' => $byCategory, 'store' => $byStore] as $key => $rows)
                <div x-show="by === '{{ $key }}'" @if ($key !== 'cat') x-cloak @endif role="tabpanel" class="mt-4">
                    @if (empty($rows))
                        <p class="py-4 text-base text-ink2">Keine Ausgaben in diesem Monat.</p>
                    @else
                        <ul class="flex flex-col gap-3.5" role="list">
                            @foreach ($rows as $row)
                                <li style="--h: {{ $row['hue'] }}">
                                    <div class="flex items-center gap-2">
                                        <span class="hue-dot size-2.5 flex-none rounded-full" aria-hidden="true"></span>
                                        <span class="flex-1 text-[15px] font-semibold">{{ $row['label'] }}</span>
                                        <span class="text-[15px] font-bold whitespace-nowrap">{{ \App\Support\Money::format($row['cents']) }}</span>
                                        <span class="w-11 text-right text-[13px] text-ink2">{{ $row['share'] }} %</span>
                                    </div>
                                    <div class="mt-1.5 h-2.5 rounded-full bg-fill" aria-hidden="true">
                                        <div class="hue-dot h-full rounded-full" style="width: {{ $row['width'] }}%"></div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </section>

        {{-- Buchungen --}}
        <section aria-labelledby="tx-heading">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                <h2 id="tx-heading" class="font-display text-xl font-bold">Buchungen</h2>
                <nav class="tk-seg" aria-label="Buchungen filtern">
                    @foreach (['all' => 'Alle', 'income' => 'Einnahmen', 'expense' => 'Ausgaben'] as $value => $label)
                        <a href="{{ $typeUrl($value) }}" @class(['tk-seg-btn', 'tk-seg-btn-active' => $typeFilter === $value])
                           @if ($typeFilter === $value) aria-current="true" @endif>{{ $label }}</a>
                    @endforeach
                </nav>
            </div>

            @forelse ($days as $day => $transactions)
                <h3 class="mt-4 mb-2 px-1 text-sm font-bold tracking-[.04em] text-ink2 uppercase first:mt-0">
                    {{ \App\Support\GermanDate::relative(\Illuminate\Support\Carbon::parse($day)) }}
                </h3>
                <ul class="tk-list" role="list">
                    @foreach ($transactions as $tx)
                        <li class="flex min-h-[68px] cursor-pointer items-center gap-3 bg-surf py-2.5 pr-3 pl-4 hover:bg-surf2 desk:pr-2"
                            @click="open('tx', @js($tx->toFormData()))">
                            <div class="min-w-0 flex-1">
                                <button type="button" class="text-left text-[17px] font-semibold break-words outline-none focus-visible:underline"
                                        @click.stop="open('tx', @js($tx->toFormData()))">{{ $tx->title }}</button>
                                <div class="mt-1 flex flex-wrap gap-1.5">
                                    @if ($tx->category)
                                        <x-hue-badge :hue="\App\Support\Hue::forCategory($tx->category)" :label="$tx->category" />
                                    @endif
                                    @if ($tx->store)
                                        <x-store-badge :store="$tx->store" />
                                    @endif
                                </div>
                            </div>
                            <span @class([
                                'font-display text-lg font-bold whitespace-nowrap',
                                'text-blue-d' => $tx->isIncome(),
                                'text-neg-d' => ! $tx->isIncome(),
                            ])>{{ $tx->signedAmount() }}</span>
                            <div class="hidden items-center desk:flex">
                                <button type="button" class="tk-icon-btn" aria-label="„{{ $tx->title }}“ bearbeiten" @click.stop="open('tx', @js($tx->toFormData()))">
                                    <x-app-icon name="pencil" class="size-5" />
                                </button>
                                <button type="button" class="tk-icon-btn tk-icon-btn-danger" aria-label="„{{ $tx->title }}“ löschen"
                                        @click.stop="askDelete(@js(route('finances.destroy', $tx)), 'Buchung löschen?', @js('„'.$tx->title.'“ ('.\App\Support\Money::format($tx->amount_cents).') wird dauerhaft gelöscht.'))">
                                    <x-app-icon name="trash" class="size-5" />
                                </button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @empty
                <x-empty-state>Keine Buchungen in diesem Monat.</x-empty-state>
            @endforelse
        </section>
    </div>
@endsection
