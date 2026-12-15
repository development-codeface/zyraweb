<?php $__env->startSection('content'); ?>
    
    <!-- start: Banner Section -->
    <section class="h5-banner-section section-gap-x" data-bg-image="<?php echo e(asset($banner->image)); ?>">
        <div class="container">
            <div class="banner-bg">
            </div>
            <div class="h5-banner-area">
                <div class="h5-banner-content">
                    <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                        <a class="tj-primary-btn tag-port">
                            <span class="btn-text">#Healthy Families First</span>
                        </a>
                    </div>
                    <h1 class="banner-title">
                        <?php echo e($banner->title); ?>

                    </h1>
                </div>
            </div>

            <div class="booking-container">
                <div class="btn-area scroled-ab wow fadeInUp" data-wow-delay=".8s">
                    <a class="tj-primary-btn" href="">
                        <span class="btn-text"><span>Book Appointment</span></span>
                    </a>
                </div>
                <div class="btn-area scroled-ab wow fadeInUp" data-wow-delay=".8s">
                    <a class="tj-primary-btn" href="">
                        <span class="btn-text"><span>Find Speciality</span></span>
                    </a>
                </div>
                <div class="btn-area scroled-ab wow fadeInUp" data-wow-delay=".8s">
                    <a class="tj-primary-btn" href="">
                        <span class="btn-text"><span>Book Health Checkup</span></span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- end: Banner Section -->

    <!-- start: Choose Section -->
    <section id="choose" class="tj-choose-section section-gap">
        <div class="container">
            <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="row">
                    <div class="col-12">
                        <div class="sec-heading style-3 text-left">
                            <h2 class="sec-title ">
                                Empowering Business with <span> Expertise.</span>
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
                            <div class="choose-box style-2 right-swipe">
                                <div class="choose-content">
                                    
                                    <div class="choose-icon index-page">
                                        <img src="<?php echo e(!empty($content->icon) ? asset($content->icon) : asset('images/kidney-icon.png')); ?>"
                                            alt="Feature icon">
                                    </div>
                                    <div class="description">

                                        <h4 class="title"><?php echo e($content->name); ?></h4>
                                        <p class="desc">
                                            <?php echo e($content->description); ?>

                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="btn-area scroled-ab wow fadeInUp" data-wow-delay=".8s">
                    <a class="tj-primary-btn" href="">
                        <span class="btn-text"><span>Get Started Now</span></span>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
    <!-- end: Choose Section -->

    <!-- start: About Section -->
    <?php
        $contentCards = $edit_content?->subContent ?? collect();
        $contentCard = $contentCards->first();
        $homeContentImage1 = $contentCard?->image ?? 'images/doctor.jpg';
        $homeContentImage2 =
            $contentCard?->image_2 ?? (optional($contentCards->get(1))->image ?? 'images/doctors/doctor.jpg');
        $homeContentImage3 =
            $contentCard?->image_3 ?? (optional($contentCards->get(2))->image ?? 'images/doctors/doctor-2.jpg');
        $aboutTag = trim((string) ($edit_content->button_text ?? 'Healthy Families First'));
        $aboutHeading = trim((string) ($edit_content->heading ?? 'Find quality care nearby and access it when you need it'));
        $aboutHighlight = trim((string) ($edit_content->highlight_word ?? ''));
        $aboutDescription = trim((string) ($edit_content->sub_heading ?? 'We stay ahead of the leveraging cutting-edge technologies and strategies to keep.'));
        $aboutHeadingHasHighlight =
            $aboutHighlight !== '' && str_contains(strtolower($aboutHeading), strtolower($aboutHighlight));
        $homeContentOverlay = trim((string) ($contentCard?->title ?? 'Find quality care nearby and access it when you need it'));
    ?>
    <section class="tj-about-section h7-about section-gap section-gap-x mt-10 kpu-about-section">
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-6">
                    <div class="h7-about-banner wow fadeInUp" data-wow-delay=".2s">
                        <div class="sec-heading style-3 text-left">
                            <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                                <span class="kpu-about-kicker">
                                    <?php echo e(str_starts_with($aboutTag, '#') ? $aboutTag : '#' . $aboutTag); ?>

                                </span>
                            </div>
                            <h2 class="sec-title">
                                <?php echo e($aboutHeading); ?>

                                <?php if($aboutHighlight !== '' && ! $aboutHeadingHasHighlight): ?>
                                    <span class="blue-clr"><?php echo e($aboutHighlight); ?></span>
                                <?php endif; ?>
                            </h2>
                            <p class="desc">
                                <?php echo e($aboutDescription); ?>

                            </p>
                            <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                                <a class="tj-primary-btn kpu-about-action" href="contact.html">
                                    <span class="btn-text"><span>About KPU Hospital</span></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-6">
                    <div class="row h7-about-counter-wrapper kpu-about-card-grid">
                        <div class="grid-div">
                            <div class="col-12 col-md-6">
                                <div class="countup-item img-sec style-2 wow fadeInUp" data-wow-delay=".3s">
                                    <img src="<?php echo e(asset($homeContentImage1)); ?>" alt="">
                                    <h4 class="count-text"><?php echo e($homeContentOverlay); ?></h4>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="customers-box style-2 wow fadeInUp" data-wow-delay=".5s">
                                    <div class="inline-content">
                                        <span class="odometer countup-number" data-count="<?php echo e($display_count); ?>">
                                            <?php echo e($display_count); ?>

                                        </span>
                                        <span class="count-plus">+</span>
                                    </div>
                                    <h6 class="customers-text wow fadeInLeft" data-wow-delay=".6s">
                                        <span>Doctors</span>
                                        <span>Find your Doctor</span>
                                    </h6>
                                </div>
                            </div>
                        </div>
                        <div class="grid-div">
                            <div class="col-12 col-md-6">
                                <div class="countup-item style-2 wow fadeInUp" data-wow-delay=".6s">
                                    <img src="<?php echo e(asset($homeContentImage2)); ?>" alt="">
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="customers-box bg-img style-2 wow fadeInUp" data-wow-delay=".5s">
                                    <img src="<?php echo e(asset($homeContentImage3)); ?>" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end: About Section -->

    <!-- start: Team Section -->
    <section class="tj-team-section section-separator kpu-doctors-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading style-3 text-left">
                        <h2 class="sec-title title-anim">
                            Empowering Business with <span> Expertise.</span>
                        </h2>
                        <p class="desc">
                            We stay ahead of the leveraging cutting-edge technologies
                            and strategies to keep.
                        </p>
                    </div>
                </div>
            </div>
            <div class="kpu-doctor-slider-wrap">
                <div class="swiper kpu-doctor-slider">
                    <div class="swiper-wrapper">
                        <?php $__currentLoopData = $dcotor_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="swiper-slide">
                                <div class="service-item style-6 kpu-doctor-card">
                                    <div class="service-image">
                                        <img src="<?php echo e($data->image); ?>" alt="<?php echo e($data->name); ?>" />
                                    </div>
                                    <div class="service-content">

                                        <div class="team-content desc">
                                            <h4 class="title">
                                                <a href="team-details.html"><?php echo e($data->name); ?></a>
                                            </h4>
                                            <span class="designation"><?php echo e($data->designation); ?></span>
                                            <?php $__currentLoopData = $data->doctorDepartments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span class="degree"><?php echo e($item->department->name); ?></span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="kpu-doctor-slider__controls">
                        <button class="kpu-doctor-slider__nav kpu-doctor-slider__prev" type="button" aria-label="Previous doctors">
                            <i class="tji-arrow-left"></i>
                        </button>
                        <div class="swiper-pagination-area kpu-doctor-slider__pagination"></div>
                        <button class="kpu-doctor-slider__nav kpu-doctor-slider__next" type="button" aria-label="Next doctors">
                            <i class="tji-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end: Team Section -->

    <!-- start: Testimonial Section -->
    <section class="h5-testimonial section-gap section-gap-x">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="testimonial-wrapper h5-testimonial-wrapper wow fadeInUp" data-wow-delay=".5s">
                        <div class="swiper swiper-container h5-testimonial-slider">

                            <div class="swiper-wrapper">

                                <?php $__currentLoopData = $slider; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="swiper-slide">
                                        <div class="testimonial-item">
                                            <img src="<?php echo e(asset($item->image)); ?>" alt="slider-image" />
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
    <!-- end: Testimonial Section -->

    <!-- start: Testimonial Section -->
    <section class="tj-testimonial-section-2 section-gap kpu-care-section">
        <div class="container">
            <?php
                $careTitle = trim((string) ($edit_section->heading ?? 'Second Opinion'));
                $careCopy = trim((string) ($edit_section->sub_heading ?? 'Get specialist guidance from KPU doctors with a coordinated review of your reports and treatment plan.'));
                $trustTitle = trim((string) ($edit_section->title ?? 'Care that feels clear, coordinated, and close.'));
                $trustCopy = trim((string) ($edit_section->sub_title ?? 'Our teams help patients move from questions to confident next steps with responsive clinical support.'));

                if (str_contains(strtolower($careTitle), 'second-opinion')) {
                    $careTitle = 'Second Opinion';
                }

                if (str_contains(strtolower($careCopy), 'leveraging cutting-edge')) {
                    $careCopy = 'Share your reports with our specialists and get clear guidance before you choose the next step in care.';
                }

                if (str_contains(strtolower($trustTitle), 'empowering business')) {
                    $trustTitle = 'Care Guidance You Can Trust';
                }

                if (str_contains(strtolower($trustCopy), 'leveraging cutting-edge')) {
                    $trustCopy = 'From appointments to specialist reviews, our team keeps your care journey organized, responsive, and easy to follow.';
                }

                $sectionSlides = collect($edit_section?->subContent)
                    ->filter(function ($sub) {
                        return !empty(data_get($sub, 'name')) || !empty(data_get($sub, 'description')) || !empty(data_get($sub, 'image'));
                    })
                    ->values();

                if ($sectionSlides->isEmpty()) {
                    $sectionSlides = collect([
                        [
                            'name' => 'Coordinated Care',
                            'description' => 'The team helped us understand the diagnosis, compare options, and decide the next step without confusion.',
                            'image' => null,
                        ],
                        [
                            'name' => 'Faster Guidance',
                            'description' => 'Reports were reviewed quickly and the doctor explained the treatment path in simple, practical terms.',
                            'image' => null,
                        ],
                    ]);
                }
            ?>

            <div class="row row-gap-4 align-items-stretch">
                <div class="col-lg-6 test-vers">
                    <div class="blog-item style-2 kpu-care-card">
                        <div class="blog-thumb kpu-care-card__media">
                            <a href="<?php echo e(route('second_opinion.index', [], false)); ?>">
                                <img src="<?php echo e(asset($edit_section->image)); ?>" alt="<?php echo e($careTitle); ?>" />
                            </a>
                            <span class="kpu-care-card__badge">Expert review</span>
                        </div>
                        <div class="blog-content kpu-care-card__content">
                            <div class="sec-heading style-3 text-left">
                                <span class="kpu-section-kicker">Patient support</span>
                                <h2 class="sec-title">
                                    <?php echo e($careTitle); ?>

                                </h2>
                                <p class="desc">
                                    <?php echo e($careCopy); ?>

                                </p>
                            </div>

                            <div class="btn-area scroled-ab kpu-care-card__actions wow fadeInUp" data-wow-delay=".8s">
                                <a class="tj-primary-btn" href="#contact-form">
                                    <span class="btn-text"><span>Book Appointment</span></span>
                                </a>
                                <a class="text-btn kpu-care-card__link" href="<?php echo e(route('second_opinion.index', [], false)); ?>">
                                    <span class="btn-text"><span>Get Second Opinion</span></span>
                                    <span class="btn-icon"><i class="tji-arrow-right"></i></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 service-side-12">
                    <div class="col-12 kpu-care-panel__head">
                        <div class="sec-heading style-3 text-left">
                            <span class="kpu-section-kicker">Why patients choose KPU</span>
                            <h2 class="sec-title">
                                <?php echo e($trustTitle); ?>

                            </h2>
                            <p class="desc">
                                <?php echo e($trustCopy); ?>

                            </p>
                        </div>
                    </div>

                    <div class="swiper swiper-container h5-testimonial-slider kpu-care-slider">
                        <div class="swiper-wrapper">

                            <?php $__currentLoopData = $sectionSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $slideName = trim((string) data_get($slide, 'name', 'Patient Story'));
                                    $slideDescription = trim((string) data_get($slide, 'description', 'Our care team helped make the treatment journey clearer and easier to follow.'));

                                    if (str_contains(strtolower($slideName), 'devon lane')) {
                                        $slideName = $loop->iteration === 1 ? 'Patient Story' : 'Family Feedback';
                                    }

                                    if (
                                        str_contains(strtolower($slideDescription), 'bexon') ||
                                        str_contains(strtolower($slideDescription), 'business') ||
                                        str_contains(strtolower($slideDescription), 'streamline operations')
                                    ) {
                                        $slideDescription = $loop->iteration === 1
                                            ? 'The team explained the diagnosis, reviewed our reports, and helped us understand the treatment choices with confidence.'
                                            : 'Appointments, reports, and doctor guidance were coordinated smoothly, which made the entire care journey easier for our family.';
                                    }
                                ?>
                                <div class="swiper-slide">
                                    <div class="testimonial-item kpu-care-quote">
                                        <div class="h5-testimonial-author-wrapper">
                                            <div class="testimonial-author">
                                                <?php if(!empty(data_get($slide, 'image'))): ?>
                                                    <img src="<?php echo e(asset(data_get($slide, 'image'))); ?>" alt="<?php echo e($slideName); ?>">
                                                <?php endif; ?>
                                                <div class="author-inner">
                                                    <div class="author-header">
                                                        <h4 class="title">
                                                            <?php echo e($slideName); ?>

                                                        </h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="desc">
                                            <p>
                                                <?php echo e($slideDescription); ?>

                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>

                    </div>

                    <div class="kpu-care-slider__footer">
                        <div class="swiper-pagination-area"></div>
                        <div class="kpu-care-slider__count" aria-live="polite">
                            <span class="kpu-care-slider__current">01</span>
                            <span>/</span>
                            <span class="kpu-care-slider__total"><?php echo e(str_pad((string) max($sectionSlides->count(), 1), 2, '0', STR_PAD_LEFT)); ?></span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- end: Testimonial Section -->
    <!-- start: Blog Section -->
    <section class="tj-blog-section section-gap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading">
                        <h2 class="sec-title"><span>Blogs</span></h2>
                    </div>
                </div>
            </div>

            <div class="row row-gap-4">

                <?php $__currentLoopData = $blog; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-4 col-sm-6">
                        <div class="blog-item wow fadeInUp" data-wow-delay=".4s">

                            <!-- Category -->
                            <div class="blog-meta">
                                <span class="categories">
                                    <i class="tji-box"></i>
                                    <a href="#">
                                        <?php echo e($item->category->name ?? ''); ?>

                                    </a>
                                </span>
                            </div>

                            <!-- Image -->
                            <div class="blog-thumb">
                                <a href="">
                                    <img src="<?php echo e(asset($item->image)); ?>" alt="blog-image" />
                                </a>
                            </div>

                            <!-- Title -->
                            <div class="blog-content">
                                <h4 class="title">
                                    <a href="">
                                        <?php echo e($item->title); ?>

                                    </a>
                                </h4>
                            </div>

                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Button -->
            <div class="btn-area scroled-ab wow fadeInUp" data-wow-delay=".8s">
                <a class="tj-primary-btn" href="">
                    <span class="btn-text"><span>Get Started Now</span></span>
                </a>
            </div>
        </div>
    </section>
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

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CodeFace Projects\KPU_Latest_v3\kpu\resources\views/frondend/home.blade.php ENDPATH**/ ?>