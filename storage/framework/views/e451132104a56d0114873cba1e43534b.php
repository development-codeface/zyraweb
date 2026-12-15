<?php $__env->startSection('content'); ?>
    <style>
        .image-box {
            width: 180px;
            height: 220px;
            border: 1px dashed #c7c7c7;
            cursor: pointer;
            position: relative;
            background: #fafafa;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }

        .triangle-placeholder {
            width: 0;
            height: 0;
            border-left: 25px solid transparent;
            border-right: 25px solid transparent;
            border-bottom: 40px solid #b5b5b5;
        }

        .image-box img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>
                <?php echo e(__('Edit')); ?><?php echo e(trans('cruds.doctor.title_singular')); ?> </p>
        </div>
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.doctor.update', $edit->id)); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                 <?php echo method_field('PUT'); ?>
                <div class="row">
                    <!-- LEFT -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required" for="name"><?php echo e(trans('cruds.doctor.fields.name')); ?></label>
                            <input class="form-control <?php echo e($errors->has('name') ? 'is-invalid' : ''); ?>" type="text"
                                name="name" value="<?php echo e(old('name', $edit->name)); ?>">
                            <?php if($errors->has('name')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('name')); ?>

                                </div>
                            <?php endif; ?>
                            <span class="help-block"><?php echo e(trans('cruds.doctor.fields.name_helper')); ?></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- LEFT -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required" for="description">
                                <?php echo e(trans('cruds.doctor.fields.description')); ?>

                            </label>
                            <textarea class="form-control <?php echo e($errors->has('description') ? 'is-invalid' : ''); ?>" name="description" rows="4"><?php echo e(old('description', $edit->description)); ?></textarea>
                            <?php if($errors->has('description')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('description')); ?>

                                </div>
                            <?php endif; ?>

                            <span class="help-block">
                                <?php echo e(trans('cruds.doctor.fields.name_helper')); ?>

                            </span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- LEFT -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required" for="name"><?php echo e(trans('cruds.doctor.fields.designation')); ?></label>
                            <input class="form-control <?php echo e($errors->has('designation') ? 'is-invalid' : ''); ?>"
                                type="text" name="designation" value="<?php echo e(old('designation', $edit->designation)); ?>">

                            <?php if($errors->has('designation')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('designation')); ?>

                                </div>
                            <?php endif; ?>
                            <span class="help-block"><?php echo e(trans('cruds.doctor.fields.name_helper')); ?></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input class="form-control <?php echo e($errors->has('phone') ? 'is-invalid' : ''); ?>" type="text"
                                name="phone" id="phone" value="<?php echo e(old('phone', $edit->phone)); ?>">
                            <?php if($errors->has('phone')): ?>
                                <div class="invalid-feedback"><?php echo e($errors->first('phone')); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input class="form-control <?php echo e($errors->has('email') ? 'is-invalid' : ''); ?>" type="email"
                                name="email" id="email" value="<?php echo e(old('email', $edit->email)); ?>">
                            <?php if($errors->has('email')): ?>
                                <div class="invalid-feedback"><?php echo e($errors->first('email')); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="expertise">Area of Expertise</label>
                            <textarea class="form-control <?php echo e($errors->has('expertise') ? 'is-invalid' : ''); ?>" name="expertise"
                                id="expertise" rows="4"><?php echo e(old('expertise', $edit->expertise)); ?></textarea>
                            <?php if($errors->has('expertise')): ?>
                                <div class="invalid-feedback"><?php echo e($errors->first('expertise')); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="languages">Languages</label>
                            <input class="form-control <?php echo e($errors->has('languages') ? 'is-invalid' : ''); ?>" type="text"
                                name="languages" id="languages" placeholder="English, Hindi"
                                value="<?php echo e(old('languages', $edit->languages)); ?>">
                            <?php if($errors->has('languages')): ?>
                                <div class="invalid-feedback"><?php echo e($errors->first('languages')); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="required" for="departments">
                        <?php echo e(trans('cruds.doctor.fields.departments')); ?>

                    </label>

                    <div style="padding-bottom: 4px">
                        <span class="btn btn-info btn-xs btn-primary select-all" style="border-radius:0">
                            <?php echo e(trans('global.select_all')); ?>

                        </span>
                        <span class="btn btn-info btn-xs btn-primary deselect-all" style="border-radius:0">
                            <?php echo e(trans('global.deselect_all')); ?>

                        </span>
                    </div>

                    <select class="form-control select2 <?php echo e($errors->has('departments') ? 'is-invalid' : ''); ?>"
                        name="departments[]" id="departments" multiple>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($id); ?>"
                                <?php echo e(in_array($id, old('departments', $selectedDepartments ?? [])) ? 'selected' : ''); ?>>
                                <?php echo e($department); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>


                    <?php if($errors->has('departments')): ?>
                        <div class="invalid-feedback">
                            <?php echo e($errors->first('departments')); ?>

                        </div>
                    <?php endif; ?>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required">Image</label>

                            <div class="image-box" onclick="document.getElementById('image').click();">

                                
                                <?php if(!empty($edit->image)): ?>
                                    <img id="imagePreview" src="<?php echo e(asset($edit->image)); ?>"
                                        style="display:block; max-width:100%;">
                                    <div class="triangle-placeholder d-none" id="trianglePlaceholder"></div>
                                <?php else: ?>
                                    <div class="triangle-placeholder" id="trianglePlaceholder"></div>
                                    <img id="imagePreview" style="display:none;">
                                <?php endif; ?>

                            </div>

                            <input type="file" name="image" id="image" accept="image/*"
                                class="d-none <?php echo e($errors->has('image') ? 'is-invalid' : ''); ?>"
                                onchange="previewImage(this)">

                            <?php if($errors->has('image')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('image')); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php echo $__env->make('admin.blog.partials.seo-fields', [
                    'seo' => $edit->seo,
                    'seoImageHelperText' => 'Leave empty to use the main doctor image for SEO.',
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <button class=" btn btn-success min-w-200 " type="submit">
                    <?php echo e(trans('global.save')); ?>

                </button>
            </form>
        </div>
    </div>
    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById('imagePreview');
                    const triangle = document.getElementById('trianglePlaceholder');

                    img.src = e.target.result;
                    img.style.display = 'block';
                    triangle.style.display = 'none';
                };

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/doctor/edit.blade.php ENDPATH**/ ?>