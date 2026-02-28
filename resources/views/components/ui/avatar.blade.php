@props([
    'src' => null,
    'alt' => null,
    'name' => null,
    'size' => 'md',
    'class' => '',
])

@php
    $sizeClasses = match($size) {
        'sm' => 'avatar-sm',
        'md' => 'avatar-md',
        'lg' => 'avatar-lg',
        default => 'avatar-md',
    };
    
    $initials = $name ? strtoupper(substr($name, 0, 2)) : '?';
@endphp

<div class="avatar {{ $sizeClasses }} {{ $class }}" {{ $attributes }}>
    @if($src)
        <img src="{{ $src }}" alt="{{ $alt ?? $name }}" class="w-full h-full object-cover rounded-full">
    @elseif($name)
        <span>{{ $initials }}</span>
    @else
        <svg class="w-1/2 h-1/2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
        </svg>
    @endif
</div>
