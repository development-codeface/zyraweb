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

 



<?php if($operation && $operation->stats->isNotEmpty()): ?>
<section class="ot-overview-section">
    <div class="container">
        <div class="ot-overview-header">
            <h2><?php echo e($operation->title); ?></h2>
            <p><?php echo e($operation->description); ?></p>
        </div>

        <div class="ot-statistics">
            <?php $__currentLoopData = $operation->stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="ot-stat-card">
                    <h3><?php echo e($stat->value); ?></h3>
                    <p><?php echo nl2br(e($stat->label)); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if($tabSection && $tabs->isNotEmpty()): ?>
<section class="speciality-ot-section">
    <div class="container">
        <h2 class="speciality-ot-main-title"><?php echo e($tabSection->title); ?></h2>

        <div class="speciality-ot-layout">
            <div class="ot-tabs" role="tablist" aria-label="Speciality operation theatre suites">
                <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" class="ot-tab <?php echo e($index === 0 ? 'active' : ''); ?>" role="tab"
                        id="ot-tab-<?php echo e($tab->id); ?>" aria-selected="<?php echo e($index === 0 ? 'true' : 'false'); ?>"
                        aria-controls="ot-panel" data-index="<?php echo e($index); ?>">
                        <?php echo e($tab->heading); ?>

                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <?php
                $activeTab = $tabs->first();
            ?>
            <div class="ot-tab-content" id="ot-panel" role="tabpanel"
                aria-labelledby="ot-tab-<?php echo e($activeTab->id); ?>" tabindex="0">
                <?php echo $activeTab->content; ?>

            </div>
        </div>
    </div>
</section>
<?php endif; ?>




<script>
document.addEventListener('DOMContentLoaded', function () {
    const suites = <?php echo json_encode($tabData, 15, 512) ?>;
    const tabs = document.querySelectorAll('.ot-tab');
    const panel = document.getElementById('ot-panel');
    const body = panel;

    if (!tabs.length || !panel || !body) return;

    function renderOtTabContent(content) {
        body.innerHTML = content;

        body.querySelectorAll('h1, h2').forEach(function(heading) {
            const subheading = document.createElement('h3');
            subheading.innerHTML = heading.innerHTML;

            Array.from(heading.attributes).forEach(function(attribute) {
                subheading.setAttribute(attribute.name, attribute.value);
            });

            heading.replaceWith(subheading);
        });

        body.querySelectorAll('ul').forEach(function(list) {
            list.classList.add('ot-spec-list');
        });
    }

    function activateTab(index, moveFocus) {
        const suite = suites[index];
        if (!suite) return;

        tabs.forEach(function(tab, tabIndex) {
            const active = tabIndex === index;
            tab.classList.toggle('active', active);
            tab.setAttribute('aria-selected', String(active));
            tab.setAttribute('tabindex', active ? '0' : '-1');
        });

        renderOtTabContent(suite.content);
        panel.setAttribute('aria-labelledby', 'ot-tab-' + suite.id);

        if (moveFocus) {
            tabs[index].focus();
        }
    }

    tabs.forEach(function(tab, index) {
        tab.addEventListener('click', function () {
            activateTab(index, false);
        });

        tab.addEventListener('keydown', function (event) {
            let nextIndex = index;

            if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
                nextIndex = (index + 1) % tabs.length;
            } else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
                nextIndex = (index - 1 + tabs.length) % tabs.length;
            } else if (event.key === 'Home') {
                nextIndex = 0;
            } else if (event.key === 'End') {
                nextIndex = tabs.length - 1;
            } else {
                return;
            }

            event.preventDefault();
            activateTab(nextIndex, true);
        });
    });

    activateTab(0, false);
});
</script>
    <script>
        document.querySelectorAll('.scroll-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                const target = document.querySelector(this.getAttribute('href'));

                window.scrollTo({
                    top: target.offsetTop - 120,
                    behavior: 'smooth'
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/hospital_ot/index.blade.php ENDPATH**/ ?>