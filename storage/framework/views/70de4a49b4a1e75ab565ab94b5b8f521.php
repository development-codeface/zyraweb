<?php
    $additionalSections = $additionalSections ?? \App\Support\PageAdditionalSections::forCurrentPage($currentSeoPage ?? null);
    $additionalContent = $additionalSections->get('commitment');
    $additionalFaq = $additionalSections->get('faq');
    $additionalContentItems = $additionalContent?->visibleItems() ?? [];
    $additionalFaqItems = $additionalFaq?->visibleItems() ?? [];
?>
<?php if(count($additionalContentItems) || count($additionalFaqItems)): ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/cms-additional-sections.css')); ?>">
<?php endif; ?>
<?php if(count($additionalContentItems)): ?>
    <section class="tj-about-section h6-about section-gap section-gap-x cms-additional-content" id="cms-additional-content">
        <div class="container">
            <div class="row">
                <div class="<?php echo e($additionalContent->image ? 'col-xl-6 col-lg-6' : 'col-12'); ?>">
                    <div class="about-content-area h6-about-content style-1 wow fadeInLeft" data-wow-delay=".2s">
                        <div class="sec-heading style-2 style-6">
                            <?php if(filled($additionalContent->badge)): ?>
                                <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><?php echo e($additionalContent->badge); ?></span>
                            <?php endif; ?>
                            <?php $__currentLoopData = $additionalContentItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <h2 class="sec-title title-anim"><?php echo \App\Support\CmsSectionHtml::clean($item['title'], true); ?></h2>
                                <div class="cms-additional-description wow fadeInUp" data-wow-delay=".8s"><?php echo \App\Support\CmsSectionHtml::clean($item['description']); ?></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
                <?php if($additionalContent->image): ?>
                    <div class="col-xl-6 col-lg-6">
                        <div class="about-img-area h6-about-img wow fadeInLeft" data-wow-delay=".2s">
                            <div class="about-img overflow-hidden wow fadeInRight" data-wow-delay=".8s">
                                <img data-speed=".8" src="<?php echo e(asset($additionalContent->image)); ?>" alt="<?php echo e(strip_tags($additionalContentItems[0]['title'])); ?>">
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php if(count($additionalFaqItems)): ?>
    <section class="tj-faq-section section-gap tj-arrange-container-2 kpu-faq cms-additional-faq" id="cms-additional-faq">
        <div class="container">
            <div class="row justify-content-between wow fadeInUp" data-wow-delay=".3s">
                <?php if(filled($additionalFaq->badge) || filled($additionalFaq->title) || \App\Models\PageAdditionalSection::hasText($additionalFaq->description) || $additionalFaq->image): ?>
                    <div class="col-lg-5">
                        <div class="col-12">
                            <div class="sec-heading text-left">
                                <?php if(filled($additionalFaq->badge)): ?><span class="sub-title"><?php echo e($additionalFaq->badge); ?></span><?php endif; ?>
                                <?php if(filled($additionalFaq->title)): ?><h4 class="title"><?php echo e($additionalFaq->title); ?></h4><?php endif; ?>
                                <?php if(\App\Models\PageAdditionalSection::hasText($additionalFaq->description)): ?>
                                    <div class="desc"><?php echo \App\Support\CmsSectionHtml::clean($additionalFaq->description); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if($additionalFaq->image): ?>
                            <div class="faq-img-area">
                                <div class="faq-img overflow-hidden"><img src="<?php echo e(asset($additionalFaq->image)); ?>" alt="<?php echo e($additionalFaq->title); ?>"></div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-7">
                <?php else: ?>
                    <div class="col-12">
                <?php endif; ?>
                    <div class="accordion tj-faq" id="cms-additional-faq-accordion-<?php echo e($additionalFaq->id); ?>">
                        <?php $__currentLoopData = $additionalFaqItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="accordion-item <?php echo e($key === 0 ? 'active' : ''); ?>">
                                <button class="faq-title <?php echo e($key === 0 ? '' : 'collapsed'); ?>" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#cms-extra-faq-<?php echo e($additionalFaq->id); ?>-<?php echo e($key); ?>"
                                    aria-controls="cms-extra-faq-<?php echo e($additionalFaq->id); ?>-<?php echo e($key); ?>" aria-expanded="<?php echo e($key === 0 ? 'true' : 'false'); ?>">
                                    <?php echo \App\Support\CmsSectionHtml::clean($item['title'], true); ?>

                                </button>
                                <div id="cms-extra-faq-<?php echo e($additionalFaq->id); ?>-<?php echo e($key); ?>" class="collapse <?php echo e($key === 0 ? 'show' : ''); ?>"
                                    data-bs-parent="#cms-additional-faq-accordion-<?php echo e($additionalFaq->id); ?>">
                                    <div class="accordion-body faq-text"><?php echo \App\Support\CmsSectionHtml::clean($item['description']); ?></div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/partials/additional-sections.blade.php ENDPATH**/ ?>