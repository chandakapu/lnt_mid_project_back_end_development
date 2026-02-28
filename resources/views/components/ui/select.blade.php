@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'value' => '',
    'options' => [],
    'placeholder' => 'Select an option',
    'required' => false,
    'disabled' => false,
    'error' => null,
    'helper' => null,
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

    <select id="{{ $id }}"
            name="{{ $name }}"
            @if($required) required @endif
            @if($disabled) disabled @endif
            class="form-input form-select {{ $error ? 'form-input-error' : '' }}"
            {{ $attributes }}>
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $key => $option)
            @if(is_array($option))
                <option value="{{ $option['value'] ?? $key }}" 
                        @if((string)$value === (string)($option['value'] ?? $key)) selected @endif>
                    {{ $option['label'] ?? $option['name'] ?? $key }}
                </option>
            @else
                <option value="{{ $key }}" @if((string)$value === (string)$key) selected @endif>
                    {{ $option }}
                </option>
            @endif
        @endforeach
    </select>

    @if($helper && !$error)
        <p class="form-helper">{{ $helper }}</p>
    @endif

    @if($error)
        <p class="form-error">{{ $error }}</p>
    @endif
</div>
