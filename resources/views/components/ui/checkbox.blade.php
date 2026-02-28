@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'checked' => false,
    'value' => '1',
    'disabled' => false,
    'error' => null,
    'helper' => null,
    'class' => '',
])

<div class="flex items-center gap-3 {{ $class }}">
    <input type="checkbox"
           id="{{ $id }}"
           name="{{ $name }}"
           value="{{ $value }}"
           @if($checked) checked @endif
           @if($disabled) disabled @endif
           class="form-checkbox {{ $error ? 'border-danger-500' : '' }}"
           {{ $attributes }}>
    
    @if($label)
        <label for="{{ $id }}" class="text-sm font-medium text-gray-700 cursor-pointer">
            {{ $label }}
        </label>
    @endif
</div>

@if($helper && !$error)
    <p class="form-helper">{{ $helper }}</p>
@endif

@if($error)
    <p class="form-error">{{ $error }}</p>
@endif
