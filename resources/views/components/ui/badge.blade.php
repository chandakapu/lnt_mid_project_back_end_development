@props([
    'variant' => 'neutral',
    'size' => 'md',
    'icon' => null,
    'class' => '',
])

@php
    $variantClasses = match($variant) {
        'success' => 'badge-success',
        'warning' => 'badge-warning',
        'danger' => 'badge-danger',
        'info' => 'badge-info',
        'primary' => 'badge-primary',
        default => 'badge-neutral',
    };
    
    $sizeClasses = match($size) {
        'sm' => 'text-xs px-2 py-0.5',
        'md' => '',
        'lg' => 'text-sm px-3 py-1',
        default => '',
    };
@endphp

<span class="badge {{ $variantClasses }} {{ $sizeClasses }} {{ $class }}" {{ $attributes }}>
    @if($icon)
        {!! $icon !!}
    @endif
    {{ $slot }}
</span>
