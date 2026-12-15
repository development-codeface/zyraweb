<?php $__env->startSection('content'); ?>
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


<!-- =========================================
     START: SECOND OPINION PROCESS SECTION
========================================= -->
<section class="tj-about-section h6-about section-gap section-gap-x second-opinion-process">
    <div class="container">
        <div class="row">
            <div class="col-12">

                <!-- Section Heading -->
                <div class="second-opinion-heading">
                    <span class="second-opinion-subtitle">
                        <?php echo e($processSection->subtitle ?? ''); ?>

                    </span>

                    <h2 class="second-opinion-title">
                        <?php echo e($processSection->heading ?? ''); ?>

                    </h2>

                    <p class="second-opinion-description">
                        <?php echo e($processSection->description ?? ''); ?>

                    </p>
                </div>

                <!-- Working Process -->
                <div class="working-process-area">

                    <?php $__currentLoopData = $contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="process-item">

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
<!-- END: SECOND OPINION PROCESS SECTION -->


<!-- =========================================
     START: SELECT SPECIALIST SECTION
========================================= -->


<section class="tj-contact-section section-gap section-gap-x kpu-second-opinion-select kpu-doctors-section">
    <div class="container">

        <!-- Section Heading -->
        <div class="row">
            <div class="col-12">
                <div class="second-opinion-heading  doctor-selection-heading">
                    <h2 class="second-opinion-title">
                        Select Specialist &amp; Information
                    </h2>
                </div>
            </div>
        </div>

        <!-- Doctor Search Form -->
        <div class="row">
            <div class="col-12">

                <div class="doctor-search-form">
                    <form
                        id="contact-form-3"
                        action="<?php echo e(route('second_opinion.index')); ?>"
                        method="GET">
                        <div class="doctor-search-fields">

                            <!-- Department -->
                            <div class="doctor-search-field">
                                <label for="departmentSelect" class="visually-hidden">
                                    Select Department
                                </label>

                                <select
                                    name="department_id"
                                    id="departmentSelect"
                                    class="departmentSelect">
                                    <option value="">Select Department</option>

                                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option
                                        value="<?php echo e($department->id); ?>"
                                        <?php echo e(request('department_id') == $department->id ? 'selected' : ''); ?>>
                                        <?php echo e($department->name); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <!-- Doctor -->
                            <div class="doctor-search-field">
                                <label for="doctorSelect" class="visually-hidden">
                                    Select preferred consultant
                                </label>

                                <select
                                    name="doctor_id"
                                    id="doctorSelect"
                                    class="doctorSelect">
                                    <option value="">Select preferred consultant</option>
                                </select>
                            </div>

                            <!-- Search -->
                            <div class="doctor-search-submit">
                                <button type="submit" class="tj-primary-btn">
                                    <span class="btn-text"><span>Search</span></span>
                                </button>
								
                            </div>

                        </div>
                    </form>
                </div>

            </div>
        </div>

        <!-- Doctor Cards -->
        <div class="row doctor-cards-row">
            <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div
                class="col-xl-3 col-md-6 col-sm-6 doctor-card-column"
                data-doctor-id="<?php echo e($doctor->id); ?>"
                data-department-ids="<?php echo e($doctor->doctorDepartments->pluck('department_id')->implode(',')); ?>">

                <div class="kpu-doctor-card">

                    <!-- Doctor Image -->
                    <div class="kpu-doctor-card-image">
                        <img
                            src="<?php echo e(asset($doctor->image)); ?>"
                            alt="<?php echo e($doctor->name); ?>"
                            loading="lazy">
                    </div>

                    <!-- Doctor Information -->
                    <div class="kpu-doctor-card-content">

                        <h4 class="kpu-doctor-card-title">
                            <?php echo e($doctor->name); ?>

                        </h4>

                        <?php if(!empty($doctor->designation)): ?>
                        <p class="kpu-doctor-designation">
                            <?php echo e($doctor->designation); ?>

                        </p>
                        <?php endif; ?>

                        <div class="kpu-doctor-departments">
                            <?php $__currentLoopData = $doctor->doctorDepartments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($row->department): ?>
                            <span><?php echo e($row->department->name); ?></span>
                            <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <a
                           href="<?php echo e(route('doctors.profile', $doctor)); ?>"
                            class="tj-primary-btn">
                            <span class="btn-text"><span> View Profile</span></span>
                        </a>

                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="col-12" id="opinionDoctorEmptyState" <?php if($doctors->isNotEmpty()): ?> hidden <?php endif; ?>>
                <p class="doctor-empty-message">
                    No doctors are currently available.
                    Please try another department.
                </p>
            </div>
        </div>

    </div>
</section>
<!-- END: SELECT SPECIALIST SECTION -->


