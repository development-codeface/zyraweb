<div class="repeatable-item faq-row">
    <div class="item-top">
        <strong>Safety Accordion Item</strong>
        <button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button>
    </div>
    <input type="hidden" name="faq_item_ids[]" value="<?php echo e($row['id'] ?? ''); ?>">
    <div class="form-group">
        <label class="required">Question</label>
        <input type="text" name="faq_questions[]" class="form-control <?php echo e($errors->has('faq_questions.' . $index) ? 'is-invalid' : ''); ?>" value="<?php echo e($row['question'] ?? ''); ?>" placeholder="Medication Safety Protocols">
        <?php if($errors->has('faq_questions.' . $index)): ?>
            <div class="invalid-feedback"><?php echo e($errors->first('faq_questions.' . $index)); ?></div>
        <?php endif; ?>
    </div>
    <div class="form-group mb-0">
        <label class="required">Answer</label>
        <textarea name="faq_answers[]" rows="4" class="form-control <?php echo e($errors->has('faq_answers.' . $index) ? 'is-invalid' : ''); ?>" placeholder="Write the safety information shown when this item opens."><?php echo e($row['answer'] ?? ''); ?></textarea>
        <?php if($errors->has('faq_answers.' . $index)): ?>
            <div class="invalid-feedback"><?php echo e($errors->first('faq_answers.' . $index)); ?></div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/quality/faq-row.blade.php ENDPATH**/ ?>