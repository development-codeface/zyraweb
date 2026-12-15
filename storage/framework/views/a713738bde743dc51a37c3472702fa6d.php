<div class="feature-row border p-3 mb-3">
    <input type="hidden" name="section_id[]" value="<?php echo e($row->id ?? ''); ?>">
    <?php $__currentLoopData = ['icons' => ['icon', 'Icon'], 'headings' => ['heading', 'Heading'], 'descriptions' => ['description', 'Description']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => [$property, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="required"><?php echo e($label); ?></label>
                    <?php if($field === 'descriptions'): ?>
                        <textarea name="section_<?php echo e($field); ?>[]" rows="2"
                            class="form-control <?php echo e($errors->has('section_' . $field . '.' . $index) ? 'is-invalid' : ''); ?>"><?php echo e($row->$property ?? ''); ?></textarea>
                    <?php else: ?>
                        <input type="text" name="section_<?php echo e($field); ?>[]" value="<?php echo e($row->$property ?? ''); ?>"
                            class="form-control <?php echo e($errors->has('section_' . $field . '.' . $index) ? 'is-invalid' : ''); ?>"
                            placeholder="<?php echo e($field === 'icons' ? 'Enter icon class (e.g. fa fa-user)' : 'Enter heading'); ?>">
                    <?php endif; ?>
                    <?php $__errorArgs = ['section_' . $field . '.' . $index];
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
    <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">Remove</button>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/vision/section-row.blade.php ENDPATH**/ ?>