<!-- =========================================
     START: WHY SECOND OPINION SECTION
========================================= -->
<section class="kpu-why-opinion-section">
    <div class="container">
        <div class="row align-items-center">

            <!-- Left: Image -->
            <div class="col-lg-5 col-md-12">
                <div class="kpu-why-opinion-image">
                    <img
                        src="<?php echo e(asset($benefitSection->image ?? '')); ?>"
                        alt="<?php echo e($benefitSection->image_alt ?? ''); ?>"
                        loading="lazy">
                </div>
            </div>

            <!-- Right: Content -->
            <div class="col-lg-7 col-md-12">
                <div class="kpu-why-opinion-content">

                    <h2 class="kpu-section-title">
                        <?php echo e($benefitSection->heading ?? ''); ?>

                    </h2>

                    <?php $__currentLoopData = $benefitSection?->benefits ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $benefit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="kpu-opinion-benefit">
                        <h3><?php echo e($benefit->heading); ?></h3>
                        <p>
                            <?php echo e($benefit->description); ?>

                        </p>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>
            </div>

        </div>
    </div>
</section>
<!-- END: WHY SECOND OPINION SECTION -->

<!-- =========================================
     START: SECOND OPINION REQUEST FORM
========================================= -->
<section class="kpu-request-opinion-section" id="request-opinion">
    <div class="container">
        <div class="row align-items-start">

            <!-- Left Content -->
            <div class="col-lg-4 col-md-12">
                <div class="kpu-request-intro">

                    <span class="kpu-request-subtitle">
                        <?php echo e($requestSection->subtitle ?? ''); ?>

                    </span>

                    <h2 class="kpu-section-title">
                        <?php echo e($requestSection->heading ?? ''); ?>

                    </h2>

                    <p>
                        <?php echo e($requestSection->description ?? ''); ?>

                    </p>

                    <!-- Assistance Card -->
                    <div class="kpu-request-help">
                        <h3>
                            <?php echo e($requestSection->help_heading ?? ''); ?>

                        </h3>

                        <p>
                            <?php echo e($requestSection->help_description ?? ''); ?>

                        </p>

                        <a href="<?php echo e($requestSection->button_link ?? ''); ?>"
                            class="tj-primary-btn">
                          <span class="btn-text"><span><?php echo e($requestSection->button_text ?? ''); ?></span></span>
                        </a>
						
						
                    </div>

                </div>
            </div>

            <!-- Right Form -->
            <div class="col-lg-8 col-md-12">
                <div class="kpu-request-form-card">

                    <form
                        action="#"
                        method="POST"
                        enctype="multipart/form-data"
                        id="secondOpinionRequestForm">
                        <?php echo csrf_field(); ?>

                        <div class="row">

                            <!-- Full Name -->
                            <div class="col-md-6">
                                <div class="kpu-form-group">
                                    <label for="opinionName">Full Name</label>
                                    <input
                                        type="text"
                                        id="opinionName"
                                        name="name"
                                        placeholder="Enter full name"
                                        required>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <div class="kpu-form-group">
                                    <label for="opinionEmail">Email Address</label>
                                    <input
                                        type="email"
                                        id="opinionEmail"
                                        name="email"
                                        placeholder="Enter email address"
                                        required>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-12">
                                <div class="kpu-form-group">
                                    <label for="opinionPhone">Phone Number</label>
                                    <input
                                        type="tel"
                                        id="opinionPhone"
                                        name="phone"
                                        placeholder="Enter phone number"
                                        required>
                                </div>
                            </div>

                            <!-- Specialty -->
                            <div class="col-12">
                                <div class="kpu-form-group">
                                    <label for="opinionSpecialty">
                                        Specialty Required
                                    </label>

                                    <select
                                        id="opinionSpecialty"
                                        name="department_id"
                                        required>
                                        <option value="">
                                            Select specialty
                                        </option>

                                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($department->id); ?>">
                                            <?php echo e($department->name); ?>

                                        </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Current Diagnosis -->
                            <div class="col-12">
                                <div class="kpu-form-group">
                                    <label for="opinionDiagnosis">
                                        Current Diagnosis
                                    </label>

                                    <input
                                        type="text"
                                        id="opinionDiagnosis"
                                        name="diagnosis"
                                        placeholder="e.g., Coronary Artery Disease, Spinal Stenosis"
                                        required>
                                </div>
                            </div>

                            <!-- Medical Reports -->
                            <div class="col-12">
                                <div class="kpu-form-group">
                                    <label for="opinionReports">
                                        Upload Medical Reports
                                    </label>

                                    <label
                                        for="opinionReports"
                                        class="kpu-upload-area">
                                        <span class="kpu-upload-icon">
                                            <i class="tji-upload"></i>
                                        </span>

                                        <span class="kpu-upload-text">
                                            Drag &amp; drop files here, or
                                            <strong>Browse</strong>
                                        </span>

                                        <span class="kpu-upload-formats">
                                            PDF, JPG, PNG, DICOM (Max 50MB)
                                        </span>

                                        <span
                                            id="opinionFileName"
                                            class="kpu-selected-file"></span>
                                    </label>

                                    <input
                                        type="file"
                                        id="opinionReports"
                                        name="medical_reports[]"
                                        accept=".pdf,.jpg,.jpeg,.png,.dcm"
                                        multiple
                                        required>

                                    <small class="kpu-privacy-note">
                                        <i class="tji-lock"></i>
                                        Your medical data is strictly confidential.
                                    </small>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="col-12">
                                <button
                                    type="submit"
                                    class="tj-primary-btn">
                                    <span class="btn-text"><span>Submit Request for Second Opinion</span></span>
                                </button>
								
								
                            </div>

                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</section>
