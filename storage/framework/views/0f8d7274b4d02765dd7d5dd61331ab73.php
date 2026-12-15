<?php $__env->startSection('content'); ?>
    <div class="top-space-15"></div>


    <section class="tj-page-header section-gap-x insurence-page" data-bg-image="<?php echo e(asset($banner->image)); ?>">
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




<?php if($tabSection && $tabs->isNotEmpty()): ?>
<section class="rehab-section">
    <div class="container">
        <div class="rehab-heading">
            <h2><?php echo e($tabSection->title); ?></h2>
            <p><?php echo nl2br(e($tabSection->description)); ?></p>
        </div>

        <div class="rehab-content">
            <div class="rehab-tabs">
                <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button class="rehab-tab <?php echo e($index === 0 ? 'active' : ''); ?>" data-tab="rehab-panel-<?php echo e($tab->id); ?>">
                        <?php echo e($tab->heading); ?>

                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="rehab-details">
                <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rehab-panel <?php echo e($index === 0 ? 'active' : ''); ?>" id="rehab-panel-<?php echo e($tab->id); ?>">
                        <?php echo $tab->content; ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if($operation && $operation->items->isNotEmpty()): ?>
<section class="rehab-tech-section">
    <div class="container">
        <div class="rehab-heading">
            <h2><?php echo e($operation->title); ?></h2>
            <p><?php echo nl2br(e($operation->description)); ?></p>
        </div>

        <div class="rehab-tech-grid">
            <?php $__currentLoopData = $operation->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="rehab-tech-card">
                    <h3><?php echo e($item->title); ?></h3>
                    <p><?php echo nl2br(e($item->description)); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

	
	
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
	
	<script>
/* ============================
   REHABILITATION TAB FUNCTION
============================= */
document.querySelectorAll(".rehab-section").forEach(function (section) {

    const tabs = section.querySelectorAll(".rehab-tab");
    const panels = section.querySelectorAll(".rehab-panel");

    tabs.forEach(function (tab) {
        tab.addEventListener("click", function () {

            const targetId = tab.getAttribute("data-tab");
            const targetPanel = section.querySelector("#" + targetId);

            if (!targetPanel) return;

            tabs.forEach(function (item) {
                item.classList.remove("active");
                item.setAttribute("aria-selected", "false");
            });

            panels.forEach(function (panel) {
                panel.classList.remove("active");
            });

            tab.classList.add("active");
            tab.setAttribute("aria-selected", "true");
            targetPanel.classList.add("active");
        });
    });

    tabs.forEach(function (tab) {
        tab.setAttribute("role", "tab");
        tab.setAttribute(
            "aria-selected",
            tab.classList.contains("active") ? "true" : "false"
        );
    });

    panels.forEach(function (panel) {
        panel.setAttribute("role", "tabpanel");
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/rehab/index.blade.php ENDPATH**/ ?>