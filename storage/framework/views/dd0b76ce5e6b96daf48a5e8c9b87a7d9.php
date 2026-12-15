<?php $__env->startSection('content'); ?>
    <style>
        html {
            scroll-behavior: smooth;
        }

        .service-section {
            scroll-margin-top: 120px;
            /* adjust based on navbar height */
        }
    </style>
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

        <?php echo $__env->make('frondend.partials.countup-items', ['countups' => $countups], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    
    

    <?php if($tabs->isNotEmpty()): ?>
        <?php
            $activeTab = $tabs->first();
        ?>
        <section class="icu-tabs-section">
            <div class="icu-tabs-container">
                <div class="icu-tabs-list" role="tablist" aria-label="ICU departments">
                    <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" class="icu-tab <?php echo e($index === 0 ? 'active' : ''); ?>"
                            id="icu-tab-<?php echo e($tab->id); ?>" role="tab"
                            aria-selected="<?php echo e($index === 0 ? 'true' : 'false'); ?>" aria-controls="icu-panel"
                            data-index="<?php echo e($index); ?>">
                            <?php echo e($tab->heading); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="icu-tab-content" id="icu-panel" role="tabpanel"
                    aria-labelledby="icu-tab-<?php echo e($activeTab->id); ?>" tabindex="0">
                    <div class="icu-content-heading justify-content-end"
                        <?php if(trim((string) $activeTab->bed_count) === ''): ?> style="display: none" <?php endif; ?>>
                        <span class="icu-bed-count" id="icu-beds"><?php echo e($activeTab->bed_count); ?></span>
                    </div>
                    <div id="icu-tab-body"><?php echo $activeTab->content; ?></div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if($accreditation && $accreditation->items->isNotEmpty()): ?>
        <section class="accreditations-section">
            <div class="container">
                <div class="accreditations-wrapper">
                    <div class="accreditations-intro">
                        <h2><?php echo e($accreditation->title); ?></h2>
                        <p><?php echo e($accreditation->description); ?></p>
                    </div>

                    <div class="accreditations-grid">
                        <?php $__currentLoopData = $accreditation->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="accreditation-card <?php echo e($item->card_theme); ?>">
                                <div class="accreditation-icon">
                                    <img src="<?php echo e(asset($item->icon)); ?>" alt="<?php echo e($item->title); ?>" width="32" height="32"
                                        style="object-fit:contain;">
                                </div>
                                <h3><?php echo e($item->title); ?></h3>
                                <p><?php echo e($item->description); ?></p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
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
        document.addEventListener('DOMContentLoaded', function() {
            const icuData = <?php echo json_encode($tabData, 15, 512) ?>;
            const tabs = document.querySelectorAll('.icu-tab');
            const panel = document.getElementById('icu-panel');
            const beds = document.getElementById('icu-beds');
            const body = document.getElementById('icu-tab-body');

            if (!tabs.length || !panel || !beds || !body) {
                return;
            }

            function renderIcuTabContent(content) {
                body.innerHTML = content || '';

                body.querySelectorAll('h1, h2').forEach(function(heading) {
                    const subheading = document.createElement('h3');
                    subheading.innerHTML = heading.innerHTML;

                    Array.from(heading.attributes).forEach(function(attribute) {
                        subheading.setAttribute(attribute.name, attribute.value);
                    });

                    heading.replaceWith(subheading);
                });

                body.querySelectorAll('p').forEach(function(paragraph) {
                    paragraph.classList.add('icu-description');
                });

                body.querySelectorAll('ul').forEach(function(list) {
                    list.classList.add('icu-features');
                });
            }

            function activateTab(index, moveFocus) {
                const item = icuData[index];
                if (!item) {
                    return;
                }

                tabs.forEach(function(tab, tabIndex) {
                    const isActive = tabIndex === index;
                    tab.classList.toggle('active', isActive);
                    tab.setAttribute('aria-selected', String(isActive));
                    tab.setAttribute('tabindex', isActive ? '0' : '-1');
                });

                const bedCount = item.bed_count ?? '';
                beds.textContent = bedCount;
                beds.parentElement.style.display = String(bedCount).trim() === '' ? 'none' : '';
                renderIcuTabContent(item.content);
                panel.setAttribute('aria-labelledby', 'icu-tab-' + item.id);

                if (moveFocus) {
                    tabs[index].focus();
                }
            }

            tabs.forEach(function(tab, index) {
                tab.addEventListener('click', function() {
                    activateTab(index, false);
                });

                tab.addEventListener('keydown', function(event) {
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/icu/index.blade.php ENDPATH**/ ?>