<!-- END: SECOND OPINION REQUEST FORM -->

<?php
    $doctorFilterOptions = $doctorOptions->map(function ($doctor) {
        return [
            'id' => (string) $doctor->id,
            'name' => $doctor->name,
            'departmentIds' => $doctor->doctorDepartments
                ->pluck('department_id')
                ->map(fn ($departmentId) => (string) $departmentId)
                ->values(),
        ];
    })->values();
?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchForm = document.getElementById('contact-form-3');
        const departmentSelect = document.getElementById('departmentSelect');
        const doctorSelect = document.getElementById('doctorSelect');
        const doctorCards = document.querySelectorAll('.doctor-card-column');
        const emptyState = document.getElementById('opinionDoctorEmptyState');
        const doctorOptions = <?php echo e(Illuminate\Support\Js::from($doctorFilterOptions)); ?>;

        if (!searchForm || !departmentSelect || !doctorSelect) {
            return;
        }

        function refreshDoctorSelect() {
            if (!window.jQuery || typeof window.jQuery.fn.niceSelect !== 'function') {
                return;
            }

            const $doctorSelect = window.jQuery(doctorSelect);

            if ($doctorSelect.next('.nice-select').length) {
                $doctorSelect.niceSelect('destroy');
            }

            $doctorSelect.niceSelect();
        }

        let initialDoctorId = <?php echo json_encode((string) request('doctor_id', ''), 512) ?>;

        function updateDoctorOptions() {
            const selectedDepartmentId = departmentSelect.value;
            const selectedDoctorId = doctorSelect.value || initialDoctorId;
            initialDoctorId = '';
            const matchingDoctors = selectedDepartmentId ?
                doctorOptions.filter(function(doctor) {
                    return doctor.departmentIds.includes(selectedDepartmentId);
                }) :
                [];

            doctorSelect.replaceChildren(new Option('Select preferred consultant', ''));

            matchingDoctors.forEach(function(doctor) {
                doctorSelect.add(new Option(doctor.name, doctor.id));
            });

            if (matchingDoctors.some(function(doctor) {
                    return doctor.id === selectedDoctorId;
                })) {
                doctorSelect.value = selectedDoctorId;
            }

            refreshDoctorSelect();
        }

        function filterDoctors() {
            const selectedDepartmentId = departmentSelect.value;
            const selectedDoctorId = doctorSelect.value;
            let visibleDoctors = 0;

            doctorCards.forEach(function(card) {
                const departmentIds = (card.dataset.departmentIds || '').split(',').filter(Boolean);
                const matchesDepartment = !selectedDepartmentId || departmentIds.includes(selectedDepartmentId);
                const matchesDoctor = !selectedDoctorId || card.dataset.doctorId === selectedDoctorId;
                const isVisible = matchesDepartment && matchesDoctor;

                card.style.display = isVisible ? '' : 'none';

                if (isVisible) {
                    visibleDoctors++;
                }
            });

            if (emptyState) {
                emptyState.hidden = visibleDoctors > 0;
            }
        }

        function handleDepartmentChange() {
            updateDoctorOptions();
            filterDoctors();
        }

        function handleDoctorChange() {
            filterDoctors();
        }

        departmentSelect.addEventListener('change', handleDepartmentChange);
        doctorSelect.addEventListener('change', handleDoctorChange);

        if (window.jQuery) {
            window.jQuery(departmentSelect).on('change.opinionDoctorFilter', handleDepartmentChange);
            window.jQuery(doctorSelect).on('change.opinionDoctorFilter', handleDoctorChange);
        }

        searchForm.addEventListener('submit', function(event) {
            event.preventDefault();
            filterDoctors();
        });

        updateDoctorOptions();
        filterDoctors();
    });
</script>
<!-- end: Project Section -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/second_opinion/index.blade.php ENDPATH**/ ?>