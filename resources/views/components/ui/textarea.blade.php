@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'value' => '',
    'placeholder' => null,
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'error' => null,
    'helper' => null,
    'rows' => 4,
    'maxlength' => null,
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

    <textarea id="{{ $id }}"
              name="{{ $name }}"
              rows="{{ $rows }}"
              placeholder="{{ $placeholder }}"
              @if($required) required @endif
              @if($disabled) disabled @endif
              @if($readonly) readonly @endif
              @if($maxlength) maxlength="{{ $maxlength }}" @endif
              class="form-input {{ $error ? 'form-input-error' : '' }}"
              {{ $attributes }}>{{ $value }}</textarea>

    @if($helper && !$error)
        <p class="form-helper">{{ $helper }}</p>
    @endif

    @if($error)
        <p class="form-error">{{ $error }}</p>
    @endif
</div>
