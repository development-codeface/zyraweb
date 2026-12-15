<div class="blog-section-row" data-row-index="<?php echo e($index); ?>">
    <div class="blog-section-heading">
        <h4>Content Section <span data-blog-section-number></span></h4>
        <div class="blog-actions">
            <button type="button" class="btn btn-secondary move-blog-section-up">Move Up</button>
            <button type="button" class="btn btn-secondary move-blog-section-down">Move Down</button>
            <button type="button" class="btn btn-danger remove-blog-section">Remove</button>
        </div>
    </div>
    <input type="hidden" name="sections[<?php echo e($index); ?>][id]" value="<?php echo e($section['id'] ?? ''); ?>">
    <div class="blog-field-grid">
        <div class="form-group">
            <label for="section-<?php echo e($index); ?>-anchor">Anchor ID</label>
            <input type="text" class="form-control" id="section-<?php echo e($index); ?>-anchor" name="sections[<?php echo e($index); ?>][anchor_id]" value="<?php echo e($section['anchor_id'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="section-<?php echo e($index); ?>-label">Table of Content Label</label>
            <input type="text" class="form-control" id="section-<?php echo e($index); ?>-label" name="sections[<?php echo e($index); ?>][toc_label]" value="<?php echo e($section['toc_label'] ?? ''); ?>">
        </div>
        <div class="form-group blog-field-wide">
            <label class="required" for="section-<?php echo e($index); ?>-heading">Section Heading</label>
            <textarea class="form-control" id="section-<?php echo e($index); ?>-heading" name="sections[<?php echo e($index); ?>][heading]" rows="2" required><?php echo e($section['heading'] ?? ''); ?></textarea>
        </div>
        <div class="form-group blog-field-wide">
            <label for="section-<?php echo e($index); ?>-content">Content</label>
            <textarea class="form-control blog-rich-editor" id="section-<?php echo e($index); ?>-content" name="sections[<?php echo e($index); ?>][content]" rows="6"><?php echo e($section['content'] ?? ''); ?></textarea>
        </div>
        <div class="form-group blog-field-wide">
            <label for="section-<?php echo e($index); ?>-image">Section Image</label>
            <?php echo $__env->make('admin.blog.partials.image-upload', ['uploadName' => 'sections[' . $index . '][image]', 'uploadId' => 'section-' . $index . '-image', 'uploadLabel' => 'Section Image', 'uploadImage' => $saved?->image, 'uploadRequired' => false, 'removeName' => 'sections[' . $index . '][remove_image]'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/blog/partials/section-row.blade.php ENDPATH**/ ?>