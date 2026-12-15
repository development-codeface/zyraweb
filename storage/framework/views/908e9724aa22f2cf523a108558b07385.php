<div class="cms-additional-row border rounded p-3 mb-3" data-additional-row>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <strong><?php echo e($kind === 'faq' ? 'FAQ Item' : 'Content Item'); ?></strong>
        <button type="button" class="btn btn-sm btn-outline-danger" data-additional-remove>Remove</button>
    </div>
    <div class="form-group">
        <label for="additional-<?php echo e($kind); ?>-title-<?php echo e($rowIndex); ?>"><?php echo e($kind === 'faq' ? 'Question' : 'Title'); ?></label>
        <textarea id="additional-<?php echo e($kind); ?>-title-<?php echo e($rowIndex); ?>" name="items[<?php echo e($rowIndex); ?>][title]" class="form-control" rows="2" data-additional-editor="title"><?php echo e($row['title'] ?? ''); ?></textarea>
    </div>
    <div class="form-group mb-0">
        <label for="additional-<?php echo e($kind); ?>-description-<?php echo e($rowIndex); ?>"><?php echo e($kind === 'faq' ? 'Answer' : 'Description'); ?></label>
        <textarea id="additional-<?php echo e($kind); ?>-description-<?php echo e($rowIndex); ?>" name="items[<?php echo e($rowIndex); ?>][description]" class="form-control" rows="5" data-additional-editor="description"><?php echo e($row['description'] ?? ''); ?></textarea>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/partials/additional-section-row.blade.php ENDPATH**/ ?>