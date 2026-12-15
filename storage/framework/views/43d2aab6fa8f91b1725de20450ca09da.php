<?php $__env->startSection('content'); ?>
    <style>
        td .action-buttons {
            display: flex;
            gap: 5px;
        }
    </style>
    <div class="card">
        <div class="card-header">

            <p> <i class="fi fi-br-list mr_15_icc"></i> <?php echo e(trans('cruds.department.title')); ?> <?php echo e(trans('global.list')); ?>

                
            </p>
            <div style="margin-bottom: 10px;" class="row">
                <div class="col-lg-12">
                    <a class="btn btn-success " href="<?php echo e(route('admin.department.create')); ?>">
                        <i class="fi fi-br-plus-small mr_5"></i>
                        <?php echo e(trans('global.add')); ?> <?php echo e(trans('cruds.department.title_singular')); ?>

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
                                <?php echo e(trans('cruds.department.fields.name')); ?>

                            </th>
                            <th>
                                <?php echo e(trans('cruds.department.fields.description')); ?>

                            </th>
                            <th>
                                <i class="fi fi-br-apps-add ictabl"></i>
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($department->name); ?></td>
                                <td><?php echo e($department->description); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a class="btn btn-xs btn-primary"
                                            href="<?php echo e(route('admin.Specialities.create', ['department' => $department->id])); ?>"
                                            title="Edit speciality CMS">
                                            <i class="fi fi-br-pencil"></i>
                                        </a>

                                        
                                        <a class="btn btn-xs btn-info" href="<?php echo e(route('admin.department.edit',$department->id)); ?>">
                                            <!-- <?php echo e(trans('global.edit')); ?>  -->
                                            <i class="fi fi-br-list"></i>
                                        </a>
                                        

                                        
                                        <form action="<?php echo e(route('admin.department.destroy',$department->id)); ?>" method="POST"
                                            onsubmit="return confirm('<?php echo e(trans('global.areYouSure')); ?>');"
                                            style="display: inline-block;">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">

                                            <button input type="submit" class="btn btn-xs btn-danger" value="">
                                                <i class="fi fi-br-trash"></i> </button>
                                        </form>
                                        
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/department/index.blade.php ENDPATH**/ ?>