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

        #icuMenu {
            position: sticky;
            top: 20px;
        }

        .feature-row,
        .home-feature-row {
            border: 1px solid #d9d9d9;
            border-radius: 8px;
            background: #fbfbfb;
        }

        .feature-row .image-box,
        .home-feature-row .image-box {
            width: 100%;
            max-width: 220px;
            height: 200px;
        }

        .icu-tab-pane .section-title {
            margin-bottom: 0.35rem;
        }

        .icu-tab-pane .section-copy {
            margin-bottom: 1.5rem;
            color: #6c757d;
        }

        .home-success-alert {
            margin-bottom: 1.5rem;
            border-radius: 18px;
            border: 0;
        }
    </style>
    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>
                <?php echo e(trans('global.create')); ?> Home</p>
        </div>

        <div class="card-body">
            <?php if(session('success')): ?>
                <div class="alert alert-success fade show home-success-alert" role="alert">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            
            <div class="row">

                <!-- LEFT SIDEBAR -->
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'bannerSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#bannerSection" role="tab">
                            home 1
                        </a>

                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'feature_Section' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#feature_Section" role="tab">
                            home 2 - Choose Section
                        </a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'contentSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#contentSection" role="tab">
                            home 3
                        </a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'teamSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#teamSection" role="tab">
                            home 4 - Team Section
                        </a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'Section' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#Section" role="tab">
                            home 5
                        </a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'mediaTabs' ? 'active' : ''); ?>" data-bs-toggle="tab" href="#mediaTabs" role="tab">home 6 - Tabs</a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'mediaBlog' ? 'active' : ''); ?>" data-bs-toggle="tab" href="#mediaBlog" role="tab">home 7 - Blog</a>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="tab-content" id="homeTabContent">
                        <?php echo $__env->make('admin.home.media-editor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <!-- ================= Banner Section ================= -->
                        <div class="tab-pane fade <?php echo e($activeTab == 'bannerSection' ? 'show active' : ''); ?>"
                            id="bannerSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Banner Section</h1>
                                    <hr>
                                    <form method="POST" action="<?php echo e(route('admin.banners.store')); ?>"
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
                                                        for="title"><?php echo e(trans('cruds.director.fields.title')); ?></label>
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
                                                        class="help-block"><?php echo e(trans('cruds.director.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="button_text"><?php echo e(trans('cruds.director.fields.button_text')); ?></label>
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
                                                        class="help-block"><?php echo e(trans('cruds.director.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <?php $__currentLoopData = ['appointment' => 'First Button', 'checkup' => 'Third Button']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $buttonKey => $buttonLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $textField = $buttonKey . '_button_text';
                                                    $urlField = $buttonKey . '_button_url';
                                                    $defaultText = $buttonKey === 'appointment' ? 'Book an Appointment' : 'Book Health Checkup';
                                                ?>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="<?php echo e($textField); ?>"><?php echo e($buttonLabel); ?> Text</label>
                                                        <input class="form-control <?php echo e($errors->has($textField) ? 'is-invalid' : ''); ?>"
                                                            type="text" name="<?php echo e($textField); ?>" id="<?php echo e($textField); ?>" maxlength="255"
                                                            value="<?php echo e(old($textField, $edit_banner->{$textField} ?? $defaultText)); ?>"
                                                            placeholder="<?php echo e($defaultText); ?>">
                                                        <?php $__errorArgs = [$textField];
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
                                                        <label for="<?php echo e($urlField); ?>"><?php echo e($buttonLabel); ?> URL</label>
                                                        <input class="form-control <?php echo e($errors->has($urlField) ? 'is-invalid' : ''); ?>"
                                                            type="url" name="<?php echo e($urlField); ?>" id="<?php echo e($urlField); ?>" maxlength="2048"
                                                            value="<?php echo e(old($urlField, $edit_banner->{$urlField} ?? '')); ?>"
                                                            placeholder="https://example.com/booking">
                                                        <?php $__errorArgs = [$urlField];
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
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                        <div class="tab-pane fade <?php echo e($activeTab == 'contentSection' ? 'show active' : ''); ?>"
                            id="contentSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">content</h1>
                                    <hr>
                                    <div id="section-wrapper">
                                        <div class="section-item border p-3 mb-3">
                                            <form method="POST" action="<?php echo e(route('admin.content.store')); ?>"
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
                                                            <label class="required" for="title">Tag Text</label>
                                                            <input
                                                                class="form-control <?php echo e($errors->has('content_btn_text') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="content_btn_text"
                                                                placeholder="Enter button text" id="content_btn_text"
                                                                value="<?php echo e(old('content_btn_text', $edit_content->button_text ?? '')); ?>">
                                                            <?php if($errors->has('content_btn_text')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('content_btn_text')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                            <span
                                                                class="help-block"><?php echo e(trans('cruds.director.fields.name_helper')); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="required" for="title">Heading</label>
                                                            <input
                                                                class="form-control <?php echo e($errors->has('content_heading') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="content_heading"
                                                                placeholder="Enter heading" id="content_heading"
                                                                value="<?php echo e(old('content_heading', $edit_content->heading ?? '')); ?>">
                                                            <?php if($errors->has('content_heading')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('content_heading')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                            <span
                                                                class="help-block"><?php echo e(trans('cruds.director.fields.name_helper')); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="required" for="title">Sub Heading</label>
                                                            <textarea
                                                                class="form-control <?php echo e($errors->has('content_sub_heading') ? 'is-invalid' : ''); ?>"
                                                                name="content_sub_heading" id="content_sub_heading_editor"
                                                                rows="5"><?php echo e(old('content_sub_heading', $edit_content->sub_heading ?? '')); ?></textarea>
                                                            <?php if($errors->has('content_sub_heading')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('content_sub_heading')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                            <span
                                                                class="help-block"><?php echo e(trans('cruds.director.fields.name_helper')); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="content_action_button_text">Button Text</label>
                                                            <input
                                                                class="form-control <?php echo e($errors->has('content_action_button_text') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="content_action_button_text"
                                                                id="content_action_button_text"
                                                                value="<?php echo e(old('content_action_button_text', $edit_content->action_button_text ?? '')); ?>">
                                                            <?php if($errors->has('content_action_button_text')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('content_action_button_text')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="content_action_button_url">Button URL</label>
                                                            <input
                                                                class="form-control <?php echo e($errors->has('content_action_button_url') ? 'is-invalid' : ''); ?>"
                                                                type="url" name="content_action_button_url"
                                                                id="content_action_button_url"
                                                                placeholder="https://example.com/page"
                                                                value="<?php echo e(old('content_action_button_url', $edit_content->action_button_url ?? '')); ?>">
                                                            <?php if($errors->has('content_action_button_url')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('content_action_button_url')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php
                                                    $contentCards = $edit_content?->subContent ?? collect();
                                                    $contentCard = $contentCards->first();
                                                    $contentImage2 =
                                                        $contentCard?->image_2 ??
                                                        optional($contentCards->get(1))->image;
                                                    $contentImage3 =
                                                        $contentCard?->image_3 ??
                                                        optional($contentCards->get(2))->image;
                                                ?>
                                                <div class="border p-3 mb-3">
                                                    <input type="hidden" name="sub_content_id"
                                                        value="<?php echo e(old('sub_content_id', $contentCard?->id ?? '')); ?>">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="required">Title</label>
                                                                <input type="text" name="content_title"
                                                                    value="<?php echo e(old('content_title', $contentCard?->title ?? '')); ?>"
                                                                    class="form-control <?php echo e($errors->has('content_title') ? 'is-invalid' : ''); ?>">

                                                                <?php if($errors->has('content_title')): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('content_title')); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="required">Description</label>
                                                                <textarea name="content_description"
                                                                    class="form-control <?php echo e($errors->has('content_description') ? 'is-invalid' : ''); ?>" rows="4"><?php echo e(old('content_description', $contentCard?->description ?? '')); ?></textarea>

                                                                <?php if($errors->has('content_description')): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('content_description')); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="required">Image 1</label>
                                                                <div class="image-box"
                                                                    onclick="document.getElementById('content_image').click();">
                                                                    <?php if(!empty($contentCard?->image)): ?>
                                                                        <img src="<?php echo e(asset($contentCard->image)); ?>"
                                                                            id="contentImagePreview"
                                                                            style="width:100%; display:block;">
                                                                    <?php else: ?>
                                                                        <div class="triangle-placeholder"
                                                                            id="contentImagePlaceholder"></div>
                                                                        <img id="contentImagePreview"
                                                                            style="display:none;">
                                                                    <?php endif; ?>
                                                                </div>
                                                                <input type="file" name="content_image"
                                                                    id="content_image" accept="image/*"
                                                                    class="d-none <?php echo e($errors->has('content_image') ? 'is-invalid' : ''); ?>"
                                                                    onchange="previewContentImage(this, 'contentImagePreview', 'contentImagePlaceholder')">

                                                                <?php if($errors->has('content_image')): ?>
                                                                    <div class="invalid-feedback d-block">
                                                                        <?php echo e($errors->first('content_image')); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Image 2</label>
                                                                <div class="image-box"
                                                                    onclick="document.getElementById('content_image_2').click();">
                                                                    <?php if(!empty($contentImage2)): ?>
                                                                        <img src="<?php echo e(asset($contentImage2)); ?>"
                                                                            id="contentImagePreview2"
                                                                            style="width:100%; display:block;">
                                                                    <?php else: ?>
                                                                        <div class="triangle-placeholder"
                                                                            id="contentImagePlaceholder2"></div>
                                                                        <img id="contentImagePreview2"
                                                                            style="display:none;">
                                                                    <?php endif; ?>
                                                                </div>
                                                                <input type="file" name="content_image_2"
                                                                    id="content_image_2" accept="image/*"
                                                                    class="d-none <?php echo e($errors->has('content_image_2') ? 'is-invalid' : ''); ?>"
                                                                    onchange="previewContentImage(this, 'contentImagePreview2', 'contentImagePlaceholder2')">

                                                                <?php if($errors->has('content_image_2')): ?>
                                                                    <div class="invalid-feedback d-block">
                                                                        <?php echo e($errors->first('content_image_2')); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Image 3</label>
                                                                <div class="image-box"
                                                                    onclick="document.getElementById('content_image_3').click();">
                                                                    <?php if(!empty($contentImage3)): ?>
                                                                        <img src="<?php echo e(asset($contentImage3)); ?>"
                                                                            id="contentImagePreview3"
                                                                            style="width:100%; display:block;">
                                                                    <?php else: ?>
                                                                        <div class="triangle-placeholder"
                                                                            id="contentImagePlaceholder3"></div>
                                                                        <img id="contentImagePreview3"
                                                                            style="display:none;">
                                                                    <?php endif; ?>
                                                                </div>
                                                                <input type="file" name="content_image_3"
                                                                    id="content_image_3" accept="image/*"
                                                                    class="d-none <?php echo e($errors->has('content_image_3') ? 'is-invalid' : ''); ?>"
                                                                    onchange="previewContentImage(this, 'contentImagePreview3', 'contentImagePlaceholder3')">

                                                                <?php if($errors->has('content_image_3')): ?>
                                                                    <div class="invalid-feedback d-block">
                                                                        <?php echo e($errors->first('content_image_3')); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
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
                        <div class="tab-pane fade <?php echo e($activeTab == 'teamSection' ? 'show active' : ''); ?>"
                            id="teamSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Team Section</h1>
                                    <hr>
                                    <form method="POST" action="<?php echo e(route('admin.team-section.store')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="active_tab" value="teamSection">
                                        <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                        <input type="hidden" name="team_section_id" value="<?php echo e($teamSection->id ?? ''); ?>">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="team_title">Title</label>
                                                    <input type="text" name="team_title" id="team_title"
                                                        value="<?php echo e(old('team_title', $teamSection->title ?? '')); ?>"
                                                        class="form-control <?php echo e($errors->has('team_title') ? 'is-invalid' : ''); ?>">
                                                    <?php if($errors->has('team_title')): ?>
                                                        <div class="invalid-feedback"><?php echo e($errors->first('team_title')); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="team_button_text">Button Text</label>
                                                    <input type="text" name="team_button_text" id="team_button_text"
                                                        value="<?php echo e(old('team_button_text', $teamSection->button_text ?? '')); ?>"
                                                        class="form-control <?php echo e($errors->has('team_button_text') ? 'is-invalid' : ''); ?>">
                                                    <?php if($errors->has('team_button_text')): ?>
                                                        <div class="invalid-feedback"><?php echo e($errors->first('team_button_text')); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="team_sub_title">Subtitle</label>
                                                    <textarea name="team_sub_title" id="team_sub_title" rows="4"
                                                        class="form-control <?php echo e($errors->has('team_sub_title') ? 'is-invalid' : ''); ?>"><?php echo e(old('team_sub_title', $teamSection->sub_title ?? '')); ?></textarea>
                                                    <?php if($errors->has('team_sub_title')): ?>
                                                        <div class="invalid-feedback"><?php echo e($errors->first('team_sub_title')); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="team_button_url">Button URL</label>
                                                    <input type="url" name="team_button_url" id="team_button_url"
                                                        placeholder="https://example.com/appointment"
                                                        value="<?php echo e(old('team_button_url', $teamSection->button_url ?? '')); ?>"
                                                        class="form-control <?php echo e($errors->has('team_button_url') ? 'is-invalid' : ''); ?>">
                                                    <?php if($errors->has('team_button_url')): ?>
                                                        <div class="invalid-feedback"><?php echo e($errors->first('team_button_url')); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <?php
                                            $oldTeamDepartments = old('team_department_id', []);
                                            $oldTeamDoctors = old('team_doctor_id', []);
                                            $oldTeamItemIds = old('team_item_id', []);
                                            $teamRows = is_array($oldTeamDepartments) && count($oldTeamDepartments)
                                                ? collect($oldTeamDepartments)->map(function ($departmentId, $index) use ($oldTeamDoctors, $oldTeamItemIds) {
                                                    return (object) [
                                                        'id' => $oldTeamItemIds[$index] ?? null,
                                                        'department_id' => $departmentId,
                                                        'doctor_id' => $oldTeamDoctors[$index] ?? null,
                                                    ];
                                                })
                                                : ($teamSection?->items->isNotEmpty()
                                                    ? $teamSection->items
                                                    : collect([(object) ['id' => null, 'department_id' => null, 'doctor_id' => null]]));
                                            $teamDoctorOptions = $teamDoctors->map(function ($doctor) {
                                                return [
                                                    'id' => (int) $doctor->id,
                                                    'name' => $doctor->name,
                                                    'department_ids' => $doctor->doctorDepartments
                                                        ->pluck('department_id')
                                                        ->map(fn ($departmentId) => (int) $departmentId)
                                                        ->values(),
                                                ];
                                            })->values();
                                        ?>

                                        <h5 class="mt-3 mb-3">Selected Doctors</h5>
                                        <div id="home-team-rows">
                                            <?php $__currentLoopData = $teamRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="home-team-row border rounded p-3 mb-3">
                                                    <input type="hidden" name="team_item_id[]" value="<?php echo e($row->id); ?>">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-md-0">
                                                                <label class="required">Department</label>
                                                                <select name="team_department_id[]" class="form-control home-team-department" required>
                                                                    <option value="">Select department</option>
                                                                    <?php $__currentLoopData = $teamDepartments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <option value="<?php echo e($department->id); ?>"
                                                                            <?php echo e((string) $row->department_id === (string) $department->id ? 'selected' : ''); ?>>
                                                                            <?php echo e($department->name); ?>

                                                                        </option>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-md-0">
                                                                <label class="required">Doctor</label>
                                                                <select name="team_doctor_id[]" class="form-control home-team-doctor"
                                                                    data-selected-doctor="<?php echo e($row->doctor_id); ?>" required disabled>
                                                                    <option value="">Select a department first</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button type="button" class="btn btn-danger btn-sm home-team-remove-row mt-3">Remove</button>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>

                                        <?php if($errors->has('team_doctor_id')): ?>
                                            <div class="text-danger mb-3"><?php echo e($errors->first('team_doctor_id')); ?></div>
                                        <?php endif; ?>

                                        <button type="button" id="addHomeTeamRow" class="btn btn-primary mb-3">+ Add Doctor</button>
                                        <div class="form-group">
                                            <button class="btn btn-success min-w-200" type="submit"><?php echo e(trans('global.save')); ?></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade <?php echo e($activeTab == 'Section' ? 'show active' : ''); ?>"
                            id="Section" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Section</h1>
                                    <hr>
                                    <div id="section-wrapper">
                                        <div class="section-item border p-3 mb-3">
                                            <form method="POST" action="<?php echo e(route('admin.section.store')); ?>"
                                                enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="active_tab" value="Section">
                                                <input type="hidden" name="section_id"
                                                    value="<?php echo e($edit_section->id ?? ''); ?>">
                                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                                <div class="row">
                                                    <!-- LEFT -->
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="required" for="title">Heading</label>
                                                            <input
                                                                class="form-control <?php echo e($errors->has('section_heading') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="section_heading"
                                                                placeholder="Enter Heading" id="section_heading"
                                                                value="<?php echo e(old('section_heading', $edit_section->heading ?? '')); ?>">
                                                            <?php if($errors->has('section_heading')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('section_heading')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                            <span
                                                                class="help-block"><?php echo e(trans('cruds.director.fields.name_helper')); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="required" for="title">Sub Heading</label>
                                                            <input
                                                                class="form-control <?php echo e($errors->has('section_sub_heading') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="section_sub_heading"
                                                                placeholder="Enter sub heading" id="section_sub_heading"
                                                                value="<?php echo e(old('section_sub_heading', $edit_section->sub_heading ?? '')); ?>">
                                                            <?php if($errors->has('section_sub_heading')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('section_sub_heading')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                            <span
                                                                class="help-block"><?php echo e(trans('cruds.director.fields.name_helper')); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="required" for="title">Title</label>
                                                            <input
                                                                class="form-control <?php echo e($errors->has('section_title') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="section_title"
                                                                placeholder="Enter heading" id="section_title"
                                                                value="<?php echo e(old('section_title', $edit_section->title ?? '')); ?>">
                                                            <?php if($errors->has('section_title')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('section_title')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                            <span
                                                                class="help-block"><?php echo e(trans('cruds.director.fields.name_helper')); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="required" for="title">Sub Title</label>
                                                            <input
                                                                class="form-control <?php echo e($errors->has('section_sub_title') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="section_sub_title"
                                                                placeholder="Enter heading" id="section_sub_title"
                                                                value="<?php echo e(old('section_sub_title', $edit_section->sub_title ?? '')); ?>">
                                                            <?php if($errors->has('section_sub_title')): ?>
                                                                <div class="invalid-feedback">
                                                                    <?php echo e($errors->first('section_sub_title')); ?>

                                                                </div>
                                                            <?php endif; ?>
                                                            <span
                                                                class="help-block"><?php echo e(trans('cruds.director.fields.name_helper')); ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="section_badge_text">Image Badge Text</label>
                                                            <input class="form-control <?php echo e($errors->has('section_badge_text') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="section_badge_text" id="section_badge_text"
                                                                value="<?php echo e(old('section_badge_text', $edit_section->badge_text ?? '')); ?>">
                                                            <?php if($errors->has('section_badge_text')): ?>
                                                                <div class="invalid-feedback"><?php echo e($errors->first('section_badge_text')); ?></div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="section_left_kicker_text">Left Section Label</label>
                                                            <input class="form-control <?php echo e($errors->has('section_left_kicker_text') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="section_left_kicker_text" id="section_left_kicker_text"
                                                                value="<?php echo e(old('section_left_kicker_text', $edit_section->left_kicker_text ?? '')); ?>">
                                                            <?php if($errors->has('section_left_kicker_text')): ?>
                                                                <div class="invalid-feedback"><?php echo e($errors->first('section_left_kicker_text')); ?></div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="section_right_kicker_text">Right Section Label</label>
                                                            <input class="form-control <?php echo e($errors->has('section_right_kicker_text') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="section_right_kicker_text" id="section_right_kicker_text"
                                                                value="<?php echo e(old('section_right_kicker_text', $edit_section->right_kicker_text ?? '')); ?>">
                                                            <?php if($errors->has('section_right_kicker_text')): ?>
                                                                <div class="invalid-feedback"><?php echo e($errors->first('section_right_kicker_text')); ?></div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="section_primary_button_text">Button 1 Text</label>
                                                            <input class="form-control <?php echo e($errors->has('section_primary_button_text') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="section_primary_button_text" id="section_primary_button_text"
                                                                value="<?php echo e(old('section_primary_button_text', $edit_section->primary_button_text ?? '')); ?>">
                                                            <?php if($errors->has('section_primary_button_text')): ?>
                                                                <div class="invalid-feedback"><?php echo e($errors->first('section_primary_button_text')); ?></div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="section_primary_button_url">Button 1 URL</label>
                                                            <input class="form-control <?php echo e($errors->has('section_primary_button_url') ? 'is-invalid' : ''); ?>"
                                                                type="url" name="section_primary_button_url" id="section_primary_button_url"
                                                                placeholder="https://example.com/page"
                                                                value="<?php echo e(old('section_primary_button_url', $edit_section->primary_button_url ?? '')); ?>">
                                                            <?php if($errors->has('section_primary_button_url')): ?>
                                                                <div class="invalid-feedback"><?php echo e($errors->first('section_primary_button_url')); ?></div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="section_secondary_button_text">Button 2 Text</label>
                                                            <input class="form-control <?php echo e($errors->has('section_secondary_button_text') ? 'is-invalid' : ''); ?>"
                                                                type="text" name="section_secondary_button_text" id="section_secondary_button_text"
                                                                value="<?php echo e(old('section_secondary_button_text', $edit_section->secondary_button_text ?? '')); ?>">
                                                            <?php if($errors->has('section_secondary_button_text')): ?>
                                                                <div class="invalid-feedback"><?php echo e($errors->first('section_secondary_button_text')); ?></div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="section_secondary_button_url">Button 2 URL</label>
                                                            <input class="form-control <?php echo e($errors->has('section_secondary_button_url') ? 'is-invalid' : ''); ?>"
                                                                type="url" name="section_secondary_button_url" id="section_secondary_button_url"
                                                                placeholder="https://example.com/page"
                                                                value="<?php echo e(old('section_secondary_button_url', $edit_section->secondary_button_url ?? '')); ?>">
                                                            <?php if($errors->has('section_secondary_button_url')): ?>
                                                                <div class="invalid-feedback"><?php echo e($errors->first('section_secondary_button_url')); ?></div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="required">Image</label>
                                                                <div class="image-box"
                                                                    onclick="document.getElementById('imagess').click();">
                                                                    <?php if(isset($edit_section) && $edit_section->image): ?>
                                                                        <img src="<?php echo e(asset($edit_section->image)); ?>"
                                                                            id="image-preview"
                                                                            style="width:100%; display:block;">
                                                                    <?php else: ?>
                                                                        <div class="triangle-placeholder"
                                                                            id="triangle-placeholder">
                                                                        </div>
                                                                        <img id="image-preview" style="display:none;">
                                                                    <?php endif; ?>
                                                                </div>
                                                                <input type="file" name="imagess" id="imagess"
                                                                    accept="image/*"
                                                                    class="d-none <?php echo e($errors->has('imagess') ? 'is-invalid' : ''); ?>"
                                                                    onchange="previewsectionImage(this)">

                                                                <?php if($errors->has('imagess')): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('imagess')); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="features-wrapper">
                                                    <?php
                                                        $oldNames = old('name', []);
                                                        $oldDescriptions = old('section_description', []);
                                                        $oldSubSectionIds = old('sub_section_id', []);
                                                        $blogs = is_array($oldNames) && count($oldNames)
                                                            ? collect($oldNames)->map(function ($item, $index) use ($oldDescriptions, $oldSubSectionIds) {
                                                                return (object) [
                                                                    'name' => $item,
                                                                    'description' => $oldDescriptions[$index] ?? '',
                                                                    'image' => null,
                                                                    'id' => $oldSubSectionIds[$index] ?? null,
                                                                ];
                                                            })
                                                            : $edit_section->subContent ?? collect([null]);
                                                    ?>
                                                    <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="feature-row border p-3 mb-3">
                                                            <input type="hidden" name="sub_section_id[]"
                                                                value="<?php echo e($blog->id ?? ''); ?>">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label class="required">Name</label>
                                                                        <input type="text" name="name[]"
                                                                            value="<?php echo e(old('name.' . $index, $blog->name ?? '')); ?>"
                                                                            class="form-control <?php echo e($errors->has('name.' . $index) ? 'is-invalid' : ''); ?>">

                                                                        <?php if($errors->has('name.' . $index)): ?>
                                                                            <div class="invalid-feedback">
                                                                                <?php echo e($errors->first('name.' . $index)); ?>

                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label class="required">Description</label>
                                                                        <textarea name="section_description[]"
                                                                            class="form-control <?php echo e($errors->has('section_description.' . $index) ? 'is-invalid' : ''); ?>" rows="4"><?php echo e(old('section_description.' . $index, $blog->description ?? '')); ?></textarea>

                                                                        <?php if($errors->has('section_description.' . $index)): ?>
                                                                            <div class="invalid-feedback">
                                                                                <?php echo e($errors->first('section_description.' . $index)); ?>

                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="form-group">
                                                                        <label>Image</label>
                                                                        <div class="image-box image-trigger"
                                                                            style="cursor:pointer;">
                                                                            <?php if(isset($blog) && $blog->image): ?>
                                                                                <img src="<?php echo e(asset($blog->image)); ?>"
                                                                                    class="image-preview"
                                                                                    style="width:200px; display:block;">
                                                                            <?php else: ?>
                                                                                <div class="triangle-placeholder"></div>
                                                                                <img class="image-preview"
                                                                                    style="display:none; width:200px;">
                                                                            <?php endif; ?>
                                                                        </div>
                                                                        <input type="file" name="sub_section_image[]"
                                                                            accept="image/*"
                                                                            class="d-none image-input <?php echo e($errors->has('sub_section_image.' . $index) ? 'is-invalid' : ''); ?>">
                                                                        <button type="button"
                                                                            class="btn btn-danger btn-sm remove-row mt-2">
                                                                            Remove
                                                                        </button>

                                                                        <?php if($errors->has('sub_section_image.' . $index)): ?>
                                                                            <div class="text-danger mt-1">
                                                                                <?php echo e($errors->first('sub_section_image.' . $index)); ?>

                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>

                                                <button type="button" id="addNewRow" class="btn btn-primary mb-3">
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
                        <div class="tab-pane fade <?php echo e($activeTab == 'feature_Section' ? 'show active' : ''); ?>"
                            id="feature_Section" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="section-title">Choose Section</h1>
                                    <p class="section-copy">Set the section title, subtitle, and repeatable feature cards,
                                        including each card's button text and destination URL.</p>

                                    <form method="POST" action="<?php echo e(route('admin.features.store')); ?>"
                                        enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="active_tab" value="feature_Section">
                                        <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                        <input type="hidden" name="feature_id" value="<?php echo e($features->id ?? ''); ?>">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="feature_title"><?php echo e(trans('cruds.feature.fields.title')); ?></label>
                                                    <input
                                                        class="form-control <?php echo e($errors->has('feature_title') ? 'is-invalid' : ''); ?>"
                                                        type="text" name="feature_title" id="feature_title"
                                                        value="<?php echo e(old('feature_title', $features->title ?? '')); ?>"
                                                        placeholder="Enter title">
                                                    <?php if($errors->has('feature_title')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('feature_title')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="feature_sub_title"><?php echo e(trans('cruds.feature.fields.sub_title')); ?></label>
                                                    <input
                                                        class="form-control <?php echo e($errors->has('feature_sub_title') ? 'is-invalid' : ''); ?>"
                                                        type="text" name="feature_sub_title" id="feature_sub_title"
                                                        value="<?php echo e(old('feature_sub_title', $features->sub_title ?? '')); ?>"
                                                        placeholder="Enter sub title">
                                                    <?php if($errors->has('feature_sub_title')): ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($errors->first('feature_sub_title')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <?php
                                            $oldNames = old('names', []);
                                            $oldContentIds = old('content_id', []);
                                            $oldDescriptions = old('feature_description', []);
                                            $oldButtonTexts = old('feature_button_text', []);
                                            $oldButtonUrls = old('feature_button_url', []);
                                            $existingIcons = old('existing_feature_icon', []);
                                            if (is_array($oldNames) && count($oldNames)) {
                                                $rows = collect($oldNames)->map(function ($name, $index) use (
                                                    $existingIcons,
                                                    $oldContentIds,
                                                    $oldDescriptions,
                                                    $oldButtonTexts,
                                                    $oldButtonUrls
                                                ) {
                                                    return (object) [
                                                        'id' => $oldContentIds[$index] ?? null,
                                                        'icon' => $existingIcons[$index] ?? '',
                                                        'name' => $name ?? '',
                                                        'description' => $oldDescriptions[$index] ?? '',
                                                        'button_text' => $oldButtonTexts[$index] ?? '',
                                                        'button_url' => $oldButtonUrls[$index] ?? '',
                                                    ];
                                                });
                                            } else {
                                                $rows =
                                                    isset($features) && $features->featureContents->count()
                                                        ? $features->featureContents
                                                        : collect([
                                                            (object) [
                                                                'id' => null,
                                                                'icon' => '',
                                                                'name' => '',
                                                                'description' => '',
                                                                'button_text' => '',
                                                                'button_url' => '',
                                                            ],
                                                        ]);
                                            }
                                        ?>

                                        <div id="featuress-wrapper">
                                                <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="home-feature-row p-3 mb-3">
                                                    <input type="hidden" name="content_id[]"
                                                        value="<?php echo e($row->id); ?>">
                                                    <input type="hidden" name="existing_feature_icon[]"
                                                        value="<?php echo e($row->icon ?? ''); ?>">

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="required">Icon</label>
                                                                <div class="image-box home-feature-image-trigger">
                                                                    <?php if(!empty($row->icon)): ?>
                                                                        <img src="<?php echo e(asset($row->icon)); ?>"
                                                                            class="image-preview" style="display:block;">
                                                                    <?php else: ?>
                                                                        <div class="triangle-placeholder"></div>
                                                                        <img class="image-preview" style="display:none;">
                                                                    <?php endif; ?>
                                                                </div>

                                                                <input type="file" name="feature_icon[]"
                                                                    accept="image/*"
                                                                    class="d-none home-feature-image-input <?php echo e($errors->has('feature_icon.' . $index) ? 'is-invalid' : ''); ?>">
                                                                <?php if($errors->has('feature_icon.' . $index)): ?>
                                                                    <div class="invalid-feedback d-block">
                                                                        <?php echo e($errors->first('feature_icon.' . $index)); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="required">Name</label>
                                                                <input type="text" name="names[]"
                                                                    value="<?php echo e($row->name ?? ''); ?>"
                                                                    class="form-control <?php echo e($errors->has('names.' . $index) ? 'is-invalid' : ''); ?>">
                                                                <?php if($errors->has('names.' . $index)): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('names.' . $index)); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row mt-2">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Description</label>
                                                                <textarea name="feature_description[]"
                                                                    class="form-control <?php echo e($errors->has('feature_description.' . $index) ? 'is-invalid' : ''); ?>" rows="2"><?php echo e($row->description ?? ''); ?></textarea>
                                                                <?php if($errors->has('feature_description.' . $index)): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('feature_description.' . $index)); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row mt-2">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Button Text</label>
                                                                <input type="text" name="feature_button_text[]"
                                                                    value="<?php echo e($row->button_text ?? ''); ?>"
                                                                    class="form-control <?php echo e($errors->has('feature_button_text.' . $index) ? 'is-invalid' : ''); ?>"
                                                                    placeholder="Get Started Now">
                                                                <?php if($errors->has('feature_button_text.' . $index)): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('feature_button_text.' . $index)); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Button URL</label>
                                                                <input type="url" name="feature_button_url[]"
                                                                    value="<?php echo e($row->button_url ?? ''); ?>"
                                                                    class="form-control <?php echo e($errors->has('feature_button_url.' . $index) ? 'is-invalid' : ''); ?>"
                                                                    placeholder="https://example.com/page">
                                                                <?php if($errors->has('feature_button_url.' . $index)): ?>
                                                                    <div class="invalid-feedback">
                                                                        <?php echo e($errors->first('feature_button_url.' . $index)); ?>

                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <button type="button"
                                                        class="btn btn-danger btn-sm home-feature-remove-row">
                                                        Remove
                                                    </button>
                                                </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>

                                        <button type="button" id="addRow" class="btn btn-primary mb-3">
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
            </div>
        </div>
        
    </div>
    </div>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <?php echo $__env->make('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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

        function previewsectionImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById('image-preview');
                    const triangle = document.getElementById('triangle-placeholder');

                    img.src = e.target.result;
                    img.style.display = 'block';
                    triangle.style.display = 'none';
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewContentImage(input, imageId, placeholderId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById(imageId);
                    const triangle = document.getElementById(placeholderId);

                    img.src = e.target.result;
                    img.style.display = 'block';

                    if (triangle) {
                        triangle.style.display = 'none';
                    }
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewDynamicRowImage(input, rowSelector = '.feature-row') {
            if (!input.files || !input.files[0]) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function(event) {
                const row = input.closest(rowSelector);

                if (!row) {
                    return;
                }

                const preview = row.querySelector('.image-preview');
                const placeholder = row.querySelector('.triangle-placeholder');

                if (preview) {
                    preview.src = event.target.result;
                    preview.style.display = 'block';
                }

                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };

            reader.readAsDataURL(input.files[0]);
        }

        function buildHomeFeatureRow() {
            return `
                <div class="home-feature-row p-3 mb-3">
                    <input type="hidden" name="content_id[]" value="">
                    <input type="hidden" name="existing_feature_icon[]" value="">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="required">Icon</label>
                                <div class="image-box home-feature-image-trigger">
                                    <div class="triangle-placeholder"></div>
                                    <img class="image-preview" style="display:none;">
                                </div>
                                <input type="file" name="feature_icon[]" accept="image/*"
                                    class="d-none home-feature-image-input">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="required">Name</label>
                                <input type="text" name="names[]" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="feature_description[]" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Button Text</label>
                                <input type="text" name="feature_button_text[]" class="form-control"
                                    placeholder="Get Started Now">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Button URL</label>
                                <input type="url" name="feature_button_url[]" class="form-control"
                                    placeholder="https://example.com/page">
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-danger btn-sm home-feature-remove-row">
                        Remove
                    </button>
                </div>
            `;
        }

        function initHomeTabs() {
            const menu = document.getElementById('aboutMenu') || document.getElementById('icuMenu');
            const content = document.getElementById('homeTabContent') || document.getElementById('icuTabContent');

            if (!menu || !content) {
                return;
            }

            const links = Array.from(menu.querySelectorAll('a[href^="#"]'));
            const panes = Array.from(content.querySelectorAll('.tab-pane'));
            const activeTabInputs = Array.from(document.querySelectorAll('input[name="active_tab"]'));
            const storageKey = 'homeCmsActiveTab';

            const setTabState = function(tabKey, persistState = true) {
                const pane = document.getElementById(tabKey);
                const link = menu.querySelector(`a[href="#${tabKey}"]`);

                if (!pane || !link) {
                    return;
                }

                links.forEach(function(item) {
                    item.classList.toggle('active', item === link);
                });

                panes.forEach(function(item) {
                    const isActive = item === pane;
                    item.classList.toggle('show', isActive);
                    item.classList.toggle('active', isActive);
                });

                activeTabInputs.forEach(function(input) {
                    input.value = tabKey;
                });

                if (!persistState) {
                    return;
                }

                try {
                    window.localStorage.setItem(storageKey, tabKey);
                } catch (error) {
                    console.warn('Unable to store active Home tab.', error);
                }

                const nextUrl = `${window.location.pathname}${window.location.search}#${tabKey}`;

                if (window.history && window.history.replaceState) {
                    window.history.replaceState(null, '', nextUrl);
                } else {
                    window.location.hash = tabKey;
                }
            };

            links.forEach(function(link) {
                link.addEventListener('click', function(event) {
                    event.preventDefault();
                    setTabState(this.getAttribute('href').replace('#', ''));
                });
            });

            const requestedActiveTab = <?php echo json_encode($requestedActiveTab, 15, 512) ?>;
            let initialTab = requestedActiveTab || (window.location.hash ? window.location.hash.replace('#', '') : '');

            if (!initialTab) {
                try {
                    initialTab = window.localStorage.getItem(storageKey) || '';
                } catch (error) {
                    initialTab = '';
                }
            }

            if (!initialTab) {
                const serverActiveLink = menu.querySelector('.list-group-item.active');
                initialTab = serverActiveLink ? serverActiveLink.getAttribute('href').replace('#', '') : '';
            }

            if (!initialTab && links.length) {
                initialTab = links[0].getAttribute('href').replace('#', '');
            }

            if (initialTab) {
                setTabState(initialTab, false);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            initHomeTabs();

            const contentSubHeadingEditor = document.getElementById('content_sub_heading_editor');

            if (typeof ClassicEditor !== 'undefined' && contentSubHeadingEditor) {
                ClassicEditor
                    .create(contentSubHeadingEditor)
                    .catch(function(error) {
                        console.error(error);
                    });
            }

            const successAlert = document.querySelector('.home-success-alert');

            if (successAlert) {
                window.setTimeout(function() {
                    successAlert.classList.remove('show');

                    window.setTimeout(function() {
                        successAlert.remove();
                    }, 150);
                }, 2000);
            }

            const homeTeamRows = document.getElementById('home-team-rows');
            const addHomeTeamRowButton = document.getElementById('addHomeTeamRow');
            const homeTeamDepartments = <?php echo json_encode($teamDepartments->map(fn ($department) => ['id' => (int) $department->id, 'name' => $department->name])->values(), 512) ?>;
            const homeTeamDoctors = <?php echo json_encode($teamDoctorOptions, 15, 512) ?>;

            const addSelectOption = function(select, value, label, selected = false) {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = label;
                option.selected = selected;
                select.appendChild(option);
            };

            const populateHomeTeamDoctors = function(row, selectedDoctorId = null) {
                const departmentSelect = row.querySelector('.home-team-department');
                const doctorSelect = row.querySelector('.home-team-doctor');

                if (!departmentSelect || !doctorSelect) {
                    return;
                }

                const departmentId = departmentSelect.value;
                const preferredDoctorId = selectedDoctorId ?? doctorSelect.dataset.selectedDoctor ?? doctorSelect.value;

                doctorSelect.replaceChildren();

                if (!departmentId) {
                    addSelectOption(doctorSelect, '', 'Select a department first');
                    doctorSelect.disabled = true;
                    return;
                }

                addSelectOption(doctorSelect, '', 'Select doctor');
                homeTeamDoctors
                    .filter(function(doctor) {
                        return doctor.department_ids.some(function(id) {
                            return String(id) === String(departmentId);
                        });
                    })
                    .forEach(function(doctor) {
                        addSelectOption(doctorSelect, doctor.id, doctor.name,
                            String(doctor.id) === String(preferredDoctorId));
                    });

                doctorSelect.disabled = false;
                delete doctorSelect.dataset.selectedDoctor;
            };

            const createHomeTeamRow = function() {
                const row = document.createElement('div');
                row.className = 'home-team-row border rounded p-3 mb-3';
                row.innerHTML = `
                    <input type="hidden" name="team_item_id[]" value="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-md-0">
                                <label class="required">Department</label>
                                <select name="team_department_id[]" class="form-control home-team-department" required></select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-md-0">
                                <label class="required">Doctor</label>
                                <select name="team_doctor_id[]" class="form-control home-team-doctor" required disabled></select>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm home-team-remove-row mt-3">Remove</button>
                `;

                const departmentSelect = row.querySelector('.home-team-department');
                addSelectOption(departmentSelect, '', 'Select department');
                homeTeamDepartments.forEach(function(department) {
                    addSelectOption(departmentSelect, department.id, department.name);
                });

                populateHomeTeamDoctors(row);
                return row;
            };

            if (homeTeamRows) {
                homeTeamRows.querySelectorAll('.home-team-row').forEach(function(row) {
                    populateHomeTeamDoctors(row);
                });

                homeTeamRows.addEventListener('change', function(event) {
                    if (event.target.classList.contains('home-team-department')) {
                        populateHomeTeamDoctors(event.target.closest('.home-team-row'), '');
                    }
                });

                homeTeamRows.addEventListener('click', function(event) {
                    const removeButton = event.target.closest('.home-team-remove-row');

                    if (removeButton) {
                        removeButton.closest('.home-team-row').remove();
                    }
                });
            }

            if (addHomeTeamRowButton && homeTeamRows) {
                addHomeTeamRowButton.addEventListener('click', function() {
                    homeTeamRows.appendChild(createHomeTeamRow());
                });
            }

            const addNewRowButton = document.getElementById('addNewRow');

            if (addNewRowButton) {
                addNewRowButton.addEventListener('click', function() {
                    const wrapper = document.getElementById('features-wrapper');

                    if (!wrapper) {
                        return;
                    }

                    const html = `
                        <div class="feature-row border p-3 mb-3">
                            <input type="hidden" name="sub_section_id[]" value="">

                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name[]" class="form-control">
                            </div>

                            <div class="form-group mt-2">
                                <label>Description</label>
                                <textarea name="section_description[]" class="form-control" rows="4"></textarea>
                            </div>

                            <div class="form-group mt-2">
                                <label>Image</label>
                                <div class="image-box image-trigger" style="cursor:pointer;">
                                    <div class="triangle-placeholder"></div>
                                    <img class="image-preview" style="display:none; width:200px;">
                                </div>
                                <input type="file" name="sub_section_image[]" accept="image/*" class="d-none image-input">
                            </div>

                            <button type="button" class="btn btn-danger btn-sm remove-row mt-2">
                                Remove
                            </button>
                        </div>
                    `;

                    wrapper.insertAdjacentHTML('beforeend', html);
                });
            }

            const featureAddRowButton = document.getElementById('addRow');
            const featureWrapper = document.getElementById('featuress-wrapper');

            if (featureAddRowButton && featureWrapper) {
                featureAddRowButton.addEventListener('click', function() {
                    featureWrapper.insertAdjacentHTML('beforeend', buildHomeFeatureRow());
                });
            }

            document.addEventListener('click', function(event) {
                const homeFeatureImageTrigger = event.target.closest('.home-feature-image-trigger');

                if (homeFeatureImageTrigger) {
                    const row = homeFeatureImageTrigger.closest('.home-feature-row');
                    const input = row ? row.querySelector('.home-feature-image-input') : null;

                    if (input) {
                        input.click();
                    }

                    return;
                }

                const imageTrigger = event.target.closest('.image-trigger');

                if (imageTrigger) {
                    const row = imageTrigger.closest('.feature-row');
                    const input = row ? row.querySelector('.image-input') : null;

                    if (input) {
                        input.click();
                    }
                }

                if (event.target.classList.contains('home-feature-remove-row')) {
                    const row = event.target.closest('.home-feature-row');

                    if (row) {
                        row.remove();
                    }

                    return;
                }

                if (event.target.classList.contains('remove-row')) {
                    const row = event.target.closest('.feature-row');

                    if (row) {
                        row.remove();
                    }
                }
            });

            document.addEventListener('change', function(event) {
                if (event.target.classList.contains('home-feature-image-input')) {
                    previewDynamicRowImage(event.target, '.home-feature-row');
                    return;
                }

                if (event.target.classList.contains('image-input')) {
                    previewDynamicRowImage(event.target, '.feature-row');
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/home/create.blade.php ENDPATH**/ ?>