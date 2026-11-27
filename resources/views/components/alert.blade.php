@props(['type' => 'success'])
{{-- Hinweisbox, z. B. nach dem Abmelden oder wenn der Link verschickt wurde --}}
<div role="status" {{ $attributes->class([
    'rounded-xl px-4 py-3 text-[15px] font-semibold',
    'bg-pri-t text-pri-d' => $type === 'success',
    'bg-neg-t text-neg-d' => $type === 'error',
]) }}>
    {{ $slot }}
</div>
