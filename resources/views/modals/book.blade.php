<x-modal name="book" title="Einkauf verbuchen">
    <form method="POST" novalidate action="{{ route('shopping.book') }}" class="flex flex-col">
        @csrf
        <input type="hidden" name="_modal" value="book">
        <template x-for="itemId in (form.item_ids || [])" :key="itemId">
            <input type="hidden" name="item_ids[]" :value="itemId">
        </template>

        <div class="flex flex-col gap-[18px] px-6 pt-3 pb-6">
            <div class="rounded-[14px] bg-blue-t px-4 py-3 text-blue-d">
                <p class="text-sm font-bold" x-text="(form.item_ids || []).length + ' erledigte Artikel'"></p>
                <p class="text-sm" x-text="form.names || ''"></p>
            </div>
            <x-field-error name="item_ids" />

            <div>
                <label for="book-amount" class="tk-label">Betrag <span class="text-neg-d" aria-hidden="true">*</span></label>
                <div class="relative">
                    <span class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-ink2" aria-hidden="true">€</span>
                    <input id="book-amount" name="amount" type="text" inputmode="decimal" x-model="form.amount" data-autofocus placeholder="0,00" required
                           @class(['tk-field pl-8', 'tk-field-error' => $errors->has('amount')])
                           @error('amount') aria-invalid="true" aria-describedby="amount-error" @enderror>
                </div>
                <x-field-error name="amount" />
            </div>

            <div>
                <label for="book-title" class="tk-label">Bezeichnung</label>
                <input id="book-title" name="title" type="text" x-model="form.title" maxlength="255" class="tk-field">
                <x-field-error name="title" />
            </div>

            <fieldset>
                <legend class="tk-label">Geschäft</legend>
                <div class="flex flex-wrap gap-2">
                    <label class="tk-chip has-focus-visible:ring-3 has-focus-visible:ring-pri-t" :class="form.store_id === '' && 'tk-chip-active'">
                        <input type="radio" name="store_id" value="" x-model="form.store_id" class="sr-only">Kein Geschäft
                    </label>
                    @foreach ($layoutStores as $store)
                        <label class="tk-chip has-focus-visible:ring-3 has-focus-visible:ring-pri-t" :class="form.store_id === '{{ $store->id }}' && 'tk-chip-active'">
                            <input type="radio" name="store_id" value="{{ $store->id }}" x-model="form.store_id" class="sr-only">
                            <span class="hue-dot size-2 rounded-full" style="--h: {{ $store->hue }}" aria-hidden="true"></span>{{ $store->name }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset>
                <legend class="tk-label">Kategorie</legend>
                <div class="flex flex-wrap gap-2">
                    @foreach ($categories['expense'] as $cat)
                        <label class="tk-chip has-focus-visible:ring-3 has-focus-visible:ring-pri-t" :class="form.category === @js($cat) && 'tk-chip-active'">
                            <input type="radio" name="category" value="{{ $cat }}" x-model="form.category" class="sr-only">{{ $cat }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div>
                <label for="book-date" class="tk-label">Datum</label>
                <input id="book-date" name="booked_at" type="date" x-model="form.booked_at"
                       @class(['tk-field', 'tk-field-error' => $errors->has('booked_at')])>
                <x-field-error name="booked_at" />
            </div>
        </div>

        <x-modal-footer submit="Verbuchen" />
    </form>
</x-modal>
