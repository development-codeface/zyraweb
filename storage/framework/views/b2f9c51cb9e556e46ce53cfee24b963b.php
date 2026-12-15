<?php $__env->startSection('content'); ?>
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>


    <section class="tj-page-header section-gap-x"
        data-bg-image="<?php echo e(asset(optional($banner)->image ?: 'assets/images/hero/banner.jpg')); ?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="h5-banner-content">
                        <div class="btn-area" >
                            <a class="tj-primary-btn tag-port">
                                <span class="btn-text"><?php echo e($banner->button_text); ?></span>
                            </a>
                        </div>
                        <h1 class="banner-title "><?php echo e($banner->title); ?></h1>

                    </div>
                </div>
            </div>
        </div>
        <div class="booking-container banner-menu speciality">
            <div class="banner-menu-conta">
                <a href="#who-we-are-about">Who we are</a>
                <a href="#our-values-about">Our Values</a>
                <a href="#our-guiding-mission-about">Our Guiding Mission</a>
                <a href="#mile-stone-about">Mile stones</a>
                <a href="#strategic-pillars-about">Strategic Pillars</a>
            </div>
        </div>
        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    <!-- start: Choose Section -->
    <section id="who-we-are-about" class="tj-choose-section section-gap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading style-8 sec-heading-centered">
                        <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><?php echo e($blog->heading); ?></span>
                        <h2 class="sec-title title-anim"><?php echo e($blog->title); ?></h2>
                    </div>
                </div>
            </div>
            <div class="row row-gap-4 rightSwipeWrap">
                <div class="col-lg-4">
                    <div class=" about-us h9-choose-box wow fadeInUp" data-wow-delay=".5s">
                        <div class="choose-content">
                            <h4 class="titleBtn"><?php echo e($blog->sub_heading); ?></h4>
                            <h4 class="descAbout"><?php echo e($blog->description); ?></h4>
                            <a class="text-btn" href="contact.html">
                                <span class="btn-text"><span>Contact Us</span></span>
                                <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="h5-strategy-item h5-strategy-item-3 wow fadeInUp" data-wow-delay=".5s">
                        <img class="strategy-card-bg" src="<?php echo e(asset($blog->image)); ?>"
                            alt="">
                        <p class="desc"><?php echo e($blog->icon_description); ?></p>
                        <div class="locations">
                            <a class="text-btn" href="contact.html">
                                <span class="btn-text"><span>Contact Us</span></span>
                                <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="choose-box h9-choose-box right-swipe">
                        <div class="choose-content">
                            <div class="choose-icon">
                                <i class="<?php echo e($blog->icon); ?>"></i>
                            </div>
                            <h4 class="title"><?php echo e($blog->icon_heading); ?></h4>
                            <p class="desc"><?php echo e($blog->icon_description); ?></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- end: Choose Section -->

    <!-- start: About Section -->
    <section class="tj-about-section-2  ">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6 order-lg-1 order-2 who-about-imge">
                    <div class="about-img-area style-2 wow fadeInLeft" data-wow-delay=".3s">
                        <div class="about-img overflow-hidden">
                            <img src="<?php echo e($content->logo_image); ?>" alt="">
                        </div>

                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 order-lg-2 order-1 about-content">
                    <div class="about-content-area">
                        <div class="sec-heading style-3">

                            <h2 class="sec-title title-anim"><?php echo e($content->heading); ?></h2>
                        </div>
                    </div>
                    <?php if($content): ?>
                        <?php
                            // Split by closing </p>
                            $paragraphs = explode('</p>', $content->content);

                            // Remove empty values
                            $paragraphs = array_filter($paragraphs);

                            // Re-add </p> because explode removes it
                            $paragraphs = array_map(function ($p) {
                                return $p . '</p>';
                            }, $paragraphs);

                            // Split into two halves
                            $half = ceil(count($paragraphs) / 2);
                            $left = array_slice($paragraphs, 0, $half);
                            $right = array_slice($paragraphs, $half);
                        ?>

                        <div class="about-bottom-area">

                            <div class="mission-vision-box wow fadeInLeft" data-wow-delay=".5s">
                                <?php echo implode('', $left); ?>

                            </div>

                            <div class="mission-vision-box wow fadeInRight" data-wow-delay=".5s">
                                <?php echo implode('', $right); ?>

                            </div>

                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- end: About Section -->

    <!-- start: Choose Section -->
    <?php $__currentLoopData = $about_feature; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <section <?php if($loop->first): ?> id="our-values-about" <?php endif; ?> class="tj-choose-section h6-choose section-gap core-about">
            <div class="container about-us-choose">

                
                <div class="row">
                    <div class="col-12">
                        <div class="sec-heading about-feature style-2 style-6 text-center">

                            <h2 class="sec-title ">
                                <?php echo e($feature->title); ?>

                            </h2>

                            <p class="desc">
                                <?php echo e($feature->sub_title); ?>

                            </p>

                        </div>
                    </div>
                </div>

                
                <div class="row row-gap-4 rightSwipeWrap">

                    <?php $__currentLoopData = $feature->featureContents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-xl-3 col-md-6">
                            <div class="choose-box h6-choose-box right-swipe">
                                <div class="choose-content">

                                    <div class="choose-icon">
                                        <i class="<?php echo e($content->icon); ?>"></i>
                                    </div>

                                    <h4 class="title">
                                        <?php echo e($content->name); ?>

                                    </h4>

                                    <p class="desc">
                                        <?php echo e($content->description); ?>

                                    </p>

                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

            </div>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <!-- end: Choose Section -->


    <!-- start: About Section -->
    <?php if($sub_content): ?>
        <section class="h10-about section-gap" id="our-guiding-mission-about">
            <div class="container">
                <div class="row flex-column-reverse flex-md-row">

                    
                    <div class="col-12 col-lg-5 d-block  d-lg-block">
                        <div class="about-img-area h10-about-banner wow bounceInLeft" data-wow-delay=".3s">
                            <div class="about-img overflow-hidden text-about">
                                <h2 class="sec-title">
                                    <?php echo e($sub_content->title); ?>

                                </h2>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-12 col-lg-7 core-about">
                        <div class="h10-about-content-wrapper">
                            <div class="sec-heading style-3">

                                <h2 class="sec-title wow fadeInUp" data-wow-delay=".3s">
                                    <?php echo e($sub_content->sub_title); ?>

                                </h2>

                            </div>

                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-12">
                                    <div class="h10-about-content">

                                        <p class="desc wow fadeInUp" data-wow-delay=".4s">
                                            <?php echo e($sub_content->description); ?>

                                        </p>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- end: About Section -->

    <!-- start: Service Section -->
    <?php if($mid_content): ?>
        <section class="h9-service section-gap section-gap-x tj-sticky-panel-container-2 tj-progress-wrapper"
            id="mile-stone-about">
            <div class="container">
                <div class="row">

                    
                    <div class="col-12 col-lg-4">
                        <div class="sec-heading style-8 tj-sticky-panel-2">

                            <span class="sub-title wow fadeInUp" data-wow-delay=".3s">
                                
                            </span>

                            <h2 class="sec-title title-anim">
                                <?php echo e($mid_content->title); ?>

                            </h2>

                        </div>
                    </div>

                    
                    <div class="col-12 col-lg-8">

                        
                        <div class="h9-service-scroll-progress about-us tj-scroll-progress tj-sticky-panel-2">

                            <?php $__currentLoopData = $mid_content->aboutMidSubContent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="tj-scroll-progress-item <?php echo e($index == 0 ? 'active' : ''); ?>">
                                    <h5 class="tj-scroll-progress-sln">
                                        <?php echo e(str_pad($index + 1, 2, '0', STR_PAD_LEFT)); ?>.
                                    </h5>
                                    <div class="tj-scroll-progress-ind">
                                        <div class="tj-scroll-progress-ind-inner"></div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>

                        
                        <div class="service-wrapper h9-service-wrapper">

                            <?php $__currentLoopData = $mid_content->aboutMidSubContent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="service-item style-5 tj-progress-item">
                                    <div class="service-content-area">

                                        <div class="service-icon">
                                            <i class="<?php echo e($item->icon); ?>"></i>
                                        </div>

                                        <div class="service-content">
                                            <h4 class="title">
                                                <a href="#">
                                                    <?php echo e($item->title); ?>

                                                </a>
                                            </h4>

                                            <p class="desc">
                                                <?php echo e($item->description); ?>

                                            </p>
                                        </div>

                                        <a href="#" class="h9-service-nav">
                                            <i class="tji-arrow-right-long"></i>
                                        </a>

                                    </div>

                                    <div class="service-img">
                                        <img src="<?php echo e(asset($item->image)); ?>" alt="">
                                    </div>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>

                    </div>

                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- end: Service Section -->

    <!-- start: Service Section -->
    <section class="tj-service-section service-3 section-gap stragetic-pillers" id="strategic-pillars-about">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sec-heading style-3 ">
                        <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><?php echo e($section->heading); ?></span>
                        <h2 class="sec-title title-anim"><?php echo e($section->title); ?></h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="service-wrapper">
                        <div class="service-item style-3 about-us wow fadeInUp" data-wow-delay=".3s">
                            <?php $__currentLoopData = $section->subSection; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sectionData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="service-content-wrap">
                                    <div class="service-title">
                                        <div class="service-icon">
                                            <i class="<?php echo e($sectionData->icon); ?>"></i>
                                        </div>
                                    </div>
                                    <div class="service-content">
                                        <h4 class="title"><a href="service-details.html"><?php echo e($sectionData->title); ?></a>
                                        </h4>
                                        <p class="desc"><?php echo e($sectionData->description); ?></p>
                                    </div>
                                </div>
                                <!-- <div class="service-reveal-bg" data-bg-image="assets/images/service/service-2.webp"></div> -->
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>
    <script>
        document.querySelectorAll('.banner-menu-conta a').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();

                const target = document.querySelector(this.getAttribute('href'));

                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            });
        });
    </script>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CodeFace Projects\KPU_Latest_v3\kpu\resources\views/frondend/about/index.blade.php ENDPATH**/ ?>