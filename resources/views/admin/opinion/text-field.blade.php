<div class="form-group">
    <label class="{{ ($required ?? true) ? 'required' : '' }}" for="{{ $fieldName }}">{{ $fieldLabel }}</label>
    @if ($multiline ?? false)
        <textarea name="{{ $fieldName }}" id="{{ $fieldName }}" rows="4"
            class="form-control {{ $errors->has($fieldName) ? 'is-invalid' : '' }}">{{ old($fieldName, $fieldValue ?? '') }}</textarea>
    @else
        <input type="text" name="{{ $fieldName }}" id="{{ $fieldName }}"
            value="{{ old($fieldName, $fieldValue ?? '') }}"
            class="form-control {{ $errors->has($fieldName) ? 'is-invalid' : '' }}">
    @endif
    @error($fieldName)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
