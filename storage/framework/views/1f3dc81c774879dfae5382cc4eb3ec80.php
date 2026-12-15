<div class="tab-pane fade <?php echo e($activeTab == 'projectSection' ? 'show active' : ''); ?>" id="projectSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="mb-3">Vision Section 4</h1>
            <hr>
            <form method="POST" action="<?php echo e(route('admin.our-vision.project.store')); ?>" enctype="multipart/form-data">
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
                        <?php echo $__env->make('admin.vision.project-row', ['project' => $project, 'index' => $index], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <button type="button" class="btn btn-primary mb-3" data-add-vision-row="project-wrapper" data-template="project-row-template">+ Add Row</button>
                <div class="form-group">
                    <button class="btn btn-success min-w-200" type="submit"><?php echo e(trans('global.save')); ?></button>
                </div>
            </form>
            <template id="project-row-template">
                <?php echo $__env->make('admin.vision.project-row', ['project' => null, 'index' => 'new'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </template>
        </div>
    </div>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/vision/project-section.blade.php ENDPATH**/ ?>