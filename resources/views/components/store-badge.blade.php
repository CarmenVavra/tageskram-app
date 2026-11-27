@props(['store' => null])
<x-hue-badge :hue="$store?->hue ?? 200" :label="$store?->name ?? 'Ohne Geschäft'" {{ $attributes }} />
