<?php $__env->startSection('content'); ?>
    

    <section class="tj-page-header section-gap-x" data-bg-image="<?php echo e(asset($edit_banner->image)); ?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="h5-banner-content">
                        <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                            <a class="tj-primary-btn tag-port">
                                <span class="btn-text"><?php echo e($edit_banner->button_text); ?></span>
                            </a>
                        </div>
                        <h1 class="banner-title"><?php echo e($edit_banner->title); ?></h1>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    <!-- start: Faq Section -->
    <section class="tj-faq-section section-gap ">
        <div class="container">
            <div class="row justify-content-between">
                <?php $__currentLoopData = $edit_section; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-6">
                        <div class="testimonial-item tj-arrange-item-2">
                            <div class="h6-testimonial-author-wrapper">
                                <div class="service-icon">
                                    <i class="<?php echo e($value->icon); ?>"></i>
                                </div>
                                <div class="testimonial-author">
                                    <div class="author-inner">
                                        <div class="author-header">
                                            <h4 class="title"><?php echo e($value->heading); ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="desc">
                                <p>
                                    <?php echo e($value->description); ?>

                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
    <!-- end: Faq Section -->

    <?php if($edit_content): ?>
    <!-- start: Service Section -->
    <section class="tj-service-section-5 section-gap">
        <div class="container">

            <!-- TITLE -->
            <div class="row">
                <div class="col-lg-12 visionery">
                    <div class="sec-heading style-4 text-center">
                        <span class="sub-title">
                            <i class="tji-box"></i>
                            <?php echo e($edit_content->title ?? ''); ?>

                        </span>
                        <h2 class="sec-title">
                            <?php echo e($edit_content->sub_title ?? ''); ?>

                        </h2>
                    </div>
                </div>
            </div>

            <!-- SERVICES -->
            <div class="row">
                <div class="col-12">
                    <div class="service-wrapper">

                        <?php $__currentLoopData = $edit_content->subContent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="service-item style-5">

                                <?php if($index % 2 == 0): ?>
                                    <!-- LEFT CONTENT -->
                                    <div class="service-content-area">
                                        <h3 class="vision-title"><?php echo e($item->title); ?></h3>

                                        <div class="service-content">
                                            <span class="no">
                                                <?php echo e(str_pad($index + 1, 2, '0', STR_PAD_LEFT)); ?>.
                                            </span>

                                            <p class="desc">
                                                <?php echo e($item->description); ?>

                                            </p>
                                        </div>
                                    </div>

                                    <div class="service-img">
                                        <img src="<?php echo e(asset($item->image)); ?>" alt="">
                                    </div>
                                <?php else: ?>
                                    <!-- RIGHT CONTENT -->
                                    <div class="service-img">
                                        <img src="<?php echo e(asset($item->image)); ?>" alt="">
                                    </div>

                                    <div class="service-content-area">
                                        <h3 class="vision-title"><?php echo e($item->title); ?></h3>

                                        <div class="service-content">
                                            <span class="no">
                                                <?php echo e(str_pad($index + 1, 2, '0', STR_PAD_LEFT)); ?>.
                                            </span>

                                            <p class="desc">
                                                <?php echo e($item->description); ?>

                                            </p>
                                        </div>
                                    </div>
                                <?php endif; ?>

                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- end: Service Section -->
    <?php endif; ?>

    <?php if($projectSection): ?>
    <!-- start: Project Section -->
     <section class="tj-project-section-3 section-gap section-gap-x">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading-wrap">
                        <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i
                                class="tji-box"></i><?php echo e($projectSection->title); ?>

                        </span>
                        <div class="heading-wrap-content">
                            <div class="sec-heading style-3">
                                <h2 class="sec-title title-anim">
                                    <?php echo e($projectSection->sub_title); ?>

                                </h2>
                            </div>
                            <div class="slider-navigation d-none d-md-inline-flex wow fadeInUp" data-wow-delay=".5s">
                                <div class="slider-prev">
                                    <span class="anim-icon">
                                        <i class="tji-arrow-left"></i>
                                        <i class="tji-arrow-left"></i>
                                    </span>
                                </div>
                                <div class="slider-next">
                                    <span class="anim-icon">
                                        <i class="tji-arrow-right"></i>
                                        <i class="tji-arrow-right"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="project-wrapper wow fadeInUp" data-wow-delay=".4s">
                        <div class="swiper project-slider-2" data-loop="<?php echo e($projectSection->projects->count() > 1 ? 'true' : 'false'); ?>">
                            <div class="swiper-wrapper">
                                <?php $__currentLoopData = $projectSection->projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="swiper-slide">
                                        <div class="project-item">
                                            <div class="project-img">
                                                <img src="<?php echo e(asset($value->image)); ?>"
                                                    alt="">

                                                <div class="project-content">
                                                    <span class="categories">
                                                        <a href="<?php echo e($value->url); ?>"><?php echo e($value->button_text); ?></a>
                                                    </span>
                                                    <div class="project-text">
                                                        <h4 class="title">
                                                            <a href="<?php echo e($value->url); ?>"><?php echo e($value->heading); ?></a>
                                                        </h4>
                                                        <a class="project-btn" href="<?php echo e($value->url); ?>">
                                                            <i class="tji-arrow-right-big"></i>
                                                        </a>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <div class="swiper-pagination-area"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php endif; ?>

    <script>
        document.querySelectorAll('.scroll-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                const target = document.querySelector(this.getAttribute('href'));

                window.scrollTo({
                    top: target.offsetTop - 120,
                    behavior: 'smooth'
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/vision/index.blade.php ENDPATH**/ ?>