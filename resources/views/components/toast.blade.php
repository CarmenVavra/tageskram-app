{{-- Toast nach Aktionen; verschwindet nach 4,5 s --}}
<div x-cloak x-show="toast" role="status" aria-live="polite"
     class="fixed inset-x-4 bottom-[84px] z-40 flex justify-center desk:bottom-7">
    <div class="flex min-h-[52px] max-w-[480px] items-center gap-4 rounded-2xl bg-toast px-5 py-3 text-base font-semibold text-white shadow-toast">
        <span x-text="toast?.message"></span>
        <template x-if="toast?.action_url">
            <a :href="toast.action_url" class="rounded-lg px-2 py-1 font-bold text-hero-in underline-offset-2 hover:underline"
               x-text="toast.action_label"></a>
        </template>
    </div>
</div>
