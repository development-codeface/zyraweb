<?php $__env->startSection('content'); ?>
    <div class="top-space-15"></div>


    <section class="tj-page-header section-gap-x hospital-icu" data-bg-image="<?php echo e(asset($banner->image)); ?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="h5-banner-content">
                        <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                            <a class="tj-primary-btn tag-port">
                                <span class="btn-text"><?php echo e($banner->button_text); ?></span>
                            </a>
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



<?php if($hero && $hero->badges->isNotEmpty()): ?>
<section class="diagnostic-hero">
    <div class="container">
        <div class="diagnostic-hero-content">
            <h2><?php echo e($hero->title); ?></h2>
            <p class="diagnostic-hero-description"><?php echo nl2br(e($hero->description)); ?></p>

            <div class="diagnostic-badges">
                <?php $__currentLoopData = $hero->badges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="diagnostic-badge">
                        <span class="badge-check">✓</span><?php echo e($badge->label); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="diagnostic-actions">
                <a href="<?php echo e($hero->primary_button_url); ?>" class="tj-primary-btn">
                    <span class="btn-text"><span> <?php echo e($hero->primary_button_text); ?> </span></span>
                </a>
				
				
                <label for="prescription" class=" tj-primary-btn  outline-btn" role="button">
                   <span class="btn-text"><span> Upload Doctor's Prescription </span></span>
                </label>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if($tabs->isNotEmpty()): ?>
<section class="diagnostic-services-section" id="diagnostic-services">
    <div class="container">
        <div class="diagnostic-tabs-layout">
            <div class="diagnostic-tabs-list" role="tablist" aria-label="Diagnostic service categories">
                <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" class="diagnostic-tab <?php echo e($index === 0 ? 'active' : ''); ?>"
                        id="diagnostic-tab-<?php echo e($tab->id); ?>" role="tab"
                        aria-selected="<?php echo e($index === 0 ? 'true' : 'false'); ?>" aria-controls="diagnostic-panel"
                        data-index="<?php echo e($index); ?>">
                        <?php echo e($tab->heading); ?>

                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="diagnostic-tab-panel" id="diagnostic-panel" role="tabpanel"
                aria-labelledby="diagnostic-tab-<?php echo e($tabs->first()->id); ?>" tabindex="0">
                <div id="diagnostic-panel-content"></div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if($packageSection && $packages->isNotEmpty()): ?>
