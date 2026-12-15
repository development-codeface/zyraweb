<?php $__env->startSection('content'); ?>
    <?php ($activeTab = old('active_tab', session('active_tab', 'bannerSection'))); ?>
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

        .health-package-success-alert {
            margin-bottom: 1.5rem;
            border-radius: 18px;
            border: 0;
        }
    </style>
    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>
                <?php echo e(trans('global.create')); ?> <?php echo e(trans('cruds.health_package.title_singular')); ?> </p>
        </div>

        <div class="card-body">
            <?php if(session('success')): ?>
                <div class="alert alert-success fade show health-package-success-alert" role="alert">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            
            <div class="row">

                <!-- LEFT SIDEBAR -->
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'bannerSection' ? 'show active' : ''); ?>" data-bs-toggle="tab" href="#bannerSection"
                            role="tab">
                            package 1
                        </a>

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'contentSection' ? 'show active' : ''); ?>" data-bs-toggle="tab" href="#contentSection"
                            role="tab">
                            package 2
                        </a>

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'mid_content_Section' ? 'show active' : ''); ?>" data-bs-toggle="tab" href="#mid_content_Section"
                            role="tab">
                            package 3
                        </a>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="tab-content">
                        <!-- ================= Banner Section ================= -->
                        <div class="tab-pane fade <?php echo e($activeTab == 'bannerSection' ? 'show active' : ''); ?>" id="bannerSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Banner Section</h1>
                                    <hr>
                                    <form method="POST" action="<?php echo e(route('admin.health_packages.store')); ?>"
                                        enctype="multipart/form-data">
                                         <input type="hidden" name="active_tab" value="bannerSection">
                                        <input type="hidden" name="banner_id" value="<?php echo e($banner->id ?? ''); ?>">
                                        <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                        <?php echo csrf_field(); ?>

                                        <div class="row">
                                            <!-- LEFT -->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="title"><?php echo e(trans('cruds.health_package.fields.title')); ?></label>
                                                    <input
                                                        class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>"
                                                        type="text" name="title" placeholder="Enter title"
                                                        id="title" value="<?php echo e(old('title', $banner->title ?? '')); ?>">
                                                    <?php if($errors->has('title')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('title')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                    <span
                                                        class="help-block"><?php echo e(trans('cruds.health_package.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="button_text"><?php echo e(trans('cruds.health_package.fields.button_text')); ?></label>
                                                    <input
                                                        class="form-control <?php echo e($errors->has('button_text') ? 'is-invalid' : ''); ?>"
                                                        type="text" name="button_text" id="button_text"
                                                        value="<?php echo e(old('button_text', $banner->button_text ?? '')); ?>"
                                                        placeholder="Enter button text">
                                                    <?php if($errors->has('button_text')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('button_text')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                    <span
                                                        class="help-block"><?php echo e(trans('cruds.health_package.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <!-- LEFT -->
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required" for="description">
                                                        <?php echo e(trans('cruds.health_package.fields.description')); ?>

                                                    </label>

                                                    <textarea class="form-control <?php echo e($errors->has('description') ? 'is-invalid' : ''); ?>" name="description"
                                                        id="description" rows="2"><?php echo e(old('description', $banner->description ?? '')); ?></textarea>

                                                    <?php if($errors->has('description')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('description')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required">Image</label>
                                                    <div class="image-box"
                                                        onclick="document.getElementById('image').click();">
                                                        <?php if(isset($banner) && $banner->image): ?>
                                                            <img src="<?php echo e(asset($banner->image)); ?>" id="imagePreview"
                                                                style="width:100%; display:block;">
                                                        <?php else: ?>
                                                            <div class="triangle-placeholder" id="trianglePlaceholder">
                                                            </div>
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
                                        <div class="form-group">
                                            <button class=" btn btn-success min-w-200 " type="submit">
                                                <?php echo e(trans('global.save')); ?>

                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade <?php echo e($activeTab == 'contentSection' ? 'show active' : ''); ?>" id="contentSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">content</h1>
                                    <hr>
                                    <div id="section-wrapper">
                                        <div class="section-item border p-3 mb-3">
                                            <form method="POST"
                                                action="<?php echo e(route('admin.health_packages.content.store')); ?>"
                                                enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="active_tab" value="contentSection">
                                                <input type="hidden" name="content_id" value="<?php echo e($content->id ?? ''); ?>">
                                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                                <div class="row">
                                                    <!-- LEFT -->
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="required"
                                                                for="title"><?php echo e(trans('cruds.health_package.fields.title')); ?></label>
                                                            <input
                                                                class="form-control <?php echo e($errors->has('content_title') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="content_title" placeholder="Enter title"
                                                                id="content_title"
                                                                value="<?php echo e(old('content_title', $content->title ?? '')); ?>">
                                                            <?php if($errors->has('content_title')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('content_title')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                            <span
                                                                class="help-block"><?php echo e(trans('cruds.health_package.fields.name_helper')); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="required"
                                                                for="sub_title"><?php echo e(trans('cruds.health_package.fields.sub_title')); ?></label>
                                                            <input
                                                                class="form-control <?php echo e($errors->has('sub_title') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="sub_title" id="sub_title"
                                                                value="<?php echo e(old('sub_title', $content->sub_title ?? '')); ?>"
                                                                placeholder="Enter Sub title">
                                                            <?php if($errors->has('sub_title')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('sub_title')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                            <span
                                                                class="help-block"><?php echo e(trans('cruds.health_package.fields.name_helper')); ?></span>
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
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade <?php echo e($activeTab == 'mid_content_Section' ? 'show active' : ''); ?>" id="mid_content_Section" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Blog</h1>
                                    <hr>
                                    <div id="section-wrapper">
                                        <div class="section-item border p-3 mb-3">
                                            <form method="POST" action="<?php echo e(route('admin.health_packages.blog.store')); ?>"
                                                enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="active_tab" value="mid_content_Section">
                                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                                <div id="content-wrapper">
                                                    <?php
                                                        if (old('blog_title')) {
                                                            $rows = collect(old('blog_title'))->map(function (
                                                                $item,
                                                                $index,
                                                            ) {
                                                                return (object) [
                                                                    'id' => old('blog_id')[$index] ?? null,
                                                                    'category_id' => old('category_id')[$index] ?? null, // âœ… added
                                                                    'title' => old('blog_title')[$index] ?? '',
                                                                    'sub_title' => old('sub_titles')[$index] ?? '',
                                                                    'name' => old('name')[$index] ?? '',
                                                                    'designation' => old('designation')[$index] ?? '',
                                                                    'amount' => old('amount')[$index] ?? '',
                                                                    'button_text' => old('button_text')[$index] ?? '',
                                                                    'button_url' => old('button_url')[$index] ?? '',
                                                                    'image' => null,
                                                                ];
                                                            });
                                                        } else {
                                                            $rows =
                                                                isset($blog) && $blog->count()
                                                                    ? $blog
                                                                    : collect([
                                                                        (object) [
                                                                            'id' => null,
                                                                            'category_id' => null,
                                                                            'title' => '',
                                                                            'sub_title' => '',
                                                                            'name' => '',
                                                                            'designation' => '',
                                                                            'amount' => '',
                                                                            'button_text' => '',
                                                                            'button_url' => '',
                                                                            'image' => null,
                                                                        ],
                                                                    ]);
                                                        }
                                                    ?>
                                                    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="feature-row border p-3 mb-3">
                                                            <input type="hidden" name="blog_id[]"
                                                                value="<?php echo e($row->id ?? ''); ?>">
                                                            
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label class="required" for="category">
                                                                            <?php echo e(trans('cruds.health_package.fields.category')); ?>

                                                                        </label>

                                                                        <select name="category_id[]"
                                                                            class="form-control <?php echo e($errors->has('category_id.' . $index) ? 'is-invalid' : ''); ?>">

                                                                            <option value="">Select Category</option>

                                                                            <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                <option value="<?php echo e($cat->id); ?>"
                                                                                    <?php echo e(old('category_id.' . $index, $row->category_id ?? '') == $cat->id ? 'selected' : ''); ?>>
                                                                                    <?php echo e($cat->name); ?>

                                                                                </option>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </select>

                                                                        <?php if($errors->has('category_id.' . $index)): ?>
                                                                            <div class="invalid-feedback">
                                                                                <?php echo e($errors->first('category_id.' . $index)); ?>

                                                                            </div>
                                                                        <?php endif; ?>

                                                                        <span class="help-block">
                                                                            <?php echo e(trans('cruds.health_package.fields.name_helper')); ?>

                                                                        </span>
                                                                    </div>
                                                                </div>


                                                            </div>
                                                            <div class="form-group">
                                                                <label class="required">Title</label>
                                                                <input type="text" name="blog_title[]"
                                                                    value="<?php echo e(old('blog_title.' . $index, $row->title ?? '')); ?>"
                                                                    class="form-control <?php echo e($errors->has('blog_title.' . $index) ? 'is-invalid' : ''); ?>">

                                                                <?php if($errors->has('blog_title.' . $index)): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('blog_title.' . $index)); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                            
                                                            <div class="form-group mt-2">
                                                                <label class="required">Sub Title</label>
                                                                <input type="text" name="sub_titles[]"
                                                                    value="<?php echo e(old('sub_titles.' . $index, $row->sub_title ?? '')); ?>"
                                                                    class="form-control <?php echo e($errors->has('sub_titles.' . $index) ? 'is-invalid' : ''); ?>">

                                                                <?php if($errors->has('sub_titles.' . $index)): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('sub_titles.' . $index)); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                            
                                                            <div class="form-group mt-2">
                                                                <label class="required">Name</label>
                                                                <input type="text" name="name[]"
                                                                    value="<?php echo e(old('name.' . $index, $row->name ?? '')); ?>"
                                                                    class="form-control <?php echo e($errors->has('name.' . $index) ? 'is-invalid' : ''); ?>">

                                                                <?php if($errors->has('name.' . $index)): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('name.' . $index)); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                            
                                                            <div class="form-group mt-2">
                                                                <label class="required">Designation</label>
                                                                <input type="text" name="designation[]"
                                                                    value="<?php echo e(old('designation.' . $index, $row->designation ?? '')); ?>"
                                                                    class="form-control <?php echo e($errors->has('designation.' . $index) ? 'is-invalid' : ''); ?>">

                                                                <?php if($errors->has('designation.' . $index)): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('designation.' . $index)); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                            <div class="form-group mt-2">
                                                                <label>Amount</label>
                                                                <input type="text" name="amount[]"
                                                                    value="<?php echo e(old('amount.' . $index, $row->amount ?? '')); ?>"
                                                                    class="form-control <?php echo e($errors->has('amount.' . $index) ? 'is-invalid' : ''); ?>">

                                                                <?php if($errors->has('amount.' . $index)): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('amount.' . $index)); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                            <div class="form-group mt-2">
                                                                <label>Button Text</label>
                                                                <input type="text" name="button_text[]"
                                                                    value="<?php echo e(old('button_text.' . $index, $row->button_text ?? '')); ?>"
                                                                    class="form-control <?php echo e($errors->has('button_text.' . $index) ? 'is-invalid' : ''); ?>">

                                                                <?php if($errors->has('button_text.' . $index)): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('button_text.' . $index)); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                            <div class="form-group mt-2">
                                                                <label>Button URL</label>
                                                                <input type="text" name="button_url[]"
                                                                    value="<?php echo e(old('button_url.' . $index, $row->button_url ?? '')); ?>"
                                                                    class="form-control <?php echo e($errors->has('button_url.' . $index) ? 'is-invalid' : ''); ?>"
                                                                    placeholder="https://example.com">

                                                                <?php if($errors->has('button_url.' . $index)): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('button_url.' . $index)); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label class="required">Image</label>

                                                                        <div class="image-box image-trigger"
                                                                            style="cursor:pointer;">

                                                                            <?php if(isset($row->image)): ?>
                                                                                <img src="<?php echo e(asset($row->image)); ?>"
                                                                                    class="image-preview"
                                                                                    style="width:200px; display:block;">
                                                                            <?php else: ?>
                                                                                <div class="triangle-placeholder"></div>
                                                                                <img class="image-preview"
                                                                                    style="display:none; width:200px;">
                                                                            <?php endif; ?>
                                                                        </div>

                                                                        <input type="file" name="image[]"
                                                                            accept="image/*"
                                                                            class="d-none image-input <?php echo e($errors->has('image.' . $index) ? 'is-invalid' : ''); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>

                                                <button type="button" id="addContentRow" class="btn btn-primary mb-3">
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
                    triangle.style.display = 'none';
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        const categories = <?php echo json_encode($category, 15, 512) ?>;
        document.getElementById('addContentRow').addEventListener('click', function() {

            let wrapper = document.getElementById('content-wrapper');

            let categoryOptions = `<option value="">Select Category</option>`;

            categories.forEach(function(cat) {
                categoryOptions += `<option value="${cat.id}">${cat.name}</option>`;
            });

            let html = `
    <div class="feature-row border p-3 mb-3">
        <input type="hidden" name="blog_id[]" value="">

        <div class="form-group">
            <label class="required">Category</label>
            <select name="category_id[]" class="form-control">
                ${categoryOptions}
            </select>
        </div>
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="blog_title[]" class="form-control">
        </div>

        <div class="form-group">
            <label>Sub Title</label>
            <input type="text" name="sub_titles[]" class="form-control">
        </div>

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name[]" class="form-control">
        </div>
           <div class="form-group">
            <label>Designation</label>
            <input type="text" name="designation[]" class="form-control">
        </div>

        <div class="form-group">
            <label>Amount</label>
            <input type="text" name="amount[]" class="form-control">
        </div>

        <div class="form-group">
            <label>Button Text</label>
            <input type="text" name="button_text[]" class="form-control">
        </div>

        <div class="form-group">
            <label>Button URL</label>
            <input type="text" name="button_url[]" class="form-control" placeholder="https://example.com">
        </div>

        <div class="form-group mt-2">
            <label>Image</label>
            <div class="image-box image-trigger" style="cursor:pointer;">
                <div class="triangle-placeholder"></div>
                <img class="image-preview" style="display:none; width:200px;">
            </div>
            <input type="file" name="image[]"
                   accept="image/*"
                   class="d-none image-input">
        </div>

        <button type="button"
                class="btn btn-danger btn-sm remove-row">
            Remove
        </button>
    </div>
    `;

            wrapper.insertAdjacentHTML('beforeend', html);
        });
        // âœ… Open file picker (works for dynamic rows)
        document.addEventListener('click', function(e) {
            if (e.target.closest('.image-trigger')) {
                let row = e.target.closest('.feature-row');
                row.querySelector('.image-input').click();
            }
        });


        // âœ… Image preview (works for all rows)
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('image-input')) {

                let file = e.target.files[0];
                let row = e.target.closest('.feature-row');
                let preview = row.querySelector('.image-preview');

                if (file) {
                    let reader = new FileReader();
                    reader.onload = function(event) {
                        preview.src = event.target.result;
                        preview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            }
        });


        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('.feature-row').remove();
            }
        });

        const successAlert = document.querySelector('.health-package-success-alert');

        if (successAlert) {
            window.setTimeout(function() {
                successAlert.classList.remove('show');

                window.setTimeout(function() {
                    successAlert.remove();
                }, 150);
            }, 2000);
        }
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/health_package/create.blade.php ENDPATH**/ ?>