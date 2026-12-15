<?php $__env->startSection('content'); ?>
    <?php
        $activeTab = old('active_tab', session('active_tab', 'bannerSection'));
        $requestedActiveTab = old('active_tab', session('active_tab'));
    ?>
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
                <?php echo e(trans('global.create')); ?> <?php echo e(trans('cruds.insurance.title_singular')); ?> </p>
        </div>

        <div class="card-body">
            
            <div class="row">

                <!-- LEFT SIDEBAR -->
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'bannerSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#bannerSection" role="tab">
                            Vision 1
                        </a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'Section' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#Section" role="tab">
                            Vision 2
                        </a>

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'contentSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#contentSection" role="tab">
                            Vision 3
                        </a>

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'projectSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#projectSection" role="tab">
                            Vision 4
                        </a>
                    </div>
                </div>
                <div class="col-md-9">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success fade show vision-success-alert" role="alert"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <div class="tab-content">
                        <!-- ================= Banner Section ================= -->
                        <div class="tab-pane fade <?php echo e($activeTab == 'bannerSection' ? 'show active' : ''); ?>"
                            id="bannerSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Banner Section</h1>
                                    <hr>
                                    <form method="POST" action="<?php echo e(route('admin.our-vision.store')); ?>"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="active_tab" value="bannerSection">
                                        <input type="hidden" name="banner_id" value="<?php echo e($edit_banner->id ?? ''); ?>">
                                        <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                        <?php echo csrf_field(); ?>
                                        <div class="row">
                                            <!-- LEFT -->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="title"><?php echo e(trans('cruds.insurance.fields.title')); ?></label>
                                                    <input
                                                        class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>"
                                                        type="text" name="title" placeholder="Enter title"
                                                        id="title"
                                                        value="<?php echo e(old('title', $edit_banner->title ?? '')); ?>">
                                                    <?php if($errors->has('title')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('title')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                    <span
                                                        class="help-block"><?php echo e(trans('cruds.insurance.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="button_text"><?php echo e(trans('cruds.insurance.fields.button_text')); ?></label>
                                                    <input
                                                        class="form-control <?php echo e($errors->has('button_text') ? 'is-invalid' : ''); ?>"
                                                        type="text" name="button_text" id="button_text"
                                                        value="<?php echo e(old('button_text', $edit_banner->button_text ?? '')); ?>"
                                                        placeholder="Enter button text">
                                                    <?php if($errors->has('button_text')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('button_text')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                    <span
                                                        class="help-block"><?php echo e(trans('cruds.insurance.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required">Image</label>
                                                    <div class="image-box"
                                                        onclick="document.getElementById('image').click();">

                                                        <?php if(isset($edit_banner) && $edit_banner->image): ?>
                                                            <img src="<?php echo e(asset($edit_banner->image)); ?>" id="imagePreview"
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

                        <div class="tab-pane fade <?php echo e($activeTab == 'Section' ? 'show active' : ''); ?>" id="Section"
                            role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Section</h1>
                                    <hr>
                                    <div id="section-wrapper">
                                        <div class="section-item border p-3 mb-3">
                                            <form method="POST" action="<?php echo e(route('admin.our-vision.section.store')); ?>"
                                                enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="active_tab" value="Section">
                                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                                <?php
                                                    $rows = $edit_section;
                                                    if (old('active_tab') === 'Section') {
                                                        $rows = collect(old('section_descriptions', []))->map(function ($description, $key) {
                                                            return (object) [
                                                                'id' => old('section_id.' . $key),
                                                                'icon' => old('section_icons.' . $key),
                                                                'heading' => old('section_headings.' . $key),
                                                                'description' => $description,
                                                            ];
                                                        });
                                                    }
                                                ?>
                                                <div id="feature-wrappers">
                                                    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php echo $__env->make('admin.vision.section-row', ['row' => $row, 'index' => $index], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                                                <button type="button" id="add-Row" class="btn btn-primary mb-3" data-add-vision-row="feature-wrappers" data-template="section-row-template">+ Add Row</button>
                                                <template id="section-row-template">
                                                    <?php echo $__env->make('admin.vision.section-row', ['row' => null, 'index' => 'new'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                                </template>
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

                        <div class="tab-pane fade <?php echo e($activeTab == 'contentSection' ? 'show active' : ''); ?>"
                            id="contentSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">content</h1>
                                    <hr>
                                    <div id="section-wrapper">
                                        <div class="section-item border p-3 mb-3">
                                            <form method="POST" action="<?php echo e(route('admin.our-vision.content.store')); ?>"
                                                enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="active_tab" value="contentSection">
                                                <input type="hidden" name="content_id"
                                                    value="<?php echo e($edit_content->id ?? ''); ?>">
                                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                                <div class="row">
                                                    <!-- LEFT -->
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="required"
                                                                for="title"><?php echo e(trans('cruds.insurance.fields.title')); ?></label>
                                                            <input
                                                                class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="title" placeholder="Enter title"
                                                                id="title"
                                                                value="<?php echo e(old('title', $edit_content->title ?? '')); ?>">
                                                            <?php if($errors->has('title')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('title')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                            <span
                                                                class="help-block"><?php echo e(trans('cruds.insurance.fields.name_helper')); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="required"
                                                                for="sub_title"><?php echo e(trans('cruds.insurance.fields.sub_title')); ?></label>
                                                            <input
                                                                class="form-control <?php echo e($errors->has('sub_title') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="sub_title" id="sub_title"
                                                                value="<?php echo e(old('sub_title', $edit_content->sub_title ?? '')); ?>"
                                                                placeholder="Enter Sub title">
                                                            <?php if($errors->has('sub_title')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('sub_title')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                            <span
                                                                class="help-block"><?php echo e(trans('cruds.insurance.fields.name_helper')); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php
                                                    $rows = $edit_content?->subContent ?? collect([null]);
                                                    if (old('active_tab') === 'contentSection') {
                                                        $savedRows = $edit_content?->subContent ?? collect();
                                                        $rows = collect(old('content_descriptions', []))->map(function ($description, $key) use ($savedRows) {
                                                            $saved = $savedRows->firstWhere('id', old('sub_content_id.' . $key));
                                                            return (object) [
                                                                'id' => old('sub_content_id.' . $key),
                                                                'title' => old('content_titles.' . $key),
                                                                'description' => $description,
                                                                'image' => $saved?->image,
                                                            ];
                                                        });
                                                    }
                                                ?>
                                                <div id="feature-wrapper">
                                                    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php echo $__env->make('admin.vision.content-row', ['row' => $row, 'index' => $index], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                                                <button type="button" id="addRow" class="btn btn-primary mb-3" data-add-vision-row="feature-wrapper" data-template="content-row-template">+ Add Row</button>
                                                <template id="content-row-template">
                                                    <?php echo $__env->make('admin.vision.content-row', ['row' => null, 'index' => 'new'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                                </template>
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
                        <?php echo $__env->make('admin.vision.project-section', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    </div>
    <?php echo $__env->make('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('admin.vision.builder-script', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/vision/create.blade.php ENDPATH**/ ?>