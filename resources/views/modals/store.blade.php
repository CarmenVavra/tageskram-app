<x-modal name="store" xtitle="form.id ? 'Geschäft bearbeiten' : 'Neues Geschäft'">
    <form method="POST" novalidate :action="form.id ? '{{ url('stores') }}/' + form.id : '{{ route('stores.store') }}'" class="flex flex-col">
        @csrf
        <input type="hidden" name="_method" :value="form.id ? 'PUT' : 'POST'">
        <input type="hidden" name="_modal" value="store">
        <input type="hidden" name="_back" :value="back ?? ''">
        <input type="hidden" name="id" :value="form.id ?? ''">

        <div class="flex flex-col gap-[18px] px-6 pt-3 pb-6">
            <div>
                <label for="store-name" class="tk-label">Name <span class="text-neg-d" aria-hidden="true">*</span></label>
                <input id="store-name" name="name" type="text" x-model="form.name" data-autofocus maxlength="60" required
                       @class(['tk-field', 'tk-field-error' => $errors->has('name')])
                       @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                <x-field-error name="name" />
            </div>

            <fieldset>
                <legend class="tk-label">Farbe</legend>
                <div class="flex flex-wrap gap-1">
                    @foreach ($storeHues as $hue)
                        <label class="flex size-11 cursor-pointer items-center justify-center rounded-full has-focus-visible:ring-3 has-focus-visible:ring-pri-t">
                            <input type="radio" name="color" value="{{ $hue }}" x-model="form.color" class="sr-only" aria-label="Farbton {{ $hue }}">
                            <span class="hue-dot size-8 rounded-full ring-offset-2 ring-offset-surf" style="--h: {{ $hue }}"
                                  :class="form.color === '{{ $hue }}' && 'ring-3 ring-ink'"></span>
                        </label>
                    @endforeach
                </div>
                <x-field-error name="color" />
            </fieldset>

            <div>
                <p class="tk-label">Vorschau</p>
                <span class="hue-badge inline-flex h-[26px] items-center gap-1.5 rounded-[13px] px-2.5 text-[13px] font-semibold" :style="'--h: ' + form.color">
                    <span class="hue-dot size-2 rounded-full" aria-hidden="true"></span>
                    <span x-text="form.name || 'Geschäft'"></span>
                </span>
            </div>
        </div>

        <x-modal-footer />
    </form>
</x-modal>
