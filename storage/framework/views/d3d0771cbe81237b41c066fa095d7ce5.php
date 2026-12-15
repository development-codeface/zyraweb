<!DOCTYPE html>
<html lang="en">

<head>
    <?php
        $seoTitle = optional($currentSeo)->title ?: (optional($currentSeoPage)->title ? $currentSeoPage->title . ' | ' . 'KPU Hospital' : 'KPU Hospital');
        $seoDescription = optional($currentSeo)->description ?? 'KPU Hospital - Quality healthcare services';
        $seoAuthor = optional($currentSeo)->author;
        $seoRobots = optional($currentSeo)->robots ?: 'index,follow';
        $seoCanonical = optional($currentSeo)->canonical_url ?: url()->current();
        $seoImage = !empty(optional($currentSeo)->image) ? asset($currentSeo->image) : asset('assets/images/logos/kpu-logo-latest.png');
    ?>

    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo e($seoTitle); ?></title>
    <meta name="description" content="<?php echo e($seoDescription); ?>">
    <meta name="author" content="<?php echo e($seoAuthor); ?>">
    <meta name="robots" content="<?php echo e($seoRobots); ?>">
    <link rel="canonical" href="<?php echo e($seoCanonical); ?>">

    <meta property="og:title" content="<?php echo e($seoTitle); ?>">
    <meta property="og:description" content="<?php echo e($seoDescription); ?>">
    <meta property="og:image" content="<?php echo e($seoImage); ?>">
    <meta property="og:url" content="<?php echo e($seoCanonical); ?>">
    <meta property="og:type" content="website">

    <!-- Place favicon.ico in the root directory -->
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('assets/images/logos/kpu-logo-latest.png')); ?>" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Gantari:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet" />

    <!-- CSS here -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/font-awesome-pro.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/animate.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bexon-icons.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/nice-select.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/swiper.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/venobox.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/odometer-theme-default.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/meanmenu.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/main.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/shop.css')); ?>">
</head>

<body>
    <!-- start: Search Popup -->
    <div class="search-popup-overlay"></div>
    <!-- end: Search Popup -->

    <!-- end: Offcanvas Menu -->

    <!-- start: Hamburger Menu -->
    <div class="hamburger-area d-lg-none">
        <div class="hamburger_bg"></div>
        <div class="hamburger_wrapper">
            <div class="hamburger_inner">
                <div class="hamburger_top d-flex align-items-center justify-content-between">
                    <div class="hamburger_logo">
                        <a href="index-11.html" class="mobile_logo">
                            <img src="<?php echo e(asset('assets/images/logos/kpu-logo-latest.png')); ?>" alt="Logo" />
                        </a>
                    </div>
                    <div class="hamburger_close">
                        <button class="hamburger_close_btn">
                            <i class="fa-thin fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="hamburger_menu">
                    <div class="mobile_menu"></div>
                </div>
            </div>
        </div>
    </div>
    <?php echo $__env->make('frondend.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main id="primary" class="site-main">
        
        <?php echo $__env->yieldContent('content'); ?>
        <?php echo $__env->make('frondend.partials.additional-sections', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('frondend.partials.related-menu-pages', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('frondend.form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </main>
    <?php echo $__env->make('frondend.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(asset('assets/js/jquery.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/gsap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/gsap-scroll-to-plugin.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/gsap-scroll-trigger.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/gsap-split-text.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/jquery.nice-select.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/swiper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/odometer.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/venobox.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/appear.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/wow.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/meanmenu.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>

</body>

</html>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/app.blade.php ENDPATH**/ ?>