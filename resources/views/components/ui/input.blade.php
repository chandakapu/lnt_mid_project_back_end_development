@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'type' => 'text',
    'value' => '',
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'error' => null,
    'helper' => null,
    'icon' => null,
    'maxlength' => null,
    'min' => null,
    'max' => null,
    'step' => null,
    'autocomplete' => null,
    'class' => '',
])

<div class="{{ $class }}">
    @if($label)
        <label for="{{ $id }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger-600">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        @if($icon)
            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                {!! $icon !!}
            </div>
        @endif

        <input type="{{ $type }}"
               id="{{ $id }}"
               name="{{ $name }}"
               value="{{ $value }}"
               placeholder="{{ $placeholder }}"
               @if($required) required @endif
               @if($disabled) disabled @endif
               @if($readonly) readonly @endif
               @if($maxlength) maxlength="{{ $maxlength }}" @endif
               @if($min) min="{{ $min }}" @endif
               @if($max) max="{{ $max }}" @endif
               @if($step) step="{{ $step }}" @endif
               @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
               class="form-input {{ $error ? 'form-input-error' : '' }} {{ $icon ? 'pl-10' : '' }}"
               {{ $attributes }}>
    </div>

    @if($helper && !$error)
        <p class="form-helper">{{ $helper }}</p>
    @endif

    @if($error)
        <p class="form-error">{{ $error }}</p>
    @endif
</div>
