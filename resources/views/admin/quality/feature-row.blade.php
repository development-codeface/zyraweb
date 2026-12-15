<div class="repeatable-item feature-row">
    <div class="item-top">
        <strong>Accreditation Card</strong>
        <button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button>
    </div>
    <input type="hidden" name="feature_item_ids[]" value="{{ $row['id'] ?? '' }}">
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label class="required">Accreditation Image</label>
                <div class="image-box" onclick="this.closest('.feature-row').querySelector('.feature-image-input').click();">
                    @if (!empty($row['image']))
                        <img class="feature-image-preview" src="{{ asset($row['image']) }}" alt="" style="display:block;">
                    @else
                        <div class="triangle-placeholder feature-image-placeholder"></div>
                        <img class="feature-image-preview" src="" alt="" style="display:none;">
                    @endif
                </div>
                <input type="file" name="feature_images[]" accept="image/jpeg,image/png,image/webp"
                    class="d-none feature-image-input {{ $errors->has('feature_images.' . $index) ? 'is-invalid' : '' }}"
                    onchange="previewFeatureImage(this)">
                @if ($errors->has('feature_images.' . $index))
                    <div class="invalid-feedback d-block">{{ $errors->first('feature_images.' . $index) }}</div>
                @endif
            </div>
        </div>
        <div class="col-md-8">
            <div class="form-group">
                <label class="required">Title</label>
                <input type="text" name="feature_titles[]" class="form-control {{ $errors->has('feature_titles.' . $index) ? 'is-invalid' : '' }}" value="{{ $row['title'] ?? '' }}" placeholder="Joint Commission International (JCI)">
                @if ($errors->has('feature_titles.' . $index))
                    <div class="invalid-feedback">{{ $errors->first('feature_titles.' . $index) }}</div>
                @endif
            </div>
        </div>
    </div>
    <div class="form-group mb-0">
        <label class="required">Description</label>
        <textarea name="feature_descriptions[]" rows="4" class="form-control {{ $errors->has('feature_descriptions.' . $index) ? 'is-invalid' : '' }}" placeholder="Card description">{{ $row['description'] ?? '' }}</textarea>
        @if ($errors->has('feature_descriptions.' . $index))
            <div class="invalid-feedback">{{ $errors->first('feature_descriptions.' . $index) }}</div>
        @endif
    </div>
</div>
