<div class="feature-row border p-3 mb-3">
    <input type="hidden" name="sub_content_id[]" value="<?php echo e($row->id ?? ''); ?>">
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label class="required">Vision title</label>
                <input type="text" name="content_titles[]" value="<?php echo e($row->title ?? ''); ?>"
                    class="form-control <?php echo e($errors->has('content_titles.' . $index) ? 'is-invalid' : ''); ?>">
                <?php $__errorArgs = ['content_titles.' . $index];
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
    <div class="row mt-2">
        <div class="col-md-12">
            <div class="form-group">
                <label class="required">Image</label>
                <div class="image-box image-trigger">
                    <?php if(!empty($row->image)): ?>
                        <img src="<?php echo e(asset($row->image)); ?>" class="image-preview" style="width:200px; display:block;">
                    <?php else: ?>
                        <div class="triangle-placeholder"></div>
                        <img class="image-preview" style="display:none; width:200px;">
                    <?php endif; ?>
                </div>
                <input type="file" name="images[]" accept="image/*"
                    class="d-none image-input <?php echo e($errors->has('images.' . $index) ? 'is-invalid' : ''); ?>">
                <?php $__errorArgs = ['images.' . $index];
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
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label class="required"><?php echo e(trans('cruds.insurance.fields.description')); ?></label>
                <textarea name="content_descriptions[]" rows="2"
                    class="form-control <?php echo e($errors->has('content_descriptions.' . $index) ? 'is-invalid' : ''); ?>"><?php echo e($row->description ?? ''); ?></textarea>
                <?php $__errorArgs = ['content_descriptions.' . $index];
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
    <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">Remove</button>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/vision/content-row.blade.php ENDPATH**/ ?>