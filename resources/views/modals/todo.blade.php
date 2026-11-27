<x-modal name="todo" xtitle="form.id ? 'Todo bearbeiten' : 'Neues Todo'">
    <form method="POST" novalidate :action="form.id ? '{{ url('todos') }}/' + form.id : '{{ route('todos.store') }}'" class="flex flex-col">
        @csrf
        <input type="hidden" name="_method" :value="form.id ? 'PUT' : 'POST'">
        <input type="hidden" name="_modal" value="todo">
        <input type="hidden" name="id" :value="form.id ?? ''">

        <div class="flex flex-col gap-[18px] px-6 pt-3 pb-6">
            <div>
                <label for="todo-title" class="tk-label">Was <span class="text-neg-d" aria-hidden="true">*</span></label>
                <input id="todo-title" name="title" type="text" x-model="form.title" data-autofocus maxlength="255" required
                       @class(['tk-field', 'tk-field-error' => $errors->has('title')])
                       @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
                <x-field-error name="title" />
            </div>

            <fieldset>
                <legend class="tk-label">Wann <span class="font-normal text-ink2">· Start, optional</span></legend>
                <div class="grid grid-cols-[1fr_120px] gap-2.5">
                    <input name="start_date" type="date" x-model="form.start_date" aria-label="Startdatum"
                           @class(['tk-field', 'tk-field-error' => $errors->has('start_date')])>
                    <input name="start_time" type="time" x-model="form.start_time" aria-label="Startzeit" :disabled="!form.start_date"
                           @class(['tk-field disabled:opacity-50', 'tk-field-error' => $errors->has('start_time')])>
                </div>
                <x-field-error name="start_date" />
                <x-field-error name="start_time" />
            </fieldset>

            <fieldset>
                <legend class="tk-label">Bis wann <span class="font-normal text-ink2">· Fällig, optional</span></legend>
                <div class="grid grid-cols-[1fr_120px] gap-2.5">
                    <input name="due_date" type="date" x-model="form.due_date" aria-label="Fälligkeitsdatum"
                           @class(['tk-field', 'tk-field-error' => $errors->has('due_date')])>
                    <input name="due_time" type="time" x-model="form.due_time" aria-label="Fälligkeitszeit" :disabled="!form.due_date"
                           @class(['tk-field disabled:opacity-50', 'tk-field-error' => $errors->has('due_time')])>
                </div>
                <div class="mt-2.5 flex flex-wrap gap-2" role="group" aria-label="Fälligkeit schnell wählen">
                    @foreach ([
                        'today' => 'Heute',
                        'tomorrow' => 'Morgen',
                        'thisWeek' => 'Diese Woche',
                        'nextWeek' => 'Nächste Woche',
                        'thisMonth' => 'Dieses Monat',
                        'none' => 'Kein Datum',
                    ] as $preset => $label)
                        <button type="button" class="tk-chip" :class="dueIs('{{ $preset }}') && 'tk-chip-active'"
                                :aria-pressed="dueIs('{{ $preset }}').toString()" @click="setDue('{{ $preset }}')">{{ $label }}</button>
                    @endforeach
                </div>
                <x-field-error name="due_date" />
                <x-field-error name="due_time" />
            </fieldset>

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

        <x-modal-footer delete-click="askDelete('{{ url('todos') }}/' + form.id, 'Todo löschen?', '„' + form.title + '“ wird dauerhaft gelöscht.')" />
    </form>
</x-modal>
