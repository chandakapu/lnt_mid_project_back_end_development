@props([
    'src' => null,
    'alt' => 'Logo',
    'height' => '32',
    'class' => '',
])

<div class="{{ $class }}" {{ $attributes }}>
    @if($src)
        <img src="{{ $src }}" alt="{{ $alt }}" class="h-{{ $height }} w-auto" style="height: {{ $height }}px">
    @else
        {{-- Default Logo Placeholder --}}
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-primary-500 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <span class="font-semibold text-lg text-gray-900">Londo Bell</span>
        </div>
    @endif
</div>
