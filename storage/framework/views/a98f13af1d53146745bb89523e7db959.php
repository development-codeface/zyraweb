<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('admin.blog.partials.assets', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="card blog-admin">
        <div class="card-header">
            <div class="blog-header-copy"><p><i class="fi fi-br-list mr_15_icc"></i>Post List</p><small>Manage the articles published on your blog.</small></div>
            <a class="btn btn-success" href="<?php echo e(route('admin.blog.post.create')); ?>"><i class="fi fi-br-plus-small"></i>Add Post</a>
        </div>
        <div class="card-body">
            <?php if(session('success')): ?><div class="alert alert-success blog-success-alert" role="alert"><?php echo e(session('success')); ?></div><?php endif; ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" data-blog-table>
                    <thead><tr><th>ID</th><th>Category</th><th>Image</th><th>Title</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $blog; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr data-blog-record>
                                <td><?php echo e($value->id); ?></td>
                                <td><?php echo e($value->category?->name); ?></td>
                                <td><?php if($value->image): ?><img src="<?php echo e(asset($value->image)); ?>" class="blog-list-image" alt="<?php echo e($value->title); ?>"><?php endif; ?></td>
                                <td><?php echo e($value->title); ?></td>
                                <td><div class="action-buttons">
                                    <a class="btn btn-info" href="<?php echo e(route('admin.blog.post.edit', $value->id)); ?>">Edit</a>
                                    <a class="btn btn-secondary" href="<?php echo e($value->frontendUrl()); ?>" target="_blank" rel="noopener">View</a>
                                    <form action="<?php echo e(route('admin.blog.post.destroy', $value->id)); ?>" method="POST" data-blog-confirm="<?php echo e(trans('global.areYouSure')); ?>">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5" class="blog-empty">No posts yet. Add your first blog post to get started.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/blog/index.blade.php ENDPATH**/ ?>