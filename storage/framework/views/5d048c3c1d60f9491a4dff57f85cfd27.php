<?php $__env->startSection('content'); ?>
    

    <section class="tj-page-header section-gap-x" data-bg-image="<?php echo e(asset($banner->image)); ?>">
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
                        <p class="desc"><?php echo e($banner->description); ?>

                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    

    
     <!-- start: Careers Section -->
<section class="tj-careers-section section-gap">
    <div class="container">
        <div class="row">

              <div class="col-12">
                <div class="tj-careers-heading ">
                    <span class="tj-careers-subtitle"><?php echo e($career_section->subtitle ?? ''); ?></span>

                    <h2 class="tj-careers-heading-title">
                        <?php echo e($career_section->title ?? ''); ?>

                    </h2>

                    <p class="tj-careers-heading-text">
                        <?php echo e($career_section->description ?? ''); ?>

                    </p>
                </div>
            </div>

            <!-- Careers Cards -->
            <?php $__currentLoopData = $career_content; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $career): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-xl-4 col-md-6">
                    <div class="tj-careers">

                        <!-- Job Title -->
                        <h4 class="tj-careers-title">
                            <a href="#">
                                <?php echo e($career->title); ?>

                            </a>
                        </h4>

                        <!-- Job Tags -->
                        <div class="tj-careers-tag">
                            <span><?php echo e($career->job_type); ?></span>
                            <span><?php echo e($career->work_mode); ?></span>

                            <?php if(!empty($career->experience)): ?>
                                <span><?php echo e($career->experience); ?></span>
                            <?php endif; ?>

                            <?php if(!empty($career->is_urgent)): ?>
                                <span class="urgent-tag">Urgent</span>
                            <?php endif; ?>
                        </div>

                        <!-- Job Description -->
                        <div class="tj-careers-description">
                          <?php echo e($career->description); ?>

                        </div>

                        <!-- Apply Button -->
                        <div class="tj-careers-bottom">
                            <a href="<?php echo e($career->button_link); ?>" class="tj-primary-btn">
                                <span class="btn-text"><span><?php echo e($career->button_text); ?></span></span>
                            </a>
							
                        </div>

                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>
    </div>
</section>
<!-- end: Careers Section -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/career/index.blade.php ENDPATH**/ ?>