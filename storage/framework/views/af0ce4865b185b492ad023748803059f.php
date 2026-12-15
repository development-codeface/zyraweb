<div class="feature-row border p-3 mb-3" data-leader-row data-row-index="<?php echo e($index); ?>">
    <input type="hidden" name="leaders[<?php echo e($index); ?>][id]" value="<?php echo e($leader->id ?? ''); ?>">
    <?php $__currentLoopData = ['name' => 'Name', 'designation' => 'Designation', 'description' => 'Description', 'linkedin_url' => 'LinkedIn URL', 'email_url' => 'Email URL (mailto:email@example.com)']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label <?php if(in_array($field, ['name', 'designation', 'description'])): ?> class="required" <?php endif; ?>><?php echo e($label); ?></label>
                    <?php if($field === 'description'): ?>
                        <textarea name="leaders[<?php echo e($index); ?>][<?php echo e($field); ?>]" rows="3"
                            class="form-control <?php echo e($errors->has('leaders.' . $index . '.' . $field) ? 'is-invalid' : ''); ?>"><?php echo e($leader->$field ?? ''); ?></textarea>
                    <?php else: ?>
                        <input type="<?php echo e($field === 'linkedin_url' ? 'url' : 'text'); ?>" name="leaders[<?php echo e($index); ?>][<?php echo e($field); ?>]"
                            value="<?php echo e($leader->$field ?? ''); ?>"
                            class="form-control <?php echo e($errors->has('leaders.' . $index . '.' . $field) ? 'is-invalid' : ''); ?>">
                    <?php endif; ?>
                    <?php $__errorArgs = ['leaders.' . $index . '.' . $field];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <div class="form-group">
        <label class="required">Image</label>
        <div class="image-box image-trigger" style="cursor:pointer;">
            <?php if(!empty($leader->image)): ?>
                <img src="<?php echo e(asset($leader->image)); ?>" class="image-preview" style="width:200px; display:block;">
            <?php else: ?>
                <div class="triangle-placeholder"></div>
                <img class="image-preview" style="display:none; width:200px;">
            <?php endif; ?>
        </div>
        <input type="file" name="leaders[<?php echo e($index); ?>][image]" accept="image/*"
            class="d-none image-input <?php echo e($errors->has('leaders.' . $index . '.image') ? 'is-invalid' : ''); ?>">
        <?php $__errorArgs = ['leaders.' . $index . '.image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/leadership/leader-row.blade.php ENDPATH**/ ?>