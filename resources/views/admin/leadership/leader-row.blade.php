<div class="feature-row border p-3 mb-3" data-leader-row data-row-index="{{ $index }}">
    <input type="hidden" name="leaders[{{ $index }}][id]" value="{{ $leader->id ?? '' }}">
    @foreach (['name' => 'Name', 'designation' => 'Designation', 'description' => 'Description', 'linkedin_url' => 'LinkedIn URL', 'email_url' => 'Email URL (mailto:email@example.com)'] as $field => $label)
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label @if (in_array($field, ['name', 'designation', 'description'])) class="required" @endif>{{ $label }}</label>
                    @if ($field === 'description')
                        <textarea name="leaders[{{ $index }}][{{ $field }}]" rows="3"
                            class="form-control {{ $errors->has('leaders.' . $index . '.' . $field) ? 'is-invalid' : '' }}">{{ $leader->$field ?? '' }}</textarea>
                    @else
                        <input type="{{ $field === 'linkedin_url' ? 'url' : 'text' }}" name="leaders[{{ $index }}][{{ $field }}]"
                            value="{{ $leader->$field ?? '' }}"
                            class="form-control {{ $errors->has('leaders.' . $index . '.' . $field) ? 'is-invalid' : '' }}">
                    @endif
                    @error('leaders.' . $index . '.' . $field)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    @endforeach
    <div class="form-group">
        <label class="required">Image</label>
        <div class="image-box image-trigger" style="cursor:pointer;">
            @if (!empty($leader->image))
                <img src="{{ asset($leader->image) }}" class="image-preview" style="width:200px; display:block;">
            @else
                <div class="triangle-placeholder"></div>
                <img class="image-preview" style="display:none; width:200px;">
            @endif
        </div>
        <input type="file" name="leaders[{{ $index }}][image]" accept="image/*"
            class="d-none image-input {{ $errors->has('leaders.' . $index . '.image') ? 'is-invalid' : '' }}">
        @error('leaders.' . $index . '.image')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
    <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
</div>
