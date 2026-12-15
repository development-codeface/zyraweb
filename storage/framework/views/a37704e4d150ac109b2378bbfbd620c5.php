<?php $__env->startSection('content'); ?>
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
    <div class="top-space-15"></div>

    <?php
        $departmentName = $selectedDepartment?->name ?? trim(str_replace(' Speciality', '', $banner->title ?? 'Speciality'));
        $overviewTitle = trim((string) ($contents?->title ?: ($banner->title ?? $departmentName . ' Care')));
        $overviewCopy = trim((string) ($contents?->sub_title ?: ($banner->description ?? 'Find focused speciality care, experienced doctors, and clear support for your treatment journey.')));
        $overviewImage = $contents?->image ?: $banner->image;
        $doctorCount = $doctors->count();
    ?>

    <section class="tj-page-header section-gap-x spacialiy-banner kpu-speciality-hero"
        data-bg-image="<?php echo e(asset($banner->image)); ?>">
        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <div class="h5-banner-content speciality">
                        <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                            <span class="kpu-about-kicker kpu-speciality-kicker">
                                <span class="btn-text"><?php echo e($banner->button_text); ?></span>
                            </span>
                        </div>
                        <h1 class="banner-title "><?php echo e($banner->title); ?></h1>
                        <p class="desc"><?php echo e($banner->description); ?>

                        </p>

                        <div class="btn-banner-area">

                            <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                                <span class="kpu-speciality-meta-pill">
                                    <span class="btn-text"><i class="tji-arrow-right-long"></i> <?php echo e($banner->text); ?></span>
                                </span>
                            </div>
                            <div class="h5-banner-content speciality-btn">
                                <div class="slider-btn">
                                    <a class="tj-primary-btn" href="contact.html">
                                        <span class="btn-text"><span>Book Appointment</span></span>
                                    </a>
                                    
                                </div>
                                <div class="slider-btn">
                                    <a class="tj-primary-btn" href="contact.html">
                                        <span class="btn-text"><span>Get Second Opinion</span></span>
                                    </a>
                                    
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="booking-container banner-menu speciality">
                <div class="banner-menu-conta">
                    <a href="#who-we-are">Who we are</a>
                    <a href="#our-values">Our Values</a>
                    <a href="#our-guiding-mission">Doctors</a>
                    <a href="#mile-stone">Care Guide</a>
                    <a href="#strategic-pillars">Blogs</a>
                </div>
            </div>

        </div>

        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    <?php if(!empty($noSpecialityMessage)): ?>
        <section class="pb-0">
            <div class="container">
                <div class="alert alert-info">
                    <?php echo e($noSpecialityMessage); ?>

                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- start: Product Section -->
    <section class="tj-product-area section-gap kpu-speciality-overview" id="who-we-are">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <div class="sec-heading style-3 text-left">
                        <span class="kpu-section-kicker">About <?php echo e($departmentName); ?></span>
                        <h2 class="sec-title title-anim"><?php echo e($overviewTitle); ?></h2>
                        <p class="desc"><?php echo e($overviewCopy); ?></p>
                        <div class="kpu-speciality-overview__facts">
                            <div>
                                <strong><?php echo e($doctorCount); ?>+</strong>
                                <span>Doctors</span>
                            </div>
                            <div>
                                <strong>24/7</strong>
                                <span>Care support</span>
                            </div>
                            <div>
                                <strong>Easy</strong>
                                <span>Appointment flow</span>
                            </div>
                        </div>
                    </div>

                    <?php if(false): ?>
                    <div class="tj-product-details-bottom ">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="tj-product-details-tab-nav tj-tab">
                                    <nav>
                                        <div class="nav nav-tabs p-relative tj-product-tab" id="navPresentationTab"
                                            role="tablist">
                                            <button class="nav-link description_tab active" id="nav-desc-tab-description"
                                                data-bs-toggle="tab" data-bs-target="#nav-desc-description" type="button"
                                                role="tab" aria-controls="nav-desc-description"
                                                aria-selected="true">Description
                                            </button>
                                            <button class="nav-link additional_information_tab"
                                                id="nav-desc-tab-additional_information" data-bs-toggle="tab"
                                                data-bs-target="#nav-desc-additional_information" type="button"
                                                role="tab" aria-controls="nav-desc-additional_information"
                                                aria-selected="false" tabindex="-1">Additional information </button>
                                            <button class="nav-link reviews_tab" id="nav-desc-tab-reviews"
                                                data-bs-toggle="tab" data-bs-target="#nav-desc-reviews" type="button"
                                                role="tab" aria-controls="nav-desc-reviews" aria-selected="false"
                                                tabindex="-1">Reviews (01)
                                            </button>
                                        </div>
                                    </nav>
                                    <div class="tab-content" id="navPresentationTabContent">
                                        <div class="tab-pane fade active show" id="nav-desc-description" role="tabpanel"
                                            aria-labelledby="nav-desc-tab-description">
                                            <div class="tj-product-details-description mt-30">
                                                <p>Experience true wireless freedom with our latest earbuds, designed to
                                                    deliver
                                                    crystal-clear sound and deep bass in a compact, lightweight package.
                                                    Perfectly
                                                    crafted for everyday use, these earbuds feature advanced Bluetooth
                                                    connectivity for seamless pairing and stable audio streaming. Whether
                                                    you’re
                                                    hitting the gym, commuting, or relaxing at home, enjoy up to 8 hours of
                                                    uninterrupted playtime with a portable charging case that keeps you
                                                    powered on
                                                    the go.</p>
                                                <p>With ergonomic ear tips and sweat-resistant materials, they provide a
                                                    secure
                                                    and comfortable fit for any activity. Plus, intuitive touch controls let
                                                    you
                                                    manage music, calls, and voice assistants effortlessly. Elevate your
                                                    audio
                                                    experience with earbuds that combine style, performance, and convenience
                                                </p>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="nav-desc-additional_information" role="tabpanel"
                                            aria-labelledby="nav-desc-tab-additional_information">
                                            <div class="tj-product-details-description mt-30">
                                                <table>
                                                    <tbody>
                                                        <tr>
                                                            <th>
                                                                Weight</th>
                                                            <td>55 kg</td>
                                                        </tr>
                                                        <tr>
                                                            <th>
                                                                Dimensions</th>
                                                            <td>55 × 55 × 55 cm
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="nav-desc-reviews" role="tabpanel"
                                            aria-labelledby="nav-desc-tab-reviews">
                                            <div class="tj-product-details-description mt-30">
                                                <div class="reviews-area">
                                                    <div class="comments-area">
                                                        <h3 class="d-none mb-30">
                                                            1 review for “<span>Personal holding earbud</span>” </h3>

                                                        <ol class="commentlist">
                                                            <li class="review">
                                                                <div class="comment_container">

                                                                    <div class="comment-text">


                                                                        <div class="description">
                                                                            <p>“I’ve been using these earbuds daily for a
                                                                                few
                                                                                weeks, and
                                                                                they’ve truly exceeded my expectations. The
                                                                                sound
                                                                                quality
                                                                                is crisp, with deep bass and clear highs —
                                                                                perfect
                                                                                for
                                                                                music, calls, or podcasts. The Bluetooth
                                                                                connection
                                                                                is
                                                                                stable, and pairing was super easy.”</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li><!-- #comment-## -->
                                                        </ol>


                                                    </div>


                                                    <div class="clear"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <!-- end: Product Section -->

    <!-- start: Choose Section -->
    <?php if($feature && ($feature->title || $feature->sub_title || $feature->featureContents->isNotEmpty())): ?>
        <section id="our-values" class="tj-choose-section section-gap kpu-speciality-values">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-heading style-3 text-left">
                            <h2 class="sec-title title-anim"><?php echo e($feature->title ?? ''); ?></h2>
                            <p class="desc"><?php echo e($feature->sub_title ?? ''); ?>

                            </p>

                        </div>
                    </div>
                </div>
                <div class="swiper kpu-speciality-feature-slider">
                    <div class="swiper-wrapper">
                        <?php $__currentLoopData = $feature->featureContents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="swiper-slide">
                            <div class="choose-box right-swipe">
                                <div class="choose-content">
                                    <div class="choose-icon">
                                        <img src="<?php echo e(!empty($content->icon) ? asset($content->icon) : asset('images/kidney-icon.png')); ?>"
                                            alt="<?php echo e($content->name); ?>">
                                    </div>
                                    <h4 class="title"><?php echo e($content->name); ?></h4>
                                    <p class="desc"><?php echo e($content->description); ?></p>
                                </div>
                            </div>

                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="kpu-doctor-slider__controls">
                        <button class="kpu-doctor-slider__nav kpu-speciality-feature-slider__prev" type="button"
                            aria-label="Previous speciality value">
                            <i class="tji-arrow-left"></i>
                        </button>
                        <div class="swiper-pagination-area kpu-speciality-feature-slider__pagination"></div>
                        <button class="kpu-doctor-slider__nav kpu-speciality-feature-slider__next" type="button"
                            aria-label="Next speciality value">
                            <i class="tji-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <!-- end: Choose Section -->

    <!-- start: Team Section -->
    <section class="tj-team-section-3 section-gap section-gap-x kpu-doctors-section kpu-speciality-doctors-section"
        id="our-guiding-mission">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading style-3 text-left">
                        <span class="kpu-section-kicker">Meet our doctors</span>
                        <h2 class="sec-title ">Doctors for <span><?php echo e($departmentName); ?></span></h2>
                        <p class="desc">Find specialists connected with this department and move quickly from selection to appointment.</p>
                    </div>
                </div>
            </div>
            <?php if($doctors->isNotEmpty()): ?>
                <div class="kpu-doctor-slider-wrap">
                    <div class="swiper kpu-doctor-slider">
                        <div class="swiper-wrapper">
                            <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="swiper-slide doctor-card">
                                    <div class="service-item style-6 kpu-doctor-card">
                                        <div class="service-image">
                                            <img src="<?php echo e($value->image); ?>" alt="<?php echo e($value->name); ?>" />
                                        </div>
                                        <div class="service-content">
                                            <div class="team-content desc">
                                                <h4 class="title"><a href="team-details.html"><?php echo e($value->name); ?></a></h4>
                                                <span class="designation"><?php echo e($value->designation); ?></span>
                                                <?php $__currentLoopData = $value->doctorDepartments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <span class="degree"><?php echo e($item->department->name); ?></span>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div class="kpu-doctor-slider__controls">
                            <button class="kpu-doctor-slider__nav kpu-doctor-slider__prev" type="button"
                                aria-label="Previous doctors">
                                <i class="tji-arrow-left"></i>
                            </button>
                            <div class="swiper-pagination-area kpu-doctor-slider__pagination"></div>
                            <button class="kpu-doctor-slider__nav kpu-doctor-slider__next" type="button"
                                aria-label="Next doctors">
                                <i class="tji-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="kpu-speciality-empty">
                    <p class="desc mb-0">Doctors for this department will appear here soon.</p>
                </div>
            <?php endif; ?>
        </div>

    </section>
    <!-- end: Team Section -->


    <!-- start: Faq Section -->
    <?php if($contents && ($contents->title || $contents->sub_title || !empty($contents->image) || $contents->subContents->isNotEmpty())): ?>
        <section class="tj-faq-section section-gap tj-arrange-container-2" id="mile-stone">
            <div class="container">
                <div class="row justify-content-between  wow fadeInUp" data-wow-delay=".3s">
                    <div class="col-lg-6">
                        <div class="col-12">
                            <div class="sec-heading text-left">
                                <span class="sub-title ">Choose the Best</span>
                                <h4 class="title"><?php echo e($contents->title ?? ''); ?></h4>
                                <p class="desc"><?php echo e($contents->sub_title ?? ''); ?></p>
                            </div>
                        </div>
                        <?php if(!empty($contents->image)): ?>
                            <div class="faq-img-area ">
                                <div class="faq-img overflow-hidden">
                                    <img src="<?php echo e(asset($contents->image)); ?>" alt="">

                                </div>

                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-6">
                        <div class="accordion tj-faq " id="faqOne">

                            <?php $__currentLoopData = $contents->subContents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="accordion-item <?php echo e($key == 0 ? 'active' : ''); ?>">

                                    <button class="faq-title" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq-<?php echo e($key); ?>"
                                        aria-expanded="<?php echo e($key == 0 ? 'true' : 'false'); ?>">

                                        <?php echo e($item->heading); ?>

                                    </button>

                                    <div id="faq-<?php echo e($key); ?>" class="collapse <?php echo e($key == 0 ? 'show' : ''); ?>"
                                        data-bs-parent="#faqOne">

                                        <div class="accordion-body faq-text">
                                            <p><?php echo e($item->description); ?></p>
                                        </div>

                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <!-- end: Faq Section -->

    <!-- start: Service Section -->
    <?php if($blog->isNotEmpty()): ?>
        <section class="h5-service-section h10-service section-gap" id="strategic-pillars">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-heading-wrap style-8">
                            <div class="heading-wrap-content">
                                <div class="sec-heading style-3">

                                    <h2 class="sec-title "> Healthy Blogs</h2>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="service-wrapper h10-service-wrapper wow fadeInUp" data-wow-delay=".4s">
                            <div class="swiper h10-service-slider">
                                <div class="swiper-wrapper">

                                    <?php $__currentLoopData = $blog; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="swiper-slide">
                                            <div class="service-item style-4 wow fadeInUp" data-wow-delay=".1s">

                                                <!-- Number -->
                                                

                                                <!-- Icon -->
                                                <div class="service-icon">
                                                    <i class="<?php echo e($item->icon); ?>"></i>
                                                </div>

                                                <!-- Content -->
                                                <div class="service-content">
                                                    <h4 class="title">
                                                        <a href="#">
                                                            <?php echo e($item->title); ?>

                                                        </a>
                                                    </h4>

                                                    <p class="desc">
                                                        <?php echo e($item->description); ?>

                                                    </p>

                                                    <a class="text-btn" href="#">
                                                        <span class="btn-text">
                                                            <span>Learn More</span>
                                                        </span>
                                                        <span class="btn-icon">
                                                            <i class="tji-arrow-right-long"></i>
                                                        </span>
                                                    </a>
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
    <!-- end: Service Section -->
    <!-- start: Project Section -->
    <section class="tj-project-section-3 section-gap section-gap-x kpu-speciality-projects">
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
    <section class="tj-client-section client-section-gap wow fadeInUp" data-wow-delay=".4s">
        <div class="container-fluid client-container">
            <div class="row">
                <div class="col-12">
                    <div class="container">

                        <div class="sec-heading-wrap style-8">
                            <div class="heading-wrap-content">
                                <div class="sec-heading style-3">

                                    <h2 class="sec-title "> Other Speciality</h2>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="swiper client-slider client-slider-1">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide client-item">
                                <div class="client-logo">
                                    <img src="assets/images/brands/brand-1.webp" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide client-item">
                                <div class="client-logo">
                                    <img src="assets/images/brands/brand-2.webp" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide client-item">
                                <div class="client-logo">
                                    <img src="assets/images/brands/brand-3.webp" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide client-item">
                                <div class="client-logo">
                                    <img src="assets/images/brands/brand-4.webp" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide client-item">
                                <div class="client-logo">
                                    <img src="assets/images/brands/brand-5.webp" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide client-item">
                                <div class="client-logo">
                                    <img src="assets/images/brands/brand-6.webp" alt="">
                                </div>
                            </div>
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
                    const elementPosition = target.offsetTop;
                    const elementHeight = target.offsetHeight;
                    const windowHeight = window.innerHeight;

                    const offsetPosition = elementPosition - (windowHeight / 2) + (elementHeight / 2);

                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CodeFace Projects\KPU_Latest_v3\kpu\resources\views/frondend/spaciality/index.blade.php ENDPATH**/ ?>