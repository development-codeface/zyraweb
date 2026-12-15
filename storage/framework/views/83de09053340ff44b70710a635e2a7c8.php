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

    <!-- start: Choose Section -->
    <section id="choose" class="tj-choose-section section-gap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading-wrap">

                        <div class="heading-wrap-content">
                            <div class="sec-heading">
                                <?php
                                    $words = explode(' ', $contents->sub_title);
                                    $lastWord = array_pop($words);
                                ?>

                                <h2 class="sec-title insurence">
                                    <?php echo e(implode(' ', $words)); ?>

                                    <?php echo e($lastWord); ?>

                                </h2>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row row-gap-4 rightSwipeWrap">
                <?php $__currentLoopData = $contents->subContents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="client-logo insurence-details">
                        <div class="choose-box right-swipe">
                            <div class="choose-content">
                                <div class="choose-image">
                                    <img src="<?php echo e($content->icon); ?>" alt="">
                                    
                                </div>
                                <p class="desc"><?php echo e($content->description); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
  
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/insurance/index.blade.php ENDPATH**/ ?>