<div class="blog-section-row" data-row-index="{{ $index }}">
    <div class="blog-section-heading">
        <h4>Content Section <span data-blog-section-number></span></h4>
        <div class="blog-actions">
            <button type="button" class="btn btn-secondary move-blog-section-up">Move Up</button>
            <button type="button" class="btn btn-secondary move-blog-section-down">Move Down</button>
            <button type="button" class="btn btn-danger remove-blog-section">Remove</button>
        </div>
    </div>
    <input type="hidden" name="sections[{{ $index }}][id]" value="{{ $section['id'] ?? '' }}">
    <div class="blog-field-grid">
        <div class="form-group">
            <label for="section-{{ $index }}-anchor">Anchor ID</label>
            <input type="text" class="form-control" id="section-{{ $index }}-anchor" name="sections[{{ $index }}][anchor_id]" value="{{ $section['anchor_id'] ?? '' }}">
        </div>
        <div class="form-group">
            <label for="section-{{ $index }}-label">Table of Content Label</label>
            <input type="text" class="form-control" id="section-{{ $index }}-label" name="sections[{{ $index }}][toc_label]" value="{{ $section['toc_label'] ?? '' }}">
        </div>
        <div class="form-group blog-field-wide">
            <label class="required" for="section-{{ $index }}-heading">Section Heading</label>
            <textarea class="form-control" id="section-{{ $index }}-heading" name="sections[{{ $index }}][heading]" rows="2" required>{{ $section['heading'] ?? '' }}</textarea>
        </div>
        <div class="form-group blog-field-wide">
            <label for="section-{{ $index }}-content">Content</label>
            <textarea class="form-control blog-rich-editor" id="section-{{ $index }}-content" name="sections[{{ $index }}][content]" rows="6">{{ $section['content'] ?? '' }}</textarea>
        </div>
        <div class="form-group blog-field-wide">
            <label for="section-{{ $index }}-image">Section Image</label>
            @include('admin.blog.partials.image-upload', ['uploadName' => 'sections[' . $index . '][image]', 'uploadId' => 'section-' . $index . '-image', 'uploadLabel' => 'Section Image', 'uploadImage' => $saved?->image, 'uploadRequired' => false, 'removeName' => 'sections[' . $index . '][remove_image]'])
        </div>
    </div>
</div>
