<div class="repeatable-item about-tag-row">
    <div class="item-top">
        <strong>Tag Item</strong>
        <button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button>
    </div>
    <input type="hidden" name="about_tag_ids[]" value="{{ $row['id'] ?? '' }}">
    <div class="form-group mb-0">
        <label class="required">Tag Label</label>
        <input type="text" name="about_tags[]" class="form-control {{ $errors->has('about_tags.' . $index) ? 'is-invalid' : '' }}" value="{{ $row['label'] ?? '' }}" placeholder="Patient Safety">
        @if ($errors->has('about_tags.' . $index))
            <div class="invalid-feedback">{{ $errors->first('about_tags.' . $index) }}</div>
        @endif
    </div>
</div>
