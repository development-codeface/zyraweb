<div class="tab-pane fade <?php echo e($activeTab == 'benefitSection' ? 'show active' : ''); ?>" id="benefitSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="mb-3">Why Second Opinion</h1>
            <hr>
            <div class="section-item border p-3 mb-3">
                <form method="POST" action="<?php echo e(route('admin.second-opinion.benefit.store')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="active_tab" value="benefitSection">
                    <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                    <?php echo $__env->make('admin.opinion.text-field', ['fieldName' => 'benefit_section_heading', 'fieldLabel' => 'Section Heading', 'fieldValue' => $benefitSection->heading ?? ''], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <div class="form-group">
                        <label for="benefit_image">Image</label>
                        <div class="image-box" onclick="document.getElementById('benefit_image').click();">
                            <div class="triangle-placeholder" id="benefitImagePlaceholder" <?php if($benefitSection?->image): ?> style="display:none;" <?php endif; ?>></div>
                            <img id="benefitImagePreview" src="<?php echo e($benefitSection?->image ? asset($benefitSection->image) : ''); ?>"
                                style="<?php echo e($benefitSection?->image ? 'width:100%; display:block;' : 'display:none;'); ?>" alt="">
                        </div>
                        <input type="file" name="benefit_image" id="benefit_image" accept="image/jpeg,image/png,image/webp"
                            class="d-none <?php echo e($errors->has('benefit_image') ? 'is-invalid' : ''); ?>" onchange="previewOpinionBenefitImage(this)">
                        <?php $__errorArgs = ['benefit_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <?php echo $__env->make('admin.opinion.text-field', ['fieldName' => 'benefit_image_alt', 'fieldLabel' => 'Image Description', 'fieldValue' => $benefitSection->image_alt ?? '', 'required' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php
                        if (is_array(old('benefit_heading'))) {
                            $benefitRows = collect(old('benefit_heading'))->map(function ($heading, $index) {
                                return [
                                    'id' => old('benefit_id')[$index] ?? '',
                                    'heading' => $heading,
                                    'description' => old('benefit_description')[$index] ?? '',
                                ];
                            });
                        } else {
                            $benefitRows = $benefitSection?->benefits->map(fn ($benefit) => $benefit->toArray()) ?? collect();
                            if ($benefitRows->isEmpty()) {
                                $benefitRows = collect([[]]);
                            }
                        }
                    ?>
                    <div id="benefit-wrapper">
                        <?php $__currentLoopData = $benefitRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $benefitRow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('admin.opinion.benefit-row', ['benefitRow' => $benefitRow, 'index' => $index], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <template id="benefit-row-template">
                        <?php echo $__env->make('admin.opinion.benefit-row', ['benefitRow' => [], 'index' => '__new__'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </template>
                    <button type="button" id="addBenefitRow" class="btn btn-primary mb-3">+ Add Row</button>
                    <div class="form-group">
                        <button class="btn btn-success min-w-200" type="submit"><?php echo e(trans('global.save')); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/opinion/benefit-section.blade.php ENDPATH**/ ?>