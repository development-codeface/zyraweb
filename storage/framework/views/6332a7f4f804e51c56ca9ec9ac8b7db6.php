<div class="tab-pane fade <?php echo e($activeTab == 'planSection' ? 'show active' : ''); ?>" id="planSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="mb-3">Director Section 3</h1>
            <hr>
            <form method="POST" action="<?php echo e(route('admin.directors.plan.store')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="active_tab" value="planSection">
                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                <div class="form-group">
                    <label class="required">Title</label>
                    <input type="text" name="plan_title" class="form-control" value="<?php echo e(old('plan_title', $planSection->title ?? '')); ?>">
                </div>
                <div class="row">
                    <?php $__currentLoopData = ['left' => 'Left column', 'right' => 'Right column']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $side => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="required"><?php echo e($label); ?> heading</label>
                                <input type="text" name="<?php echo e($side); ?>_title" class="form-control"
                                    value="<?php echo e(old($side . '_title', $planSection?->{$side . '_title'} ?? '')); ?>">
                            </div>
                            <?php
                                $items = old('active_tab') === 'planSection'
                                    ? old($side . '_items', [])
                                    : ($planSection?->{$side . '_items'} ?? ['']);
                            ?>
                            <div id="<?php echo e($side); ?>-items-wrapper">
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="feature-row border p-3 mb-3">
                                        <div class="form-group">
                                            <label class="required">Content</label>
                                            <input type="text" name="<?php echo e($side); ?>_items[]" class="form-control" value="<?php echo e($item); ?>">
                                        </div>
                                        <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <button type="button" class="btn btn-primary mb-3" data-add-director-row="<?php echo e($side); ?>-items-wrapper" data-template="<?php echo e($side); ?>-item-template">+ Add Row</button>
                            <template id="<?php echo e($side); ?>-item-template">
                                <div class="feature-row border p-3 mb-3">
                                    <div class="form-group">
                                        <label class="required">Content</label>
                                        <input type="text" name="<?php echo e($side); ?>_items[]" class="form-control">
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
                                </div>
                            </template>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="form-group">
                    <button class="btn btn-success min-w-200" type="submit"><?php echo e(trans('global.save')); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="tab-pane fade <?php echo e($activeTab == 'projectSection' ? 'show active' : ''); ?>" id="projectSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="mb-3">Director Section 4</h1>
            <hr>
            <form method="POST" action="<?php echo e(route('admin.directors.project.store')); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="active_tab" value="projectSection">
                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                <div class="form-group">
                    <label class="required">Title</label>
                    <input type="text" name="project_title" class="form-control" value="<?php echo e(old('project_title', $projectSection->title ?? '')); ?>">
                </div>
                <div class="form-group">
                    <label class="required">Sub title</label>
                    <textarea name="project_sub_title" class="form-control" rows="3"><?php echo e(old('project_sub_title', $projectSection->sub_title ?? '')); ?></textarea>
                </div>
                <?php
                    $projects = $projectSection?->projects ?? collect();
                    if (old('active_tab') === 'projectSection') {
                        $projects = collect(old('project_heading', []))->map(function ($heading, $key) use ($projects) {
                            $saved = $projects->firstWhere('id', old('project_id.' . $key));
                            return (object) [
                                'id' => old('project_id.' . $key), 'heading' => $heading,
                                'button_text' => old('project_button_text.' . $key),
                                'url' => old('project_url.' . $key), 'image' => $saved?->image,
                            ];
                        });
                    } elseif (!$projectSection) {
                        $projects = collect([null]);
                    }
                ?>
                <div id="project-wrapper">
                    <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('admin.directors.project-row', ['project' => $project, 'index' => $index], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <button type="button" class="btn btn-primary mb-3" data-add-director-row="project-wrapper" data-template="project-row-template">+ Add Row</button>
                <div class="form-group">
                    <button class="btn btn-success min-w-200" type="submit"><?php echo e(trans('global.save')); ?></button>
                </div>
            </form>
            <template id="project-row-template">
                <?php echo $__env->make('admin.directors.project-row', ['project' => null, 'index' => 'new'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </template>
        </div>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/directors/sections.blade.php ENDPATH**/ ?>