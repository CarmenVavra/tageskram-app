@extends('layouts.app')

@section('title', 'Geschäfte')
@section('fab', "open('store')")
@section('fabLabel', 'Neues Geschäft')

@section('content')
    <x-page-header title="Geschäfte" :subtitle="$stores->count().' '.($stores->count() === 1 ? 'Geschäft' : 'Geschäfte')">
        <x-slot:actions>
            <button type="button" class="tk-btn tk-btn-primary hidden desk:inline-flex" @click="open('store')">
                <x-app-icon name="plus" class="size-5" /> Neues Geschäft
            </button>
        </x-slot:actions>
    </x-page-header>

    @if ($stores->isEmpty())
        <x-empty-state>Noch keine Geschäfte angelegt.</x-empty-state>
    @else
        <ul class="tk-list" role="list">
            @foreach ($stores as $store)
                <li class="flex min-h-[60px] items-center gap-3 bg-surf pr-2 pl-4">
                    <x-store-badge :store="$store" />
                    <a href="{{ route('shopping.index', ['store' => $store->id]) }}" class="flex-1 text-sm text-ink2 hover:underline">
                        {{ $store->open_items_count ? $store->open_items_count.' offen' : 'Nichts offen' }}
                    </a>
                    <button type="button" class="tk-icon-btn" aria-label="{{ $store->name }} bearbeiten"
                            @click="open('store', @js(['id' => $store->id, 'name' => $store->name, 'color' => (string) $store->hue]))">
                        <x-app-icon name="pencil" class="size-5" />
                    </button>
                    <button type="button" class="tk-icon-btn tk-icon-btn-danger" aria-label="{{ $store->name }} löschen"
                            @click="askDelete(@js(route('stores.destroy', $store)), 'Geschäft löschen?', @js('„'.$store->name.'“ wird gelöscht. Artikel und Buchungen verlieren ihre Zuordnung, bleiben aber erhalten.'))">
                        <x-app-icon name="trash" class="size-5" />
                    </button>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
