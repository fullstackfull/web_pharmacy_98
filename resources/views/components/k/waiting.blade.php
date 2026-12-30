@props(['label' => null])
{{-- A light runs round a ring while something is being fetched. --}}
<span {{ $attributes->merge(['class' => 'k-wait']) }} role="status">
    <svg class="k-turn" viewBox="0 0 48 48" aria-hidden="true">
        <circle class="k-turn__base" cx="24" cy="24" r="19"/>
        <circle class="k-turn__run" cx="24" cy="24" r="19" pathLength="100"/>
    </svg>
    <span class="visually-hidden">{{ $label ?? translate('Loading') }}</span>
</span>
