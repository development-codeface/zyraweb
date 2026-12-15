<?php $__env->startSection('content'); ?>
    <?php
        $departmentName = $selectedDepartment?->name ?? trim(str_replace(' Speciality', '', $banner->title ?? 'Speciality'));
        $hasWhoWeAreSection = $productSection && ($productSection->title || $productSection->intro_text || trim((string) ($productSection->description_content ?? '')) !== '' || $productSection->items->isNotEmpty());
        $hasValuesSection = $feature && ($feature->title || $feature->sub_title || $feature->featureContents->isNotEmpty());
        $hasDoctorsSection = true;
        $hasMilestonesSection = $contents && ($contents->title || $contents->sub_title || !empty($contents->image) || $contents->subContents->isNotEmpty());
        $hasStrategicPillarsSection = $blog->isNotEmpty();
        $bannerTitle = trim((string) ($banner->title ?? 'Our Speciality'));
        $bannerDescription = trim((string) ($banner->description ?? 'We stay ahead of the leveraging cutting-edge technologies and strategies to keep. We stay ahead of the leveraging cutting-edge technologies and strategies to keep.'));
        $contactButtonText = trim((string) ($banner->contact_button_text ?? 'Call us +91 234524678'));
        $contactButtonUrl = trim((string) ($banner->contact_button_url ?? 'tel:+91234524678'));
        $primaryButtonText = trim((string) ($banner->primary_button_text ?? 'Call us'));
        $primaryButtonUrl = trim((string) ($banner->primary_button_url ?? 'tel:+91234524678'));
        $teamSubTitle = trim((string) ($teamSection?->sub_title ?? 'Meet our doctors'));
        $teamTitle = trim((string) ($teamSection?->title ?? 'Doctors for'));
        $teamDescription = trim((string) ($teamSection?->description ?? 'Find specialists connected with this department and move quickly from selection to appointment.'));
        $specialityTabs = collect([
            ['label' => 'Who we are', 'target' => 'who-we-are', 'enabled' => $hasWhoWeAreSection],
            ['label' => 'Our Values', 'target' => 'our-values', 'enabled' => $hasValuesSection],
            ['label' => 'Our Guiding Mission', 'target' => 'our-guiding-mission', 'enabled' => $hasDoctorsSection],
            ['label' => 'Mile stones', 'target' => 'mile-stones', 'enabled' => $hasMilestonesSection],
            ['label' => 'Strategic Pillars', 'target' => 'strategic-pillars', 'enabled' => $hasStrategicPillarsSection],
        ])->filter(fn($tab) => $tab['enabled'])->values();
    ?>
    <style>
        html{scroll-behavior:smooth}
        .kpu-speciality-hero-static{padding:170px 0 54px;position:relative;overflow:hidden}
        .kpu-speciality-hero-static .container{position:relative;z-index:1}
        .kpu-speciality-hero-card{padding:0 0}
        .kpu-speciality-hero-pill{display:inline-flex;align-items:center;justify-content:center;min-height:74px;padding:18px 52px;border-radius:16px;background:#70c3d9;color:#fff;font-size:20px;font-weight:700;line-height:1.2}
        .kpu-speciality-hero-grid{display:flex;align-items:flex-end;justify-content:space-between;gap:40px;margin-top:56px}
        .kpu-speciality-hero-copy{max-width:840px}
        .kpu-speciality-hero-static .banner-title{margin:0 0 28px;color:#fff;font-size:clamp(58px,7vw,70px);font-weight:600;line-height:.95;letter-spacing:-.04em}
        .kpu-speciality-hero-static .desc{max-width:760px;margin:0;color:rgba(255,255,255,.95);font-size:18px;line-height:1.95}
        .kpu-speciality-hero-contact,.kpu-speciality-hero-contact.is-static{
			display:inline-flex;
			align-items:center;
			justify-content:center;
			gap:10px;
			margin-top:36px;
			padding:17px 35px;
			border-radius:8px;
			background:#223267;
			color:#fff;
			font-size:18px;
			border:1px solid transparent;
			font-weight:700;
			line-height:1.2
			}
        .kpu-speciality-hero-contact:hover,.kpu-speciality-hero-contact:focus{color:#fff;background:#5bb8d0}
        .kpu-speciality-hero-actions{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:18px;min-width:340px;padding-bottom:20px}
        .kpu-speciality-hero-action{display:inline-flex;align-items:center;justify-content:center;min-width:236px;min-height:76px;padding:16px 26px;border-radius:16px;background:#0f9ccc;color:#fff;font-size:18px;font-weight:700;line-height:1.2;text-align:center}
        .kpu-speciality-hero-action:hover,.kpu-speciality-hero-action:focus{color:#fff;background:#0988b3}
        .kpu-speciality-tabs{margin-top:52px;padding:18px 28px;background:#eef3ff;box-shadow:0 18px 40px rgba(4,43,58,.12)}
        .kpu-speciality-tabs__inner{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:18px}
        .kpu-speciality-scroll-link{display:inline-flex;align-items:center;justify-content:center;min-height:52px;padding:12px 20px;border-radius:12px;color:#101828;font-size:18px;font-weight:500;line-height:1.2;text-align:center;transition:all .2s ease}
        .kpu-speciality-scroll-link:hover,.kpu-speciality-scroll-link:focus,.kpu-speciality-scroll-link.is-active{color:#fff;background:#0f9ccc}
        .kpu-scroll-target{scroll-margin-top:140px}
        .tj-product-details-tab-nav.tj-tab nav{
            width: 20%;
        }
        .tj-product-details-tab-nav.tj-tab  div#navPresentationTabContent{
            width: 80%;
            margin-left: 4px;
            padding: 48px;
            background: #fafafa;
            border: 1px solid #00000009;
        }
        .tj-product-details-tab-nav .tj-product-tab{
            gap: 4px;
        }
        .tj-tab .nav-tabs .nav-link{
            width: 100%;
            border-top-left-radius: 0;
            border-top-right-radius: 0;
            padding: 18px 24px;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            border: 1px solid #00000019;
        }
        .tj-product-details-tab-nav .tj-product-tab .nav-link.active::after{
            opacity: 0;
        }
        @media (max-width:1199.98px){
            .kpu-speciality-hero-card{padding:0 30px}
            .kpu-speciality-hero-grid{flex-direction:column;align-items:flex-start}
            .kpu-speciality-hero-actions{justify-content:flex-start;min-width:100%;padding-bottom:0}
        }
        @media (max-width:767.98px){
            .kpu-speciality-hero-static{padding-top:140px;padding-bottom:38px}
            .kpu-speciality-hero-card{padding:0}
            .kpu-speciality-hero-pill,.kpu-speciality-hero-contact,.kpu-speciality-hero-contact.is-static,.kpu-speciality-hero-action{width:100%;min-width:100%;min-height:62px;padding:16px 22px;font-size:17px}
            .kpu-speciality-hero-grid{margin-top:34px;gap:28px}
            .kpu-speciality-hero-static .desc{font-size:16px;line-height:1.8}
            .kpu-speciality-tabs{padding:16px}
            .kpu-speciality-tabs__inner{gap:12px}
            .kpu-speciality-scroll-link{width:100%;font-size:16px}
        }
       .kpu-speciality-hero-contact.is-static {
    background-color: transparent;
    border: 1px solid white;
}

    </style>
    <div class="top-space-15"></div>

    <section class="tj-page-header section-gap-x kpu-speciality-hero-static"
        data-bg-image="<?php echo e(!empty($banner->image) ? asset($banner->image) : ''); ?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="kpu-speciality-hero-card">

                        <div class="kpu-speciality-hero-grid">
                            <div class="kpu-speciality-hero-copy">
                                <h1 class="banner-title"><?php echo e($bannerTitle); ?></h1>
                                <?php if($bannerDescription !== ''): ?>
                                    <p class="desc"><?php echo nl2br(e($bannerDescription)); ?></p>
                                <?php endif; ?>
                                <?php if($contactButtonText !== ''): ?>
                                    <?php if($contactButtonUrl !== ''): ?>
                                        <a class="kpu-speciality-hero-contact" href="<?php echo e($contactButtonUrl); ?>"><span class="btn-text"> <?php echo e($contactButtonText); ?></span></a>
									<?php else: ?>
                                        <span class="kpu-speciality-hero-contact is-static"><span class="btn-text"><i class="tji-arrow-right-long"></i> <?php echo e($contactButtonText); ?></span></span>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if($primaryButtonText !== ''): ?>
                                    <?php if($primaryButtonUrl !== ''): ?>
                                        <a class="kpu-speciality-hero-contact is-static" href="<?php echo e($primaryButtonUrl); ?>"><span class="btn-text"> <?php echo e($primaryButtonText); ?></span></a>
                                    <?php else: ?>
                                        <span class="kpu-speciality-hero-contact is-static"><span class="btn-text"> <?php echo e($primaryButtonText); ?></span></span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <?php if(!empty($noSpecialityMessage)): ?>
        <section class="pb-0">
            <div class="container">
                <div class="alert alert-info"><?php echo e($noSpecialityMessage); ?></div>
            </div>
        </section>
    <?php endif; ?>

    <?php echo $__env->make('frondend.spaciality.partials.tabs-section', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if($feature && ($feature->title || $feature->sub_title || $feature->featureContents->isNotEmpty())): ?>
        <section id="our-values" class="tj-choose-section section-gap kpu-speciality-values kpu-scroll-target">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-heading style-3 text-left">
                            <h2 class="sec-title title-anim"><?php echo e($feature->title ?? ''); ?></h2>
                            <div class="desc"><?php echo nl2br(e($feature->sub_title ?? '')); ?></div>
                        </div>
                    </div>
                </div>

                    <div class="row row-gap-4 rightSwipeWrap">
                        <?php $__currentLoopData = $feature->featureContents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                               <div class="col-lg-4 col-md-6">
                                <div class="choose-box right-swipe">
                                    <div class="choose-content">
                                        <?php
                                            $featureIconClass = $content->icon ?? '';
                                            if (!$featureIconClass || str_contains($featureIconClass, 'images/spaciality/feature-icons/')) {
                                                $featureIconClass = match ($content->name ?? '') {
                                                    'Innovative Solutions' => 'tji-innovative',
                                                    'Award-Winning Expertise' => 'tji-award',
                                                    default => 'tji-support',
                                                };
                                            }
                                        ?>
                                       <!-- <div class="choose-icon"><i class="<?php echo e($featureIconClass); ?>"></i></div> -->
                                        <h4 class="title"><?php echo e($content->name); ?></h4>
                                        <p class="desc"><?php echo e($content->description); ?></p>
                                    </div>
                                </div>
							</div>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>


            </div>
        </section>
    <?php endif; ?>

    <section class="tj-team-section-3 section-gap section-gap-x kpu-doctors-section kpu-speciality-doctors-section kpu-scroll-target" id="our-guiding-mission">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading style-3 text-left">
                        <span class="kpu-section-kicker"><?php echo e($teamSubTitle); ?></span>
                        <h2 class="sec-title "><?php echo e($teamTitle); ?> <span><?php echo e($departmentName); ?></span></h2>
                        <p class="desc"><?php echo e($teamDescription); ?></p>
                    </div>
                </div>
            </div>
            <?php if($doctors->isNotEmpty()): ?>
                <div class="kpu-doctor-slider-wrap">
                    <div class="swiper kpu-doctor-slider">
                        <div class="swiper-wrapper">
                            <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="swiper-slide doctor-card">
                                    <div class="service-item style-6 kpu-doctor-card">
                                        <div class="service-image"><img src="<?php echo e($value->image); ?>" alt="<?php echo e($value->name); ?>" /></div>
                                        <div class="service-content">
                                            <div class="team-content desc">
                                                <h4 class="title"><a href="<?php echo e(route('doctors.profile', $value)); ?>"><?php echo e($value->name); ?></a></h4>
                                                <div class="professional-details">
                                                <span class="designation"><?php echo e($value->designation); ?>,</span>
                                                <span>&nbsp;</span>
                                                <?php $__currentLoopData = $value->doctorDepartments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <span class="degree"><?php echo e($item->department->name); ?></span>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                                                <div class="btn-group">
                                                <a class="btn-book">Book an Appointment</a>
                                                <a href="<?php echo e(route('doctors.profile', $value)); ?>" class="btn-view">View Profile</a>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div class="kpu-doctor-slider__controls">
                            <button class="kpu-doctor-slider__nav kpu-doctor-slider__prev" type="button" aria-label="Previous doctors"><i class="tji-arrow-left"></i></button>
                            <div class="swiper-pagination-area kpu-doctor-slider__pagination"></div>
                            <button class="kpu-doctor-slider__nav kpu-doctor-slider__next" type="button" aria-label="Next doctors"><i class="tji-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="kpu-speciality-empty"><p class="desc mb-0">Doctors for this department will appear here soon.</p></div>
            <?php endif; ?>
        </div>
    </section>

    <?php if($contents && ($contents->title || $contents->sub_title || !empty($contents->image) || $contents->subContents->isNotEmpty())): ?>
        <section class="tj-faq-section section-gap tj-arrange-container-2 kpu-faq kpu-scroll-target" id="mile-stones">
            <div class="container">
                <div class="row justify-content-between wow fadeInUp" data-wow-delay=".3s">
                    <div class="col-lg-5">
                        <div class="col-12">
                            <div class="sec-heading text-left">
                                <span class="sub-title ">Choose the Best</span>
                                <h4 class="title"><?php echo e($contents->title ?? ''); ?></h4>
                                <p class="desc"><?php echo e($contents->sub_title ?? ''); ?></p>
                            </div>
                        </div>
                        <?php if(!empty($contents->image)): ?>
                            <div class="faq-img-area ">
                                <div class="faq-img overflow-hidden"><img src="<?php echo e(asset($contents->image)); ?>" alt=""></div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-7">
                        <div class="accordion tj-faq " id="faqOne">
                            <?php $__currentLoopData = $contents->subContents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="accordion-item <?php echo e($key == 0 ? 'active' : ''); ?>">
                                    <button class="faq-title" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?php echo e($key); ?>" aria-expanded="<?php echo e($key == 0 ? 'true' : 'false'); ?>"><?php echo e($item->heading); ?></button>
                                    <div id="faq-<?php echo e($key); ?>" class="collapse <?php echo e($key == 0 ? 'show' : ''); ?>" data-bs-parent="#faqOne">
                                        <div class="accordion-body faq-text"><p><?php echo e($item->description); ?></p></div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php echo $__env->make('frondend.spaciality.partials.blog-section', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <!--   <section class="tj-project-section-3 section-gap section-gap-x kpu-speciality-projects">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading-wrap">
                        <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i><?php echo e($facility->title); ?></span>
                        <div class="heading-wrap-content">
                            <div class="sec-heading style-3"><h2 class="sec-title title-anim"><?php echo e($facility->sub_title); ?></h2></div>
                            <div class="slider-navigation d-none d-md-inline-flex wow fadeInUp" data-wow-delay=".5s">
                                <div class="slider-prev"><span class="anim-icon"><i class="tji-arrow-left"></i><i class="tji-arrow-left"></i></span></div>
                                <div class="slider-next"><span class="anim-icon"><i class="tji-arrow-right"></i><i class="tji-arrow-right"></i></span></div>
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
                                                <img src="<?php echo e(asset('images/facility/' . $value->image)); ?>" alt="">
                                                <div class="project-content">
                                                    <span class="categories"><a href="portfolio-details-2.html"><?php echo e($value->button_text); ?></a></span>
                                                    <div class="project-text">
                                                        <h4 class="title"><a href="portfolio-details-2.html"><?php echo e($value->heading); ?></a></h4>
                                                        <a class="project-btn" href="portfolio-details-2.html"><i class="tji-arrow-right-big"></i></a>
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
    </section>  -->




    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const links = Array.from(document.querySelectorAll('.kpu-speciality-scroll-link'));
            if (!links.length) {
                return;
            }

            const scrollOffset = 140;
            const items = links.map((link) => {
                const targetId = link.getAttribute('data-scroll-target');
                const target = targetId ? document.getElementById(targetId) : null;
                return target ? { link, target } : null;
            }).filter(Boolean);

            if (!items.length) {
                return;
            }

            const setActiveLink = function(activeId) {
                links.forEach((link) => {
                    link.classList.toggle('is-active', link.getAttribute('data-scroll-target') === activeId);
                });
            };

            links.forEach((link) => {
                link.addEventListener('click', function(event) {
                    const targetId = this.getAttribute('data-scroll-target');
                    const target = targetId ? document.getElementById(targetId) : null;

                    if (!target) {
                        return;
                    }

                    event.preventDefault();
                    const targetTop = target.getBoundingClientRect().top + window.pageYOffset - scrollOffset;
                    window.scrollTo({ top: targetTop, behavior: 'smooth' });
                    setActiveLink(targetId);
                });
            });

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    const visibleEntries = entries.filter((entry) => entry.isIntersecting).sort((a, b) => b.intersectionRatio - a.intersectionRatio);
                    if (visibleEntries.length) {
                        setActiveLink(visibleEntries[0].target.id);
                    }
                }, { rootMargin: '-25% 0px -55% 0px', threshold: [0.2, 0.35, 0.5, 0.65] });

                items.forEach((item) => observer.observe(item.target));
            } else {
                setActiveLink(items[0].target.id);
            }
        });
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/spaciality/index.blade.php ENDPATH**/ ?>