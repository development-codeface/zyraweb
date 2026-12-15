<?php $__env->startSection('content'); ?>
    <div class="top-space-15"></div>

    <section class="tj-page-header section-gap-x insurence-page" data-bg-image="<?php echo e(asset($banner->image)); ?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="h5-banner-content">
                        
						
						<div class="btn-area wow fadeInUp" data-wow-delay=".8s" style="visibility: visible; animation-delay: 0.8s; animation-name: fadeInUp;">
                            <span class="tj-primary-btn tag-port kpu-page-kicker">
                                <span class="btn-text"><?php echo e($banner->button_text); ?></span>
                            </span>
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

    <!-- start: Blog Section -->
    <section class="tj-blog-section kpu-ambulance section-gap">
        <div class="container">
            <div class="row row-gap-5">
                <div class="col-lg-8">
                    <div class="post-details-wrapper">
					<div class="sec-heading style-3">
<h2 class="sec-title title-anim">
                            <?php echo e($contents->title); ?>

                        </h2>
                        </div>
                        
                        <div class="blog-text">
                            <p class="wow fadeInUp" data-wow-delay=".3s">
                                <?php echo $contents->description ?? ''; ?>

                            </p>

<div class="sec-heading style-3">
<h2 class="sec-title title-anim">
                            <?php echo e($contents->sub_title); ?>

                        </h2>
                        </div>
                            
                            <p class="wow fadeInUp" data-wow-delay=".3s">
                                <?php echo $contents->sub_description ?? ''; ?>

                            </p>
                            <div class="details-content-box">
                                <?php $__currentLoopData = $contents->sub_content; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub_content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="service-details-item wow fadeInUp" data-wow-delay=".2s">
                                        <span class="number">0<?php echo e($loop->iteration); ?>.</span>
                                        <h6 class="title">
                                            <?php echo e($sub_content->title); ?>

                                        </h6>
                                        <div class="desc">
                                            <p>
                                                <?php echo e($sub_content->description); ?>

                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>
				
                <div class="col-lg-4">
                    <div class="tj-main-sidebar kpu-sticky-sidebar">
                        <div class="tj-sidebar-widget widget-feature-item wow fadeInUp ambulnce-sticky"
                            data-wow-delay=".3s">

                            <div class="feature-box ambulace-page">
                                <div class="feature-images">
                                    <div class="amb-cll">
                                        <h3><?php echo e($contents->ambulance ?? ''); ?></h3>
                                    </div>
                                    <img src="<?php echo e($contents->image); ?>" alt="" />
                                </div>

                                <h3 class='steps-header'><?php echo e($contents->text ?? ''); ?></h3>
                                <?php $__currentLoopData = $contents->feature_contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $featureContent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="feature-content">
                                        <h4><?php echo e($featureContent->heading); ?></h4>
                                        <p class="desc"><?php echo e($featureContent->description); ?></p>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                <a class="read-more feature-contact"
                                    href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', (string) ($contents->number ?? ''))); ?>">
                                    <i class="tji-phone-3"></i>
                                    <span><?php echo e($contents->number); ?></span>
                                </a>
                            </div>
                        </div>

                        <div class="tj-sidebar-widget service-categories wow fadeInUp" data-wow-delay=".1s">

                            <div class="contact-form wow fadeInUp" data-wow-delay=".1s">

                                <h3 class="title">Request a Call Back</h3>
                                <p class="desc">To know more about our ambulance services</p>

                                <form id="contact-form" method="POST" action="">

                                    <div class="row">

                                        <!-- Full Name -->
                                        <div class="col-sm-12">
                                            <div class="form-input">
                                                <input type="text" name="cfName" id="cfName" placeholder=" "
                                                    required />
                                                <label class="cf-label" for="cfName">
                                                    Full Name <span>*</span>
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Phone Number -->
                                        <div class="col-sm-12">
                                            <div class="form-input">
                                                <input type="tel" name="cfPhone" id="cfPhone" placeholder=" "
                                                    pattern="[0-9+\-\s()]{7,20}" required />
                                                <label class="cf-label" for="cfPhone">
                                                    Phone Number <span>*</span>
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Service Selection -->
                                        <div class="col-sm-12">
                                            
                                                <select name="cfSubject" id="cfSubject" required>
                                                    <option value="" selected disabled>
                                                        Choose an option
                                                    </option>
                                                    <option value="1">Basic Ambulance</option>
                                                    <option value="2">Advanced Life Support</option>
                                                    <option value="3">Patient Transfer</option>
                                                    <option value="4">Emergency Ambulance</option>
                                                    <option value="5">Medical Support</option>
                                                    <option value="6">Other Services</option>
                                                </select>
                                            
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="col-sm-12">
                                            <div class="submit-btn">
                                                <button class="tj-primary-btn" type="submit">
                                                    <span class="btn-text">
                                                        <span>Submit Now</span>
                                                    </span>
                                                    <span class="btn-icon">
                                                        <i class="tji-arrow-right-long"></i>
                                                    </span>
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
				
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>



<script>
(function () {
    var sidebar = document.querySelector('.kpu-sticky-sidebar');
    if (!sidebar) return;

    var headerGap = 110;   // distance from the top (sticky header height + space)
    var bottomGap = 20;    // space left at the bottom of the screen

    function setTop() {
        if (window.innerWidth <= 991) {
            sidebar.style.top = '';
            return;
        }
        var h = sidebar.offsetHeight;
        var available = window.innerHeight - headerGap - bottomGap;

        if (h <= available) {
            // Short sidebar: stick near the top
            sidebar.style.top = headerGap + 'px';
        } else {
            // Tall sidebar: scroll with the page until its bottom reaches
            // the screen bottom, then stick. Ends with the left column.
            sidebar.style.top = (window.innerHeight - h - bottomGap) + 'px';
        }
    }

    window.addEventListener('load', setTop);
    window.addEventListener('resize', setTop);
    setTop();

    // Re-measure if content or images change the sidebar height
    if (window.ResizeObserver) new ResizeObserver(setTop).observe(sidebar);
})();
</script>
<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/ambulance/index.blade.php ENDPATH**/ ?>