<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('frondend.blog.styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="top-space-15"></div>
    <?php if($banner): ?>
        <section class="tj-page-header section-gap-x insurence-page" <?php if($banner->image): ?> data-bg-image="<?php echo e(asset($banner->image)); ?>" <?php endif; ?>>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="h5-banner-content">
                            <h1 class="banner-title"><?php echo e($banner->title); ?></h1>
                            <?php if($banner->description): ?><p class="desc"><?php echo e($banner->description); ?></p><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <section class="tj-blog-section section-gap kpu-blogs">
        <div class="container">
            <div class="row row-gap-4">
                <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-4 col-sm-6">
                        <div class="blog-item wow fadeInUp kpu-blog-item" data-wow-delay=".2s">
                            <?php if($item->category): ?>
                                <div class="blog-meta"><span class="categories"><i class="tji-box"></i><span><?php echo e($item->category->name); ?></span></span></div>
                            <?php endif; ?>
                            <?php if($item->image): ?>
                                <div class="blog-thumb">
                                    <a href="<?php echo e($item->frontendUrl()); ?>"><img src="<?php echo e(asset($item->image)); ?>" alt="<?php echo e($item->title); ?>" loading="lazy"></a>
                                </div>
                            <?php endif; ?>
                            <div class="blog-content">
                                <?php if($item->published_at): ?><span class="date"><?php echo e($item->published_at->format('d M Y')); ?></span><?php endif; ?>
                                <h4 class="title"><a href="<?php echo e($item->frontendUrl()); ?>"><?php echo e($item->title); ?></a></h4>
                                
								<a class="tj-primary-btn" href="<?php echo e($item->frontendUrl()); ?>">
                                    <span class="btn-text"><span>Read More</span></span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php if($blogs->hasPages()): ?>
                <div class="tj-pagination d-flex justify-content-center mt-5">
                    <?php echo e($blogs->onEachSide(1)->links('pagination::bootstrap-5')); ?>

                </div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/blog/index.blade.php ENDPATH**/ ?>