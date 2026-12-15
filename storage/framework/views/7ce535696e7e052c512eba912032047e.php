<?php
    $additionalSections = \Illuminate\Support\Facades\Schema::hasTable('page_additional_sections')
        ? \App\Models\PageAdditionalSection::where('pages_id', $pageId)->get()->keyBy('kind')
        : collect();
    $additionalActiveTab = old('active_tab', session('active_tab', ''));
?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/cms-additional-sections-admin.css')); ?>">
<?php $__currentLoopData = ['commitment' => 'Additional Content', 'faq' => 'Additional FAQ']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kind => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $extraSection = $additionalSections->get($kind);
        $useAdditionalOld = old('additional_kind') === $kind;
        $additionalValue = fn ($key, $default = '') => $useAdditionalOld ? old($key, $default) : $default;
        $additionalRows = $additionalValue('items', $extraSection?->items ?? []);
        $additionalRows = count($additionalRows ?? []) ? $additionalRows : [['title' => '', 'description' => '']];
    ?>
    <div class="tab-pane fade cms-additional-pane <?php echo e($additionalActiveTab === 'additional-' . $kind ? 'show active' : ''); ?>"
        id="additional-<?php echo e($kind); ?>" role="tabpanel" data-additional-pane data-label="<?php echo e($label); ?>">
        <div class="editor-section-head cms-section-head">
            <h2 class="editor-section-title"><?php echo e($label); ?> Section</h2>
            <p>Optional. Only saved content appears on this page. Remove all items and save to hide this section.</p>
        </div>
        <?php if($useAdditionalOld && $errors->any()): ?>
            <div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
        <?php endif; ?>
        <form class="cms-builder-form-shell" method="POST" enctype="multipart/form-data"
            action="<?php echo e(route('admin.pages.additional-sections.store', ['page' => $pageId, 'kind' => $kind])); ?>" data-additional-form>
            <?php echo csrf_field(); ?>
            <input type="hidden" name="active_tab" value="additional-<?php echo e($kind); ?>">
            <input type="hidden" name="additional_kind" value="<?php echo e($kind); ?>">
            <?php if($kind === 'faq'): ?>
                <div class="form-group">
                    <label for="additional-faq-badge">Section Label</label>
                    <input id="additional-faq-badge" name="badge" class="form-control" maxlength="255" value="<?php echo e($additionalValue('badge', $extraSection?->badge)); ?>">
                </div>
                <div class="form-group">
                    <label for="additional-faq-heading">Section Title</label>
                    <input id="additional-faq-heading" name="section_title" class="form-control" maxlength="255" value="<?php echo e($additionalValue('section_title', $extraSection?->title)); ?>">
                </div>
                <div class="form-group">
                    <label for="additional-faq-introduction">Section Description</label>
                    <textarea id="additional-faq-introduction" name="section_description" class="form-control" rows="4" data-additional-editor="description"><?php echo e($additionalValue('section_description', $extraSection?->description)); ?></textarea>
                </div>
            <?php endif; ?>
            <?php
                $additionalRemoveImage = (bool) $additionalValue('remove_image', false);
                $additionalImage = !$additionalRemoveImage && $extraSection?->image ? asset($extraSection->image) : null;
            ?>
            <div class="form-group cms-additional-image-upload">
                <label for="additional-<?php echo e($kind); ?>-image">Section Image (one image)</label>
                <button type="button" class="image-box" data-additional-image-trigger aria-label="Choose section image" aria-controls="additional-<?php echo e($kind); ?>-image">
                    <span class="triangle-placeholder" data-additional-image-placeholder <?php if($additionalImage): ?> hidden <?php endif; ?> aria-hidden="true"></span>
                    <img <?php if($additionalImage): ?> src="<?php echo e($additionalImage); ?>" <?php else: ?> hidden <?php endif; ?> alt="Section image preview" data-additional-preview>
                </button>
                <input id="additional-<?php echo e($kind); ?>-image" name="image" type="file" class="d-none" accept="image/jpeg,image/png,image/webp" data-additional-image>
                <input type="hidden" name="remove_image" value="<?php echo e($additionalRemoveImage ? 1 : 0); ?>" data-additional-image-remove-flag>
                <button type="button" class="btn btn-danger btn-sm mt-2" data-additional-image-remove <?php if(!$additionalImage): ?> hidden <?php endif; ?>>Remove Image</button>
                <small class="form-text text-muted">JPG, PNG or WebP, up to 4 MB. Leave empty to keep the saved image.</small>
            </div>
            <div data-additional-rows>
                <?php $__currentLoopData = $additionalRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rowIndex => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('admin.partials.additional-section-row', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <template data-additional-template>
                <?php echo $__env->make('admin.partials.additional-section-row', ['rowIndex' => '__INDEX__', 'row' => []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </template>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <button type="button" class="btn btn-info" data-additional-add>Add <?php echo e($kind === 'faq' ? 'FAQ' : 'Content'); ?> Item</button>
                <button type="submit" class="btn btn-success">Save <?php echo e($label); ?></button>
            </div>
        </form>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<script src="<?php echo e(asset('assets/js/cms-additional-sections-admin.js')); ?>"></script>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/partials/additional-sections.blade.php ENDPATH**/ ?>