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
                <?php echo e(trans('global.create')); ?> Blog </p>
        </div>

        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.blog.post.store')); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required" for="category">Category</label>

                            <select name="category" id="category"
                                class="form-control <?php echo e($errors->has('category') ? 'is-invalid' : ''); ?>">

                                <option value="">-- Select Category --</option>

                                <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cat->id); ?>"
                                        <?php echo e(old('category') == $cat->id ? 'selected' : ''); ?>>
                                        <?php echo e($cat->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </select>

                            <?php if($errors->has('category')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('category')); ?>

                                </div>
                            <?php endif; ?>

                            <span class="help-block"><?php echo e(trans('cruds.user.fields.name_helper')); ?></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required" for="title">Title</label>
                            <input class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>" type="text"
                                name="title" id="title" value="<?php echo e(old('title', '')); ?>">
                            <?php if($errors->has('title')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('title')); ?>

                                </div>
                            <?php endif; ?>
                            <span class="help-block"><?php echo e(trans('cruds.user.fields.name_helper')); ?></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required">Image</label>

                            <div class="image-box" onclick="document.getElementById('image').click();">
                                <div class="triangle-placeholder" id="trianglePlaceholder"></div>
                                <img id="imagePreview" style="display:none;">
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
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required" for="description">
                                Content
                            </label>

                            <textarea class="form-control <?php echo e($errors->has('content') ? 'is-invalid' : ''); ?>" name="content" id="editor"
                                rows="6"><?php echo e(old('content', '')); ?></textarea>

                            <?php if($errors->has('content')): ?>
                                <div class="invalid-feedback">
                                    <?php echo e($errors->first('content')); ?>

                                </div>
                            <?php endif; ?>
                        </div>

                    </div>

                </div>
                <?php echo $__env->make('admin.blog.partials.seo-fields', [
                    'seo' => null,
                    'seoImageHelperText' => 'Leave empty to use the main blog image for SEO.',
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="form-group">
                    <button class=" btn btn-success min-w-200 " type="submit">
                        <?php echo e(trans('global.save')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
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
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/blog/create.blade.php ENDPATH**/ ?>