<x-modal name="item" xtitle="form.id ? 'Artikel bearbeiten' : 'Neuer Artikel'">
    <form method="POST" novalidate :action="form.id ? '{{ url('shopping') }}/' + form.id : '{{ route('shopping.store') }}'" class="flex flex-col">
        @csrf
        <input type="hidden" name="_method" :value="form.id ? 'PUT' : 'POST'">
        <input type="hidden" name="_modal" value="item">
        <input type="hidden" name="id" :value="form.id ?? ''">

        <div class="flex flex-col gap-[18px] px-6 pt-3 pb-6">
            <div>
                <label for="item-title" class="tk-label">Was <span class="text-neg-d" aria-hidden="true">*</span></label>
                <input id="item-title" name="title" type="text" x-model="form.title" data-autofocus maxlength="255" required
                       @class(['tk-field', 'tk-field-error' => $errors->has('title')])
                       @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
                <x-field-error name="title" />
            </div>

            <fieldset>
                <legend class="tk-label">Wo <span class="font-normal text-ink2">· optional</span></legend>
                <div class="flex flex-wrap gap-2">
                    <label class="tk-chip has-focus-visible:ring-3 has-focus-visible:ring-pri-t" :class="form.store_id === '' && 'tk-chip-active'">
                        <input type="radio" name="store_id" value="" x-model="form.store_id" class="sr-only">Kein bestimmtes Geschäft
                    </label>
                    @foreach ($layoutStores as $store)
                        <label class="tk-chip has-focus-visible:ring-3 has-focus-visible:ring-pri-t" :class="form.store_id === '{{ $store->id }}' && 'tk-chip-active'">
                            <input type="radio" name="store_id" value="{{ $store->id }}" x-model="form.store_id" class="sr-only">
                            <span class="hue-dot size-2 rounded-full" style="--h: {{ $store->hue }}" aria-hidden="true"></span>{{ $store->name }}
                        </label>
                    @endforeach
                </div>
                <x-field-error name="store_id" />
            </fieldset>

            <div>
                <label for="item-quantity" class="tk-label">Wieviel <span class="font-normal text-ink2">· optional</span></label>
                <input id="item-quantity" name="quantity" type="text" x-model="form.quantity" maxlength="50" placeholder="z. B. 2x, 500 g"
                       @class(['tk-field', 'tk-field-error' => $errors->has('quantity')])>
                <x-field-error name="quantity" />
            </div>

            <div>
                <label for="item-price" class="tk-label">Betrag <span class="font-normal text-ink2">· optional</span></label>
                <div class="relative w-[140px]">
                    <span class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-ink2" aria-hidden="true">€</span>
                    <input id="item-price" name="price" type="text" inputmode="decimal" x-model="form.price" placeholder="0,00"
                           @class(['tk-field pl-8', 'tk-field-error' => $errors->has('price')]) aria-describedby="item-price-hint">
                </div>
                <p id="item-price-hint" class="mt-1.5 text-sm text-ink2">Beträge werden beim Verbuchen als Ausgabe zusammengerechnet.</p>
                <x-field-error name="price" />
            </div>

            <template x-if="form.id">
                <fieldset>
                    <legend class="tk-label">Status</legend>
                    <div class="tk-seg">
                        <label class="tk-seg-btn has-focus-visible:ring-3 has-focus-visible:ring-pri-t"
                               :class="form.completed === '0' && 'bg-amber-t! text-amber-d! shadow-seg'">
                            <input type="radio" name="completed" value="0" x-model="form.completed" class="sr-only">Offen
                        </label>
                        <label class="tk-seg-btn has-focus-visible:ring-3 has-focus-visible:ring-pri-t"
                               :class="form.completed === '1' && 'bg-blue-t! text-blue-d! shadow-seg'">
                            <input type="radio" name="completed" value="1" x-model="form.completed" class="sr-only">Erledigt
                        </label>
                    </div>
                </fieldset>
            </template>
        </div>

        <x-modal-footer delete-click="askDelete('{{ url('shopping') }}/' + form.id, 'Artikel löschen?', '„' + form.title + '“ wird von der Einkaufsliste entfernt.')" />
    </form>
</x-modal>
