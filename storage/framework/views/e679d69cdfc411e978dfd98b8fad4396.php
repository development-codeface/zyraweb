<div class="tab-pane fade <?php echo e($activeTab == 'blogSection' ? 'show active' : ''); ?>" id="blogSection" role="tabpanel">
    <form method="POST" action="<?php echo e(route('admin.Specialities.blog.store')); ?>">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="active_tab" value="blogSection">
        <input type="hidden" name="pages_id" value="<?php echo e($pageId); ?>">
        <input type="hidden" name="department_id" value="<?php echo e($departmentId); ?>">
        <div class="form-group">
            <label class="required" for="blog_section_title">Section Title</label>
            <input type="text" name="blog_section_title" id="blog_section_title" value="<?php echo e(old('blog_section_title', $blogSection->title ?? '')); ?>"
                class="form-control <?php $__errorArgs = ['blog_section_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter section title" required>
            <?php $__errorArgs = ['blog_section_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <?php
            $savedBlogIds = $blogSection ? $blogSection->blogs->modelKeys() : [];
            $selectedBlogIds = old('active_tab') === 'blogSection' ? old('selected_blog_ids', []) : $savedBlogIds;
        ?>
        <?php $__errorArgs = ['selected_blog_ids'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <div id="blog-wrapper">
            <?php $__currentLoopData = $selectedBlogIds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $selectedId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('admin.spaciality.partials.blog-row', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button type="button" id="addBlogRow" class="btn btn-primary mb-3">+ Add Blog Row</button>
        <div class="form-group"><button type="submit" class="btn btn-success">Save Blog Section</button></div>
    </form>
    <template id="speciality-blog-template">
        <?php echo $__env->make('admin.spaciality.partials.blog-row', ['index' => '__INDEX__', 'selectedId' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </template>
</div>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/spaciality/partials/blog-section-form.blade.php ENDPATH**/ ?>