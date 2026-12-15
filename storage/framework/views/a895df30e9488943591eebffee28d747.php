<div class="repeatable-item about-tag-row">
    <div class="item-top">
        <strong>Tag Item</strong>
        <button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button>
    </div>
    <input type="hidden" name="about_tag_ids[]" value="<?php echo e($row['id'] ?? ''); ?>">
    <div class="form-group mb-0">
        <label class="required">Tag Label</label>
        <input type="text" name="about_tags[]" class="form-control <?php echo e($errors->has('about_tags.' . $index) ? 'is-invalid' : ''); ?>" value="<?php echo e($row['label'] ?? ''); ?>" placeholder="Patient Safety">
        <?php if($errors->has('about_tags.' . $index)): ?>
            <div class="invalid-feedback"><?php echo e($errors->first('about_tags.' . $index)); ?></div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/quality/about-tag-row.blade.php ENDPATH**/ ?>