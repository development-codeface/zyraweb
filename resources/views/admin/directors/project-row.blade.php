<div class="feature-row border p-3 mb-3">
    <input type="hidden" name="project_id[]" value="{{ $project->id ?? '' }}">
    @foreach (['heading' => 'Heading', 'button_text' => 'Category text', 'url' => 'URL'] as $field => $label)
        <div class="form-group">
            <label @if ($field !== 'url') class="required" @endif>{{ $label }}</label>
            <input type="text" name="project_{{ $field }}[]" value="{{ $project->$field ?? '' }}"
                class="form-control {{ $errors->has('project_' . $field . '.' . $index) ? 'is-invalid' : '' }}">
            @error('project_' . $field . '.' . $index)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    @endforeach
    <div class="form-group">
        <label class="required">Image</label>
        <div class="image-box image-trigger" style="cursor:pointer;">
            @if (!empty($project->image))
                <img src="{{ asset($project->image) }}" class="image-preview" style="width:200px; display:block;">
            @else
                <div class="triangle-placeholder"></div>
                <img class="image-preview" style="display:none; width:200px;">
            @endif
        </div>
        <input type="file" name="project_image[]" accept="image/*"
            class="d-none image-input {{ $errors->has('project_image.' . $index) ? 'is-invalid' : '' }}">
        @error('project_image.' . $index)
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
    <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
</div>
