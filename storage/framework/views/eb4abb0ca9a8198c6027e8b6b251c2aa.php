<div class="tab-pane fade <?php echo e($activeTab == 'requestSection' ? 'show active' : ''); ?>" id="requestSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="mb-3">Request Section</h1>
            <hr>
            <div class="section-item border p-3 mb-3">
                <form method="POST" action="<?php echo e(route('admin.second-opinion.request-section.store')); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="active_tab" value="requestSection">
                    <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                    <?php echo $__env->make('admin.opinion.text-field', ['fieldName' => 'request_subtitle', 'fieldLabel' => 'Subheading', 'fieldValue' => $requestSection->subtitle ?? ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('admin.opinion.text-field', ['fieldName' => 'request_heading', 'fieldLabel' => 'Heading', 'fieldValue' => $requestSection->heading ?? ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('admin.opinion.text-field', ['fieldName' => 'request_description', 'fieldLabel' => 'Description', 'fieldValue' => $requestSection->description ?? '', 'multiline' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('admin.opinion.text-field', ['fieldName' => 'request_help_heading', 'fieldLabel' => 'Assistance Heading', 'fieldValue' => $requestSection->help_heading ?? ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('admin.opinion.text-field', ['fieldName' => 'request_help_description', 'fieldLabel' => 'Assistance Description', 'fieldValue' => $requestSection->help_description ?? '', 'multiline' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('admin.opinion.text-field', ['fieldName' => 'request_button_text', 'fieldLabel' => 'Button Text', 'fieldValue' => $requestSection->button_text ?? ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('admin.opinion.text-field', ['fieldName' => 'request_button_link', 'fieldLabel' => 'Button URL', 'fieldValue' => $requestSection->button_link ?? ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <div class="form-group">
                        <button class="btn btn-success min-w-200" type="submit"><?php echo e(trans('global.save')); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/opinion/request-section.blade.php ENDPATH**/ ?>