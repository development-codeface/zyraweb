<?php $__env->startSection('content'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/blood-availability-status.css')); ?>?v=<?php echo e(filemtime(public_path('assets/css/blood-availability-status.css'))); ?>">

    <section class="tj-page-header section-gap-x insurence-page"
        data-bg-image="<?php echo e(asset($blood_banks->image ?? 'images/blood-bank-banner.jpg')); ?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="h5-banner-content">
                        <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                            <a class="tj-primary-btn tag-port">
                                <span class="btn-text"><?php echo e($blood_banks->button_text); ?></span>
                            </a>
                        </div>
                        <h1 class="banner-title"><?php echo e($blood_banks->title); ?></h1>
                        <p class="desc">
                            <?php echo e($blood_banks->description); ?>

                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    <!-- start: About Section -->
    <section class="tj-about-section h6-about section-gap section-gap-x">
        <div class="container">
            <div class="row">
                <div class="col-xl-7 col-lg-7">
                    <div class="about-content-area h6-about-content style-1 wow fadeInLeft" data-wow-delay=".2s">
                        <div class="sec-heading style-2 style-6">
                            <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i>
                                <?php echo e($blood_contents->title); ?></span>

                            <p class="desc wow fadeInUp" data-wow-delay=".8s">
                                <?php echo e($blood_contents->description); ?>

                            </p>
                        </div>

                        <div class="details-content-box">
                            <?php $__currentLoopData = $blood_contents->sub_content; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="service-details-item wow fadeInUp" data-wow-delay=".2s">

                                    <h6 class="title">
                                        <?php echo e($content->heading); ?>

                                    </h6>

                                    <div class="desc">
                                        <p><?php echo e($content->text); ?></p>
                                    </div>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-5">
                    <div class="col-12">
                        <div class="swiper client-slider client-slider-2 h6-client-slider">
                            <h2 class="sec-title">Blood Availability</h2>
                            <div class="blood-groups">
                                <?php $__currentLoopData = $blood_groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="client-logo blood-status-<?php echo e((int) $group->status); ?>">
                                        <h1 class="banner-title"><?php echo e($group->blood_group); ?></h1>
                                        <p><?php echo e($group->status_label); ?></p>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </div>
                        </div>
                    </div>

                    <div class="h6-about-funfact-wrapper">
                        <div class="h6-about-funfact">
                            <div class="countup-item donate-blo">
                                <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><?php echo e($company_section->title ?? ''); ?></span>
                                <span class="count-text"><?php echo e($company_section->description ?? ''); ?></span>

                                <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                                    <a class="tj-primary-btn" href="<?php echo e($company_section->button_url ?? ''); ?>">
                                        <span class="btn-text"><span><?php echo e($company_section->button_text ?? ''); ?></span></span>
                                        <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    

<script>
document.addEventListener("DOMContentLoaded", function () {

    if (document.querySelector('.project-slider-2')) {

        const projectSlider = new Swiper('.project-slider-2', {
            slidesPerView: 3,
            spaceBetween: 30,
            loop: true,

            navigation: {
                nextEl: '.slider-next',
                prevEl: '.slider-prev',
            },

            pagination: {
                el: '.swiper-pagination-area',
                clickable: true,
            },

            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
                }
            }
        });

        // 🔥 Fix for collapsed layout (IMPORTANT)
        setTimeout(() => {
            projectSlider.update();
        }, 500);
    }

});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/blood_bank/index.blade.php ENDPATH**/ ?>