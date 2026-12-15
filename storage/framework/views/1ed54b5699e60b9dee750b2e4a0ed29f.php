<?php $__env->startSection('content'); ?>

<!-- start: Banner Section -->
<section class="h5-banner-section section-gap-x kpu-home-hero"
    data-bg-image="<?php echo e(asset($banner->image)); ?>">
    <div class="container">
        <div class="banner-bg">
        </div>
        <div class="h5-banner-area">
            <div class="h5-banner-content">
                <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                    <a class="tj-primary-btn tag-port" style=" border-radius: 100px;">
                        <span class="btn-text"><?php echo e($banner->button_text); ?></span>
                    </a>
                </div>
                <?php
                $bannerTitle = e((string) ($banner->title ?? ''));
                $bannerTitle = preg_replace('/\s+(service\s+to\s+you)/i', '<br>$1', $bannerTitle);
                ?>
                <h1 class="banner-title">
                    <?php echo $bannerTitle; ?>

                </h1>
            </div>
        </div>
        <div class="booking-container">
            <div class="btn-area scroled-ab wow fadeInUp" data-wow-delay=".8s">
                <a class="tj-primary-btn" <?php if(filled($banner->appointment_button_url)): ?> href="<?php echo e($banner->appointment_button_url); ?>" <?php endif; ?> style=" border-radius: 100px;">
                    <svg class="kpu-booking-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M7 2v6M17 2v6M3 11h18" />
                    </svg>
                    <span class="btn-text"><span><?php echo e($banner->appointment_button_text ?: 'Book an Appointment'); ?></span></span>
                </a>
            </div>
            <div class="btn-area scroled-ab wow fadeInUp" data-wow-delay=".8s">
                <a class="tj-primary-btn" role="button" tabindex="0" id="home-speciality-toggle"
                    aria-expanded="false" aria-controls="home-speciality-search" style=" border-radius: 100px;">
                    <svg class="kpu-booking-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" aria-hidden="true">
                        <circle cx="10.5" cy="10.5" r="7.5" />
                        <path d="m16 16 5 5" />
                    </svg>
                    <span class="btn-text"><span>Find Speciality</span></span>
                </a>
            </div>
            <div class="btn-area scroled-ab wow fadeInUp" data-wow-delay=".8s">
                <a class="tj-primary-btn" <?php if(filled($banner->checkup_button_url)): ?> href="<?php echo e($banner->checkup_button_url); ?>" <?php endif; ?> style=" border-radius: 100px;">
                    <svg class="kpu-booking-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M7 2v6M17 2v6M3 11h18" />
                    </svg>
                    <span class="btn-text"><span><?php echo e($banner->checkup_button_text ?: 'Book Health Checkup'); ?></span></span>
                </a>
            </div>
        </div>
    </div>
