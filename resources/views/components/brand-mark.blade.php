@props([
    'class' => '',
    'alt' => 'SmOps home',
    'showName' => true,
])

<span {{ $attributes->merge(['class' => 'brand-mark ' . $class]) }}>
    <img src="{{ asset('images/logo.png') }}" alt="{{ $alt }}">
    @if ($showName)
        <span class="brand-mark__name">@include('partials.brand-name')</span>
    @endif
</span>
