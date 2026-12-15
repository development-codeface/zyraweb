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

        #aboutMenu {
            position: sticky;
            top: 20px;
            /* distance from top */
        }

        .col-md-3 {
            align-self: flex-start;
        }
    </style>
    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>
                <?php echo e(trans('global.create')); ?> Service </p>
        </div>

        <div class="card-body">
            
            <div class="row">

                <!-- LEFT SIDEBAR -->
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">

                        <a class="list-group-item list-group-item-action <?php echo e(old('active_tab', 'contentSection') == 'contentSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#contentSection" role="tab">
                            menu
                        </a>

                        <a class="list-group-item list-group-item-action <?php echo e(old('active_tab') == 'mid_content_Section' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#mid_content_Section" role="tab">
                            content
                        </a>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="tab-content">
                        <div class="tab-pane fade <?php echo e(old('active_tab', 'contentSection') == 'contentSection' ? 'show active' : ''); ?>"
                            id="contentSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Menu</h1>
                                    <hr>
                                    <div id="section-wrappers">
                                        <div class="section-item border p-3 mb-3">
                                            <form method="POST" action="<?php echo e(route('admin.service.menu.store')); ?>"
                                                enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>

                                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                                <input type="hidden" name="active_tab" value="contentSection">
                                                <div id="content-wrapper">

                                                    <?php
                                                        $oldNames = old(
                                                            'name',
                                                            isset($menu) && $menu->count()
                                                                ? $menu->pluck('name')->toArray()
                                                                : [''],
                                                        );

                                                        $oldIds = old(
                                                            'menu_id',
                                                            isset($menu) && $menu->count()
                                                                ? $menu->pluck('id')->toArray()
                                                                : [''],
                                                        );
                                                    ?>

                                                    <?php $__currentLoopData = $oldNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="feature-row border p-3 mb-3">

                                                            <!-- Hidden ID -->
                                                            <input type="hidden" name="menu_id[]"
                                                                value="<?php echo e($oldIds[$index] ?? ''); ?>">

                                                            <!-- Name Field -->
                                                            <div class="form-group mt-2">
                                                                <label class="required">Name</label>

                                                                <input type="text" name="name[]"
                                                                    value="<?php echo e($name); ?>"
                                                                    class="form-control <?php echo e($errors->has('name.' . $index) ? 'is-invalid' : ''); ?>">

                                                                <?php $__errorArgs = ['name.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($message); ?>

                                                                    </div>
                                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                            </div>

                                                            <!-- Remove Button -->
                                                            

                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                </div>

                                                <!-- Add Row Button -->
                                                <button type="button" id="addContentRow" class="btn btn-primary mb-3">
                                                    + Add Row
                                                </button>

                                                <div class="form-group">
                                                    <button class="btn btn-success min-w-200" type="submit">
                                                        <?php echo e(trans('global.save')); ?>

                                                    </button>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade <?php echo e(old('active_tab') == 'mid_content_Section' ? 'show active' : ''); ?>" id="mid_content_Section" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">content</h1>
                                    <hr>
                                    <div id="section-wrapper">
                                        <div class="section-item border p-3 mb-3">
                                            <form method="POST" action="<?php echo e(route('admin.service.content.store')); ?>"
                                                enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                 <input type="hidden" name="active_tab" value="mid_content_Section">
                                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">

                                                <div id="feature-wrappers">
                                                    <?php
                                                        $oldTitles = old('title');

                                                        if (!$oldTitles) {
                                                            if (isset($content) && $content->count()) {
                                                                $oldTitles = $content->pluck('title')->toArray();
                                                            } else {
                                                                $oldTitles = [''];
                                                            }
                                                        }

                                                        $oldDescriptions = old('description');

                                                        if (!$oldDescriptions) {
                                                            if (isset($content) && $content->count()) {
                                                                $oldDescriptions = $content
                                                                    ->pluck('description')
                                                                    ->toArray();
                                                            } else {
                                                                $oldDescriptions = [''];
                                                            }
                                                        }

                                                        $oldIds = old('content_id');

                                                        if (!$oldIds) {
                                                            if (isset($content) && $content->count()) {
                                                                $oldIds = $content->pluck('id')->toArray();
                                                            } else {
                                                                $oldIds = [''];
                                                            }
                                                        }

                                                        $oldMenus = old('menu');

                                                        if (!$oldMenus) {
                                                            if (isset($content) && $content->count()) {
                                                                $oldMenus = $content->pluck('menus_id')->toArray();
                                                            } else {
                                                                $oldMenus = [''];
                                                            }
                                                        }

                                                        $oldImages = old('existing_image');

                                                        if (!$oldImages) {
                                                            if (isset($content) && $content->count()) {
                                                                $oldImages = $content->pluck('image')->toArray();
                                                            } else {
                                                                $oldImages = [''];
                                                            }
                                                        }
                                                    ?>

                                                    <?php $__currentLoopData = $oldTitles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="feature-row border p-3 mb-3">

                                                            <!-- Hidden ID -->
                                                            <input type="hidden" name="content_id[]"
                                                                value="<?php echo e($oldIds[$index] ?? ''); ?>">
                                                            <input type="hidden" name="existing_image[]"
                                                                value="<?php echo e($oldImages[$index] ?? ''); ?>">

                                                            <div class="form-group">
                                                                <label class="required">Menu</label>
                                                                <select name="menu[]"
                                                                    class="form-control <?php echo e($errors->has('menu.' . $index) ? 'is-invalid' : ''); ?>">

                                                                    <option value="">Select Menu</option>

                                                                    <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <option value="<?php echo e($m->id); ?>"
                                                                            <?php echo e(old('menu.' . $index, $oldMenus[$index] ?? '') == $m->id ? 'selected' : ''); ?>>
                                                                            <?php echo e($m->name); ?>

                                                                        </option>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                                </select>

                                                                <?php $__errorArgs = ['menu.' . $index];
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

                                                            <div class="form-group mt-2">
                                                                <label class="required">Title</label>
                                                                <input type="text" name="title[]"
                                                                    value="<?php echo e($value); ?>"
                                                                    class="form-control <?php echo e($errors->has('title.' . $index) ? 'is-invalid' : ''); ?>">

                                                                <?php $__errorArgs = ['title.' . $index];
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

                                                            <div class="form-group mt-2">
                                                                <label class="required">Description</label>
                                                                <textarea name="description[]" class="form-control <?php echo e($errors->has('description.' . $index) ? 'is-invalid' : ''); ?>"
                                                                    rows="2"><?php echo e($oldDescriptions[$index] ?? ''); ?></textarea>

                                                                <?php $__errorArgs = ['description.' . $index];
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

                                                            <div class="form-group mt-2">
                                                                <label>Image</label>
                                                                <div class="image-box image-trigger">
                                                                    <?php if(!empty($oldImages[$index])): ?>
                                                                        <img src="/<?php echo e(ltrim($oldImages[$index], '/')); ?>"
                                                                            class="image-preview"
                                                                            style="display:block;">
                                                                    <?php else: ?>
                                                                        <div class="triangle-placeholder"></div>
                                                                        <img class="image-preview"
                                                                            style="display:none;">
                                                                    <?php endif; ?>
                                                                </div>
                                                                <input type="file" name="image[]"
                                                                    accept="image/*"
                                                                    class="d-none image-input <?php echo e($errors->has('image.' . $index) ? 'is-invalid' : ''); ?>">

                                                                <?php $__errorArgs = ['image.' . $index];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                                    <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                            </div>

                                                            

                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>

                                                <button type="button" id="mid_addRow" class="btn btn-primary mb-3">
                                                    + Add Row
                                                </button>

                                                <div class="form-group">
                                                    <button class=" btn btn-success min-w-200 " type="submit">
                                                        <?php echo e(trans('global.save')); ?>

                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    </div>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <?php echo $__env->make('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });

        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById('imagePreview');
                    const triangle = document.getElementById('trianglePlaceholder');

                    img.src = e.target.result;
                    img.style.display = 'block';
                    if (triangle) {
                        triangle.style.display = 'none';
                    }
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewcontentImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById('image-Preview');
                    const triangle = document.getElementById('triangle-Placeholder');

                    img.src = e.target.result;
                    img.style.display = 'block';
                    if (triangle) {
                        triangle.style.display = 'none';
                    }
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewServiceRowImage(input) {
            if (!input.files || !input.files[0]) {
                return;
            }

            const row = input.closest('.feature-row');
            const preview = row ? row.querySelector('.image-preview') : null;
            const triangle = row ? row.querySelector('.triangle-placeholder') : null;

            if (!preview) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';

                if (triangle) {
                    triangle.style.display = 'none';
                }
            };

            reader.readAsDataURL(input.files[0]);
        }


        document.getElementById('addContentRow').addEventListener('click', function() {

            let wrapper = document.getElementById('content-wrapper');

            let html = `
    <div class="feature-row border p-3 mb-3">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name[]" class="form-control">
        </div>
        <button type="button"
                class="btn btn-danger btn-sm remove-row">
            Remove
        </button>
    </div>
    `;

            wrapper.insertAdjacentHTML('beforeend', html);
        });
        // ÃƒÂ¢Ã…â€œÃ¢â‚¬Â¦ Open file picker (works for dynamic rows)
        document.addEventListener('click', function(e) {
            if (e.target.closest('.image-trigger')) {
                let row = e.target.closest('.feature-row');
                row.querySelector('.image-input').click();
            }
        });

        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('image-input')) {
                previewServiceRowImage(e.target);
            }
        });


        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('.feature-row').remove();
            }
        });


        document.addEventListener('DOMContentLoaded', function() {

            let rowIndex = <?php echo e(count($oldContents ?? [])); ?>;

            const addBtn = document.getElementById('mid_addRow');
            const wrapper = document.getElementById('feature-wrappers');

            if (!addBtn || !wrapper) {
                console.log('Button or wrapper not found');
                return;
            }

            addBtn.addEventListener('click', function() {

                let html = `
        <div class="feature-row border p-3 mb-3">
            <input type="hidden" name="content_id[]" value="">
            <input type="hidden" name="existing_image[]" value="">

            <div class="form-group">
                <label class="required">Menu</label>
                <select name="menu[]" class="form-control">
                    <option value="">Select Menu</option>
                    <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($m->id); ?>"><?php echo e($m->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="form-group mt-2">
                <label class="required">Title</label>
                <input type="text" name="title[]" class="form-control">
            </div>

            <div class="form-group mt-2">
                <label class="required">Description</label>
                <textarea name="description[]" class="form-control" rows="2"></textarea>
            </div>

            <div class="form-group mt-2">
                <label>Image</label>
                <div class="image-box image-trigger">
                    <div class="triangle-placeholder"></div>
                    <img class="image-preview" style="display:none;">
                </div>
                <input type="file" name="image[]" accept="image/*" class="d-none image-input">
            </div>

            <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">
                Remove
            </button>

        </div>`;

                wrapper.insertAdjacentHTML('beforeend', html);
                rowIndex++;
            });
        });
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/service/create.blade.php ENDPATH**/ ?>