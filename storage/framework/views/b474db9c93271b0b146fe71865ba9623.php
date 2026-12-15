<?php
    if (old('countup_value')) {
        $countupRows = collect(old('countup_value'))->map(function ($value, $index) {
            return (object) [
                'id' => old('countup_id')[$index] ?? '',
                'value' => $value ?? '',
                'label' => old('countup_label')[$index] ?? '',
            ];
        });
    } elseif (isset($countups) && $countups->count()) {
        $countupRows = $countups;
    } else {
        $countupRows = collect(range(1, 4))->map(function () {
            return (object) [
                'id' => '',
                'value' => '',
                'label' => '',
            ];
        });
    }
?>

<h1 class="mb-3">Countup Section</h1>
<hr>
<form method="POST" action="<?php echo e($formAction); ?>">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="active_tab" value="countupSection">
    <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">

    <div id="countup-wrapper">
        <?php $__currentLoopData = $countupRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="feature-row border p-3 mb-3 countup-row">
                <input type="hidden" name="countup_id[]" value="<?php echo e($row->id ?? ''); ?>">

                <div class="form-group">
                    <label class="required">Value</label>
                    <input type="text" name="countup_value[]" value="<?php echo e($row->value ?? ''); ?>"
                        placeholder="Examples: 93, 20M, 8.5X, 100+"
                        class="form-control <?php echo e($errors->has('countup_value.' . $index) ? 'is-invalid' : ''); ?>">
                    <?php if($errors->has('countup_value.' . $index)): ?>
                        <div class="invalid-feedback"><?php echo e($errors->first('countup_value.' . $index)); ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group mt-2">
                    <label class="required">Label</label>
                    <input type="text" name="countup_label[]" value="<?php echo e($row->label ?? ''); ?>"
                        placeholder="Projects Completed."
                        class="form-control <?php echo e($errors->has('countup_label.' . $index) ? 'is-invalid' : ''); ?>">
                    <?php if($errors->has('countup_label.' . $index)): ?>
                        <div class="invalid-feedback"><?php echo e($errors->first('countup_label.' . $index)); ?></div>
                    <?php endif; ?>
                </div>

                <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">
                    Remove
                </button>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <button type="button" id="addCountupRow" class="btn btn-primary mb-3">
        + Add Row
    </button>

    <div class="form-group">
        <button class="btn btn-success min-w-200" type="submit">
            <?php echo e(trans('global.save')); ?>

        </button>
    </div>
</form><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/partials/countup-section.blade.php ENDPATH**/ ?>