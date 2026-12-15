<div class="feature-row border p-3 mb-3" data-speciality-tab-row>
    <div class="form-group">
        <label class="required" for="speciality-heading-<?php echo e($index); ?>">Tab Heading</label>
        <input type="text" id="speciality-heading-<?php echo e($index); ?>" name="tabs[<?php echo e($index); ?>][heading]" value="<?php echo e($tab['heading'] ?? ''); ?>"
            class="form-control <?php $__errorArgs = ['tabs.' . $index . '.heading'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
        <?php $__errorArgs = ['tabs.' . $index . '.heading'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="form-group mt-2">
        <label for="speciality-content-<?php echo e($index); ?>">Tab Content</label>
        <textarea id="speciality-content-<?php echo e($index); ?>" name="tabs[<?php echo e($index); ?>][content]" rows="8"
            class="form-control speciality-tab-editor <?php $__errorArgs = ['tabs.' . $index . '.content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e($tab['content'] ?? ''); ?></textarea>
        <?php $__errorArgs = ['tabs.' . $index . '.content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <button type="button" class="btn btn-danger btn-sm" data-remove-speciality-tab>Remove</button>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/spaciality/partials/tab-row.blade.php ENDPATH**/ ?>