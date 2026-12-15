<?php $__env->startSection('content'); ?>
    <div class="top-space-15"></div>


    <section class="tj-page-header section-gap-x" style="background-image: url('<?php echo e(asset($banner->image)); ?>');">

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

                    </div>
                </div>
            </div>
        </div>

    </section>


<?php if($serviceSection): ?>
    <section class="pharmacy-services-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 pharmacy-intro">
                    <h2><?php echo e($serviceSection->title); ?></h2>
                    <p><?php echo e($serviceSection->description); ?></p>
                </div>
                <div class="col-lg-7">
                    <div class="pharmacy-features-grid">
                        <?php $__currentLoopData = $serviceSection->services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="pharmacy-feature-card">
                                <div class="pharmacy-feature-icon">
                                    <i class="<?php echo e($service->icon); ?>"></i>
                                </div>
                                <h3><?php echo e($service->title); ?></h3>
                                <p><?php echo e($service->description); ?></p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if($chooseSection): ?>
    <section class="why-pharmacy-section">
        <div class="container">
            <div class="why-pharmacy-wrapper">
                <div class="pharmacy-benefits">
                    <h2><?php echo e($chooseSection->benefits_title); ?></h2>
                    <ul class="pharmacy-benefits-list">
                        <?php $__currentLoopData = $chooseSection->benefits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $benefit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($benefit->label); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>

                <div class="pharmacy-locations">
                    <h2 class="pharmacy-locations-title"><?php echo e($chooseSection->locations_title); ?></h2>
                    <?php $__currentLoopData = $chooseSection->locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="pharmacy-location-card">
                            <div class="pharmacy-location-heading">
                                <h3><?php echo e($location->title); ?></h3>
                                <span class="pharmacy-hours">
                                    <i class="fa-regular fa-clock"></i>
                                    <?php echo e($location->hours); ?>

                                </span>
                            </div>
                            <p>
                                <i class="fa-solid fa-location-dot"></i>
                                <?php echo e($location->description); ?>

                            </p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/pharmacy/index.blade.php ENDPATH**/ ?>