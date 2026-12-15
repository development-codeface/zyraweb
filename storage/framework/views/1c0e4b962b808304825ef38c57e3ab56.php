<?php if($clientSection && $clientSection->items->isNotEmpty()): ?>
    <section class="tj-client-section client-section-gap wow fadeInUp" data-wow-delay=".4s">
        <div class="container-fluid client-container">
            <div class="row">
                <div class="col-12">
                    <div class="container">
                        <div class="sec-heading-wrap style-8">
                            <div class="heading-wrap-content">
                                <div class="sec-heading style-3">
                                    <h2 class="sec-title "><?php echo e($clientSection->title ?: 'Other Speciality'); ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper client-slider client-slider-1">
                        <div class="swiper-wrapper">
                            <?php $__currentLoopData = $clientSection->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="swiper-slide client-item">
                                    <div class="client-logo">
                                        <img src="<?php echo e(asset($item->image)); ?>"
                                            alt="<?php echo e(($clientSection->title ?: 'Other Speciality') . ' logo ' . ($index + 1)); ?>">
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/spaciality/partials/client-section.blade.php ENDPATH**/ ?>