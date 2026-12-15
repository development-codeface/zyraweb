<?php $__env->startSection('content'); ?>
    <div class="top-space-15"></div>
    <section class="tj-page-header section-gap-x " data-bg-image="<?php echo e(asset($banner->image)); ?>">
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
                <div class="col-lg-4">
                    <div class="tj-main-sidebar slidebar-stickiy">
                        <div class="tj-sidebar-widget service-categories wow fadeInUp" data-wow-delay=".1s">
                            <h4 class="widget-title">More services</h4>
                            <ul>
                                <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li>
                                        <a href="#menu-<?php echo e($menuItem->id); ?>" class="scroll-link">
                                            <?php echo e($menuItem->name); ?>

                                        </a>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="post-details-wrapper">
                        <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuItems): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $__currentLoopData = $menuItems->contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div id="menu-<?php echo e($item->menus_id); ?>" class="service-section">
                                    <br>
                                    <h2 class="title title-anim">
                                        <?php echo e($item->title); ?>

                                    </h2>

                                    <div class="blog-images wow fadeInUp" data-wow-delay=".1s">
                                        <img src="assets/images/service/service-details.webp" alt="Images" />
                                    </div>
                                    <div class="blog-text">
                                        <p class="wow fadeInUp" data-wow-delay=".3s">
                                            <?php echo e($item->description); ?>

                                        </p>

                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end: Blog Section -->

    <div class="container medical-tour">
        <div class="header">
            <h1><?php echo e($content->title); ?></h1>
            <p>
                <?php echo e($content->sub_title); ?>

            </p>
        </div>

        <div class="benefits-grid">
            <!-- World-Class Care -->
            <?php $__currentLoopData = $content->subContents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $values): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="benefit-card">
                    <div class="icon-wrapper">
                        <i class="<?php echo e($values->icon); ?>"></i>
                    </div>
                    <h3><?php echo e($values->heading); ?></h3>
                    <p>
                        <?php echo e($values->description); ?>

                    </p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <div class="container medical-iner">
        <div class="header">
            <h1><?php echo e($trip->title); ?></h1>
            <p>
                <?php echo e($trip->sub_title); ?>

            </p>
        </div>

        <div class="steps-grid hspt-intr">
            <?php $__currentLoopData = $trip->contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="step-card">
                    <div class="step-number">
                         <div class="step-orde">

                             <div class="number"> <?php echo e($index + 1); ?></div>
                             <div class="icon">📄</div>
                         </div>
                        <div class="step-detai">
        <h3><?php echo e($content->heading); ?></h3>
                        <p>
                            <?php echo e($content->description); ?>

                        </p>
                        </div>
                    </div>
                    <div class="step-content">
                        
                        <?php if($content->subcontents->count()): ?>
                            <ul class="step-features">
                                <?php $__currentLoopData = $content->subcontents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($sub->text); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="contact-section">
            <div class="contact-icon">🌍</div>
            <h2>Contact Our International Desk</h2>
            <p>
                Our dedicated team is available 24/7 to assist you with your
                medical travel needs.
            </p>
            <div class="contact-buttons">
                <a href="https://wa.me/919876543210" class="contact-btn">
                    📱 WhatsApp: +91 98765 43210
                </a>
                <a href="mailto:international@kpuhospital.com" class="contact-btn secondary">
                    ✉️ Email Us
                </a>
            </div>
        </div>
    </div>

    <!-- start: Project Section -->
    

    
    <script>
        document.querySelectorAll('.scroll-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                const target = document.querySelector(this.getAttribute('href'));

                window.scrollTo({
                    top: target.offsetTop - 120,
                    behavior: 'smooth'
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CodeFace Projects\KPU_Latest_v3\kpu\resources\views/frondend/medical-turism/index.blade.php ENDPATH**/ ?>