<x-modal name="stores" title="Geschäfte verwalten">
    <div class="flex flex-col gap-4 px-6 pt-3 pb-6">
        @if ($layoutStores->isEmpty())
            <x-empty-state>Noch keine Geschäfte angelegt.</x-empty-state>
        @else
            <ul class="tk-list" role="list">
                @foreach ($layoutStores as $store)
                    @php($affected = $store->items_count + $store->transactions_count)
                    <li class="flex min-h-[60px] items-center gap-3 bg-surf pr-2 pl-4">
                        <x-store-badge :store="$store" />
                        <span class="flex-1 text-sm text-ink2">{{ $store->open_items_count ? $store->open_items_count.' offen' : 'Nichts offen' }}</span>
                        <button type="button" class="tk-icon-btn" aria-label="{{ $store->name }} bearbeiten"
                                @click="open('store', @js(['id' => $store->id, 'name' => $store->name, 'color' => (string) $store->hue]), 'stores')">
                            <x-app-icon name="pencil" class="size-5" />
                        </button>
                        <button type="button" class="tk-icon-btn tk-icon-btn-danger" aria-label="{{ $store->name }} löschen"
                                @click="askDelete(@js(route('stores.destroy', $store)), 'Geschäft löschen?', @js('„'.$store->name.'“ wird gelöscht. '.$affected.' '.($affected === 1 ? 'Eintrag verliert seine' : 'Einträge verlieren ihre').' Zuordnung, bleiben aber erhalten.'), 'stores')">
                            <x-app-icon name="trash" class="size-5" />
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    <div class="flex flex-wrap justify-end gap-3 border-t border-line px-6 py-4 desk:border-0 desk:pt-0 desk:pb-6">
        <button type="button" class="tk-btn tk-btn-secondary" @click="close()">Fertig</button>
        <button type="button" class="tk-btn tk-btn-primary" @click="open('store', {}, 'stores')">
            <x-app-icon name="plus" class="size-5" /> Neues Geschäft
        </button>
    </div>
</x-modal>
