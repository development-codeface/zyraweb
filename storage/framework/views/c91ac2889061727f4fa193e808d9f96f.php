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
                Edit Slider </p>
        </div>

        <div class="card-body">
            <form method="POST" action="<?php echo e(route('admin.slider.update',$edit->id)); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input name="id" value="<?php echo e($edit->id); ?>" type="hidden">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required">Image</label>

                            <div class="image-box" onclick="document.getElementById('image').click();">
                                <div class="triangle-placeholder" id="trianglePlaceholder"></div>
                                <img src="<?php echo e(asset($edit->image)); ?>" id="imagePreview"
                                    style="width:100%; display:block;">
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
                <div class="form-group">
                    <button class=" btn btn-success min-w-200 " type="submit">
                        <?php echo e(trans('global.save')); ?>

                    </button>
                </div>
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/slider/edit.blade.php ENDPATH**/ ?>