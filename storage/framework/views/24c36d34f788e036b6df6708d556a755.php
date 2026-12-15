<div class="repeatable-item stat-row">
    <div class="item-top">
        <strong>Metric Card</strong>
        <button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button>
    </div>
    <input type="hidden" name="stat_item_ids[]" value="<?php echo e($row['id'] ?? ''); ?>">
    <div class="row">
        <div class="col-md-4"><div class="form-group"><label class="required">Metric Title</label><input type="text" name="stat_titles[]" class="form-control <?php echo e($errors->has('stat_titles.' . $index) ? 'is-invalid' : ''); ?>" value="<?php echo e($row['title'] ?? ''); ?>" placeholder="Hospital Infection Rate"><?php if($errors->has('stat_titles.' . $index)): ?><div class="invalid-feedback"><?php echo e($errors->first('stat_titles.' . $index)); ?></div><?php endif; ?></div></div>
        <div class="col-md-4"><div class="form-group"><label class="required">Value</label><input type="text" name="stat_values[]" class="form-control <?php echo e($errors->has('stat_values.' . $index) ? 'is-invalid' : ''); ?>" value="<?php echo e($row['value'] ?? ''); ?>" placeholder="1.2%"><?php if($errors->has('stat_values.' . $index)): ?><div class="invalid-feedback"><?php echo e($errors->first('stat_values.' . $index)); ?></div><?php endif; ?></div></div>
        <div class="col-md-4"><div class="form-group mb-0"><label class="required">Benchmark Text</label><input type="text" name="stat_benchmarks[]" class="form-control <?php echo e($errors->has('stat_benchmarks.' . $index) ? 'is-invalid' : ''); ?>" value="<?php echo e($row['benchmark'] ?? ''); ?>" placeholder="Industry avg: 2.5%"><?php if($errors->has('stat_benchmarks.' . $index)): ?><div class="invalid-feedback"><?php echo e($errors->first('stat_benchmarks.' . $index)); ?></div><?php endif; ?></div></div>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/quality/stat-row.blade.php ENDPATH**/ ?>