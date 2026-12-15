<?php $__env->startSection('content'); ?>
    <div class="top-space-15"></div>

    <div class="top-space-15"></div>

    <section class="tj-page-header section-gap-x kpu-second-opinion-hero" data-bg-image="<?php echo e(asset($banner->image)); ?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="h5-banner-content">
                        <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                            <span class="tj-primary-btn tag-port kpu-page-kicker">
                                <span class="btn-text"><?php echo e($banner->button_text); ?></span>
                            </span>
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

    <!-- start: About Section -->
    <section class="tj-about-section h6-about section-gap section-gap-x second-op">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="working-process-area">

                        <?php $__currentLoopData = $contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="process-item wow fadeInLeft" data-wow-delay=".5s">

                                <div class="process-step">
                                    <span>
                                        <?php echo e(str_pad($index + 1, 2, '0', STR_PAD_LEFT)); ?>

                                    </span>
                                </div>

                                <div class="process-content">
                                    <h4 class="title">
                                        <?php echo e($content->heading); ?>

                                    </h4>

                                    <p class="desc">
                                        <?php echo e($content->description); ?>

                                    </p>
                                </div>

                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end: About Section -->

    <!-- start: Contact Section -->
    <section class="tj-contact-section h4-contact-section section-gap section-gap-x kpu-second-opinion-select kpu-doctors-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contact-form style-3 wow fadeInUp" data-wow-delay=".4s">
                        <div class="sec-heading style-4">
                            <h2 class="sec-title title-anim">
                                Select a doctor for second opinion
                            </h2>
                        </div>
                        <form id="contact-form-3" action="<?php echo e(route('second_opinion.index')); ?>" method="GET">
                            <div class="row wow fadeInUp" data-wow-delay=".5s">
                                <div class="col-sm-6">
                                    <div class="form-input">
                                        <div class="tj-nice-select-box">
                                            <div class="tj-select">
                                                <label class="cf-label">choose </label>
                                                <select name="department_id" id="departmentSelect" class="departmentSelect">
                                                    <option value="">Select Department</option>
                                                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="<?php echo e($department->id); ?>"><?php echo e($department->name); ?>

                                                        </option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-input">
                                        <div class="tj-nice-select-box">
                                            <div class="tj-select">
                                                <label class="cf-label">Doctor</label>
                                                <select name="doctor_id" class="doctorSelect">
                                                    <option value="">Select Doctor</option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="kpu-doctor-slider-wrap kpu-second-opinion-doctors">
                <div class="swiper kpu-doctor-slider" data-filterable="true">
                    <div class="swiper-wrapper">
                        <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="swiper-slide doctor-card" data-doctor-id="<?php echo e($doctor->id); ?>">
                                <div class="service-item style-6 kpu-doctor-card">
                                    <div class="service-image">
                                        <img src="<?php echo e(asset($doctor->image)); ?>" alt="<?php echo e($doctor->name); ?>" />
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
                                                    <span class="degree"><?php echo e($row->department->name); ?></span>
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
            </div>
        </div>
    </section>
    <!-- end: Contact Section -->

    <!-- start: Project Section -->
    <section class="tj-project-section-3 section-gap section-gap-x">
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
                                                    <span class="categories">
                                                        <a href="#"><?php echo e($value->button_text); ?></a>
                                                    </span>
                                                    <div class="project-text">
                                                        <h4 class="title">
                                                            <a href="#"><?php echo e($value->heading); ?></a>
                                                        </h4>
                                                        <a class="project-btn" href="#">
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
    <!-- end: Project Section -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {

            // $.ajax({
            //     url: '/get-doctors-list/',
            //     type: 'GET',
            //     dataType: 'json',
            //     success: function(doctor) {
            //         console.log(doctor);
            //         // Update image
            //         $('.team-img-inner img').attr('src', doctor.image);

            //         // Update name
            //         $('.team-content .title a').text(doctor.name);

            //         // Update designation
            //         $('.designation').text(doctor.designation);
            //     },
            //     error: function(xhr) {
            //         console.log('Error:', xhr.responseText);
            //     }
            // });

            // loadAllDoctors();

            $(document).on('change', '.departmentSelect', function() {

                let departmentId = $(this).val();

                if (!departmentId) {

                    $('.doctorSelect').html('<option value="">Select Doctor</option>');
                    $('.doctorSelect').niceSelect('update'); // refresh
                    $('.doctor-card').show();
                    const doctorSlider = document.querySelector('.kpu-second-opinion-doctors .kpu-doctor-slider');
                    if (doctorSlider && doctorSlider.swiper) {
                        doctorSlider.swiper.update();
                        doctorSlider.swiper.slideTo(0, 0);
                    }
                    return;
                }

                $('.doctorSelect').html('<option value="">Loading...</option>');
                $('.doctorSelect').niceSelect('update'); // refresh

                $.ajax({
                    url: '/get-doctors/' + departmentId,
                    type: 'GET',
                    success: function(response) {

                        let options = '<option value="">Select Doctor</option>';

                        $.each(response, function(index, doctor) {
                            options += '<option value="' + doctor.id + '">' + doctor
                                .name + '</option>';
                        });

                        $('.doctorSelect').html(options);

                        // 🔥 VERY IMPORTANT
                        $('.doctorSelect').niceSelect('update');

                    }
                });

            });

            $(document).on('change', '.doctorSelect', function() {

                let doctorId = $(this).val();
                const doctorSlider = document.querySelector('.kpu-second-opinion-doctors .kpu-doctor-slider');
                const refreshDoctorSlider = function() {
                    if (doctorSlider && doctorSlider.swiper) {
                        doctorSlider.swiper.update();
                        doctorSlider.swiper.slideTo(0, 0);
                    }
                };

                // If no doctor selected → show all
                if (doctorId === '') {
                    $('.doctor-card').show();
                    refreshDoctorSlider();
                    return;
                }

                // Hide all first
                $('.doctor-card').hide();

                // Show only selected doctor
                $('.doctor-card[data-doctor-id="' + doctorId + '"]').show();
                refreshDoctorSlider();

            });

            // function loadAllDoctors() {

            //     $.ajax({
            //         url: '/get-doctors-list/',
            //         type: 'GET',
            //         dataType: 'json',
            //         success: function(doctors) {

            //             let html = '';

            //             $.each(doctors, function(index, doctor) {

            //                 html += `
        //         <div class="col-lg-3 col-sm-6">
        //             <div class="team-item left-swipe">
        //                 <div class="team-img">
        //                     <div class="team-img-inner">
        //                         <img src="${doctor.image}" alt="${doctor.name}" />
        //                     </div>
        //                 </div>
        //                 <div class="team-content">
        //                     <h4 class="title">
        //                         <a href="#">${doctor.name}</a>
        //                     </h4>
        //                     <span class="designation">${doctor.designation}</span>
        //                 </div>
        //             </div>
        //         </div>
        //     `;
            //             });

            //             $('.leftSwipeWrap').html(html);
            //         }
            //     });

            // }
        });
    </script>

    <!-- end: Project Section -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\CodeFace Projects\KPU_Latest_v3\kpu\resources\views/frondend/second_opinion/index.blade.php ENDPATH**/ ?>