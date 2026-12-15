<?php $__env->startSection('content'); ?>
    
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
                        <h1 class="banner-title "><?php echo e($banner->title); ?></h1>

                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    <!-- start: Blog Section -->
    <section class="tj-blog-section h7-blog  director section-gap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading style-2 style-7 text-center">

                        <h2 class="sec-title text-anim"><?php echo e($blogs_data->title); ?></h2>
                        <p class="desc"><?php echo e($blogs_data->description); ?>

                        </p>
                    </div>
                </div>
            </div>
            <div class="row row-gap-4 h7-blog-wrapper director-imgs ">
                <?php $__currentLoopData = $blogs_data->directorBlog; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-xl-4 col-md-6">
                        <div class="blog-item wow fadeInUp" data-wow-delay=".4s">
                            <div class="blog-thumb">
                                <a href="blog-details.html"><img src="<?php echo e(asset($blog->image)); ?>" alt=""></a>
                                <div class="directors-intro">
                                    <span class="dir-categories">
                                        <h3 class="direct-name"><?php echo e($blog->heading); ?></h3>
                                        <a  class="direct-position"><?php echo e($blog->designation); ?></a>
                                    </span></span>
                                </div>
                            </div>
                            <div class="blog-content">

                                <div class="title-wrapper">
                                    <h4 class="title"><a href="blog-details.html"><?php echo e($blog->text); ?></a>
                                    </h4>
                                </div>
<div class="social-links">
 <a class="text-btn" href="service-details.html">
                                    <span class="btn-icon"><i class="fa-brands fa-linkedin-in"></i></span>
<p>Linked in</p>
                                </a>
 <a class="text-btn" href="service-details.html">
                                    <span class="btn-icon"><i class="fa-brands fa-email-in"></i></span>
<p>E mail</p>
                                </a>
</div>

                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
    <!-- end: Blog Section -->

    <!-- start: Pricing Section -->
    <section class="h5-pricing section-gap">
        <div class="container gap-30-30">

            <div class="row  ">
                <div class="col-12">


                    <div class="tab-content  package__tab__content ">
                        <div class="tab-pane active show" id="monthlyPackageContent">
                            <div class="h5-pricing-box-wrapper">
                                <div class="sec-heading style-3 directors-price">
                                    <h2 class="sec-title ">Our Pricing Plan.</h2>
                                </div>
                                <div class="row ">
                                    <div class="col-lg-6 col-md-6">
                                        <div class="pricing-box h5-pricing-box h5-pricing-box-premium wow fadeInUp"
                                            data-wow-delay=".4s">

                                            <div class="list-items">
                                                <h6 class="h5-pricing-list-title">Plan Include</h6>
                                                <ul>
                                                    <?php $__currentLoopData = $contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php if(!empty($item->basic_plan)): ?>
                                                            <li>
                                                                <i class="tji-list"></i>
                                                                <?php echo e($item->basic_plan); ?>

                                                            </li>
                                                        <?php endif; ?>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </ul>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="pricing-box h5-pricing-box h5-pricing-box-premium wow fadeInUp"
                                            data-wow-delay=".5s">

                                            <div class="list-items">
                                                <h6 class="h5-pricing-list-title">Plan Include</h6>
                                                <ul>
                                                    <?php $__currentLoopData = $contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php if(!empty($item->standard_plan)): ?>
                                                            <li>
                                                                <i class="tji-list"></i>
                                                                <?php echo e($item->standard_plan); ?>

                                                            </li>
                                                        <?php endif; ?>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </ul>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- end: Pricing Section -->

    <!-- start: Project Section -->
    <section class="tj-project-section-3 section-gap section-gap-x">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading-wrap">
                        <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i>
                            <?php echo e($facility->title); ?></span>
                        <div class="heading-wrap-content">
                            <div class="sec-heading style-3">
                                <h2 class="sec-title "> <?php echo e($facility->sub_title); ?></h2>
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
                                                <img src="<?php echo e(asset('images/facility/'.$value->image)); ?>" alt="">

                                                <div class="project-content">
                                                    <span class="categories"><a
                                                            href="portfolio-details-2.html"><?php echo e($value->button_text); ?></a></span>
                                                    <div class="project-text">
                                                        <h4 class="title"><a href="portfolio-details-2.html"><?php echo e($value->heading); ?></a></h4>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CodeFace Projects\KPU_Latest_v3\kpu\resources\views/frondend/directors/index.blade.php ENDPATH**/ ?>