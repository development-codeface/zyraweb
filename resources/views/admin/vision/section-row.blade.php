<div class="feature-row border p-3 mb-3">
    <input type="hidden" name="section_id[]" value="{{ $row->id ?? '' }}">
    @foreach (['icons' => ['icon', 'Icon'], 'headings' => ['heading', 'Heading'], 'descriptions' => ['description', 'Description']] as $field => [$property, $label])
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="required">{{ $label }}</label>
                    @if ($field === 'descriptions')
                        <textarea name="section_{{ $field }}[]" rows="2"
                            class="form-control {{ $errors->has('section_' . $field . '.' . $index) ? 'is-invalid' : '' }}">{{ $row->$property ?? '' }}</textarea>
                    @else
                        <input type="text" name="section_{{ $field }}[]" value="{{ $row->$property ?? '' }}"
                            class="form-control {{ $errors->has('section_' . $field . '.' . $index) ? 'is-invalid' : '' }}"
                            placeholder="{{ $field === 'icons' ? 'Enter icon class (e.g. fa fa-user)' : 'Enter heading' }}">
                    @endif
                    @error('section_' . $field . '.' . $index)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    @endforeach
    <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">Remove</button>
</div>
