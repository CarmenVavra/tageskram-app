<x-modal name="tx" xtitle="form.id ? 'Buchung bearbeiten' : 'Neue Buchung'">
    <form method="POST" novalidate :action="form.id ? '{{ url('finances') }}/' + form.id : '{{ route('finances.store') }}'" class="flex flex-col">
        @csrf
        <input type="hidden" name="_method" :value="form.id ? 'PUT' : 'POST'">
        <input type="hidden" name="_modal" value="tx">
        <input type="hidden" name="id" :value="form.id ?? ''">

        <div class="flex flex-col gap-[18px] px-6 pt-3 pb-6">
            <fieldset>
                <legend class="sr-only">Art der Buchung</legend>
                <div class="tk-seg">
                    <label class="tk-seg-btn has-focus-visible:ring-3 has-focus-visible:ring-pri-t"
                           :class="form.type === 'expense' && 'bg-neg-t! text-neg-d! shadow-seg'">
                        <input type="radio" name="type" value="expense" :checked="form.type === 'expense'" @change="setTxType('expense')" class="sr-only">Ausgabe
                    </label>
                    <label class="tk-seg-btn has-focus-visible:ring-3 has-focus-visible:ring-pri-t"
                           :class="form.type === 'income' && 'bg-blue-t! text-blue-d! shadow-seg'">
                        <input type="radio" name="type" value="income" :checked="form.type === 'income'" @change="setTxType('income')" class="sr-only">Einnahme
                    </label>
                </div>
                <x-field-error name="type" />
            </fieldset>

            <div>
                <label for="tx-title" class="tk-label">Bezeichnung <span class="text-neg-d" aria-hidden="true">*</span></label>
                <input id="tx-title" name="title" type="text" x-model="form.title" data-autofocus maxlength="255" required
                       @class(['tk-field', 'tk-field-error' => $errors->has('title')])
                       @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
                <x-field-error name="title" />
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="tx-amount" class="tk-label">Betrag <span class="text-neg-d" aria-hidden="true">*</span></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-ink2" aria-hidden="true">€</span>
                        <input id="tx-amount" name="amount" type="text" inputmode="decimal" x-model="form.amount" placeholder="0,00" required
                               @class(['tk-field pl-8', 'tk-field-error' => $errors->has('amount')])
                               @error('amount') aria-invalid="true" aria-describedby="amount-error" @enderror>
                    </div>
                </div>
                <div>
                    <label for="tx-date" class="tk-label">Datum</label>
                    <input id="tx-date" name="booked_at" type="date" x-model="form.booked_at"
                           @class(['tk-field', 'tk-field-error' => $errors->has('booked_at')])>
                </div>
            </div>
            <x-field-error name="amount" />
            <x-field-error name="booked_at" />

            <fieldset>
                <legend class="tk-label">Kategorie</legend>
                <div class="flex flex-wrap gap-2">
                    @foreach (['expense' => $categories['expense'], 'income' => $categories['income']] as $type => $list)
                        @foreach ($list as $cat)
                            <label x-show="form.type === '{{ $type }}'" class="tk-chip has-focus-visible:ring-3 has-focus-visible:ring-pri-t"
                                   :class="form.category === @js($cat) && 'tk-chip-active'">
                                <input type="radio" name="category" value="{{ $cat }}" x-model="form.category" :disabled="form.type !== '{{ $type }}'" class="sr-only">{{ $cat }}
                            </label>
                        @endforeach
                    @endforeach
                </div>
                <x-field-error name="category" />
            </fieldset>

            <fieldset x-show="form.type === 'expense'">
                <legend class="tk-label">Geschäft <span class="font-normal text-ink2">· optional</span></legend>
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
                <x-field-error name="store_id" />
            </fieldset>
        </div>

        <x-modal-footer delete-click="askDelete('{{ url('finances') }}/' + form.id, 'Buchung löschen?', '„' + form.title + '“ (€ ' + form.amount + ') wird dauerhaft gelöscht.')" />
    </form>
</x-modal>
