@props(['action', 'checked' => false, 'label', 'large' => false])
{{-- Abhak-Checkbox: PATCH-Formular, Klick schaltet offen/erledigt um --}}
<form method="POST" action="{{ $action }}" {{ $attributes->merge(['class' => 'flex-none']) }} @click.stop>
    @csrf
    @method('PATCH')
    <button type="submit" role="checkbox" aria-checked="{{ $checked ? 'true' : 'false' }}"
            aria-label="{{ $checked ? '„'.$label.'“ als offen markieren' : '„'.$label.'“ abhaken' }}"
            @class([
                'group flex cursor-pointer items-center justify-center rounded-full outline-none',
                'size-12' => ! $large,
                'size-16' => $large,
            ])>
        <span @class([
            'flex items-center justify-center rounded-full border-2 transition-colors duration-150 group-focus-visible:ring-3 group-focus-visible:ring-pri-t',
            'size-7' => ! $large,
            'size-10' => $large,
            'border-blue bg-blue text-white' => $checked,
            'border-cbord bg-surf text-transparent group-hover:border-blue' => ! $checked,
        ])>
            <x-app-icon name="check" :stroke="3" @class(['size-4' => ! $large, 'size-6' => $large]) />
        </span>
    </button>
</form>
