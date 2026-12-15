<div class="feature-row border p-3 mb-3">
    <input type="hidden" name="benefit_id[]" value="{{ $benefitRow['id'] ?? '' }}">
    <div class="form-group">
        <label class="required">Heading</label>
        <input type="text" name="benefit_heading[]" value="{{ $benefitRow['heading'] ?? '' }}"
            class="form-control {{ $errors->has('benefit_heading.' . $index) ? 'is-invalid' : '' }}">
        @error('benefit_heading.' . $index)<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-group mt-2">
        <label class="required">Description</label>
        <textarea name="benefit_description[]" rows="3"
            class="form-control {{ $errors->has('benefit_description.' . $index) ? 'is-invalid' : '' }}">{{ $benefitRow['description'] ?? '' }}</textarea>
        @error('benefit_description.' . $index)<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
</div>
