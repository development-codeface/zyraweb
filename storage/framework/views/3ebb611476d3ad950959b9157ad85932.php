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
    </section>
    <!-- START: DOCTORS / TEAM SECTION -->
    <section class="tj-team-section-3 section-gap section-gap-x kpu-doctors-section kpu-doctors-page-section">

        <div class="container">

            <!-- Doctor Search -->
            <div class="doctors-bner-fltr">
                <div class="tj_search_wrapper dr">
                    <form action="<?php echo e(route('doctor.search')); ?>" method="GET" id="doctorSearchForm">

                        <div class="kpu-doctor-search-row">

                            <!-- Department -->
                            <div class="kpu-doctor-search-field">
                                <select class="search-form-input" name="department" id="departmentSearchInput">

                                    <option value="">Select Department</option>

                                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($department->id); ?>"
                                            <?php echo e((string) request('department') === (string) $department->id ? 'selected' : ''); ?>>
                                            <?php echo e($department->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <!-- Doctor -->
                            <div class="kpu-doctor-search-field">
                                <select class="search-form-input" name="doctor" id="doctorSearchInput">

                                    <option value="">Select Doctor</option>

                                </select>
                            </div>

                            <!-- Search Button -->
                            <div class="kpu-doctor-search-action">
							
                                <button type="submit" class="tj-primary-btn">
                                    <span class="btn-text"><span>Search</span></span>
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <!-- Doctor Cards -->
            <div class="kpu-doctor-grid">

                <?php $__currentLoopData = $dcotor_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $departmentNames = $doctor->doctorDepartments
                            ->map(function ($departmentRow) {
                                return optional($departmentRow->department)->name;
                            })
                            ->filter()
                            ->implode(', ');
                    ?>

                    <div class="kpu-doctor-card" data-doctor-id="<?php echo e($doctor->id); ?>"
                        data-department-ids="<?php echo e($doctor->doctorDepartments->pluck('department_id')->implode(',')); ?>">

                        <!-- Doctor Image -->
                        <div class="kpu-doctor-image">
                            <img src="<?php echo e($doctor->image); ?>" alt="<?php echo e($doctor->name); ?>" loading="lazy">
                        </div>

                        <!-- Doctor Information -->
                        <div class="kpu-doctor-content">

                            <h3 class="kpu-doctor-name">
                                <?php echo e($doctor->name); ?>

                            </h3>

                            <p class="kpu-doctor-designation">
                                <?php echo e($doctor->designation ?? 'Medical Specialist'); ?>

                                <?php if($departmentNames): ?>
                                    , <?php echo e($departmentNames); ?>

                                <?php endif; ?>
                            </p>

                            <!-- Buttons -->
                            <div class="kpu-doctor-buttons">


                                <a href="<?php echo e(url('/contact')); ?>" class="tj-primary-btn">
                                   <span class="btn-text"><span> Book an Appointment</span></span>
                                </a>

                                <a href="<?php echo e(route('doctors.profile', $doctor)); ?>" class="tj-primary-btn kpu-btn-view">
                                   <span class="btn-text"><span> View Profile</span></span>
                                </a>

                            </div>

                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

            <!-- Empty Search Result -->
            <div class="kpu-doctor-empty d-none" id="doctorSearchEmptyState">
                <h5>No doctors found for your search.</h5>
            </div>

        </div>

    </section>
    <!-- END: DOCTORS / TEAM SECTION -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchForm = document.getElementById('doctorSearchForm');
            const departmentSelect = document.getElementById('departmentSearchInput');
            const doctorSelect = document.getElementById('doctorSearchInput');
            const doctorCards = document.querySelectorAll('.kpu-doctor-card');
            const emptyState = document.getElementById('doctorSearchEmptyState');
            const doctorOptions = <?php echo e(Illuminate\Support\Js::from($doctorOptions->map(function ($doctor) {
                return [
                    'id' => (string) $doctor->id,
                    'name' => $doctor->name,
                    'departmentIds' => $doctor->doctorDepartments
                        ->pluck('department_id')
                        ->map(function ($departmentId) {
                            return (string) $departmentId;
                        })
                        ->values(),
                ];
            })->values())); ?>;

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

            function updateDoctorOptions() {
                const selectedDepartmentId = departmentSelect.value;
                const selectedDoctorId = doctorSelect.value;
                const matchingDoctors = selectedDepartmentId
                    ? doctorOptions.filter(function(doctor) {
                        return doctor.departmentIds.includes(selectedDepartmentId);
                    })
                    : [];

                doctorSelect.replaceChildren(new Option('Select Doctor', ''));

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
                    emptyState.classList.toggle('d-none', visibleDoctors > 0);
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
                window.jQuery(departmentSelect).on('change.doctorFilter', handleDepartmentChange);
                window.jQuery(doctorSelect).on('change.doctorFilter', handleDoctorChange);
            }

            searchForm.addEventListener('submit', function(event) {
                event.preventDefault();
                filterDoctors();
            });

            updateDoctorOptions();
            filterDoctors();
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/doctors/index.blade.php ENDPATH**/ ?>