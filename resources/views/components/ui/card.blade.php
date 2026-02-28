@props([
    'title' => null,
    'subtitle' => null,
    'actions' => null,
    'class' => '',
])

<div class="card {{ $class }}" {{ $attributes }}>
    @if($title || $actions)
        <div class="card-header">
            <div>
                @if($title)
                    <h3 class="text-heading text-gray-900">{{ $title }}</h3>
                @endif
                @if($subtitle)
                    <p class="text-sm text-gray-500 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @if($actions)
                <div class="flex items-center gap-2">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif
    
    <div class="card-body">
        {{ $slot }}
    </div>
</div>
