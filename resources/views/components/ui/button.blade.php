@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'disabled' => false,
    'loading' => false,
    'fullWidth' => false,
    'href' => null,
    'class' => '',
])

@php
    $baseClasses = 'btn';
    
    $variantClasses = match($variant) {
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'ghost' => 'btn-ghost',
        'danger' => 'btn-danger',
        default => 'btn-primary',
    };
    
    $sizeClasses = match($size) {
        'sm' => 'btn-sm',
        'md' => '',
        'lg' => 'btn-lg',
        default => '',
    };
    
    $widthClass = $fullWidth ? 'w-full' : '';
    
    $classes = trim("$baseClasses $variantClasses $sizeClasses $widthClass $class");
@endphp

@if($href)
    <a href="{{ $href }}" class="{{ $classes }}" {{ $attributes }}>
        @if($loading)
            <svg class="spinner" viewBox="0 0 24 24"></svg>
        @elseif(isset($icon))
            {{ $icon }}
        @endif
        
        <span>{{ $slot }}</span>
    </a>
@else
    <button type="{{ $type }}"
            @if($disabled || $loading) disabled @endif
            class="{{ $classes }}"
            {{ $attributes }}>
        @if($loading)
            <svg class="spinner" viewBox="0 0 24 24"></svg>
        @elseif(isset($icon))
            {{ $icon }}
        @endif
        
        <span>{{ $slot }}</span>
    </button>
@endif
