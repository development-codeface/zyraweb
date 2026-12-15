<div class="home-media-row" data-media-tab data-index="<?php echo e($index); ?>">
    <input type="hidden" name="tabs[<?php echo e($index); ?>][id]" value="<?php echo e($tab['id'] ?? ''); ?>">
    <div class="form-group flex-grow-1">
        <label for="home-tab-<?php echo e($index); ?>">Tab Name <span class="text-danger">*</span></label>
        <input class="form-control" id="home-tab-<?php echo e($index); ?>" name="tabs[<?php echo e($index); ?>][name]" value="<?php echo e($tab['name'] ?? ''); ?>" maxlength="255" required>
    </div>
    <button type="button" class="btn btn-danger" data-media-remove-tab>Remove Row</button>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/home/media-tab-row.blade.php ENDPATH**/ ?>