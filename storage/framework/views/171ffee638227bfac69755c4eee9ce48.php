<?php $__env->startSection('content'); ?>
    <?php
        $bannerImage = !empty($banner?->image)
            ? asset($banner->image)
            : asset('assets/images/hero/banner-latest.png');
        $bannerBadge = trim((string) ($banner->badge_text ?? 'Quality Care'));
        $bannerTitle = trim(
            (string) ($banner->title ?? ($page?->title ?? 'Committed to quality in every patient journey')),
        );
        $aboutBadge = trim((string) ($aboutSection?->badge_text ?? ''));
        $aboutTitle = trim((string) ($aboutSection?->title ?? ''));
                $aboutDescription = trim((string) ($aboutSection?->description ?? ''));
        $aboutDescriptionHtml = '';
        $aboutDescriptionMarkup = '';
        $aboutDescriptionParagraphs = collect();

        if ($aboutDescription !== '') {
            $aboutDescriptionHtml = strip_tags($aboutDescription, '<p><br><strong><b><em><i><ul><ol><li><blockquote>');
            $aboutDescriptionHtml = preg_replace(
                '/<(p|strong|b|em|i|ul|ol|li|blockquote)\\b[^>]*>/i',
                '<$1>',
                $aboutDescriptionHtml ?? '',
            );
            $aboutDescriptionHtml = preg_replace('/<br\\b[^>]*\/?>/i', '<br>', $aboutDescriptionHtml ?? '');
            $aboutDescriptionHtml = trim((string) $aboutDescriptionHtml);

            if ($aboutDescriptionHtml !== '') {
                if (preg_match('/<p\\b/i', $aboutDescriptionHtml)) {
                    $aboutDescriptionMarkup = preg_replace(
                        '/<p>/i',
                        '<p class="desc wow fadeInUp" data-wow-delay=".8s">',
                        $aboutDescriptionHtml,
                    ) ?? $aboutDescriptionHtml;
                } elseif (preg_match('/<[^>]+>/', $aboutDescriptionHtml)) {
                    $aboutDescriptionMarkup =
                        '<div class="quality-about-description wow fadeInUp" data-wow-delay=".8s">' .
                        $aboutDescriptionHtml .
                        '</div>';
                } else {
                    $aboutDescriptionParagraphs = collect(preg_split('/\r\n|\r|\n/', $aboutDescriptionHtml) ?: [])
                        ->map(fn($paragraph) => trim((string) $paragraph))
                        ->filter()
                        ->values();
                }
            }
        }

        $hasAboutDescription = $aboutDescriptionMarkup !== '' || $aboutDescriptionParagraphs->isNotEmpty();
        $aboutImage = !empty($aboutSection?->image) ? asset($aboutSection->image) : '';
        $aboutTags = collect($aboutSection?->tags ?? [])
            ->filter(fn($item) => filled(trim((string) ($item->label ?? ''))))
            ->values();
        $showAboutSection = !empty($aboutSection) &&
            ($aboutBadge !== '' ||
                $aboutTitle !== '' ||
                $hasAboutDescription ||
                $aboutImage !== '' ||
                $aboutTags->isNotEmpty());
        $aboutContentColumnClass = $aboutImage !== '' ? 'col-xl-6 col-lg-6' : 'col-12';
        $missionHeading = trim((string) ($missionSection?->title ?? ''));
        $missionDescription = trim((string) ($missionSection?->description ?? ''));
        $featureBadge = trim((string) ($featureSection?->badge_text ?? ''));
        $featureHeading = trim((string) ($featureSection?->title ?? ''));
        $featureDescription = trim((string) ($featureSection?->description ?? ''));
        $statsBadge = trim((string) ($statSection?->badge_text ?? ''));
        $statsHeading = trim((string) ($statSection?->title ?? ''));
        $statsDescription = trim((string) ($statSection?->description ?? ''));
        $faqBadge = trim((string) ($faqSection?->badge_text ?? ''));
        $faqHeading = trim((string) ($faqSection?->title ?? ''));
        $faqDescription = trim((string) ($faqSection?->description ?? ''));
        $faqImageBadge = trim((string) ($faqSection?->image_badge_text ?? ''));
        $faqImageTitle = trim((string) ($faqSection?->image_title ?? ''));
        $faqImage = !empty($faqSection?->image) ? asset($faqSection->image) : '';
        $missionItems = collect($missionSection?->items ?? [])
            ->filter(fn($item) => filled(trim((string) ($item->title ?? ''))))
            ->values();
        $featureItems = collect($featureSection?->items ?? [])
            ->filter(
                fn($item) => filled(trim((string) ($item->image ?? ''))) &&
                    filled(trim((string) ($item->title ?? ''))),
            )
            ->values();
        $statItems = collect($statSection?->items ?? [])
            ->filter(
                fn($item) => filled(trim((string) ($item->title ?? ''))) &&
                    filled(trim((string) ($item->value ?? ''))) &&
                    filled(trim((string) ($item->benchmark ?? ''))),
            )
            ->values();
        $faqItems = collect($faqSection?->items ?? [])
            ->filter(
                fn($item) => filled(trim((string) ($item->question ?? ''))) && filled(trim((string) ($item->answer ?? ''))),
            )
            ->values();
        $showMissionSection = !empty($missionSection) &&
            $missionHeading !== '' &&
            $missionDescription !== '' &&
            $missionItems->isNotEmpty();
        $showFeatureSection = !empty($featureSection) &&
            $featureBadge !== '' &&
            $featureHeading !== '' &&
            $featureDescription !== '' &&
            $featureItems->isNotEmpty();
        $showStatsSection = !empty($statSection) &&
            $statsBadge !== '' &&
            $statsHeading !== '' &&
            $statsDescription !== '' &&
            $statItems->isNotEmpty();
        $showFaqSection = !empty($faqSection) &&
            $faqBadge !== '' &&
            $faqHeading !== '' &&
            $faqDescription !== '' &&
            $faqImageBadge !== '' &&
            $faqImageTitle !== '' &&
            $faqItems->isNotEmpty();
    ?>
    <style>
        .quality-hero .banner-title {
            max-width: 760px
        }

        .core-about {
            background-color: #ecf2ff;
        }

        .tj-countup-section .count-prefix,
        .tj-countup-section .count-static {
            font-size: inherit;
            font-weight: inherit;
            line-height: inherit
        }

        .tj-countup-section .count-prefix {
            margin-right: 4px
        }

        .quality-faq .faq-img img {
            width: 100%;
            height: auto;
            display: block;
        }
        .quality-about-description {
            color: #124e68;
            font-size: 18px;
            font-weight: 400;
            line-height: 1.6;
        }

        .quality-about-description > *:last-child {
            margin-bottom: 0;
        }

        .quality-about-description p,
        .quality-about-description ul,
        .quality-about-description ol,
        .quality-about-description blockquote,
        .quality-about-description li {
            color: #124e68;
        }

        .quality-about-description p,
        .quality-about-description ul,
        .quality-about-description ol {
            margin-bottom: 40px;
        }

        .quality-about-description ul,
        .quality-about-description ol {
            padding-left: 1.4rem;
        }

        .quality-about-description a {
            color: inherit;
            text-decoration: underline;
        }
    </style>
    <div class="top-space-15"></div>
    <section class="tj-page-header section-gap-x quality-hero" data-bg-image="<?php echo e($bannerImage); ?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="h5-banner-content">
                        <div class="btn-area wow fadeInUp" data-wow-delay=".2s"><a class="tj-primary-btn tag-port"><span
                                    class="btn-text"><?php echo e($bannerBadge); ?></span></a></div>
                        <h1 class="banner-title wow fadeInUp" data-wow-delay=".3s"><?php echo e($bannerTitle); ?></h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php if($showAboutSection): ?>
        <section class="tj-about-section h6-about section-gap section-gap-x">
            <div class="container">
                <div class="row">
                    <div class="<?php echo e($aboutContentColumnClass); ?>">
                        <div class="about-content-area h6-about-content style-1 wow fadeInLeft" data-wow-delay=".2s">
                            <div class="sec-heading style-2 style-6">
                                <?php if($aboutBadge !== ''): ?>
                                    <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><?php echo e($aboutBadge); ?></span>
                                <?php endif; ?>
                                <?php if($aboutTitle !== ''): ?>
                                    <h2 class="sec-title title-anim"><?php echo e($aboutTitle); ?></h2>
                                <?php endif; ?>
                                <?php if($hasAboutDescription): ?>
                                    <?php if($aboutDescriptionMarkup !== ''): ?>
                                        <?php echo $aboutDescriptionMarkup; ?>

                                    <?php else: ?>
                                        <?php $__currentLoopData = $aboutDescriptionParagraphs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <p class="desc wow fadeInUp" data-wow-delay=".8s"><?php echo e($paragraph); ?></p>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if($aboutTags->isNotEmpty()): ?>
                                    <div class="h5-strategy-tag-wrapper quality-page">
                                        <?php $__currentLoopData = $aboutTags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <a class="h5-strategy-tag" href="javascript:void(0)"><?php echo e($tag->label); ?></a>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php if($aboutImage !== ''): ?>
                        <div class="col-xl-6 col-lg-6">
                            <div class="about-img-area h6-about-img wow fadeInLeft" data-wow-delay=".2s">
                                <div class="about-img overflow-hidden wow fadeInRight" data-wow-delay=".8s">
                                    <img data-speed=".8" src="<?php echo e($aboutImage); ?>" alt="<?php echo e($aboutTitle); ?>" />
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </section>
    <?php endif; ?>



    <?php if($showMissionSection): ?>
        <section class="quality-programs section-padding">
            <div class="quality-container">
                <div class="quality-section-heading">
                    <h2><?php echo e($missionHeading); ?></h2>
                    <p><?php echo e($missionDescription); ?></p>
                </div>
                <div class="quality-program-grid">
                    <?php $__currentLoopData = $missionItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="quality-program-card">
                            <h3><?php echo e($item->title); ?></h3>
                            <p><?php echo e($item->description); ?></p>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>


    <?php if($showFeatureSection): ?>
        <section class="quality-accreditations section-padding">
            <div class="quality-container accreditation-layout">
                <div class="accreditation-intro">
                    <span class="quality-eyebrow"><?php echo e($featureBadge); ?></span>
                    <h2><?php echo e($featureHeading); ?></h2>
                    <p><?php echo e($featureDescription); ?></p>
                </div>
                <div class="accreditation-grid">
                    <?php $__currentLoopData = $featureItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="accreditation-card">
                            <div class="accreditation-icon">
                                <img src="<?php echo e(asset($item->image)); ?>" alt="<?php echo e($item->title); ?>" width="32" height="32"
                                    style="object-fit:contain;">
                            </div>
                            <h3><?php echo e($item->title); ?></h3>
                            <p><?php echo e($item->description); ?></p>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>


    <?php if($showStatsSection || $showFaqSection): ?>
        <section class="quality-performance section-padding">
            <div class="quality-container">
                <?php if($showStatsSection): ?>
                    <div class="quality-metrics-panel">
                        <div class="quality-section-heading metrics-heading">
                            <span class="quality-eyebrow"><?php echo e($statsBadge); ?></span>
                            <h2><?php echo e($statsHeading); ?></h2>
                            <p><?php echo e($statsDescription); ?></p>
                        </div>
                        <div class="quality-metrics-grid">
                            <?php $__currentLoopData = $statItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <article class="quality-metric-card">
                                    <h3><?php echo e($item->title); ?></h3>
                                    <strong><?php echo e($item->value); ?></strong>
                                    <span><?php echo e($item->benchmark); ?></span>
                                </article>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if($showFaqSection): ?>
                    <div class="patient-safety-layout">
                        <div class="patient-safety-intro">
                            <span class="quality-eyebrow"><?php echo e($faqBadge); ?></span>
                            <h2><?php echo e($faqHeading); ?></h2>
                            <p><?php echo e($faqDescription); ?></p>
                            <div class="patient-safety-image" <?php if($faqImage !== ''): ?> style="background: linear-gradient(0deg, rgba(20, 42, 79, 0.88), rgba(8, 133, 144, 0.12)), url('<?php echo e($faqImage); ?>') center / cover no-repeat, linear-gradient(135deg, #d8e7ef, #8ebdc5);" <?php endif; ?>>
                                <div class="safety-image-overlay">
                                    <span><?php echo e($faqImageBadge); ?></span>
                                    <h3><?php echo e($faqImageTitle); ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="patient-safety-accordion">
                            <?php $__currentLoopData = $faqItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <article class="safety-accordion-item <?php echo e($loop->first ? 'active' : ''); ?>">
                                    <button class="safety-accordion-trigger" type="button" aria-expanded="<?php echo e($loop->first ? 'true' : 'false'); ?>">
                                        <span><?php echo e($item->question); ?></span>
                                        <span class="safety-chevron" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" color="currentColor" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 9.00005C18 9.00005 13.5811 15 12 15C10.4188 15 6 9 6 9"></path></svg></span>
                                    </button>
                                    <div class="safety-accordion-content"><p><?php echo e($item->answer); ?></p></div>
                                </article>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

<script>
/* Patient Safety Accordion */
document.querySelectorAll(".patient-safety-accordion").forEach((accordion) => {
    const items = accordion.querySelectorAll(".safety-accordion-item");

    items.forEach((item) => {
        const trigger = item.querySelector(".safety-accordion-trigger");

        trigger.addEventListener("click", () => {
            const shouldOpen = !item.classList.contains("active");

            items.forEach((otherItem) => {
                otherItem.classList.remove("active");
                otherItem.querySelector(".safety-accordion-trigger")
                    .setAttribute("aria-expanded", "false");
            });

            if (shouldOpen) {
                item.classList.add("active");
                trigger.setAttribute("aria-expanded", "true");
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>





<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/quality/index.blade.php ENDPATH**/ ?>