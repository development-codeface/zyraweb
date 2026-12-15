<div class="feature-row border p-3 mb-3">
    <input type="hidden" name="benefit_id[]" value="<?php echo e($benefitRow['id'] ?? ''); ?>">
    <div class="form-group">
        <label class="required">Heading</label>
        <input type="text" name="benefit_heading[]" value="<?php echo e($benefitRow['heading'] ?? ''); ?>"
            class="form-control <?php echo e($errors->has('benefit_heading.' . $index) ? 'is-invalid' : ''); ?>">
        <?php $__errorArgs = ['benefit_heading.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="form-group mt-2">
        <label class="required">Description</label>
        <textarea name="benefit_description[]" rows="3"
            class="form-control <?php echo e($errors->has('benefit_description.' . $index) ? 'is-invalid' : ''); ?>"><?php echo e($benefitRow['description'] ?? ''); ?></textarea>
        <?php $__errorArgs = ['benefit_description.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/opinion/benefit-row.blade.php ENDPATH**/ ?>