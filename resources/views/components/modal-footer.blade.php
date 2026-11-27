@props(['submit' => 'Speichern', 'deleteClick' => null])
{{-- Fußzeile: links optional „Löschen“ (nur beim Bearbeiten), rechts Abbrechen / Speichern --}}
<div class="flex flex-wrap items-center gap-3 border-t border-line px-6 py-4 desk:border-0 desk:pt-2 desk:pb-6">
    @if ($deleteClick)
        <button type="button" x-show="form.id" @click="{{ $deleteClick }}"
                class="tk-btn -ml-2 px-2 text-neg-d hover:bg-neg-t">Löschen</button>
    @endif
    <div class="ml-auto flex gap-3">
        <button type="button" class="tk-btn tk-btn-secondary" @click="close()">Abbrechen</button>
        <button type="submit" class="tk-btn tk-btn-primary">{{ $submit }}</button>
    </div>
</div>
