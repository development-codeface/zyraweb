<div class="feature-row border p-3 mb-3">
    <input type="hidden" name="sub_content_id[]" value="{{ $row->id ?? '' }}">
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label class="required">Vision title</label>
                <input type="text" name="content_titles[]" value="{{ $row->title ?? '' }}"
                    class="form-control {{ $errors->has('content_titles.' . $index) ? 'is-invalid' : '' }}">
                @error('content_titles.' . $index)
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-12">
            <div class="form-group">
                <label class="required">Image</label>
                <div class="image-box image-trigger">
                    @if (!empty($row->image))
                        <img src="{{ asset($row->image) }}" class="image-preview" style="width:200px; display:block;">
                    @else
                        <div class="triangle-placeholder"></div>
                        <img class="image-preview" style="display:none; width:200px;">
                    @endif
                </div>
                <input type="file" name="images[]" accept="image/*"
                    class="d-none image-input {{ $errors->has('images.' . $index) ? 'is-invalid' : '' }}">
                @error('images.' . $index)
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label class="required">{{ trans('cruds.insurance.fields.description') }}</label>
                <textarea name="content_descriptions[]" rows="2"
                    class="form-control {{ $errors->has('content_descriptions.' . $index) ? 'is-invalid' : '' }}">{{ $row->description ?? '' }}</textarea>
                @error('content_descriptions.' . $index)
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">Remove</button>
</div>
