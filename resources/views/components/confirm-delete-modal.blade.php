{{-- Löschen bestätigen: Inhalt wird über askDelete(action, title, body) gesetzt --}}
<x-modal name="confirm" width="desk:max-w-[440px]">
    <form method="POST" :action="confirm.action" class="flex flex-col items-center px-6 pt-6 pb-6 text-center">
        @csrf
        @method('DELETE')
        <input type="hidden" name="_back" :value="back ?? ''">
        <span class="mb-4 flex size-[52px] items-center justify-center rounded-full bg-neg-t text-neg-d" aria-hidden="true">
            <x-app-icon name="trash" class="size-6" />
        </span>
        <h2 class="font-display text-2xl font-bold text-ink" x-text="confirm.title"></h2>
        <p class="mt-2 text-[17px] text-ink2" x-text="confirm.body"></p>
        <div class="mt-6 grid w-full grid-cols-2 gap-3">
            <button type="button" class="tk-btn tk-btn-secondary" @click="close()">Abbrechen</button>
            <button type="submit" class="tk-btn tk-btn-danger">Löschen</button>
        </div>
    </form>
</x-modal>
