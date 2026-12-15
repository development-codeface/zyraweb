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
                <?php echo e(__('Edit')); ?> Facility </p>
        </div>
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.facility.update',$edit->id)); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="id" value="<?php echo e($edit->id); ?>">
                <div class="row">
                    <!-- LEFT -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required" for="title"><?php echo e(trans('cruds.facility.fields.title')); ?></label>
                            <input class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>" type="text"
                                name="title" placeholder="Enter title" id="title"
                                value="<?php echo e(old('title', $edit->title)); ?>">
                            <?php if($errors->has('title')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('title')); ?>

                                </div>
                            <?php endif; ?>
                            <span class="help-block"><?php echo e(trans('cruds.facility.fields.name_helper')); ?></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- LEFT -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required" for="sub_title"><?php echo e(trans('cruds.facility.fields.sub_title')); ?></label>
                            <input class="form-control <?php echo e($errors->has('sub_title') ? 'is-invalid' : ''); ?>" type="text"
                                name="sub_title" placeholder="Enter title" id="sub_title"
                                value="<?php echo e(old('sub_title', $edit->sub_title)); ?>">
                            <?php if($errors->has('sub_title')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('sub_title')); ?>

                                </div>
                            <?php endif; ?>
                            <span class="help-block"><?php echo e(trans('cruds.facility.fields.name_helper')); ?></span>
                        </div>
                    </div>
                </div>
                <div id="feature-wrappers">

                    <?php
                        $contents = old('heading')
                            ? collect(old('heading'))->map(function ($item, $key) {
                                return (object) [
                                    'id' => old('content_id')[$key] ?? null,
                                    'heading' => old('heading')[$key],
                                    'button_text' => old('button_text')[$key] ?? '',
                                    'image' => null,
                                ];
                            })
                            : $edit->content;
                    ?>

                    <?php $__currentLoopData = $contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="feature-row border p-3 mb-3">
                            <input type="hidden" name="content_id[]" value="<?php echo e($item->id ?? ''); ?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="required">Heading</label>
                                        <input type="text" name="heading[]"
                                            value="<?php echo e(old('heading.' . $index, $item->heading)); ?>"
                                            class="form-control <?php echo e($errors->has('heading.' . $index) ? 'is-invalid' : ''); ?>">

                                        <?php $__errorArgs = ['heading.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="required">Button Text</label>
                                        <input type="text" name="button_text[]"
                                            value="<?php echo e(old('button_text.' . $index, $item->button_text)); ?>"
                                            class="form-control <?php echo e($errors->has('button_text.' . $index) ? 'is-invalid' : ''); ?>">

                                        <?php $__errorArgs = ['button_text.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Image</label>

                                        <div class="image-box image-trigger">
                                            <div class="triangle-placeholder"></div>

                                            <?php if(!empty($item->image)): ?>
                                                <img src="<?php echo e(asset('images/facility/' . $item->image)); ?>"
                                                    class="image-preview" style="width:200px;">
                                            <?php else: ?>
                                                <img class="image-preview" style="display:none; width:200px;">
                                            <?php endif; ?>
                                        </div>

                                        <input type="file" name="images[]" accept="image/*" class="d-none image-input">

                                        <?php $__errorArgs = ['images.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="text-danger mt-1"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">
                                Remove
                            </button>

                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>
                  <button type="button" id="mid_addRow" class="btn btn-primary mb-3">
                    + Add Row
                </button>
                <?php echo $__env->make('admin.blog.partials.seo-fields', [
                    'seo' => $edit->seo,
                    'seoImageHelperText' => 'Leave empty to use the first facility image for SEO.',
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <button class=" btn btn-success min-w-200 " type="submit">
                    <?php echo e(trans('global.save')); ?>

                </button>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('mid_addRow').addEventListener('click', function() {
            let wrapper = document.getElementById('feature-wrappers');

            let html = `
    <div class="feature-row border p-3 mb-3">
        <div class="row">
            <div class="col-md-6">
                  <div class="form-group">
                <label class="required">Heading</label>
                <input type="text" name="heading[]" class="form-control">
                </div>
            </div>
            <div class="col-md-6">
                  <div class="form-group">
                <label class="required">Button Text</label>
                <input type="text" name="button_text[]" class="form-control">
                </div>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-12">
                <div class="form-group">
                <label class="required">Image</label>
                <div class="image-box image-trigger" style="cursor:pointer;">
                    <div class="triangle-placeholder"></div>
                    <img class="image-preview" style="display:none; width:200px;">
                </div>
                <input type="file" name="images[]" accept="image/*" class="d-none image-input">
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">
            Remove
        </button>
    </div>
    `;

            wrapper.insertAdjacentHTML('beforeend', html);
        });

        document.addEventListener('click', function(e) {

            if (e.target.closest('.image-trigger')) {
                let row = e.target.closest('.feature-row');
                row.querySelector('.image-input').click();
            }

        });

        document.addEventListener('change', function(e) {

            if (e.target.classList.contains('image-input')) {

                let input = e.target;
                let row = input.closest('.feature-row');
                let preview = row.querySelector('.image-preview');

                let reader = new FileReader();
                reader.onload = function(event) {
                    preview.src = event.target.result;
                    preview.style.display = 'block';
                };

                reader.readAsDataURL(input.files[0]);
            }

        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('.feature-row').remove();
            }
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/facility/edit.blade.php ENDPATH**/ ?>