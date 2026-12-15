<div class="feature-row border p-3 mb-3">
    <input type="hidden" name="blog_id[]" value="<?php echo e($blog->id ?? ''); ?>">
    <?php $__currentLoopData = ['heading' => 'Heading', 'designation' => 'Designation', 'text' => 'Text', 'linkedin_text' => 'LinkedIn text', 'linkedin_url' => 'LinkedIn URL', 'email_text' => 'Email text', 'email_url' => 'Email URL (mailto:email@example.com)']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label <?php if(in_array($field, ['heading', 'designation', 'text'])): ?> class="required" <?php endif; ?>><?php echo e($label); ?></label>
                    <input type="<?php echo e($field === 'linkedin_url' ? 'url' : 'text'); ?>" name="<?php echo e($field); ?>[]"
                        value="<?php echo e($blog->$field ?? ''); ?>"
                        class="form-control <?php echo e($errors->has($field . '.' . $index) ? 'is-invalid' : ''); ?>">
                    <?php $__errorArgs = [$field . '.' . $index];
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
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label class="required">Image</label>
                <div class="image-box image-trigger" style="cursor:pointer;">
                    <?php if(!empty($blog->image)): ?>
                        <img src="<?php echo e(asset($blog->image)); ?>" class="image-preview" style="width:200px; display:block;">
                    <?php else: ?>
                        <div class="triangle-placeholder"></div>
                        <img class="image-preview" style="display:none; width:200px;">
                    <?php endif; ?>
                </div>
                <input type="file" name="blog_image[]" accept="image/*"
                    class="d-none image-input <?php echo e($errors->has('blog_image.' . $index) ? 'is-invalid' : ''); ?>">
                <?php $__errorArgs = ['blog_image.' . $index];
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
        </div>
    </div>
    <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/directors/blog-row.blade.php ENDPATH**/ ?>