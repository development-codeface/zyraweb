<div class="feature-row border p-3 mb-3">
    <input type="hidden" name="content_id[]" value="{{ $row['id'] ?? '' }}">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="required">Title</label>
                <input type="text" name="mid_title[]" value="{{ $row['mid_title'] ?? '' }}"
                    class="form-control {{ $errors->has('mid_title.' . $index) ? 'is-invalid' : '' }}">
                @error('mid_title.' . $index)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="required">Job Type</label>
                <input type="text" name="job_type[]" value="{{ $row['job_type'] ?? '' }}"
                    class="form-control {{ $errors->has('job_type.' . $index) ? 'is-invalid' : '' }}">
                @error('job_type.' . $index)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-6">
            <div class="form-group">
                <label>Work Mode</label>
                <input type="text" name="work_mode[]" value="{{ $row['work_mode'] ?? '' }}"
                    class="form-control {{ $errors->has('work_mode.' . $index) ? 'is-invalid' : '' }}">
                @error('work_mode.' . $index)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Experience</label>
                <input type="text" name="experience[]" value="{{ $row['experience'] ?? '' }}"
                    class="form-control {{ $errors->has('experience.' . $index) ? 'is-invalid' : '' }}">
                @error('experience.' . $index)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-12">
            <div class="form-group">
                <label>Urgent Tag Text (optional)</label>
                <input type="text" name="urgent_label[]" value="{{ $row['urgent_label'] ?? '' }}"
                    class="form-control {{ $errors->has('urgent_label.' . $index) ? 'is-invalid' : '' }}">
                @error('urgent_label.' . $index)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-12">
            <div class="form-group">
                <label class="required">Description</label>
                <textarea name="job_description[]" rows="4"
                    class="form-control {{ $errors->has('job_description.' . $index) ? 'is-invalid' : '' }}">{{ $row['job_description'] ?? '' }}</textarea>
                @error('job_description.' . $index)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-6">
            <div class="form-group">
                <label class="required">Button Text</label>
                <input type="text" name="job_button_text[]" value="{{ $row['job_button_text'] ?? '' }}"
                    class="form-control {{ $errors->has('job_button_text.' . $index) ? 'is-invalid' : '' }}">
                @error('job_button_text.' . $index)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="required">Button URL</label>
                <input type="text" name="job_button_link[]" value="{{ $row['job_button_link'] ?? '' }}"
                    placeholder="https://example.com, /apply, #form, or mailto:careers@example.com"
                    class="form-control {{ $errors->has('job_button_link.' . $index) ? 'is-invalid' : '' }}">
                @error('job_button_link.' . $index)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">Remove</button>
</div>
