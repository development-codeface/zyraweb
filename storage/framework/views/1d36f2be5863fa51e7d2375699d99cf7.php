<?php
    $type = $section['type'] ?? 'blog';
    $variants = $section['variants'] ?? [];
?>
<section class="home-media-group" data-media-section data-index="<?php echo e($index); ?>">
    <div class="home-media-row home-media-group-heading"><h3>Content Group</h3><button type="button" class="btn btn-danger" data-media-remove-section>Remove Group</button></div>
    <input type="hidden" name="sections[<?php echo e($index); ?>][id]" value="<?php echo e($section['id'] ?? ''); ?>">
    <input type="hidden" name="sections[<?php echo e($index); ?>][editor_group]" value="<?php echo e($section['editor_group'] ?? ''); ?>">
    <div class="home-media-grid">
        <div class="form-group"><label for="media-<?php echo e($index); ?>-tab">Home Tab <span class="text-danger">*</span></label>
            <select class="form-control" name="sections[<?php echo e($index); ?>][home_media_tab_id]" id="media-<?php echo e($index); ?>-tab" data-media-visible-meta="home_media_tab_id" required>
                <option value="">Select a tab</option>
                <?php $__currentLoopData = $mediaTabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($tab->id); ?>" <?php if(($section['home_media_tab_id'] ?? '') == $tab->id): echo 'selected'; endif; ?>><?php echo e($tab->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="form-group"><label for="media-<?php echo e($index); ?>-title">Title <span class="text-danger">*</span></label><input class="form-control" id="media-<?php echo e($index); ?>-title" name="sections[<?php echo e($index); ?>][title]" value="<?php echo e($section['title'] ?? ''); ?>" data-media-visible-meta="title" maxlength="255" required></div>
        <div class="form-group home-media-wide"><label for="media-<?php echo e($index); ?>-subtitle">Subtitle <span class="text-danger">*</span></label><input class="form-control" id="media-<?php echo e($index); ?>-subtitle" name="sections[<?php echo e($index); ?>][subtitle]" value="<?php echo e($section['subtitle'] ?? ''); ?>" data-media-visible-meta="subtitle" maxlength="255" required></div>
    </div>
    <input type="hidden" name="sections[<?php echo e($index); ?>][type]" value="<?php echo e($type); ?>" data-media-type>
    <div class="home-media-type-tabs" role="tablist" aria-label="Content type">
        <?php $__currentLoopData = ['blog' => 'Blog', 'video' => 'Videos', 'news' => 'News']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button" role="tab" class="<?php echo e($type == $value ? 'active' : ''); ?>" data-media-type-button="<?php echo e($value); ?>" aria-selected="<?php echo e($type == $value ? 'true' : 'false'); ?>" id="media-<?php echo e($index); ?>-<?php echo e($value); ?>-tab" aria-controls="media-<?php echo e($index); ?>-<?php echo e($value); ?>-panel"><?php echo e($label); ?></button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php $__currentLoopData = ['blog', 'video', 'news']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <fieldset data-media-type-panel="<?php echo e($value); ?>" role="tabpanel" id="media-<?php echo e($index); ?>-<?php echo e($value); ?>-panel" aria-labelledby="media-<?php echo e($index); ?>-<?php echo e($value); ?>-tab" <?php if($type != $value): echo 'disabled'; endif; ?> <?php if($type != $value): ?> hidden <?php endif; ?>>
            <input type="hidden" name="sections[<?php echo e($index); ?>][variants][<?php echo e($value); ?>][id]" value="<?php echo e($variants[$value]['id'] ?? ''); ?>">
            <?php $__currentLoopData = ['home_media_tab_id', 'title', 'subtitle']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="sections[<?php echo e($index); ?>][variants][<?php echo e($value); ?>][<?php echo e($field); ?>]" value="<?php echo e($variants[$value][$field] ?? ($type == $value ? ($section[$field] ?? '') : '')); ?>" data-media-meta="<?php echo e($field); ?>">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div data-media-items>
                    <?php $__currentLoopData = $variants[$value]['items'] ?? ($type == $value ? ($section['items'] ?? []) : []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $savedItem = $mediaSections->firstWhere('id', $variants[$value]['id'] ?? $section['id'] ?? null)?->items->firstWhere('id', $item['id'] ?? null);
                            $item = array_merge($savedItem?->toArray() ?? [], $item);
                            if (!empty($item['remove_image'])) $item['image'] = null;
                            if (!empty($item['remove_video'])) $item['video'] = null;
                        ?>
                        <?php echo $__env->make('admin.home.media-item-row', ['key' => $key, 'type' => $value], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <button type="button" class="btn btn-secondary" data-media-add-item="<?php echo e($value); ?>">+ Add <?php echo e($value == 'video' ? 'Video' : ucfirst($value)); ?> Row</button>
        </fieldset>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</section>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/home/media-section-row.blade.php ENDPATH**/ ?>