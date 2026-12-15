<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('frondend.leadership.styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php if($banner): ?>
        <section class="tj-page-header section-gap-x leadership-banner" data-bg-image="<?php echo e(asset($banner->image)); ?>">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="h5-banner-content">
                            <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                                <a class="tj-primary-btn tag-port">
                                    <span class="btn-text"><?php echo e($banner->button_text); ?></span>
                                </a>
                            </div>
                            <h1 class="banner-title"><?php echo e($banner->title); ?></h1>
                            <?php if($banner->description): ?>
                                <p class="leadership-banner-description"><?php echo e($banner->description); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if($section): ?>
        <section class="tj-blog-section h7-blog section-gap leadership-section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-heading style-2 style-7 ">
                            <?php if($section->subtitle): ?>
                                <span class="sub-title leadership-subtitle"><?php echo e($section->subtitle); ?></span>
                            <?php endif; ?>
                            <h2 class="sec-title text-anim"><?php echo e($section->title); ?></h2>
                            <p class="desc"><?php echo e($section->description); ?></p>
                        </div>
                    </div>
                </div>
                <div class="row row-gap-4 h7-blog-wrapper">
                    <?php $__currentLoopData = $section->leaders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leader): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-lg-4 col-md-6">
                            <article class="leadership-card wow fadeInUp" data-wow-delay=".4s">
                                <div class="leadership-photo">
                                    <img src="<?php echo e(asset($leader->image)); ?>" alt="<?php echo e($leader->name); ?>" loading="lazy">
                                </div>
                                <div class="leadership-card-content">
                                    <h3 class="leadership-name"><?php echo e($leader->name); ?></h3>
                                    <p class="leadership-designation"><?php echo e($leader->designation); ?></p>
                                    <p class="leadership-description"><?php echo e($leader->description); ?></p>
                                    <div class="leadership-socials">
                                        <?php if($leader->email_url): ?>
                                            <a href="<?php echo e($leader->email_url); ?>" aria-label="Email <?php echo e($leader->name); ?>">
                                                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if($leader->linkedin_url): ?>
                                            <a href="<?php echo e($leader->linkedin_url); ?>" aria-label="LinkedIn profile of <?php echo e($leader->name); ?>" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/leadership/index.blade.php ENDPATH**/ ?>