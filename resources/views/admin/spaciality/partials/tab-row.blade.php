<div class="feature-row border p-3 mb-3" data-speciality-tab-row>
    <div class="form-group">
        <label class="required" for="speciality-heading-{{ $index }}">Tab Heading</label>
        <input type="text" id="speciality-heading-{{ $index }}" name="tabs[{{ $index }}][heading]" value="{{ $tab['heading'] ?? '' }}"
            class="form-control @error('tabs.' . $index . '.heading') is-invalid @enderror" required>
        @error('tabs.' . $index . '.heading')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-group mt-2">
        <label for="speciality-content-{{ $index }}">Tab Content</label>
        <textarea id="speciality-content-{{ $index }}" name="tabs[{{ $index }}][content]" rows="8"
            class="form-control speciality-tab-editor @error('tabs.' . $index . '.content') is-invalid @enderror">{{ $tab['content'] ?? '' }}</textarea>
        @error('tabs.' . $index . '.content')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="button" class="btn btn-danger btn-sm" data-remove-speciality-tab>Remove</button>
</div>
