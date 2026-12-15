<?php $__env->startSection('content'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/profile.css')); ?>">

    <?php
        $departmentNames = $doctor->doctorDepartments
            ->map(fn ($row) => $row->department?->name)
            ->filter()
            ->values();
    ?>

    <section class="kpu-doctor-profile">
        <div class="container">
            <div class="kpu-doctor-profile__crumb">
                <a href="<?php echo e(route('doctors.index')); ?>">Doctors</a>
                <span>/</span>
                <span><?php echo e($doctor->name); ?></span>
            </div>

            <div class="kpu-doctor-profile__layout">
                <aside class="kpu-doctor-profile__portrait-card">
                    <div class="kpu-doctor-profile__portrait">
                        <img src="<?php echo e(asset($doctor->image)); ?>" alt="<?php echo e($doctor->name); ?>">
                    </div>
                    <?php if($departmentNames->isNotEmpty()): ?>
                        <div class="kpu-doctor-profile__specialty-list">
                            <?php $__currentLoopData = $departmentNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $departmentName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span><?php echo e($departmentName); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </aside>

                <article class="kpu-doctor-profile__content">
                    <span class="kpu-doctor-profile__eyebrow">Meet your doctor</span>
                    <h1><?php echo e($doctor->name); ?></h1>
                    <?php if(filled($doctor->designation)): ?>
                        <p class="kpu-doctor-profile__designation"><?php echo e($doctor->designation); ?></p>
                    <?php endif; ?>

                    <div class="kpu-doctor-profile__rule"></div>

                    <?php if(filled($doctor->description)): ?>
                        <div class="kpu-doctor-profile__about">
                            <h2>About <?php echo e($doctor->name); ?></h2>
                            <p><?php echo nl2br(e($doctor->description)); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if(filled($doctor->expertise) || filled($doctor->phone) || filled($doctor->email) || filled($doctor->languages)): ?>
                        <div class="kpu-doctor-profile__details">
                            <?php if(filled($doctor->expertise)): ?>
                                <div class="kpu-doctor-profile__detail-card kpu-doctor-profile__detail-card--wide">
                                    <span class="kpu-doctor-profile__detail-label">Area of Expertise</span>
                                    <p><?php echo e($doctor->expertise); ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if(filled($doctor->phone)): ?>
                                <div class="kpu-doctor-profile__detail-card">
                                    <span class="kpu-doctor-profile__detail-label">Phone Number</span>
                                    <a href="tel:<?php echo e($doctor->phone); ?>"><?php echo e($doctor->phone); ?></a>
                                </div>
                            <?php endif; ?>

                            <?php if(filled($doctor->email)): ?>
                                <div class="kpu-doctor-profile__detail-card">
                                    <span class="kpu-doctor-profile__detail-label">Email Address</span>
                                    <a href="mailto:<?php echo e($doctor->email); ?>"><?php echo e($doctor->email); ?></a>
                                </div>
                            <?php endif; ?>

                            <?php if(filled($doctor->languages)): ?>
                                <div class="kpu-doctor-profile__detail-card">
                                    <span class="kpu-doctor-profile__detail-label">Languages</span>
                                    <p><?php echo e($doctor->languages); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </article>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/doctors/profile.blade.php ENDPATH**/ ?>