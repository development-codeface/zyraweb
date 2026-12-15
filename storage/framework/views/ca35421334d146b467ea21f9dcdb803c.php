<div class="feature-row border p-3 mb-3">
    <input type="hidden" name="content_id[]" value="<?php echo e($row['id'] ?? ''); ?>">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="required">Title</label>
                <input type="text" name="mid_title[]" value="<?php echo e($row['mid_title'] ?? ''); ?>"
                    class="form-control <?php echo e($errors->has('mid_title.' . $index) ? 'is-invalid' : ''); ?>">
                <?php $__errorArgs = ['mid_title.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="required">Job Type</label>
                <input type="text" name="job_type[]" value="<?php echo e($row['job_type'] ?? ''); ?>"
                    class="form-control <?php echo e($errors->has('job_type.' . $index) ? 'is-invalid' : ''); ?>">
                <?php $__errorArgs = ['job_type.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-6">
            <div class="form-group">
                <label>Work Mode</label>
                <input type="text" name="work_mode[]" value="<?php echo e($row['work_mode'] ?? ''); ?>"
                    class="form-control <?php echo e($errors->has('work_mode.' . $index) ? 'is-invalid' : ''); ?>">
                <?php $__errorArgs = ['work_mode.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Experience</label>
                <input type="text" name="experience[]" value="<?php echo e($row['experience'] ?? ''); ?>"
                    class="form-control <?php echo e($errors->has('experience.' . $index) ? 'is-invalid' : ''); ?>">
                <?php $__errorArgs = ['experience.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-12">
            <div class="form-group">
                <label>Urgent Tag Text (optional)</label>
                <input type="text" name="urgent_label[]" value="<?php echo e($row['urgent_label'] ?? ''); ?>"
                    class="form-control <?php echo e($errors->has('urgent_label.' . $index) ? 'is-invalid' : ''); ?>">
                <?php $__errorArgs = ['urgent_label.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-12">
            <div class="form-group">
                <label class="required">Description</label>
                <textarea name="job_description[]" rows="4"
                    class="form-control <?php echo e($errors->has('job_description.' . $index) ? 'is-invalid' : ''); ?>"><?php echo e($row['job_description'] ?? ''); ?></textarea>
                <?php $__errorArgs = ['job_description.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-6">
            <div class="form-group">
                <label class="required">Button Text</label>
                <input type="text" name="job_button_text[]" value="<?php echo e($row['job_button_text'] ?? ''); ?>"
                    class="form-control <?php echo e($errors->has('job_button_text.' . $index) ? 'is-invalid' : ''); ?>">
                <?php $__errorArgs = ['job_button_text.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="required">Button URL</label>
                <input type="text" name="job_button_link[]" value="<?php echo e($row['job_button_link'] ?? ''); ?>"
                    placeholder="https://example.com, /apply, #form, or mailto:careers@example.com"
                    class="form-control <?php echo e($errors->has('job_button_link.' . $index) ? 'is-invalid' : ''); ?>">
                <?php $__errorArgs = ['job_button_link.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
    </div>
    <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">Remove</button>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/career/content-row.blade.php ENDPATH**/ ?>