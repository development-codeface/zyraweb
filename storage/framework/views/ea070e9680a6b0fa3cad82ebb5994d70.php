<?php $__env->startSection('content'); ?>
    <div class="top-space-15"></div>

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
                        <p class="desc">
                            <?php echo e($banner->description); ?>

                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    <!-- start: Project Section -->
    <section class="h10-project section-gap  tj-sticky-panel-container health-packages">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading style-3 sec-heading-centered">
                     
                        <div class="portfolio-filter h10-project-filter text-center wow fadeInUp" data-wow-delay=".5s">
                            <div class="button-group h10-project-button-group filter-button-group">
                                <button data-filter="*" class="active">All</button>
                                <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <button data-filter=".cat-<?php echo e($cat->id); ?>">
                                        <?php echo e($cat->name); ?>

                                    </button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <div class="active-bg"></div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="row row-gap-4">
                    <?php $__currentLoopData = $blog; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-xl-4 col-md-6 cat-<?php echo e($item->category_id); ?>">
                            <div class="blog-item kpu-hp-card wow fadeInUp" data-wow-delay=".4s">
                                <div class="blog-thumb">
                                    <a href="blog-details.html"><img src="<?php echo e(asset($item->image)); ?>" alt="" /></a>
                                </div>
                                <div class="blog-content">
                                    <h2 class="title"><?php echo e($item->title); ?></h2>
                                    
                                    <h4 class="title">
                                        <?php echo e($item->sub_title); ?>

                                    </h4>
                                    <?php if(filled($item->amount) || (filled($item->button_text) && filled($item->button_url))): ?>
                                        <div class="appointment-btn">
                                            <?php if(filled($item->amount)): ?>
                                                <a class="price text" <?php if(filled($item->button_url)): ?> href="<?php echo e($item->button_url); ?>" <?php endif; ?>>
                                                    <span class="btn-text"><span><?php echo e($item->amount); ?></span></span>
                                                </a>
                                            <?php endif; ?>
                                            <?php if(filled($item->button_text) && filled($item->button_url)): ?>
                                                <a class="tj-primary-btn" href="<?php echo e($item->button_url); ?>">
                                                    <span class="btn-text"><span><?php echo e($item->button_text); ?></span></span>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </section>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('.filter-button-group button').click(function() {

            $('.filter-button-group button').removeClass('active');
            $(this).addClass('active');

            var filter = $(this).attr('data-filter');

            if (filter == '*') {
                $('.col-xl-4').show();
            } else {
                $('.col-xl-4').hide();
                $(filter).show();
            }
        });
    </script>

    <!-- end: Project Section -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/package/index.blade.php ENDPATH**/ ?>