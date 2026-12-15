<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>
                <?php echo e(trans('global.create')); ?> <?php echo e(trans('cruds.department.title_singular')); ?> </p>
        </div>
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.department.store')); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="row">
                    <!-- LEFT -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required" for="title"><?php echo e(trans('cruds.department.fields.name')); ?></label>
                            <input class="form-control <?php echo e($errors->has('name') ? 'is-invalid' : ''); ?>" type="text"
                                name="name" placeholder="Enter name" id="name" value="<?php echo e(old('name', '')); ?>">
                            <?php if($errors->has('name')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('name')); ?>

                                </div>
                            <?php endif; ?>
                            <span class="help-block"><?php echo e(trans('cruds.department.fields.name_helper')); ?></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- LEFT -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required" for="description">
                                <?php echo e(trans('cruds.department.fields.description')); ?>

                            </label>

                            <textarea class="form-control <?php echo e($errors->has('description') ? 'is-invalid' : ''); ?>" name="description" id="description"
                                rows="4" placeholder="Enter description"><?php echo e(old('description', '')); ?></textarea>

                            <?php if($errors->has('description')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('description')); ?>

                                </div>
                            <?php endif; ?>

                            <span class="help-block">
                                <?php echo e(trans('cruds.department.fields.name_helper')); ?>

                            </span>
                        </div>
                    </div>
                </div>
                <button class=" btn btn-success min-w-200 " type="submit">
                    <?php echo e(trans('global.save')); ?>

                </button>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/department/create.blade.php ENDPATH**/ ?>