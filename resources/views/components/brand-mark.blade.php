@props([
    'class' => '',
    'alt' => 'SmartTradie home',
    'showName' => true,
])

<span {{ $attributes->merge(['class' => 'brand-mark ' . $class]) }}>
    @if ($showName)
        <span class="brand-mark__name">@include('partials.brand-name')</span>
    @endif
</span>
