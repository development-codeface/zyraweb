<div class="form-group">
    <label class="<?php echo e(($required ?? true) ? 'required' : ''); ?>" for="<?php echo e($fieldName); ?>"><?php echo e($fieldLabel); ?></label>
    <?php if($multiline ?? false): ?>
        <textarea name="<?php echo e($fieldName); ?>" id="<?php echo e($fieldName); ?>" rows="4"
            class="form-control <?php echo e($errors->has($fieldName) ? 'is-invalid' : ''); ?>"><?php echo e(old($fieldName, $fieldValue ?? '')); ?></textarea>
    <?php else: ?>
        <input type="text" name="<?php echo e($fieldName); ?>" id="<?php echo e($fieldName); ?>"
            value="<?php echo e(old($fieldName, $fieldValue ?? '')); ?>"
            class="form-control <?php echo e($errors->has($fieldName) ? 'is-invalid' : ''); ?>">
    <?php endif; ?>
    <?php $__errorArgs = [$fieldName];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/opinion/text-field.blade.php ENDPATH**/ ?>