<div class="repeatable-item mission-row">
    <div class="item-top">
        <strong>Program Card</strong>
        <button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button>
    </div>
    <input type="hidden" name="mission_item_ids[]" value="{{ $row['id'] ?? '' }}">
    <div class="form-group">
        <label class="required">Title</label>
        <input type="text" name="mission_titles[]" class="form-control {{ $errors->has('mission_titles.' . $index) ? 'is-invalid' : '' }}" value="{{ $row['title'] ?? '' }}" placeholder="Continuous Quality Improvement">
        @if ($errors->has('mission_titles.' . $index))
            <div class="invalid-feedback">{{ $errors->first('mission_titles.' . $index) }}</div>
        @endif
    </div>
    <div class="form-group mb-0">
        <label class="required">Description</label>
        <textarea name="mission_descriptions[]" rows="4" class="form-control {{ $errors->has('mission_descriptions.' . $index) ? 'is-invalid' : '' }}" placeholder="Card description">{{ $row['description'] ?? '' }}</textarea>
        @if ($errors->has('mission_descriptions.' . $index))
            <div class="invalid-feedback">{{ $errors->first('mission_descriptions.' . $index) }}</div>
        @endif
    </div>
</div>