</section>
<!-- end: Banner Section -->
<?php echo $__env->make('frondend.partials.home-speciality-search', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<!-- start: Choose Section -->
<section id="choose" class="tj-choose-section section-gap kpu-choose-section kpu-home-excellence">
    <div class="container">
        <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="row">
            <div class="col-12">
                <div class="sec-heading style-3 text-left">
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
                <div class="choose-box style-2 right-swipe" style="border-radius: 10px;">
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

                        <a class="tj-primary-btn"
                            <?php if(filled($content->button_url)): ?> href="<?php echo e($content->button_url); ?>" <?php endif; ?>>
                            <span class="btn-text"><span><?php echo e($content->button_text); ?></span></span>
                        </a>

                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
$aboutHeading = trim(
(string) ($edit_content->heading ?? 'Find quality care nearby and access it when you need it'),
);
$aboutHighlight = trim((string) ($edit_content->highlight_word ?? ''));
$aboutDescription = trim(
(string) ($edit_content->sub_heading ??
'We stay ahead of the leveraging cutting-edge technologies and strategies to keep.'),
);
$aboutActionButtonText = trim((string) ($edit_content->action_button_text ?? ''));
$aboutActionButtonUrl = trim((string) ($edit_content->action_button_url ?? ''));
$aboutHeadingHasHighlight =
$aboutHighlight !== '' && str_contains(strtolower($aboutHeading), strtolower($aboutHighlight));
$homeContentOverlay = trim(
(string) ($contentCard?->title ?? 'Find quality care nearby and access it when you need it'),
);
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

                            <?php if($aboutHighlight !== '' && !$aboutHeadingHasHighlight): ?>
                            <span class="blue-clr"><?php echo e($aboutHighlight); ?></span>
                            <?php endif; ?>
                        </h2>
                        <div class="desc">
                            <?php echo $aboutDescription; ?>

                        </div>
                        <?php if($aboutActionButtonText !== '' && $aboutActionButtonUrl !== ''): ?>
                        <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                            <a class="tj-primary-btn kpu-about-action" href="<?php echo e($aboutActionButtonUrl); ?>">
                                <span class="btn-text"><span><?php echo e($aboutActionButtonText); ?></span></span>
                            </a>
                        </div>
                        <?php endif; ?>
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

                        <div class="col-12 col-md-6 second-img">
                            <div class="countup-item style-2 wow fadeInUp" data-wow-delay=".6s">
                                <img src="<?php echo e(asset($homeContentImage2)); ?>" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="grid-div two-sec">
                        <div class="col-12 col-md-6">
                            <div class="customers-box bg-img style-2 wow fadeInUp" data-wow-delay=".5s">
                                <img src="<?php echo e(asset($homeContentImage3)); ?>" alt="">
                            </div>
                        </div>
                        <div class="col-12 col-md-6 counter-div">

                            <div class="customers-box style-2 wow fadeInUp" data-wow-delay=".5s">
                                <div class="inline-content">
                                    <span class="odometer countup-number" data-count="<?php echo e($display_count); ?>">
                                        <?php echo e($display_count); ?>

                                    </span>
                                    <span class="count-plus">+</span>
                                </div>
                                <h6 class="customers-text wow fadeInLeft" data-wow-delay=".6s">
                                    <span>Doctors</span>

                                </h6>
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
<?php
$teamDoctors = collect($teamSection?->items ?? [])
->map(fn ($item) => $item->doctor)
->filter()
->unique('id')
->values();
?>
<?php if($teamSection && $teamDoctors->isNotEmpty()): ?>
<section class="tj-team-section section-separator kpu-doctors-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="sec-heading style-3 text-center team-section">
                    <h2 class="sec-title title-anim">
                        <?php echo e($teamSection->title); ?>

                    </h2>
                    <p class="desc">
                        <?php echo e($teamSection->sub_title); ?>

                    </p>
                </div>
            </div>
        </div>
        <div class="kpu-doctor-slider-wrap">
            <div class="swiper kpu-doctor-slider" data-filterable="true">
                <div class="swiper-wrapper">
                    <?php $__currentLoopData = $teamDoctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="swiper-slide">
                        <div class="service-item style-6 kpu-doctor-card">
                            <div class="service-image">
                                <img src="<?php echo e($data->image); ?>" alt="<?php echo e($data->name); ?>" />
                            </div>
                            <div class="service-content">

                                <div class="team-content desc">
                                    <div class="doctor-info">
                                        <h4 class="title">
                                            <a href="<?php echo e(route('doctors.profile', $data)); ?>"><?php echo e($data->name); ?></a>
                                        </h4>
                                        <div class="professional-details">
                                            <span class="designation"><?php echo e($data->designation); ?>,</span>
                                            <span>&nbsp;</span>
                                            <?php $__currentLoopData = $data->doctorDepartments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="degree"><?php echo e($item->department->name); ?></span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                    <div class="btn-group">
                                        <?php if(filled($teamSection->button_text) && filled($teamSection->button_url)): ?>
                                        <a class="tj-primary-btn btn-book wow fadeInUp"
                                            href="<?php echo e($teamSection->button_url); ?>" data-wow-delay=".8s">
                                            <span class="btn-text"><span><?php echo e($teamSection->button_text); ?></span></span>
                                        </a>
                                        <?php endif; ?>
                                        <a class="tj-primary-btn btn-book white-bg wow fadeInUp"
                                            href="<?php echo e(route('doctors.profile', $data)); ?>" data-wow-delay=".8s">
                                            <span class="btn-text"><span>View Profile</span></span>
                                        </a>
                                    </div>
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
    </div>
</section>
<?php endif; ?>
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
        $careTitle = trim((string) ($edit_section?->heading ?? ''));
        $careCopy = trim((string) ($edit_section?->sub_heading ?? ''));
        $trustTitle = trim((string) ($edit_section?->title ?? ''));
        $trustCopy = trim((string) ($edit_section?->sub_title ?? ''));

        $sectionSlides = collect($edit_section?->subContent)
        ->filter(function ($sub) {
        return !empty(data_get($sub, 'name')) ||
        !empty(data_get($sub, 'description')) ||
        !empty(data_get($sub, 'image'));
        })
        ->values();

        ?>

        <div class="row row-gap-4 align-items-stretch">
            <div class="col-lg-6 test-vers">
                <div class="blog-item style-2 kpu-care-card">
                    <div class="blog-thumb kpu-care-card__media">
                        <a href="<?php echo e(route('second_opinion.index', [], false)); ?>">
                            <img src="<?php echo e(asset($edit_section?->image ?? '')); ?>" alt="<?php echo e($careTitle); ?>" />
                        </a>
                        <?php if(filled($edit_section?->badge_text)): ?>
                        <span class="kpu-care-card__badge"><?php echo e($edit_section->badge_text); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="blog-content kpu-care-card__content">
                        <div class="sec-heading style-3 text-left">
                            <?php if(filled($edit_section?->left_kicker_text)): ?>
                            <span class="kpu-section-kicker"><?php echo e($edit_section->left_kicker_text); ?></span>
                            <?php endif; ?>
                            <h2 class="sec-title">
                                <?php echo e($careTitle); ?>

                            </h2>
                            <p class="desc">
                                <?php echo e($careCopy); ?>

                            </p>
                        </div>

                        <div class="btn-area scroled-ab kpu-care-card__actions wow fadeInUp" data-wow-delay=".8s">
                            <?php if(filled($edit_section?->primary_button_text) && filled($edit_section?->primary_button_url)): ?>
                            <a class="tj-primary-btn" href="<?php echo e($edit_section->primary_button_url); ?>">
                                <span class="btn-text"><span><?php echo e($edit_section->primary_button_text); ?></span></span>
                            </a>
                            <?php endif; ?>
                            <?php if(filled($edit_section?->secondary_button_text) && filled($edit_section?->secondary_button_url)): ?>
                            <a class="tj-primary-btn btn-book white-bg wow fadeInUp"
                                href="<?php echo e($edit_section->secondary_button_url); ?>" data-wow-delay=".8s">
                                <span class="btn-text"><span><?php echo e($edit_section->secondary_button_text); ?></span></span>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 service-side-12">
                <div class="col-12 kpu-care-panel__head">
                    <div class="sec-heading style-3 text-left">
                        <?php if(filled($edit_section?->right_kicker_text)): ?>
                        <span class="kpu-section-kicker"><?php echo e($edit_section->right_kicker_text); ?></span>
                        <?php endif; ?>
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
                        $slideName = trim((string) data_get($slide, 'name', ''));
                        $slideDescription = trim((string) data_get($slide, 'description', ''));
                        ?>
                        <div class="swiper-slide">
                            <div class="testimonial-item kpu-care-quote">
                                <div class="h5-testimonial-author-wrapper">
                                    <div class="testimonial-author">
                                        <?php if(!empty(data_get($slide, 'image'))): ?>
                                        <img src="<?php echo e(asset(data_get($slide, 'image'))); ?>"
                                            alt="<?php echo e($slideName); ?>">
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
                        <span
                            class="kpu-care-slider__total"><?php echo e(str_pad((string) max($sectionSlides->count(), 1), 2, '0', STR_PAD_LEFT)); ?></span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- end: Testimonial Section -->

<?php echo $__env->make('frondend.home-media', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!-- <section class="tj-project-section-3 section-gap section-gap-x">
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
                                                    <img src="<?php echo e(asset('images/facility/' . $value->image)); ?>" alt="">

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
        </section> -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/home.blade.php ENDPATH**/ ?>