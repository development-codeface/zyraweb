<?php $__env->startSection('content'); ?>
    <div class="top-space-15"></div>

    <section class="tj-page-header section-gap-x insurence-page" data-bg-image="<?php echo e(asset($banner->image)); ?>">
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

    <!-- start: Blog Section -->
    <section class="tj-blog-section section-gap slidebar-stickiy-container">
        <div class="container">
            <div class="row row-gap-5">
                <div class="col-lg-8">
                    <div class="post-details-wrapper">
                        <h2 class="title title-anim">
                            <?php echo e($contents->title); ?>

                        </h2>
                        <div class="blog-text">
                            <p class="wow fadeInUp" data-wow-delay=".3s">
                                <?php echo $contents->description ?? ''; ?>

                            </p>

                            <h3 class="wow fadeInUp" data-wow-delay=".3s">
                                <?php echo e($contents->sub_title); ?>

                            </h3>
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
                    <div class="tj-main-sidebar slidebar-stickiy">
                        <div class="tj-sidebar-widget widget-feature-item wow fadeInUp ambulnce-sticky"
                            data-wow-delay=".3s">
<div class="amb-cll">
<h3>For Ambulance Call : 00123 764 </h3>
</div>
                            <div class="feature-box ambulace-page">
                                <div class="feature-images">
                                    <img src="<?php echo e($contents->image); ?>" alt="" />
                                </div>

                                <div class="feature-content">
                                    <h3>How to book our Ambulance</h3>
                                    <p class="desc">Getting help</p>
                                    <ul class="list-items">
                                        <li>Global Leadership</li>
                                        <li>Transformative Impact</li>
                                        <li>Sustainable Success</li>
                                    </ul>
                                    <a class="read-more feature-contact" href="tel:8321890640">
                                        <i class="tji-phone-3"></i>
                                        <span><?php echo e($contents->number); ?></span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="tj-sidebar-widget service-categories wow fadeInUp" data-wow-delay=".1s">
                            <div class="contact-form wow fadeInUp" data-wow-delay=".1s">
                                <h3 class="title">Request a call Back</h3>
                                <form id="contact-form">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="form-input">
                                                <input type="text" name="cfName" />
                                                <label class="cf-label">Full Name <span>*</span></label>
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="form-input">
                                                <input type="tel" name="cfPhone" />
                                                <label class="cf-label">Phone number <span>*</span></label>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-input">
                                                <div class="tj-nice-select-box">
                                                    <div class="tj-select">
                                                        <select name="cfSubject">
                                                            <option value="0">Chose a option</option>
                                                            <option value="1">
                                                                Business Strategy
                                                            </option>
                                                            <option value="2">
                                                                Customer Experience
                                                            </option>
                                                            <option value="3">
                                                                Sustainability and ESG
                                                            </option>
                                                            <option value="4">
                                                                Training and Development
                                                            </option>
                                                            <option value="5">
                                                                IT Support & Maintenance
                                                            </option>
                                                            <option value="6">
                                                                Marketing Strategy
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="submit-btn">
                                            <button class="tj-primary-btn" type="submit">
                                                <span class="btn-text"><span>Submit Now</span></span>
                                                <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                            </button>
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

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CodeFace Projects\KPU_Latest_v3\kpu\resources\views/frondend/ambulance/index.blade.php ENDPATH**/ ?>