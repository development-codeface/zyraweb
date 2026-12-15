<div class="feature-row border p-3 mb-3">
    <input type="hidden" name="blog_id[]" value="{{ $blog->id ?? '' }}">
    @foreach (['heading' => 'Heading', 'designation' => 'Designation', 'text' => 'Text', 'linkedin_text' => 'LinkedIn text', 'linkedin_url' => 'LinkedIn URL', 'email_text' => 'Email text', 'email_url' => 'Email URL (mailto:email@example.com)'] as $field => $label)
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label @if (in_array($field, ['heading', 'designation', 'text'])) class="required" @endif>{{ $label }}</label>
                    <input type="{{ $field === 'linkedin_url' ? 'url' : 'text' }}" name="{{ $field }}[]"
                        value="{{ $blog->$field ?? '' }}"
                        class="form-control {{ $errors->has($field . '.' . $index) ? 'is-invalid' : '' }}">
                    @error($field . '.' . $index)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    @endforeach
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label class="required">Image</label>
                <div class="image-box image-trigger" style="cursor:pointer;">
                    @if (!empty($blog->image))
                        <img src="{{ asset($blog->image) }}" class="image-preview" style="width:200px; display:block;">
                    @else
                        <div class="triangle-placeholder"></div>
                        <img class="image-preview" style="display:none; width:200px;">
                    @endif
                </div>
                <input type="file" name="blog_image[]" accept="image/*"
                    class="d-none image-input {{ $errors->has('blog_image.' . $index) ? 'is-invalid' : '' }}">
                @error('blog_image.' . $index)
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
</div>
