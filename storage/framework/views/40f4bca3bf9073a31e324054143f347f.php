<div class="tab-pane fade <?php echo e($activeTab == 'productSection' ? 'show active' : ''); ?>" id="productSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="section-title">Tabs Section</h1>
            <p class="section-copy">Manage the department-specific tabbed section shown on the speciality page.</p>

            <form method="POST" action="<?php echo e(route('admin.Specialities.product.store')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="active_tab" value="productSection">
                <input type="hidden" name="pages_id" value="<?php echo e(old('pages_id', $pageId)); ?>">
                <input type="hidden" name="department_id" value="<?php echo e(old('department_id', $departmentId ?? '')); ?>">
                <input type="hidden" name="product_section_id" value="<?php echo e($productSection->id ?? ''); ?>">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required">Section Title</label>
                            <input type="text" name="product_title"
                                value="<?php echo e(old('product_title', $productSection->title ?? '')); ?>"
                                class="form-control <?php echo e($errors->has('product_title') ? 'is-invalid' : ''); ?>"
                                placeholder="Enter section title">
                            <?php if($errors->has('product_title')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('product_title')); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required">Section Description</label>
                            <textarea name="product_intro" rows="3"
                                class="form-control <?php echo e($errors->has('product_intro') ? 'is-invalid' : ''); ?>"
                                placeholder="Enter section description"><?php echo e(old('product_intro', $productSection->intro_text ?? '')); ?></textarea>
                            <?php if($errors->has('product_intro')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('product_intro')); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php
                    $savedTabs = $productSection ? $productSection->items->where('type', \App\Models\SpacialityProductSectionItem::TYPE_TAB)->values()->map(fn ($tab) => ['heading' => $tab->label, 'content' => $tab->value])->all() : [];
                    $tabRows = old('active_tab') === 'productSection' ? old('tabs', []) : $savedTabs;
                ?>
                <?php $__errorArgs = ['tabs'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <div id="speciality-tabs-wrapper" data-next-index="<?php echo e(count($tabRows) ? max(array_keys($tabRows)) + 1 : 0); ?>">
                    <?php $__currentLoopData = $tabRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('admin.spaciality.partials.tab-row', ['index' => $index, 'tab' => $tab], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <button type="button" id="addSpecialityTab" class="btn btn-primary mb-3">+ Add Tab</button>
                <div class="form-group">
                    <button type="submit" class="btn btn-success">Save Tabs Section</button>
                </div>
            </form>
            <template id="speciality-tab-template">
                <?php echo $__env->make('admin.spaciality.partials.tab-row', ['index' => '__INDEX__', 'tab' => []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </template>
        </div>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/spaciality/partials/product-section-form.blade.php ENDPATH**/ ?>