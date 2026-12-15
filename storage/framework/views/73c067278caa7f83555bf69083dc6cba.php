<div class="feature-row border p-3 mb-3">
    <input type="hidden" name="project_id[]" value="<?php echo e($project->id ?? ''); ?>">
    <?php $__currentLoopData = ['heading' => 'Heading', 'button_text' => 'Category text', 'url' => 'URL']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="form-group">
            <label <?php if($field !== 'url'): ?> class="required" <?php endif; ?>><?php echo e($label); ?></label>
            <input type="text" name="project_<?php echo e($field); ?>[]" value="<?php echo e($project->$field ?? ''); ?>"
                class="form-control <?php echo e($errors->has('project_' . $field . '.' . $index) ? 'is-invalid' : ''); ?>">
            <?php $__errorArgs = ['project_' . $field . '.' . $index];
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
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <div class="form-group">
        <label class="required">Image</label>
        <div class="image-box image-trigger" style="cursor:pointer;">
            <?php if(!empty($project->image)): ?>
                <img src="<?php echo e(asset($project->image)); ?>" class="image-preview" style="width:200px; display:block;">
            <?php else: ?>
                <div class="triangle-placeholder"></div>
                <img class="image-preview" style="display:none; width:200px;">
            <?php endif; ?>
        </div>
        <input type="file" name="project_image[]" accept="image/*"
            class="d-none image-input <?php echo e($errors->has('project_image.' . $index) ? 'is-invalid' : ''); ?>">
        <?php $__errorArgs = ['project_image.' . $index];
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
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/directors/project-row.blade.php ENDPATH**/ ?>