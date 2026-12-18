@props(['type' => 'success'])

<div {{ $attributes->merge(['class' => 'alert-' . $type]) }}>
    {{ $slot }}
</div>
