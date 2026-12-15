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
                <?php echo e(trans('global.create')); ?> Hospital Internatinal </p>
        </div>

        <div class="card-body">
            <?php if(session('success')): ?>
                <div id="internationalSuccessAlert" class="alert alert-success fade show" role="alert">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            
            <div class="row">

                <!-- LEFT SIDEBAR -->
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'bannerSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#bannerSection" role="tab">
                            banner
                        </a>

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'tabsSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#tabsSection" role="tab">
                            Tabs Section
                        </a>

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'contentSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#contentSection" role="tab">
                            service content
                        </a>

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'medicalSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#medicalSection" role="tab">
                            Medical content
                        </a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'medicalTripSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#medicalTripSection" role="tab">
                            Medical Trip
                        </a>

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'supportSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#supportSection" role="tab">
                            Support Banner
                        </a>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="tab-content">
                        <!-- ================= Banner Section ================= -->
                        <div class="tab-pane fade <?php echo e($activeTab == 'bannerSection' ? 'show active' : ''); ?>"
                            id="bannerSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Banner Section</h1>
                                    <hr>
                                    <form method="POST" action="<?php echo e(route('admin.hospital-international.banner.store')); ?>"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="active_tab" value="bannerSection">
                                        <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                        <input type="hidden" name="banner_id" value="<?php echo e($banner->id ?? ''); ?>">
                                        <?php echo csrf_field(); ?>

                                        <div class="row">
                                            <!-- LEFT -->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="title"><?php echo e(trans('cruds.spaciality.fields.title')); ?></label>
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
                                                        class="help-block"><?php echo e(trans('cruds.spaciality.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="button_text">Button Text</label>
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
                                                        class="help-block"><?php echo e(trans('cruds.spaciality.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <!-- LEFT -->
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required" for="banner_description">
                                                        <?php echo e(trans('cruds.spaciality.fields.description')); ?>

                                                    </label>

                                                    <textarea class="form-control <?php echo e($errors->has('banner_description') ? 'is-invalid' : ''); ?>" name="banner_description"
                                                        id="banner_description" rows="2"><?php echo e(old('banner_description', $banner->description ?? '')); ?></textarea>

                                                    <?php if($errors->has('banner_description')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('banner_description')); ?>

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
                        <div class="tab-pane fade <?php echo e($activeTab == 'tabsSection' ? 'show active' : ''); ?>"
                            id="tabsSection" role="tabpanel">
                            <h1 class="mb-3">Tabs Section</h1>
                            <hr>
                            <form method="POST" action="<?php echo e(route('admin.hospital-international.tabs.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="active_tab" value="tabsSection">
                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">

                                <div id="international-icu-tabs-wrapper">
                                    <?php
                                        $tabRows = old(
                                            'tabs',
                                            $icuTabs
                                                ->map(fn($tab) => [
                                                    'id' => $tab->id,
                                                    'heading' => $tab->heading,
                                                    'bed_count' => $tab->bed_count,
                                                    'content' => $tab->content,
                                                ])
                                                ->values()
                                                ->all(),
                                        );

                                        if (empty($tabRows)) {
                                            $tabRows = [['id' => '', 'heading' => '', 'bed_count' => '', 'content' => '']];
                                        }
                                    ?>

                                    <?php $__currentLoopData = $tabRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="international-icu-tab-row feature-row border p-3 mb-3">
                                            <input type="hidden" name="tabs[<?php echo e($index); ?>][id]"
                                                value="<?php echo e($tab['id'] ?? ''); ?>">

                                            <div class="form-group">
                                                <label class="required">Tab Heading</label>
                                                <input type="text" name="tabs[<?php echo e($index); ?>][heading]"
                                                    value="<?php echo e($tab['heading'] ?? ''); ?>"
                                                    class="form-control <?php $__errorArgs = ["tabs.$index.heading"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    placeholder="Enter tab heading">
                                                <?php $__errorArgs = ["tabs.$index.heading"];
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
                                                <label>Bed Count</label>
                                                <input type="text" name="tabs[<?php echo e($index); ?>][bed_count]"
                                                    value="<?php echo e($tab['bed_count'] ?? ''); ?>"
                                                    class="form-control <?php $__errorArgs = ["tabs.$index.bed_count"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                    placeholder="Example: 30 BEDS">
                                                <?php $__errorArgs = ["tabs.$index.bed_count"];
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
                                                <label class="required">ICU Tab Content</label>
                                                <textarea name="tabs[<?php echo e($index); ?>][content]" rows="8"
                                                    class="form-control international-icu-tab-editor <?php $__errorArgs = ["tabs.$index.content"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e($tab['content'] ?? ''); ?></textarea>
                                                <?php $__errorArgs = ["tabs.$index.content"];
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

                                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-international-icu-tab">
                                                Remove
                                            </button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                <button type="button" id="addInternationalIcuTab" class="btn btn-primary mb-3">
                                    + Add Tab
                                </button>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade <?php echo e($activeTab == 'contentSection' ? 'show active' : ''); ?>"
                            id="contentSection" role="tabpanel">
                            <h1 class="mb-3">Content Section</h1>
                            <hr>
                            <form method="POST" action="<?php echo e(route('admin.hospital-international.content.store')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="active_tab" value="contentSection">
                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                <input type="hidden" name="content_id" value="<?php echo e($content->id ?? ''); ?>">

                                <!-- Title -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required">Title</label>
                                            <input type="text" name="title"
                                                class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('title', $content->title ?? '')); ?>"
                                                placeholder="Enter title">

                                            <?php if($errors->has('title')): ?>
                                                <div class="invalid-feedback">
                                                    <?php echo e($errors->first('title')); ?>

                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub Title -->
                                <div class="row">
                                    <!-- LEFT -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required" for="description">
                                                <?php echo e(trans('cruds.icu.fields.description')); ?>

                                            </label>

                                            <textarea class="form-control <?php echo e($errors->has('content_description') ? 'is-invalid' : ''); ?>"
                                                name="content_description" id="content_description" rows="2"><?php echo e(old('content_description', $content->description ?? '')); ?></textarea>

                                            <?php if($errors->has('content_description')): ?>
                                                <div class="invalid-feedback">
                                                    <?php echo e($errors->first('content_description')); ?>

                                                </div>
                                            <?php endif; ?>
                                        </div>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">Opinion Button Text</label>
                                            <input type="text" name="opinion_button_text"
                                                class="form-control <?php echo e($errors->has('opinion_button_text') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('opinion_button_text', $content->opinion_button_text ?? '')); ?>"
                                                placeholder="Enter opinion button text">
                                            <?php if($errors->has('opinion_button_text')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('opinion_button_text')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">Opinion Button URL</label>
                                            <input type="text" name="opinion_button_url"
                                                class="form-control <?php echo e($errors->has('opinion_button_url') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('opinion_button_url', $content->opinion_button_url ?? '')); ?>"
                                                placeholder="Enter opinion button URL">
                                            <?php if($errors->has('opinion_button_url')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('opinion_button_url')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">WhatsApp Number</label>
                                            <input type="text" name="whatsapp_number"
                                                class="form-control <?php echo e($errors->has('whatsapp_number') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('whatsapp_number', $content->whatsapp_number ?? '')); ?>"
                                                placeholder="Enter WhatsApp number with country code">
                                            <?php if($errors->has('whatsapp_number')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('whatsapp_number')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">Services Title</label>
                                            <input type="text" name="services_title"
                                                class="form-control <?php echo e($errors->has('services_title') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('services_title', $content->services_title ?? '')); ?>"
                                                placeholder="Enter services title">
                                            <?php if($errors->has('services_title')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('services_title')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Image Upload -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required">Image</label>

                                            <div class="image-box" onclick="document.getElementById('images').click();">
                                                <?php if(isset($content) && $content->image): ?>
                                                    <img src="<?php echo e(asset($content->image)); ?>" id="image-Preview"
                                                        style="width:100%; display:block;">
                                                <?php else: ?>
                                                    <div class="triangle-placeholder" id="triangle-Placeholder">
                                                    </div>
                                                    <img id="image-Preview" style="display:none;">
                                                <?php endif; ?>
                                            </div>
                                            <input type="file" name="images" id="images" accept="image/*"
                                                class="d-none <?php echo e($errors->has('images') ? 'is-invalid' : ''); ?>"
                                                onchange="previewcontentImage(this)">

                                            <?php if($errors->has('images')): ?>
                                                <div class="invalid-feedback d-block">
                                                    <?php echo e($errors->first('images')); ?>

                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required">Decorative SVG</label>
                                            <textarea name="decoration_svg" rows="5"
                                                class="form-control <?php echo e($errors->has('decoration_svg') ? 'is-invalid' : ''); ?>"><?php echo e(old('decoration_svg', $content->decoration_svg ?? '')); ?></textarea>
                                            <?php if($errors->has('decoration_svg')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('decoration_svg')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Dynamic Content Rows -->
                                <div id="content-wrapper">

                                    <?php
                                        $oldHeadings = old('heading');
                                        $oldDescriptions = old('sub_description');
                                        $oldIds = old('sub_content_id');
                                        $dbContents =
                                            isset($content) && $content->subContents
                                                ? $content->subContents
                                                : collect();
                                    ?>

                                    <?php if(is_array($oldHeadings)): ?>
                                        <?php $__currentLoopData = $oldHeadings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="feature-row border p-3 mb-3 position-relative">

                                                <input type="hidden" name="sub_content_id[]"
                                                    value="<?php echo e($oldIds[$index] ?? ''); ?>">

                                                <div class="form-group">
                                                    <label class="required">Heading</label>
                                                    <input type="text" name="heading[]"
                                                        value="<?php echo e(old('heading.' . $index)); ?>"
                                                        class="form-control <?php echo e($errors->has('heading.' . $index) ? 'is-invalid' : ''); ?>">

                                                    <?php if($errors->has('heading.' . $index)): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('heading.' . $index)); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="form-group mt-2">
                                                    <label class="required">Description</label>
                                                    <textarea name="sub_description[]" rows="3"
                                                        class="form-control <?php echo e($errors->has('sub_description.' . $index) ? 'is-invalid' : ''); ?>"><?php echo e(old('sub_description.' . $index)); ?></textarea>

                                                    <?php if($errors->has('sub_description.' . $index)): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('sub_description.' . $index)); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                                <button type="button" class="btn btn-danger btn-sm remove-row">
                                                    Remove
                                                </button>

                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php elseif(isset($section) && $dbContents->count()): ?>
                                        <?php $__currentLoopData = $dbContents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="feature-row border p-3 mb-3">
                                                <input type="hidden" name="sub_content_id[]"
                                                    value="<?php echo e($sub->id); ?>">

                                                <div class="form-group">
                                                    <label class="required">Heading</label>
                                                    <input type="text" name="heading[]" value="<?php echo e($sub->heading); ?>"
                                                        class="form-control">
                                                </div>

                                                <div class="form-group mt-2">
                                                    <label class="required">Description</label>
                                                    <textarea name="sub_description[]" rows="3" class="form-control"><?php echo e($sub->description); ?></textarea>
                                                </div>

                                                <button type="button" class="btn btn-danger btn-sm remove-row">
                                                    Remove
                                                </button>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <div class="feature-row border p-3 mb-3">
                                            <input type="hidden" name="sub_content_id[]" value="">

                                            <div class="form-group">
                                                <label class="required">Heading</label>
                                                <input type="text" name="heading[]" class="form-control">
                                            </div>

                                            <div class="form-group mt-2">
                                                <label class="required">Description</label>
                                                <textarea name="sub_description[]" rows="3" class="form-control"></textarea>
                                            </div>

                                            <button type="button" class="btn btn-danger btn-sm remove-row">
                                                Remove
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                </div>

                                <!-- Add Row Button -->
                                <button type="button" id="addContentRow" class="btn btn-primary mb-3">
                                    + Add Row
                                </button>

                                <!-- Submit -->
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">
                                        Save
                                    </button>
                                </div>

                            </form>

                        </div>

                        <div class="tab-pane fade <?php echo e($activeTab == 'medicalSection' ? 'show active' : ''); ?>"
                            id="medicalSection" role="tabpanel">
                            <h1 class="mb-3">Medical Content Section</h1>
                            <hr>
                            <form method="POST" action="<?php echo e(route('admin.hospital-international.section.store')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="active_tab" value="medicalSection">
                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                <input type="hidden" name="content_id" value="<?php echo e($section->id ?? ''); ?>">

                                <!-- Title -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required">Title</label>
                                            <input type="text" name="title"
                                                class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('title', $section->title ?? '')); ?>"
                                                placeholder="Enter title">

                                            <?php if($errors->has('title')): ?>
                                                <div class="invalid-feedback">
                                                    <?php echo e($errors->first('title')); ?>

                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required">Sub Title</label>
                                            <input type="text" name="sub_title"
                                                class="form-control <?php echo e($errors->has('sub_title') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('sub_title', $section->sub_title ?? '')); ?>"
                                                placeholder="Enter sub title">

                                            <?php if($errors->has('sub_title')): ?>
                                                <div class="invalid-feedback">
                                                    <?php echo e($errors->first('sub_title')); ?>

                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <!-- Dynamic Content Rows -->
                                <div id="contents-wrapper">

                                    <?php
                                        $oldHeadings = old('text');
                                        $oldIds = old('sub_contents_id');
                                        $dbContents =
                                            isset($section) && $section->subContents
                                                ? $section->subContents
                                                : collect();
                                    ?>

                                    <?php if(is_array($oldHeadings)): ?>
                                        <?php $__currentLoopData = $oldHeadings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="feature-row border p-3 mb-3 position-relative">

                                                <input type="hidden" name="sub_contents_id[]"
                                                    value="<?php echo e($oldIds[$index] ?? ''); ?>">

                                                <div class="form-group">
                                                    <label class="required">Text</label>
                                                    <input type="text" name="text[]"
                                                        value="<?php echo e(old('text.' . $index)); ?>"
                                                        class="form-control <?php echo e($errors->has('text.' . $index) ? 'is-invalid' : ''); ?>">

                                                    <?php if($errors->has('text.' . $index)): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('text.' . $index)); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                                <button type="button" class="btn btn-danger btn-sm remove-row">
                                                    Remove
                                                </button>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php elseif(isset($content) && $dbContents->count()): ?>
                                        <?php $__currentLoopData = $dbContents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="feature-row border p-3 mb-3">
                                                <input type="hidden" name="sub_contents_id[]"
                                                    value="<?php echo e($sub->id); ?>">

                                                <div class="form-group">
                                                    <label class="required">Text</label>
                                                    <input type="text" name="text[]" value="<?php echo e($sub->text); ?>"
                                                        class="form-control">
                                                </div>

                                                <button type="button" class="btn btn-danger btn-sm remove-row">
                                                    Remove
                                                </button>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <div class="feature-row border p-3 mb-3">
                                            <input type="hidden" name="sub_contents_id[]" value="">

                                            <div class="form-group">
                                                <label class="required">Text</label>
                                                <input type="text" name="text[]" class="form-control">
                                            </div>

                                            <button type="button" class="btn btn-danger btn-sm remove-row">
                                                Remove
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                </div>

                                <!-- Add Row Button -->
                                <button type="button" id="addsectionRow" class="btn btn-primary mb-3">
                                    + Add Row
                                </button>

                                <!-- Submit -->
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">
                                        Save
                                    </button>
                                </div>

                            </form>

                        </div>
                        <div class="tab-pane fade <?php echo e($activeTab == 'medicalTripSection' ? 'show active' : ''); ?>"
                            id="medicalTripSection" role="tabpanel">
                            <h1 class="mb-3">Medical Trip Section</h1>
                            <hr>
                            <form method="POST" action="<?php echo e(route('admin.hospital-international.medical.store')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="active_tab" value="medicalTripSection">
                                <input name="medical_id" value="<?php echo e($medical->id ?? ''); ?>" type="hidden">
                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required">Title</label>
                                            <input type="text" name="title"
                                                class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('title', $medical->title ?? '')); ?>"
                                                placeholder="Enter title">

                                            <?php if($errors->has('title')): ?>
                                                <div class="invalid-feedback">
                                                    <?php echo e($errors->first('title')); ?>

                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="required">Sub Title</label>
                                            <input type="text" name="sub_title"
                                                class="form-control <?php echo e($errors->has('sub_title') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('sub_title', $medical->sub_title ?? '')); ?>"
                                                placeholder="Enter sub title">

                                            <?php if($errors->has('sub_title')): ?>
                                                <div class="invalid-feedback">
                                                    <?php echo e($errors->first('sub_title')); ?>

                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div id="international-medical-wrapper">
                                    <?php
                                        $medicalData = old(
                                            'medical',
                                            isset($medical) ? $medical->contents->toArray() : [[]],
                                        );
                                    ?>

                                    <?php $__currentLoopData = $medicalData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="medical-trip-row border p-3 mb-3">
                                            <input type="hidden" name="medical[<?php echo e($index); ?>][content_id]"
                                                value="<?php echo e($item['id'] ?? ''); ?>">

                                            <div class="form-group mt-2">
                                                <label>SVG Icon</label>
                                                <textarea name="medical[<?php echo e($index); ?>][icon]" rows="5"
                                                    class="form-control <?php $__errorArgs = ["medical.$index.icon"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old("medical.$index.icon", $item['icon'] ?? '')); ?></textarea>
                                                <?php $__errorArgs = ["medical.$index.icon"];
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
                                                <label>Heading</label>
                                                <input type="text" name="medical[<?php echo e($index); ?>][heading]"
                                                    value="<?php echo e(old("medical.$index.heading", $item['heading'] ?? '')); ?>"
                                                    class="form-control <?php $__errorArgs = ["medical.$index.heading"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">

                                                <?php $__errorArgs = ["medical.$index.heading"];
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
                                                <label>Description</label>
                                                <textarea name="medical[<?php echo e($index); ?>][description]"
                                                    class="form-control <?php $__errorArgs = ["medical.$index.description"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old("medical.$index.description", $item['description'] ?? '')); ?></textarea>

                                                <?php $__errorArgs = ["medical.$index.description"];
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

                                            <div class="form-group mt-3">
                                                <label>Texts</label>

                                                <div class="international-extra-text-wrapper">
                                                    <?php
                                                        $texts = old(
                                                            "medical.$index.texts",
                                                            $item['subcontents'] ?? [['id' => '', 'text' => '']],
                                                        );
                                                    ?>

                                                    <?php $__currentLoopData = $texts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tIndex => $textItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="input-group mb-2">
                                                            <input type="hidden"
                                                                name="medical[<?php echo e($index); ?>][texts][<?php echo e($tIndex); ?>][sub_content_id]"
                                                                value="<?php echo e($textItem['id'] ?? ''); ?>">

                                                            <input type="text"
                                                                name="medical[<?php echo e($index); ?>][texts][<?php echo e($tIndex); ?>][text]"
                                                                value="<?php echo e($textItem['text'] ?? ''); ?>"
                                                                class="form-control <?php $__errorArgs = ["medical.$index.texts.$tIndex.text"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">

                                                            <button type="button" class="btn btn-danger remove-international-text">
                                                                Remove
                                                            </button>

                                                            <?php $__errorArgs = ["medical.$index.texts.$tIndex.text"];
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
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>

                                                <button type="button"
                                                    class="btn btn-info btn-sm add-international-extra-text mt-2">
                                                    + Add Text
                                                </button>
                                            </div>

                                            <button type="button" class="btn btn-danger btn-sm remove-medical-row">
                                                Remove
                                            </button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                                <button type="button" id="addInternationalMedicalRow" class="btn btn-primary mb-3">
                                    + Add Row
                                </button>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">
                                        Save
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade <?php echo e($activeTab == 'supportSection' ? 'show active' : ''); ?>"
                            id="supportSection" role="tabpanel">
                            <h1 class="mb-3">International Patient Support Banner</h1>
                            <hr>
                            <form method="POST" action="<?php echo e(route('admin.hospital-international.support.store')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="active_tab" value="supportSection">
                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                <input type="hidden" name="support_id" value="<?php echo e($support->id ?? ''); ?>">

                                <div class="form-group">
                                    <label class="required">Title</label>
                                    <input type="text" name="title"
                                        class="form-control <?php echo e($errors->has('title') ? 'is-invalid' : ''); ?>"
                                        value="<?php echo e(old('title', $support->title ?? '')); ?>" placeholder="Enter title">
                                    <?php if($errors->has('title')): ?>
                                        <div class="invalid-feedback"><?php echo e($errors->first('title')); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label class="required">Description</label>
                                    <textarea name="description" rows="3"
                                        class="form-control <?php echo e($errors->has('description') ? 'is-invalid' : ''); ?>"><?php echo e(old('description', $support->description ?? '')); ?></textarea>
                                    <?php if($errors->has('description')): ?>
                                        <div class="invalid-feedback"><?php echo e($errors->first('description')); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label class="required">Background Image</label>
                                    <div class="image-box"
                                        onclick="document.getElementById('supportBackgroundImage').click();">
                                        <?php if(!empty($support->background_image)): ?>
                                            <img src="<?php echo e(asset($support->background_image)); ?>" id="supportBackgroundImagePreview"
                                                style="width:100%; display:block;">
                                        <?php else: ?>
                                            <div class="triangle-placeholder" id="supportBackgroundImagePlaceholder"></div>
                                            <img id="supportBackgroundImagePreview" style="display:none;">
                                        <?php endif; ?>
                                    </div>
                                    <input type="file" name="background_image" id="supportBackgroundImage" accept="image/*"
                                        class="d-none <?php echo e($errors->has('background_image') ? 'is-invalid' : ''); ?>"
                                        onchange="previewSupportBackgroundImage(this)">
                                    <?php if($errors->has('background_image')): ?>
                                        <div class="invalid-feedback"><?php echo e($errors->first('background_image')); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">Call Number</label>
                                            <input type="text" name="call_number"
                                                class="form-control <?php echo e($errors->has('call_number') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('call_number', $support->call_number ?? '')); ?>"
                                                placeholder="Enter call number">
                                            <?php if($errors->has('call_number')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('call_number')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">WhatsApp Number</label>
                                            <input type="text" name="whatsapp_number"
                                                class="form-control <?php echo e($errors->has('whatsapp_number') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('whatsapp_number', $support->whatsapp_number ?? '')); ?>"
                                                placeholder="Enter WhatsApp number with country code">
                                            <?php if($errors->has('whatsapp_number')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('whatsapp_number')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">Call Button Text</label>
                                            <input type="text" name="call_button_text"
                                                class="form-control <?php echo e($errors->has('call_button_text') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('call_button_text', $support->call_button_text ?? '')); ?>"
                                                placeholder="Enter call button text">
                                            <?php if($errors->has('call_button_text')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('call_button_text')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="required">WhatsApp Button Text</label>
                                            <input type="text" name="whatsapp_button_text"
                                                class="form-control <?php echo e($errors->has('whatsapp_button_text') ? 'is-invalid' : ''); ?>"
                                                value="<?php echo e(old('whatsapp_button_text', $support->whatsapp_button_text ?? '')); ?>"
                                                placeholder="Enter WhatsApp button text">
                                            <?php if($errors->has('whatsapp_button_text')): ?>
                                                <div class="invalid-feedback"><?php echo e($errors->first('whatsapp_button_text')); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    <?php echo $__env->make('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <script>
        const internationalSuccessAlert = document.getElementById('internationalSuccessAlert');

        if (internationalSuccessAlert) {
            window.setTimeout(function() {
                internationalSuccessAlert.classList.remove('show');

                window.setTimeout(function() {
                    internationalSuccessAlert.remove();
                }, 150);
            }, 2000);
        }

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

        function previewcontentImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById('image-Preview');
                    const triangle = document.getElementById('triangle-Placeholder');

                    img.src = e.target.result;
                    img.style.display = 'block';
                    triangle.style.display = 'none';
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewSupportBackgroundImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById('supportBackgroundImagePreview');
                    const triangle = document.getElementById('supportBackgroundImagePlaceholder');

                    img.src = e.target.result;
                    img.style.display = 'block';

                    if (triangle) {
                        triangle.style.display = 'none';
                    }
                };

                reader.readAsDataURL(input.files[0]);
            }
        }


        document.getElementById('addContentRow').addEventListener('click', function() {

            let wrapper = document.getElementById('content-wrapper');

            let html = `
    <div class="feature-row border p-3 mb-3">
        <div class="form-group">
            <label>Heading</label>
            <input type="text" name="heading[]" class="form-control">
        </div>
        <div class="form-group mt-2">
            <label>Description</label>
            <textarea class="form-control" name="sub_description[]" rows="3"></textarea>
        </div>
        <button type="button"
                class="btn btn-danger btn-sm remove-row">
            Remove
        </button>
    </div>
    `;

            wrapper.insertAdjacentHTML('beforeend', html);
        });

        document.getElementById('addsectionRow').addEventListener('click', function() {

            let wrapper = document.getElementById('contents-wrapper');

            let html = `
    <div class="feature-row border p-3 mb-3">
        <div class="form-group">
            <label>Text</label>
            <input type="text" name="text[]" class="form-control">
        </div>
        <button type="button"
                class="btn btn-danger btn-sm remove-row">
            Remove
        </button>
    </div>
    `;

            wrapper.insertAdjacentHTML('beforeend', html);
        });

        document.addEventListener("DOMContentLoaded", function() {
            let medicalIndex = document.querySelectorAll('#international-medical-wrapper .medical-trip-row').length;
            const addInternationalMedicalRowButton = document.getElementById("addInternationalMedicalRow");

            if (!addInternationalMedicalRowButton) {
                return;
            }

            addInternationalMedicalRowButton.addEventListener("click", function() {
                let wrapper = document.getElementById("international-medical-wrapper");

                let row = `
        <div class="medical-trip-row border p-3 mb-3">
            <input type="hidden" name="medical[${medicalIndex}][content_id]" value="">

            <div class="form-group mt-2">
                <label>SVG Icon</label>
                <textarea name="medical[${medicalIndex}][icon]" rows="5" class="form-control"></textarea>
            </div>

            <div class="form-group mt-2">
                <label>Heading</label>
                <input type="text" name="medical[${medicalIndex}][heading]" class="form-control">
            </div>

            <div class="form-group mt-2">
                <label>Description</label>
                <textarea name="medical[${medicalIndex}][description]" class="form-control"></textarea>
            </div>

            <div class="form-group mt-3">
                <label>Texts</label>
                <div class="international-extra-text-wrapper">
                    <div class="input-group mb-2">
                        <input type="hidden" name="medical[${medicalIndex}][texts][0][sub_content_id]" value="">
                        <input type="text" name="medical[${medicalIndex}][texts][0][text]" class="form-control">
                        <button type="button" class="btn btn-danger remove-international-text">Remove</button>
                    </div>
                </div>
                <button type="button" class="btn btn-info btn-sm add-international-extra-text mt-2">
                    + Add Text
                </button>
            </div>

            <button type="button" class="btn btn-danger btn-sm remove-medical-row">
                Remove
            </button>
        </div>`;

                wrapper.insertAdjacentHTML("beforeend", row);
                medicalIndex++;
            });

            document.addEventListener("click", function(e) {
                if (e.target.classList.contains("add-international-extra-text")) {
                    let row = e.target.closest(".medical-trip-row");
                    let wrapper = row.querySelector(".international-extra-text-wrapper");
                    let indexMatch = row.querySelector('input[name*="[content_id]"]').name.match(/medical\[(\d+)\]/);
                    let index = indexMatch ? indexMatch[1] : 0;
                    let textIndex = wrapper.querySelectorAll(".input-group").length;

                    wrapper.insertAdjacentHTML("beforeend", `
                <div class="input-group mb-2">
                    <input type="hidden" name="medical[${index}][texts][${textIndex}][sub_content_id]" value="">
                    <input type="text" name="medical[${index}][texts][${textIndex}][text]" class="form-control">
                    <button type="button" class="btn btn-danger remove-international-text">Remove</button>
                </div>
            `);
                }

                if (e.target.closest(".remove-international-text")) {
                    e.target.closest(".input-group").remove();
                }

                if (e.target.closest(".remove-medical-row")) {
                    e.target.closest(".medical-trip-row").remove();
                }
            });
        });

        // âœ… Open file picker (works for dynamic rows)
        document.addEventListener('click', function(e) {
            if (e.target.closest('.image-trigger')) {
                let row = e.target.closest('.feature-row');
                row.querySelector('.image-input').click();
            }
        });

           document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('.feature-row').remove();
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const tabsWrapper = document.getElementById('international-icu-tabs-wrapper');
            const addTabButton = document.getElementById('addInternationalIcuTab');

            if (!tabsWrapper || !addTabButton) {
                return;
            }

            const initializeIcuTabEditor = function(textarea) {
                if (!textarea || textarea.dataset.editorInitialized || !window.ClassicEditor) {
                    return;
                }

                textarea.dataset.editorInitialized = 'true';

                ClassicEditor.create(textarea).catch(function(error) {
                    textarea.dataset.editorInitialized = '';
                    console.error(error);
                });
            };

            const getNextTabIndex = function() {
                const indexes = Array.from(tabsWrapper.querySelectorAll('input[name^="tabs["][name$="[id]"]'))
                    .map(function(input) {
                        const match = input.name.match(/tabs\[(\d+)\]/);
                        return match ? Number(match[1]) : -1;
                    });

                return indexes.length ? Math.max.apply(null, indexes) + 1 : 0;
            };

            tabsWrapper.querySelectorAll('.international-icu-tab-editor').forEach(initializeIcuTabEditor);

            addTabButton.addEventListener('click', function() {
                const index = getNextTabIndex();

                tabsWrapper.insertAdjacentHTML('beforeend', `
                    <div class="international-icu-tab-row feature-row border p-3 mb-3">
                        <input type="hidden" name="tabs[${index}][id]" value="">

                        <div class="form-group">
                            <label class="required">Tab Heading</label>
                            <input type="text" name="tabs[${index}][heading]" class="form-control" placeholder="Enter tab heading">
                        </div>

                        <div class="form-group mt-2">
                            <label>Bed Count</label>
                            <input type="text" name="tabs[${index}][bed_count]" class="form-control" placeholder="Example: 30 BEDS">
                        </div>

                        <div class="form-group mt-2">
                            <label class="required">ICU Tab Content</label>
                            <textarea name="tabs[${index}][content]" rows="8" class="form-control international-icu-tab-editor"></textarea>
                        </div>

                        <button type="button" class="btn btn-danger btn-sm mt-2 remove-international-icu-tab">
                            Remove
                        </button>
                    </div>
                `);

                initializeIcuTabEditor(tabsWrapper.querySelector(`textarea[name="tabs[${index}][content]"]`));
            });

            document.addEventListener('click', function(event) {
                const removeButton = event.target.closest('.remove-international-icu-tab');

                if (removeButton) {
                    removeButton.closest('.international-icu-tab-row').remove();
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/hospital-international/create.blade.php ENDPATH**/ ?>