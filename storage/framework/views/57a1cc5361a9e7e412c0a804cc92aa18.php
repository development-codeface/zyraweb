<?php $__env->startSection('content'); ?>
    <section class="tj-page-header section-gap-x spacialiy-banner doctors-bnn">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="h5-banner-content">
                        <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                            <span class="tj-primary-btn tag-port kpu-page-kicker">
                                <span class="btn-text">Our Doctors</span>
                            </span>
                        </div>
                        <h1 class="banner-title">Find a Doctor</h1>
                        <p class="desc">
                            We stay ahead of the leveraging cutting-edge technologies
                            and strategies to keep. We stay ahead of the leveraging
                            cutting-edge technologies and strategies to keep.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="doctors-bner-fltr">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tj_search_wrapper dr">
                            <div class="search_form">
                                <form action="<?php echo e(route('doctor.search')); ?>" method="GET" id="doctorSearchForm">
                                    <div class="search_input dr-banner-flr">
                                        <div class="search-box dr-search">
                                            <input class="search-form-input" type="text" name="q" id="doctorSearchInput"
                                                value="<?php echo e(request('q')); ?>" placeholder="Search doctor or department"
                                                autocomplete="off" />
                                            <button type="submit">
                                                <i class="tji-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- start: Team Section -->
    <section class="tj-team-section-3 section-gap section-gap-x kpu-doctors-section kpu-doctors-page-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading style-3 text-left">
                        <h2 class="sec-title title-anim">
                            Empowering Business with <span> Expertise.</span>
                        </h2>
                        <p class="desc">
                            We stay ahead of the leveraging cutting-edge technologies
                            and strategies to keep.
                        </p>
                    </div>
                </div>
            </div>

            <div class="kpu-doctor-slider-wrap">
                <div class="swiper kpu-doctor-slider" data-filterable="true">
                    <div class="swiper-wrapper">
                        <?php $__currentLoopData = $dcotor_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $departmentNames = $doctor->doctorDepartments
                                    ->map(function ($departmentRow) {
                                        return optional($departmentRow->department)->name;
                                    })
                                    ->filter()
                                    ->implode(' ');
                            ?>
                            <div class="swiper-slide doctor-card"
                                data-search="<?php echo e(strtolower(trim($doctor->name . ' ' . $doctor->designation . ' ' . $departmentNames))); ?>">
                                <div class="service-item style-6 kpu-doctor-card">
                                    <div class="service-image">
                                        <img src="<?php echo e($doctor->image); ?>" alt="<?php echo e($doctor->name); ?>" />
                                    </div>
                                    <div class="service-content">
                                        <div class="team-content desc">
                                            <h4 class="title">
                                                <a href="team-details.html"><?php echo e($doctor->name); ?></a>
                                            </h4>
                                            <?php if(!empty($doctor->designation)): ?>
                                                <span class="designation"><?php echo e($doctor->designation); ?></span>
                                            <?php endif; ?>
                                            <?php $__currentLoopData = $doctor->doctorDepartments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if($row->department): ?>
                                                    <span class="degree">
                                                        <?php echo e($row->department->name); ?>

                                                    </span>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="kpu-doctor-slider__controls">
                        <button class="kpu-doctor-slider__nav kpu-doctor-slider__prev" type="button" aria-label="Previous doctors">
                            <i class="tji-arrow-left"></i>
                        </button>
                        <div class="swiper-pagination-area kpu-doctor-slider__pagination"></div>
                        <button class="kpu-doctor-slider__nav kpu-doctor-slider__next" type="button" aria-label="Next doctors">
                            <i class="tji-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <div class="d-none" id="doctorSearchEmptyState">
                    <h5 class="mb-0">No doctors found for your search.</h5>
                </div>
            </div>
        </div>
    </section>
     <!-- start: Project Section -->
    <section class="tj-project-section-3 section-gap section-gap-x doctors-find">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading-wrap">
                        <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i
                                class="tji-box"></i><?php echo e($facility->title); ?>

                        </span>
                        <div class="heading-wrap-content">
                            <div class="sec-heading style-3">
                                <h2 class="sec-title title-anim">
                                    <?php echo e($facility->sub_title); ?>

                                </h2>
                            </div>
                            <div class="slider-navigation d-none d-md-inline-flex wow fadeInUp" data-wow-delay=".5s">
                                <div class="slider-prev">
                                    <span class="anim-icon">
                                        <i class="tji-arrow-left"></i>
                                        <i class="tji-arrow-left"></i>
                                    </span>
                                </div>
                                <div class="slider-next">
                                    <span class="anim-icon">
                                        <i class="tji-arrow-right"></i>
                                        <i class="tji-arrow-right"></i>
                                    </span>
                                </div>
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
                                                <img src="<?php echo e(asset('images/facility/' . $value->image)); ?>"
                                                    alt="">

                                                <div class="project-content">
                                                    <span class="categories"><a
                                                            href="portfolio-details-2.html"><?php echo e($value->button_text); ?></a></span>
                                                    <div class="project-text">
                                                        <h4 class="title"><a
                                                                href="portfolio-details-2.html"><?php echo e($value->heading); ?></a>
                                                        </h4>
                                                        <a class="project-btn" href="portfolio-details-2.html">
                                                            <i class="tji-arrow-right-big"></i>
                                                        </a>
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
        document.addEventListener('DOMContentLoaded', function() {
            const searchForm = document.getElementById('doctorSearchForm');
            const searchInput = document.getElementById('doctorSearchInput');
            const doctorCards = Array.from(document.querySelectorAll('.doctor-card'));
            const emptyState = document.getElementById('doctorSearchEmptyState');
            const doctorSlider = document.querySelector('.kpu-doctor-slider');

            if (!searchInput || !doctorCards.length) {
                return;
            }

            const normalizeValue = function(value) {
                return value.toLowerCase().replace(/\s+/g, ' ').trim();
            };

            const filterDoctors = function() {
                const searchTerm = normalizeValue(searchInput.value);
                let visibleCards = 0;

                doctorCards.forEach(function(card) {
                    const searchableText = normalizeValue(card.dataset.search || '');
                    const isMatch = searchTerm === '' || searchableText.includes(searchTerm);

                    card.classList.toggle('d-none', !isMatch);

                    if (isMatch) {
                        visibleCards++;
                    }
                });

                if (emptyState) {
                    emptyState.classList.toggle('d-none', visibleCards !== 0);
                }

                if (doctorSlider && doctorSlider.swiper) {
                    doctorSlider.swiper.update();
                    doctorSlider.swiper.slideTo(0, 0);
                }
            };

            if (searchForm) {
                searchForm.addEventListener('submit', function(event) {
                    event.preventDefault();
                    filterDoctors();
                });
            }

            searchInput.addEventListener('input', filterDoctors);
            filterDoctors();
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CodeFace Projects\KPU_Latest_v3\kpu\resources\views/frondend/doctors/index.blade.php ENDPATH**/ ?>