<?php $__env->startSection('content'); ?>
    <div class="top-space-15"></div>

    <section class="tj-page-header section-gap-x" data-bg-image="<?php echo e(asset($banner->image)); ?>">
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
                        <p class="desc">
                            <?php echo e($banner->description); ?>

                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    <!-- start: Project Section -->
    <section class="h10-project section-gap tj-sticky-panel-container health-packages">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading style-3 sec-heading-centered">
                        <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i>Latest
                            <?php echo e($content->title); ?></span>
                        <h2 class="sec-title text-anim">
                            <?php echo e($content->sub_title); ?>

                        </h2>
                        <div class="portfolio-filter h10-project-filter text-center wow fadeInUp" data-wow-delay=".5s">
                            <div class="button-group h10-project-button-group filter-button-group">
                                <button data-filter="*" class="active">All</button>
                                <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <button data-filter=".cat-<?php echo e($cat->id); ?>">
                                        <?php echo e($cat->name); ?>

                                    </button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <div class="active-bg"></div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="row row-gap-4">
                    <?php $__currentLoopData = $blog; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-xl-4 col-md-6 cat-<?php echo e($item->category_id); ?>">
                            <div class="blog-item wow fadeInUp" data-wow-delay=".4s">
                                <div class="blog-thumb">
                                    <a href="blog-details.html"><img src="<?php echo e(asset($item->image)); ?>" alt="" /></a>
                                </div>
                                <div class="blog-content">
                                    <h2 class="title"><?php echo e($item->title); ?></h2>
                                    <div class="blog-meta">
                                        <span><?php echo e($item->name); ?></span>
                                        <span class="categories"><a
                                                href="blog-details.html"><?php echo e($item->designation); ?></a></span>
                                    </div>
                                    <h4 class="title">
                                        <?php echo e($item->sub_title); ?>

                                    </h4>
                                    <div class="appointment-btn">
                                        <a class="text-btn" href="blog-details.html">
                                            <span class="btn-text"><span>Book Appointment</span></span>
                                        </a>
                                        <a class="text-btn" href="blog-details.html">
                                            <span class="btn-text"><span>View Profile</span></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </section>
     <!-- start: Project Section -->
    <section class="tj-project-section-3 section-gap section-gap-x">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading-wrap">
                        <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i
                                class="tji-box"></i><?php echo e($facility->title); ?>

                        </span>
                        <div class="heading-wrap-content">
                            <div class="sec-heading style-3">
                                <h2 class="sec-title title-anim">
                                    <?php echo e($facility->sub_title); ?>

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
                        <div class="swiper project-slider-2">
                            <div class="swiper-wrapper">
                                <?php $__currentLoopData = $facility->content; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="swiper-slide">
                                        <div class="project-item">

                                            <div class="project-img">
                                                <img src="<?php echo e(asset('images/facility/' . $value->image)); ?>"
                                                    alt="">

                                                <div class="project-content">
                                                    <span class="categories"><a
                                                            href="portfolio-details-2.html"><?php echo e($value->button_text); ?></a></span>
                                                    <div class="project-text">
                                                        <h4 class="title"><a
                                                                href="portfolio-details-2.html"><?php echo e($value->heading); ?></a>
                                                        </h4>
                                                        <a class="project-btn" href="portfolio-details-2.html">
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('.filter-button-group button').click(function() {

            $('.filter-button-group button').removeClass('active');
            $(this).addClass('active');

            var filter = $(this).attr('data-filter');

            if (filter == '*') {
                $('.col-xl-4').show();
            } else {
                $('.col-xl-4').hide();
                $(filter).show();
            }
        });
    </script>

    <!-- end: Project Section -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CodeFace Projects\KPU_Latest_v3\kpu\resources\views/frondend/package/index.blade.php ENDPATH**/ ?>