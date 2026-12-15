<?php $__env->startSection('content'); ?>
    <?php
        $activeTab = old('active_tab', session('active_tab', 'bannerSection'));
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
                Diagnostics</p>
        </div>

        <div class="card-body">
            <?php if(session('success')): ?>
                <div id="testingSuccessAlert" class="alert alert-success fade show" role="alert">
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
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'heroSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#heroSection" role="tab">
                            diagnostic hero
                        </a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'tabsSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#tabsSection" role="tab">
                            tabs section
                        </a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'packagesSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#packagesSection" role="tab">
                            health packages
                        </a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'quickBookingSection' ? 'active' : ''); ?>"
                            data-bs-toggle="tab" href="#quickBookingSection" role="tab">
                            quick test booking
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
                                    <form method="POST" action="<?php echo e(route('admin.hospital-testing.banner.store')); ?>"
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
                                                        for="title"><?php echo e(trans('cruds.icu.fields.title')); ?></label>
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
                                                        class="help-block"><?php echo e(trans('cruds.icu.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required"
                                                        for="button_text"><?php echo e(trans('cruds.icu.fields.button_text')); ?></label>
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
                                                        class="help-block"><?php echo e(trans('cruds.icu.fields.name_helper')); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <!-- LEFT -->
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="required" for="description">
                                                        <?php echo e(trans('cruds.icu.fields.description')); ?>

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
                        <div class="tab-pane fade <?php echo e(old('active_tab') == 'countupSection' ? 'show active' : ''); ?>"
                            id="countupSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <?php echo $__env->make('admin.partials.countup-section', ['formAction' => route('admin.hospital-testing.countup.store')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            </div>
                        </div>
                        
                        

                        <div class="tab-pane fade <?php echo e($activeTab == 'heroSection' ? 'show active' : ''); ?>"
                            id="heroSection" role="tabpanel">
                            <h1 class="mb-3">Diagnostic Hero</h1>
                            <hr>
                            <form method="POST" action="<?php echo e(route('admin.hospital-testing.hero.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="active_tab" value="heroSection">
                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                <div class="row">
                                    <div class="col-md-6"><div class="form-group">
                                        <label class="required">Title</label>
                                        <input type="text" name="title" value="<?php echo e(old('title', $hero->title ?? '')); ?>"
                                            class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter hero title">
                                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div></div>
                                    <div class="col-md-6"><div class="form-group">
                                        <label class="required">Description</label>
                                        <textarea name="description" rows="3" class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            placeholder="Enter hero description"><?php echo e(old('description', $hero->description ?? '')); ?></textarea>
                                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div></div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6"><div class="form-group">
                                        <label class="required">Primary Button Text</label>
                                        <input type="text" name="primary_button_text" value="<?php echo e(old('primary_button_text', $hero->primary_button_text ?? '')); ?>"
                                            class="form-control <?php $__errorArgs = ['primary_button_text'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter button text">
                                        <?php $__errorArgs = ['primary_button_text'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div></div>
                                    <div class="col-md-6"><div class="form-group">
                                        <label class="required">Primary Button URL</label>
                                        <input type="text" name="primary_button_url" value="<?php echo e(old('primary_button_url', $hero->primary_button_url ?? '')); ?>"
                                            class="form-control <?php $__errorArgs = ['primary_button_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Example: #quick-test-booking">
                                        <?php $__errorArgs = ['primary_button_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div></div>
                                </div>
                                <div id="testing-hero-badges-wrapper">
                                    <?php
                                        $heroBadges = old('badges', $hero?->badges->map(fn ($badge) => ['id' => $badge->id, 'label' => $badge->label])->values()->all() ?? []);
                                        if (empty($heroBadges)) { $heroBadges = [['id' => '', 'label' => '']]; }
                                    ?>
                                    <?php $__currentLoopData = $heroBadges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="testing-hero-badge-row feature-row border p-3 mb-3">
                                            <input type="hidden" name="badges[<?php echo e($index); ?>][id]" value="<?php echo e($badge['id'] ?? ''); ?>">
                                            <div class="form-group">
                                                <label class="required">Badge Text</label>
                                                <input type="text" name="badges[<?php echo e($index); ?>][label]" value="<?php echo e($badge['label'] ?? ''); ?>"
                                                    class="form-control <?php $__errorArgs = ["badges.$index.label"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter badge text">
                                                <?php $__errorArgs = ["badges.$index.label"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>
                                            <button type="button" class="btn btn-danger btn-sm remove-testing-hero-badge">Remove</button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <button type="button" id="addTestingHeroBadge" class="btn btn-primary mb-3">+ Add Badge</button>
                                <div class="form-group"><button type="submit" class="btn btn-success">Save</button></div>
                            </form>
                        </div>

                        <div class="tab-pane fade <?php echo e($activeTab == 'tabsSection' ? 'show active' : ''); ?>"
                            id="tabsSection" role="tabpanel">
                            <h1 class="mb-3">Tabs Section</h1>
                            <hr>
                            <form method="POST" action="<?php echo e(route('admin.hospital-testing.tabs.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="active_tab" value="tabsSection">
                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                <div id="testing-tabs-wrapper">
                                    <?php
                                        $tabRows = old('tabs', $tabs->map(fn ($tab) => ['id' => $tab->id, 'heading' => $tab->heading, 'content' => $tab->content])->values()->all());
                                        if (empty($tabRows)) { $tabRows = [['id' => '', 'heading' => '', 'content' => '']]; }
                                    ?>
                                    <?php $__currentLoopData = $tabRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="testing-tab-row feature-row border p-3 mb-3">
                                            <input type="hidden" name="tabs[<?php echo e($index); ?>][id]" value="<?php echo e($tab['id'] ?? ''); ?>">
                                            <div class="form-group">
                                                <label class="required">Tab Heading</label>
                                                <input type="text" name="tabs[<?php echo e($index); ?>][heading]" value="<?php echo e($tab['heading'] ?? ''); ?>"
                                                    class="form-control <?php $__errorArgs = ["tabs.$index.heading"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter tab heading">
                                                <?php $__errorArgs = ["tabs.$index.heading"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>
                                            <div class="form-group mt-2">
                                                <label class="required">Tab Content</label>
                                                <textarea name="tabs[<?php echo e($index); ?>][content]" rows="8"
                                                    class="form-control testing-tab-editor <?php $__errorArgs = ["tabs.$index.content"];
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
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>
                                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-testing-tab">Remove</button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <button type="button" id="addTestingTab" class="btn btn-primary mb-3">+ Add Tab</button>
                                <div class="form-group"><button type="submit" class="btn btn-success">Save</button></div>
                            </form>
                        </div>

                        <div class="tab-pane fade <?php echo e($activeTab == 'packagesSection' ? 'show active' : ''); ?>"
                            id="packagesSection" role="tabpanel">
                            <h1 class="mb-3">Health Packages</h1>
                            <hr>
                            <form method="POST" action="<?php echo e(route('admin.hospital-testing.packages.store')); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="active_tab" value="packagesSection">
                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                <div class="form-group">
                                    <label class="required">Section Title</label>
                                    <input type="text" name="section_title" value="<?php echo e(old('section_title', $packageSection->title ?? '')); ?>"
                                        class="form-control <?php $__errorArgs = ['section_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter health packages title">
                                    <?php $__errorArgs = ['section_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div id="testing-packages-wrapper">
                                    <?php
                                        $packageRows = old('packages', $packages->map(fn ($package) => [
                                            'id' => $package->id,
                                            'title' => $package->title,
                                            'book_button_text' => $package->book_button_text,
                                            'book_button_url' => $package->book_button_url,
                                            'details_button_text' => $package->details_button_text,
                                            'details_button_url' => $package->details_button_url,
                                            'features' => $package->features->map(fn ($feature) => ['id' => $feature->id, 'label' => $feature->label])->values()->all(),
                                        ])->values()->all());
                                        if (empty($packageRows)) {
                                            $packageRows = [[
                                                'id' => '', 'title' => '', 'book_button_text' => '', 'book_button_url' => '',
                                                'details_button_text' => '', 'details_button_url' => '', 'features' => [['id' => '', 'label' => '']],
                                            ]];
                                        }
                                    ?>
                                    <?php $__currentLoopData = $packageRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $packageIndex => $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $features = $package['features'] ?? [['id' => '', 'label' => '']]; ?>
                                        <div class="testing-package-row feature-row border p-3 mb-3">
                                            <input type="hidden" name="packages[<?php echo e($packageIndex); ?>][id]" value="<?php echo e($package['id'] ?? ''); ?>">
                                            <div class="form-group">
                                                <label class="required">Package Title</label>
                                                <input type="text" name="packages[<?php echo e($packageIndex); ?>][title]" value="<?php echo e($package['title'] ?? ''); ?>"
                                                    class="form-control <?php $__errorArgs = ["packages.$packageIndex.title"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter package title">
                                                <?php $__errorArgs = ["packages.$packageIndex.title"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6"><div class="form-group">
                                                    <label class="required">Book Button Text</label>
                                                    <input type="text" name="packages[<?php echo e($packageIndex); ?>][book_button_text]" value="<?php echo e($package['book_button_text'] ?? ''); ?>"
                                                        class="form-control <?php $__errorArgs = ["packages.$packageIndex.book_button_text"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter book button text">
                                                    <?php $__errorArgs = ["packages.$packageIndex.book_button_text"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                </div></div>
                                                <div class="col-md-6"><div class="form-group">
                                                    <label class="required">Book Button URL</label>
                                                    <input type="text" name="packages[<?php echo e($packageIndex); ?>][book_button_url]" value="<?php echo e($package['book_button_url'] ?? ''); ?>"
                                                        class="form-control <?php $__errorArgs = ["packages.$packageIndex.book_button_url"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Example: #quick-test-booking">
                                                    <?php $__errorArgs = ["packages.$packageIndex.book_button_url"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                </div></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6"><div class="form-group">
                                                    <label class="required">Details Button Text</label>
                                                    <input type="text" name="packages[<?php echo e($packageIndex); ?>][details_button_text]" value="<?php echo e($package['details_button_text'] ?? ''); ?>"
                                                        class="form-control <?php $__errorArgs = ["packages.$packageIndex.details_button_text"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter details button text">
                                                    <?php $__errorArgs = ["packages.$packageIndex.details_button_text"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                </div></div>
                                                <div class="col-md-6"><div class="form-group">
                                                    <label class="required">Details Button URL</label>
                                                    <input type="text" name="packages[<?php echo e($packageIndex); ?>][details_button_url]" value="<?php echo e($package['details_button_url'] ?? ''); ?>"
                                                        class="form-control <?php $__errorArgs = ["packages.$packageIndex.details_button_url"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter details button URL">
                                                    <?php $__errorArgs = ["packages.$packageIndex.details_button_url"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                </div></div>
                                            </div>
                                            <div class="testing-package-features-wrapper" data-package-index="<?php echo e($packageIndex); ?>">
                                                <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $featureIndex => $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="testing-package-feature-row border p-3 mb-2">
                                                        <input type="hidden" name="packages[<?php echo e($packageIndex); ?>][features][<?php echo e($featureIndex); ?>][id]" value="<?php echo e($feature['id'] ?? ''); ?>">
                                                        <div class="form-group">
                                                            <label class="required">Test / Feature</label>
                                                            <input type="text" name="packages[<?php echo e($packageIndex); ?>][features][<?php echo e($featureIndex); ?>][label]" value="<?php echo e($feature['label'] ?? ''); ?>"
                                                                class="form-control <?php $__errorArgs = ["packages.$packageIndex.features.$featureIndex.label"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter test or feature">
                                                            <?php $__errorArgs = ["packages.$packageIndex.features.$featureIndex.label"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                        </div>
                                                        <button type="button" class="btn btn-danger btn-sm remove-testing-package-feature">Remove</button>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                            <button type="button" class="btn btn-primary btn-sm mt-2 add-testing-package-feature">+ Add Test / Feature</button>
                                            <button type="button" class="btn btn-danger btn-sm mt-2 remove-testing-package">Remove Package</button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <button type="button" id="addTestingPackage" class="btn btn-primary mb-3">+ Add Package</button>
                                <div class="form-group"><button type="submit" class="btn btn-success">Save</button></div>
                            </form>
                        </div>

                        <div class="tab-pane fade <?php echo e($activeTab == 'quickBookingSection' ? 'show active' : ''); ?>"
                            id="quickBookingSection" role="tabpanel">
                            <h1 class="mb-3">Quick Test Booking</h1>
                            <hr>
                            <form method="POST" action="<?php echo e(route('admin.hospital-testing.quick-booking.store')); ?>" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="active_tab" value="quickBookingSection">
                                <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                <div class="row">
                                    <div class="col-md-6"><div class="form-group">
                                        <label class="required">Left Panel Small Title</label>
                                        <input type="text" name="eyebrow" value="<?php echo e(old('eyebrow', $quickBooking->eyebrow ?? '')); ?>"
                                            class="form-control <?php $__errorArgs = ['eyebrow'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter small title">
                                        <?php $__errorArgs = ['eyebrow'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div></div>
                                    <div class="col-md-6"><div class="form-group">
                                        <label class="required">Left Panel Title</label>
                                        <input type="text" name="title" value="<?php echo e(old('title', $quickBooking->title ?? '')); ?>"
                                            class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter title">
                                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div></div>
                                </div>
                                <div class="form-group">
                                    <label class="required">Left Panel Background Image</label>
                                    <div class="image-box" onclick="document.getElementById('quickBookingImage').click();">
                                        <?php if(isset($quickBooking) && $quickBooking->image): ?>
                                            <img src="<?php echo e(asset($quickBooking->image)); ?>" id="quickBookingImagePreview" style="width:100%; display:block;">
                                        <?php else: ?>
                                            <div class="triangle-placeholder" id="quickBookingTrianglePlaceholder"></div>
                                            <img id="quickBookingImagePreview" style="display:none;">
                                        <?php endif; ?>
                                    </div>
                                    <input type="file" name="image" id="quickBookingImage" accept="image/*"
                                        class="d-none <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" onchange="previewQuickBookingImage(this)">
                                    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div class="form-group"><button type="submit" class="btn btn-success">Save</button></div>
                            </form>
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
        const testingSuccessAlert = document.getElementById('testingSuccessAlert');
        if (testingSuccessAlert) {
            window.setTimeout(function() {
                testingSuccessAlert.classList.remove('show');
                window.setTimeout(function() { testingSuccessAlert.remove(); }, 150);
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
                    if (triangle) triangle.style.display = 'none';
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewQuickBookingImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.getElementById('quickBookingImagePreview');
                    const triangle = document.getElementById('quickBookingTrianglePlaceholder');

                    img.src = e.target.result;
                    img.style.display = 'block';
                    if (triangle) triangle.style.display = 'none';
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

        // Ã¢Å“â€¦ Open file picker (works for dynamic rows)
        document.addEventListener('click', function(e) {
            if (e.target.closest('.image-trigger')) {
                let row = e.target.closest('.feature-row');
                row.querySelector('.image-input').click();
            }
        });

        const addCountupRowButton = document.getElementById('addCountupRow');

        if (addCountupRowButton) {
            addCountupRowButton.addEventListener('click', function() {
                let wrapper = document.getElementById('countup-wrapper');

                let html = `
    <div class="feature-row border p-3 mb-3 countup-row">
        <input type="hidden" name="countup_id[]" value="">
        <div class="form-group">
            <label>Value</label>
            <input type="text" name="countup_value[]" class="form-control" placeholder="Examples: 93, 20M, 8.5X, 100+">
        </div>
        <div class="form-group mt-2">
            <label>Label</label>
            <input type="text" name="countup_label[]" class="form-control" placeholder="Projects Completed.">
        </div>
        <button type="button"
                class="btn btn-danger btn-sm remove-row mt-2">
            Remove
        </button>
    </div>
    `;

                wrapper.insertAdjacentHTML('beforeend', html);
            });
        }

        const heroBadgesWrapper = document.getElementById('testing-hero-badges-wrapper');
        const addTestingHeroBadge = document.getElementById('addTestingHeroBadge');

        if (heroBadgesWrapper && addTestingHeroBadge) {
            addTestingHeroBadge.addEventListener('click', function() {
                const indexes = Array.from(heroBadgesWrapper.querySelectorAll('input[name^="badges["][name$="[id]"]'))
                    .map(function(input) {
                        const match = input.name.match(/badges\[(\d+)\]/);
                        return match ? Number(match[1]) : -1;
                    });
                const index = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;

                heroBadgesWrapper.insertAdjacentHTML('beforeend', `
                    <div class="testing-hero-badge-row feature-row border p-3 mb-3">
                        <input type="hidden" name="badges[${index}][id]" value="">
                        <div class="form-group">
                            <label class="required">Badge Text</label>
                            <input type="text" name="badges[${index}][label]" class="form-control" placeholder="Enter badge text">
                        </div>
                        <button type="button" class="btn btn-danger btn-sm remove-testing-hero-badge">Remove</button>
                    </div>`);
            });
        }

        const testingTabsWrapper = document.getElementById('testing-tabs-wrapper');
        const addTestingTab = document.getElementById('addTestingTab');
        const initializeTestingTabEditor = function(textarea) {
            if (!textarea || textarea.dataset.editorInitialized || !window.ClassicEditor) return;

            textarea.dataset.editorInitialized = 'true';
            ClassicEditor.create(textarea).catch(function(error) {
                textarea.dataset.editorInitialized = '';
                console.error(error);
            });
        };

        if (testingTabsWrapper && addTestingTab) {
            testingTabsWrapper.querySelectorAll('.testing-tab-editor').forEach(initializeTestingTabEditor);

            addTestingTab.addEventListener('click', function() {
                const indexes = Array.from(testingTabsWrapper.querySelectorAll('input[name^="tabs["][name$="[id]"]'))
                    .map(function(input) {
                        const match = input.name.match(/tabs\[(\d+)\]/);
                        return match ? Number(match[1]) : -1;
                    });
                const index = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;

                testingTabsWrapper.insertAdjacentHTML('beforeend', `
                    <div class="testing-tab-row feature-row border p-3 mb-3">
                        <input type="hidden" name="tabs[${index}][id]" value="">
                        <div class="form-group">
                            <label class="required">Tab Heading</label>
                            <input type="text" name="tabs[${index}][heading]" class="form-control" placeholder="Enter tab heading">
                        </div>
                        <div class="form-group mt-2">
                            <label class="required">Tab Content</label>
                            <textarea name="tabs[${index}][content]" rows="8" class="form-control testing-tab-editor"></textarea>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm mt-2 remove-testing-tab">Remove</button>
                    </div>`);

                initializeTestingTabEditor(testingTabsWrapper.querySelector(`textarea[name="tabs[${index}][content]"]`));
            });
        }

        const packagesWrapper = document.getElementById('testing-packages-wrapper');
        const addTestingPackage = document.getElementById('addTestingPackage');
        const packageFeatureRowHtml = function(packageIndex, featureIndex) {
            return `<div class="testing-package-feature-row border p-3 mb-2">
                <input type="hidden" name="packages[${packageIndex}][features][${featureIndex}][id]" value="">
                <div class="form-group">
                    <label class="required">Test / Feature</label>
                    <input type="text" name="packages[${packageIndex}][features][${featureIndex}][label]" class="form-control" placeholder="Enter test or feature">
                </div>
                <button type="button" class="btn btn-danger btn-sm remove-testing-package-feature">Remove</button>
            </div>`;
        };
        const packageRowHtml = function(index) {
            return `<div class="testing-package-row feature-row border p-3 mb-3">
                <input type="hidden" name="packages[${index}][id]" value="">
                <div class="form-group"><label class="required">Package Title</label><input type="text" name="packages[${index}][title]" class="form-control" placeholder="Enter package title"></div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label class="required">Book Button Text</label><input type="text" name="packages[${index}][book_button_text]" class="form-control" placeholder="Enter book button text"></div></div>
                    <div class="col-md-6"><div class="form-group"><label class="required">Book Button URL</label><input type="text" name="packages[${index}][book_button_url]" class="form-control" placeholder="Example: #quick-test-booking"></div></div>
                </div>
                <div class="row">
                    <div class="col-md-6"><div class="form-group"><label class="required">Details Button Text</label><input type="text" name="packages[${index}][details_button_text]" class="form-control" placeholder="Enter details button text"></div></div>
                    <div class="col-md-6"><div class="form-group"><label class="required">Details Button URL</label><input type="text" name="packages[${index}][details_button_url]" class="form-control" placeholder="Enter details button URL"></div></div>
                </div>
                <div class="testing-package-features-wrapper" data-package-index="${index}">${packageFeatureRowHtml(index, 0)}</div>
                <button type="button" class="btn btn-primary btn-sm mt-2 add-testing-package-feature">+ Add Test / Feature</button>
                <button type="button" class="btn btn-danger btn-sm mt-2 remove-testing-package">Remove Package</button>
            </div>`;
        };

        if (packagesWrapper && addTestingPackage) {
            addTestingPackage.addEventListener('click', function() {
                const indexes = Array.from(packagesWrapper.querySelectorAll('input[name^="packages["][name$="[id]"]'))
                    .map(function(input) {
                        const match = input.name.match(/packages\[(\d+)\]\[id\]/);
                        return match ? Number(match[1]) : -1;
                    });
                const index = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;
                packagesWrapper.insertAdjacentHTML('beforeend', packageRowHtml(index));
            });
        }

        document.addEventListener('click', function(e) {
            const removeHeroBadge = e.target.closest('.remove-testing-hero-badge');
            if (removeHeroBadge) removeHeroBadge.closest('.testing-hero-badge-row').remove();

            const removeTab = e.target.closest('.remove-testing-tab');
            if (removeTab) removeTab.closest('.testing-tab-row').remove();

            const addFeature = e.target.closest('.add-testing-package-feature');
            if (addFeature) {
                const packageRow = addFeature.closest('.testing-package-row');
                const packageIdInput = packageRow.querySelector('input[name^="packages["][name$="[id]"]');
                const packageMatch = packageIdInput.name.match(/packages\[(\d+)\]/);
                const packageIndex = packageMatch ? Number(packageMatch[1]) : 0;
                const wrapper = packageRow.querySelector('.testing-package-features-wrapper');
                const indexes = Array.from(wrapper.querySelectorAll('input[name$="[id]"]')).map(function(input) {
                    const featureMatch = input.name.match(/features\]\[(\d+)\]/);
                    return featureMatch ? Number(featureMatch[1]) : -1;
                });
                const featureIndex = indexes.length ? Math.max.apply(null, indexes) + 1 : 0;
                wrapper.insertAdjacentHTML('beforeend', packageFeatureRowHtml(packageIndex, featureIndex));
            }

            const removeFeature = e.target.closest('.remove-testing-package-feature');
            if (removeFeature) removeFeature.closest('.testing-package-feature-row').remove();

            const removePackage = e.target.closest('.remove-testing-package');
            if (removePackage) removePackage.closest('.testing-package-row').remove();
        });

        const addContentRow = document.getElementById('addContentRow');
        if (addContentRow) addContentRow.addEventListener('click', function() {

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


        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-row')) {
                e.target.closest('.feature-row').remove();
            }
        });
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/testing/create.blade.php ENDPATH**/ ?>