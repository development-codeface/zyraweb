<?php $__env->startSection('content'); ?>
    <style>
        td .action-buttons {
            display: flex;
            gap: 5px;
        }
    </style>
    <div class="card">
        <div class="card-header">

            <p> <i class="fi fi-br-list mr_15_icc"></i> <?php echo e(trans('cruds.cms.title')); ?> <?php echo e(trans('global.list')); ?>

                
            </p>
            <div style="margin-bottom: 10px;" class="row">
                <div class="col-lg-12">
                    <a class="btn btn-success " href="<?php echo e(route('admin.pages.create')); ?>">
                        <i class="fi fi-br-plus-small mr_5"></i>
                        <?php echo e(trans('global.add')); ?> <?php echo e(trans('cruds.cms.pages')); ?>

                    </a>
                </div>
            </div>
            
        </div>
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fi fi-br-check mr-1"></i>
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-User">
                    <thead>
                        <tr>
                            <th>
                                <?php echo e(trans('cruds.cms.fields.title')); ?>

                            </th>
                            <th>
                                <i class="fi fi-br-apps-add ictabl"></i>
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($page->title); ?></td>
                                <td>
                                    <div class="action-buttons">

                                        
                                        <a class="btn btn-xs btn-info" href="<?php echo e(route('admin.pages.edit', $page->id)); ?>">
                                            <!-- <?php echo e(trans('global.edit')); ?>  -->
                                            <i class="fi fi-br-list"></i>
                                        </a>
                                        

                                        
                                        <form action="<?php echo e(route('admin.pages.destroy', $page->id)); ?>" method="POST"
                                            onsubmit="return confirm('<?php echo e(trans('global.areYouSure')); ?>');"
                                            style="display: inline-block;">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">

                                            <button input type="submit" class="btn btn-xs btn-danger" value="">
                                                <i class="fi fi-br-trash"></i> </button>
                                        </form>
                                        <?php if($page->adminBuilderUrl()): ?>
                                            <a class="btn btn-xs btn-info" href="<?php echo e($page->adminBuilderUrl()); ?>">
                                                <i class="fi fi-br-pencil"></i>
                                            </a>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-xs btn-secondary" disabled
                                                title="<?php echo e($page->isDepartmentScoped() ? 'Manage speciality from the department list' : 'No content builder route for this page slug'); ?>">
                                                <i class="fi fi-br-pencil"></i>
                                            </button>
                                        <?php endif; ?>

                                        

                                        
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
    <?php echo \Illuminate\View\Factory::parentPlaceholder('scripts'); ?>
    <script src="<?php echo e(asset('css/vendor/global/global.min.js')); ?>"></script>
    <script>
        setTimeout(() => {
            let alert = document.querySelector('.alert-success');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
            }
        }, 3000);
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/pages/index.blade.php ENDPATH**/ ?>