<section class="diagnostic-packages-section">
    <div class="container">
        <div class="diagnostic-section-header">
            <h2><?php echo e($packageSection->title); ?></h2>
        </div>

        <div class="diagnostic-packages-grid">
            <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="diagnostic-package-card">
                    <h3><?php echo e($package->title); ?></h3>
                    <ul class="diagnostic-test-list">
                        <?php $__currentLoopData = $package->features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($feature->label); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <div class="diagnostic-package-buttons">
                        <a href="<?php echo e($package->book_button_url); ?>" class="tj-primary-btn">
                           <span class="btn-text"><span> <?php echo e($package->book_button_text); ?> </span></span>
                        </a>
						
						
                        <a href="<?php echo e($package->details_button_url); ?>" class="tj-primary-btn diagnostic-btn-outline">
                           <span class="btn-text"><span> <?php echo e($package->details_button_text); ?></span></span>
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="quick-test-booking-section" id="quick-test-booking">
    <div class="container">
        <div class="quick-test-booking-wrapper">
            <div class="quick-test-image"
                <?php if($quickBooking && $quickBooking->image): ?> style="background-image: url('<?php echo e(asset($quickBooking->image)); ?>');" <?php endif; ?>>
                <?php if($quickBooking): ?>
                    <div class="quick-test-image-overlay">
                        <span><?php echo e($quickBooking->eyebrow); ?></span>
                        <h2><?php echo e($quickBooking->title); ?></h2>
                    </div>
                <?php endif; ?>
            </div>

            <div class="quick-test-form-wrapper">
                <form action="" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="quick-test-form-grid">
                        <div class="quick-test-form-group">
                            <label for="patient_name">Patient Full Name</label>
                            <input type="text" id="patient_name" name="patient_name" placeholder="Your name" required>
                        </div>

                        <div class="quick-test-form-group">
                            <label for="patient_phone">Phone Number</label>
                            <input type="tel" id="patient_phone" name="patient_phone" placeholder="Your Phone Number" required>
                        </div>

                        <div class="quick-test-form-group full-width">
                            <label for="service_required">Service Required</label>
                            <select id="service_required" name="service_required" required>
                                <option value="">Select a service</option>
                                <option value="MRI">MRI</option>
                                <option value="CT Scan">CT Scan</option>
                                <option value="X-Ray">X-Ray</option>
                                <option value="Ultrasound">Ultrasound</option>
                                <option value="Blood Test">Blood Test</option>
                                <option value="Health Checkup">Health Checkup</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="quick-test-form-group full-width">
                            <label for="sample_preference">Sample Collection Preference</label>
                            <select id="sample_preference" name="sample_preference" required>
                                <option value="Visit Hospital">Visit Hospital</option>
                                <option value="Home Collection">Home Collection</option>
                            </select>
                        </div>

                        <div class="quick-test-form-group full-width">
                            <label for="prescription">Upload Prescription (Optional)</label>
                            <input type="file" id="prescription" name="prescription" accept=".jpg,.jpeg,.png,.pdf">
                        </div>

                        <div class="quick-test-form-group full-width">
                            <button type="submit" class="quick-test-submit-btn">Submit Inquiry</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.scroll-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                window.scrollTo({ top: target.offsetTop - 120, behavior: 'smooth' });
            }
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const diagnosticData = <?php echo json_encode($tabData, 15, 512) ?>;
    const tabs = document.querySelectorAll('.diagnostic-tab');
    const panel = document.getElementById('diagnostic-panel');
    const content = document.getElementById('diagnostic-panel-content');

    if (!tabs.length || !panel || !content) return;

    function renderTabContent(data) {
        content.replaceChildren();

        const source = document.createElement('div');
        source.innerHTML = data.content;
        let serviceItem;

        function getServiceItem() {
            if (!serviceItem) {
                serviceItem = document.createElement('div');
                serviceItem.className = 'diagnostic-service-item';
                content.appendChild(serviceItem);
            }
            return serviceItem;
        }

        Array.from(source.children).forEach(function(element) {
            const tagName = element.tagName.toLowerCase();

            if (['h1', 'h2', 'h3'].includes(tagName)) {
                serviceItem = document.createElement('div');
                serviceItem.className = 'diagnostic-service-item';
                const serviceTitle = document.createElement('h3');
                serviceTitle.innerHTML = element.innerHTML;
                serviceItem.appendChild(serviceTitle);
                content.appendChild(serviceItem);
                return;
            }

            const item = getServiceItem();
            if (tagName === 'p') element.classList.add('diagnostic-service-description');
            if (tagName === 'ul' || tagName === 'ol') element.classList.add('diagnostic-feature-list');
            item.appendChild(element);
        });
    }

    function activateDiagnosticTab(index, moveFocus) {
        const data = diagnosticData[index];
        if (!data) return;

        tabs.forEach(function(tab, tabIndex) {
            const active = tabIndex === index;
            tab.classList.toggle('active', active);
            tab.setAttribute('aria-selected', String(active));
            tab.setAttribute('tabindex', active ? '0' : '-1');
        });

        renderTabContent(data);
        panel.setAttribute('aria-labelledby', 'diagnostic-tab-' + data.id);
        if (moveFocus) tabs[index].focus();
    }

    tabs.forEach(function(tab, index) {
        tab.addEventListener('click', function() { activateDiagnosticTab(index, false); });
        tab.addEventListener('keydown', function(event) {
            let nextIndex = index;
            if (event.key === 'ArrowDown' || event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
            else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
            else if (event.key === 'Home') nextIndex = 0;
            else if (event.key === 'End') nextIndex = tabs.length - 1;
            else return;
            event.preventDefault();
            activateDiagnosticTab(nextIndex, true);
        });
    });

    activateDiagnosticTab(0, false);
});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/testing/index.blade.php ENDPATH**/ ?>