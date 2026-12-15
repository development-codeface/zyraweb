<?php
    $relatedMenuSection = app(\App\Support\RelatedMenuPages::class)->forRequest(request(), $menus ?? collect());
?>

<?php if($relatedMenuSection): ?>
    <section class="h5-service-section h10-service section-gap" id="related-menu-pages">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading-wrap style-8">
                        <div class="heading-wrap-content">
                            <div class="sec-heading style-3">
                                <h2 class="sec-title"><?php echo e($relatedMenuSection['heading']); ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="service-wrapper h10-service-wrapper wow fadeInUp" data-wow-delay=".4s">
                        <div class="swiper kpu-related-menu-slider">
                            <div class="swiper-wrapper">
                                <?php $__currentLoopData = $relatedMenuSection['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="swiper-slide">
                                        <div class="project-item">
                                            <div class="project-img">
                                                <?php if($item['image']): ?>
                                                    <img src="<?php echo e(asset($item['image'])); ?>" alt="" loading="lazy">
                                                <?php endif; ?>
                                                <div class="project-content justify-content-end align-items-start">
                                                    <div class="project-text flex-column align-items-start">
                                                        <h4 class="title w-100 mw-100">
                                                            <a class="text-white stretched-link" href="<?php echo e($item['url']); ?>"><?php echo e($item['title']); ?></a>
                                                        </h4>
                                                        <!-- <p class="desc text-white mt-3 mb-0"><?php echo e($item['description']); ?></p> -->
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const slider = document.querySelector('#related-menu-pages .kpu-related-menu-slider');
            if (!slider || typeof Swiper === 'undefined') {
                return;
            }

            // Match the Specialities slider, keeping pagination local to this section.
            new Swiper(slider, {
                slidesPerView: 1,
                spaceBetween: 15,
                centeredSlides: false,
                loop: slider.querySelectorAll('.swiper-slide').length > 3,
                watchOverflow: true,
                speed: 1500,
                autoplay: { delay: 2000, disableOnInteraction: true },
                pagination: {
                    el: slider.querySelector('.swiper-pagination-area'),
                    clickable: true,
                },
                breakpoints: {
                    768: { slidesPerView: 2, spaceBetween: 20 },
                    992: { slidesPerView: 2, spaceBetween: 30 },
                    1200: { slidesPerView: 3, spaceBetween: 20 },
                    1400: { slidesPerView: 3, spaceBetween: 30 },
                },
            });
        });
    </script>
<?php endif; ?>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/partials/related-menu-pages.blade.php ENDPATH**/ ?>