<?php $__env->startSection('content'); ?>
    <?php
        $activeTab = old('active_tab', session('active_tab', 'bannerSection'));
        $requestedActiveTab = old('active_tab', session('active_tab'));
    ?>
    <?php echo $__env->make('admin.leadership.styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>Leadership</p>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'bannerSection' ? 'active' : ''); ?>" data-bs-toggle="tab" href="#bannerSection" role="tab">Leadership Banner 1</a>
                        <a class="list-group-item list-group-item-action <?php echo e($activeTab == 'leadersSection' ? 'active' : ''); ?>" data-bs-toggle="tab" href="#leadersSection" role="tab">Leaders 2</a>
                    </div>
                </div>
                <div class="col-md-9">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success fade show leadership-success-alert" role="alert"><?php echo e(session('success')); ?></div>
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
                        <div class="tab-pane fade <?php echo e($activeTab == 'bannerSection' ? 'show active' : ''); ?>" id="bannerSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Banner Section</h1>
                                    <hr>
                                    <form method="POST" action="<?php echo e(route('admin.leadership.banner.store')); ?>" enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="active_tab" value="bannerSection">
                                        <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="banner-title">Title</label>
                                                    <input type="text" name="title" id="banner-title" class="form-control" value="<?php echo e(old('title', $banner->title ?? '')); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="required" for="banner-button">Button text</label>
                                                    <input type="text" name="button_text" id="banner-button" class="form-control" value="<?php echo e(old('button_text', $banner->button_text ?? '')); ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="banner-description">Description</label>
                                            <textarea name="description" id="banner-description" class="form-control" rows="3"><?php echo e(old('description', $banner->description ?? '')); ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label class="required">Image</label>
                                            <div class="image-box" onclick="document.getElementById('banner-image').click();">
                                                <?php if(!empty($banner->image)): ?>
                                                    <img src="<?php echo e(asset($banner->image)); ?>" id="imagePreview" style="width:100%; display:block;">
                                                <?php else: ?>
                                                    <div class="triangle-placeholder" id="trianglePlaceholder"></div>
                                                    <img id="imagePreview" style="display:none;">
                                                <?php endif; ?>
                                            </div>
                                            <input type="file" name="image" id="banner-image" class="d-none" accept="image/*" onchange="previewImage(this)">
                                        </div>
                                        <div class="form-group">
                                            <button class="btn btn-success min-w-200" type="submit"><?php echo e(trans('global.save')); ?></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade <?php echo e($activeTab == 'leadersSection' ? 'show active' : ''); ?>" id="leadersSection" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h1 class="mb-3">Leadership Team</h1>
                                    <hr>
                                    <form method="POST" action="<?php echo e(route('admin.leadership.leaders.store')); ?>" enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="active_tab" value="leadersSection">
                                        <input type="hidden" name="pages_id" value="<?php echo e($id); ?>">
                                        <div class="form-group">
                                            <label for="section-subtitle">Sub title</label>
                                            <input type="text" name="section_subtitle" id="section-subtitle" class="form-control" value="<?php echo e(old('section_subtitle', $section->subtitle ?? '')); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label class="required" for="section-title">Title</label>
                                            <input type="text" name="section_title" id="section-title" class="form-control" value="<?php echo e(old('section_title', $section->title ?? '')); ?>">
                                        </div>
                                        <div class="form-group">
                                            <label class="required" for="section-description">Description</label>
                                            <textarea name="section_description" id="section-description" class="form-control" rows="3"><?php echo e(old('section_description', $section->description ?? '')); ?></textarea>
                                        </div>
                                        <?php
                                            $leaders = $section?->leaders ?? collect();
                                            if (old('active_tab') === 'leadersSection') {
                                                $savedLeaders = $leaders;
                                                $leaders = collect(old('leaders', []))->map(function ($data) use ($savedLeaders) {
                                                    $saved = $savedLeaders->firstWhere('id', $data['id'] ?? null);
                                                    return (object) array_merge($data, ['image' => $saved?->image]);
                                                });
                                            }
                                        ?>
                                        <div id="leaders-wrapper">
                                            <?php $__currentLoopData = $leaders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $leader): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php echo $__env->make('admin.leadership.leader-row', ['leader' => $leader, 'index' => $index], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                        <button type="button" id="addLeaderRow" class="btn btn-primary mb-3">+ Add Row</button>
                                        <div class="form-group">
                                            <button class="btn btn-success min-w-200" type="submit"><?php echo e(trans('global.save')); ?></button>
                                        </div>
                                    </form>
                                    <template id="leader-row-template">
                                        <?php echo $__env->make('admin.leadership.leader-row', ['leader' => null, 'index' => '__INDEX__'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php echo $__env->make('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('admin.leadership.builder-script', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/leadership/create.blade.php ENDPATH**/ ?>