<?php $__env->startSection('content'); ?>
    <?php ($activeTab = old('active_tab', session('active_tab', 'bannerSection'))); ?>
    <?php echo $__env->make('admin.blog.partials.assets', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="card blog-admin" data-cms-builder-enhanced="true">
        <div class="card-header"><div class="blog-header-copy"><p><i class="fi fi-br-edit mr_15_icc"></i>Blog Page</p><small>Listing banner and search settings</small></div><a class="btn btn-secondary" href="<?php echo e(route('blog.index', [], false)); ?>" target="_blank" rel="noopener">View Blog Page</a></div>
        <div class="card-body">
            <?php if(session('success')): ?><div class="alert alert-success blog-success-alert" role="alert"><?php echo e(session('success')); ?></div><?php endif; ?>
            <?php if($errors->any()): ?><div class="alert alert-danger"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
            <div class="blog-page-layout">
                <div class="blog-page-nav list-group" role="tablist">
                    <a class="<?php echo e($activeTab === 'bannerSection' ? 'active' : ''); ?>" data-bs-toggle="tab" href="#bannerSection" role="tab"><span class="blog-step">01</span><span><strong>Banner Section</strong><small>Title, description and image</small></span></a>
                    <a class="<?php echo e($activeTab === 'seoSection' ? 'active' : ''); ?>" data-bs-toggle="tab" href="#seoSection" role="tab"><span class="blog-step">02</span><span><strong>SEO Setup</strong><small>Search metadata</small></span></a>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade <?php echo e($activeTab === 'bannerSection' ? 'show active' : ''); ?>" id="bannerSection" role="tabpanel">
                        <section class="blog-panel">
                            <div class="blog-panel-heading"><span class="blog-step">01</span><div><h3>Banner Section</h3><p>The introduction displayed above the blog listing.</p></div></div>
                            <form method="POST" action="<?php echo e(route('admin.blog.page.banner.store')); ?>" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="pages_id" value="<?php echo e($page->id); ?>">
                                <input type="hidden" name="active_tab" value="bannerSection">
                                <div class="form-group">
                                    <label class="required" for="banner-title">Title</label>
                                    <input name="title" id="banner-title" type="text" class="form-control" required value="<?php echo e(old('title', $banner?->title)); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="banner-description">Description</label>
                                    <textarea name="description" id="banner-description" class="form-control" rows="4"><?php echo e(old('description', $banner?->description)); ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label class="required" for="banner-image">Background Image</label>
                                    <?php echo $__env->make('admin.blog.partials.image-upload', ['uploadName' => 'image', 'uploadId' => 'banner-image', 'uploadLabel' => 'Background Image', 'uploadImage' => $banner?->image, 'uploadRequired' => !$banner?->image], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                                <div class="blog-actions"><button type="submit" class="btn btn-success min-w-200"><?php echo e(trans('global.save')); ?> Banner</button></div>
                            </form>
                        </section>
                    </div>
                    <div class="tab-pane fade <?php echo e($activeTab === 'seoSection' ? 'show active' : ''); ?>" id="seoSection" role="tabpanel">
                        <section class="blog-panel">
                            <div class="blog-panel-heading"><span class="blog-step">02</span><div><h3>SEO Setup</h3><p>Search and sharing settings for the blog listing.</p></div></div>
                            <form method="POST" action="<?php echo e(route('admin.blog.page.seo.store', $page->id)); ?>" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="active_tab" value="seoSection">
                                <input type="hidden" name="existing_seo_image" value="<?php echo e($seo?->image); ?>">
                                <?php echo $__env->make('admin.blog.partials.seo-fields', ['seo' => $seo, 'useBlogUploader' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                <div class="blog-actions"><button type="submit" class="btn btn-success min-w-200"><?php echo e(trans('global.save')); ?> SEO</button></div>
                            </form>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/blog/page.blade.php ENDPATH**/ ?>