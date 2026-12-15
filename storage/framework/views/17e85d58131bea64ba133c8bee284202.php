<div class="repeatable-item mission-row">
    <div class="item-top">
        <strong>Program Card</strong>
        <button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button>
    </div>
    <input type="hidden" name="mission_item_ids[]" value="<?php echo e($row['id'] ?? ''); ?>">
    <div class="form-group">
        <label class="required">Title</label>
        <input type="text" name="mission_titles[]" class="form-control <?php echo e($errors->has('mission_titles.' . $index) ? 'is-invalid' : ''); ?>" value="<?php echo e($row['title'] ?? ''); ?>" placeholder="Continuous Quality Improvement">
        <?php if($errors->has('mission_titles.' . $index)): ?>
            <div class="invalid-feedback"><?php echo e($errors->first('mission_titles.' . $index)); ?></div>
        <?php endif; ?>
    </div>
    <div class="form-group mb-0">
        <label class="required">Description</label>
        <textarea name="mission_descriptions[]" rows="4" class="form-control <?php echo e($errors->has('mission_descriptions.' . $index) ? 'is-invalid' : ''); ?>" placeholder="Card description"><?php echo e($row['description'] ?? ''); ?></textarea>
        <?php if($errors->has('mission_descriptions.' . $index)): ?>
            <div class="invalid-feedback"><?php echo e($errors->first('mission_descriptions.' . $index)); ?></div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/quality/mission-row.blade.php ENDPATH**/ ?>