<?php
    $tabRows = old('tabs', $mediaTabs->toArray());
    $sectionRows = collect(old('sections', $mediaSections->toArray()))
        ->groupBy(fn ($row, $key) => $row['editor_group'] ?? 'section-' . ($row['id'] ?? $key))
        ->map(function ($rows) {
            $group = $rows->first();
            $group['variants'] = $group['variants'] ?? $rows->keyBy('type')->all();
            return $group;
        })->values()->all();
?>
<link rel="stylesheet" href="<?php echo e(asset('css/home-media-admin.css')); ?>">
<script src="<?php echo e(asset('js/home-media-admin.js')); ?>?v=20261102-2" defer></script>
<div class="tab-pane fade <?php echo e($activeTab == 'mediaTabs' ? 'show active' : ''); ?> home-media-editor" id="mediaTabs" role="tabpanel">
    <h1>Tabs</h1>
    <p class="section-copy">Create the tab names shown above the home page blog cards. Rows appear in the order saved. Removing a tab also removes its content groups.</p>
    <?php if($errors->any() && $activeTab == 'mediaTabs'): ?><div class="alert alert-danger"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
    <form action="<?php echo e(route('admin.home.media-tabs.store', $id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="active_tab" value="mediaTabs">
        <div data-media-tabs>
            <?php $__currentLoopData = $tabRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('admin.home.media-tab-row', ['index' => $index, 'tab' => $tab], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button type="button" class="btn btn-secondary" data-media-add-tab>+ Add Tab</button>
        <button class="btn btn-success" type="submit">Save Tabs</button>
    </form>
    <template data-media-tab-template><?php echo $__env->make('admin.home.media-tab-row', ['index' => '__TAB__', 'tab' => []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>
</div>
<div class="tab-pane fade <?php echo e($activeTab == 'mediaBlog' ? 'show active' : ''); ?> home-media-editor" id="mediaBlog" role="tabpanel">
    <h1>Blog Section</h1>
    <p class="section-copy">Choose a home tab, enter its heading, then add Blog, Videos or News rows. Add more content groups to show different content under the same tab.</p>
    <?php if($errors->any() && $activeTab == 'mediaBlog'): ?><div class="alert alert-danger"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
    <?php if($mediaTabs->isEmpty()): ?><div class="alert alert-info">Create and save at least one tab in home 6 before adding content.</div><?php endif; ?>
    <form action="<?php echo e(route('admin.home.media-sections.store', $id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="active_tab" value="mediaBlog">
        <div data-media-sections>
            <?php $__currentLoopData = $sectionRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('admin.home.media-section-row', ['index' => $index, 'section' => $section], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button type="button" class="btn btn-secondary" data-media-add-section <?php if($mediaTabs->isEmpty()): echo 'disabled'; endif; ?>>+ Add Content Group</button>
        <button class="btn btn-success" type="submit" <?php if($mediaTabs->isEmpty()): echo 'disabled'; endif; ?>>Save Blog Section</button>
    </form>
    <template data-media-section-template><?php echo $__env->make('admin.home.media-section-row', ['index' => '__SECTION__', 'section' => []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>
    <?php $__currentLoopData = ['blog', 'video', 'news']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itemType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <template data-media-item-template="<?php echo e($itemType); ?>"><?php echo $__env->make('admin.home.media-item-row', ['index' => '__SECTION__', 'key' => '__ITEM__', 'item' => [], 'type' => $itemType], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/home/media-editor.blade.php ENDPATH**/ ?>