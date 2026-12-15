<div class="tab-pane fade <?php echo e($activeTab == 'clientSection' ? 'show active' : ''); ?>" id="clientSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="section-title">Client Section</h1>
            <p class="section-copy">Add one title and multiple logo images for this speciality page.</p>

            <form method="POST" action="<?php echo e(route('admin.Specialities.client-section.store')); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="active_tab" value="clientSection">
                <input type="hidden" name="pages_id" value="<?php echo e(old('pages_id', $pageId)); ?>">
                <input type="hidden" name="department_id" value="<?php echo e(old('department_id', $departmentId ?? '')); ?>">
                <input type="hidden" name="client_section_id" value="<?php echo e($clientSection->id ?? ''); ?>">

                <div class="form-group mb-4">
                    <label class="required" for="client_title">Title</label>
                    <input type="text" name="client_title" id="client_title"
                        value="<?php echo e(old('client_title', $clientSection->title ?? 'Other Speciality')); ?>"
                        class="form-control <?php echo e($errors->has('client_title') ? 'is-invalid' : ''); ?>"
                        placeholder="Enter section title">
                    <?php if($errors->has('client_title')): ?>
                        <div class="invalid-feedback">
                            <?php echo e($errors->first('client_title')); ?>

                        </div>
                    <?php endif; ?>
                </div>

                <?php
                    $oldClientItemIds = old('client_item_id', []);
                    $oldClientExistingImages = old('client_existing_image', []);
                    $oldClientRowCount = max(count($oldClientItemIds), count($oldClientExistingImages));

                    if ($oldClientRowCount > 0) {
                        $clientRows = collect(range(0, $oldClientRowCount - 1))->map(function ($index) use ($oldClientItemIds, $oldClientExistingImages) {
                            return (object) [
                                'id' => $oldClientItemIds[$index] ?? null,
                                'image' => $oldClientExistingImages[$index] ?? '',
                            ];
                        });
                    } else {
                        $clientRows = isset($clientSection) && $clientSection->items->count()
                            ? $clientSection->items
                            : collect([
                                (object) [
                                    'id' => null,
                                    'image' => '',
                                ],
                            ]);
                    }
                ?>

                <div id="spaciality-client-wrapper">
                    <?php $__currentLoopData = $clientRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="spaciality-client-row p-3 mb-3">
                            <input type="hidden" name="client_item_id[]" value="<?php echo e($row->id ?? ''); ?>">
                            <input type="hidden" name="client_existing_image[]" value="<?php echo e($row->image ?? ''); ?>"
                                class="spaciality-client-existing-image">

                            <div class="form-group">
                                <label class="required">Logo Image</label>
                                <div class="image-box spaciality-client-image-trigger">
                                    <div class="triangle-placeholder"
                                        style="<?php echo e(!empty($row->image) ? 'display:none;' : ''); ?>"></div>
                                    <img src="<?php echo e(!empty($row->image) ? asset($row->image) : ''); ?>" class="image-preview"
                                        style="display:<?php echo e(!empty($row->image) ? 'block' : 'none'); ?>;">
                                </div>
                                <input type="file" name="client_images[]" accept="image/*"
                                    class="d-none spaciality-client-image-input <?php echo e($errors->has('client_images.' . $index) ? 'is-invalid' : ''); ?>">
                                <small class="form-text text-muted d-block mt-2">Click the box to upload a logo image.</small>
                                <?php if($errors->has('client_images.' . $index)): ?>
                                    <div class="invalid-feedback d-block">
                                        <?php echo e($errors->first('client_images.' . $index)); ?>

                                    </div>
                                <?php endif; ?>
                            </div>

                            <button type="button" class="btn btn-danger btn-sm spaciality-client-remove-row mt-3">
                                Remove
                            </button>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <button type="button" id="addSpacialityClientRow" class="btn btn-primary mb-3">
                    + Add Row
                </button>

                <div class="form-group">
                    <button type="submit" class="btn btn-success min-w-200">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/spaciality/partials/client-section-form.blade.php ENDPATH**/ ?>