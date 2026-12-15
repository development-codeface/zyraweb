<?php $__env->startSection('content'); ?>
    <div class="top-space-15"></div>
    <section class="tj-page-header section-gap-x" data-bg-image="<?php echo e(asset($banner->image)); ?>">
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
                        <p class="desc"><?php echo e($banner->description); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if($tabs->isNotEmpty()): ?>
        <?php
            $activeTab = $tabs->first();
        ?>
        <section class="icu-tabs-section">
            <div class="icu-tabs-container">
                <div class="icu-tabs-list" role="tablist" aria-label="Medical tourism information">
                    <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" class="icu-tab <?php echo e($index === 0 ? 'active' : ''); ?>"
                            id="medical-turism-tab-<?php echo e($tab->id); ?>" role="tab"
                            aria-selected="<?php echo e($index === 0 ? 'true' : 'false'); ?>"
                            aria-controls="medical-turism-panel" data-index="<?php echo e($index); ?>">
                            <?php echo e($tab->heading); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="icu-tab-content" id="medical-turism-panel" role="tabpanel"
                    aria-labelledby="medical-turism-tab-<?php echo e($activeTab->id); ?>" tabindex="0">
                    <div class="icu-content-heading justify-content-end"
                        <?php if(trim((string) $activeTab->bed_count) === ''): ?> style="display: none" <?php endif; ?>>
                        <span class="icu-bed-count" id="medical-turism-beds"><?php echo e($activeTab->bed_count); ?></span>
                    </div>
                    <div id="medical-turism-tab-body"><?php echo $activeTab->content; ?></div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if($content): ?>
        <section class="why-choose-india-section">
            <div class="container">
                <div class="why-india-header">
                    <h2><?php echo e($content->title); ?></h2>
                    <p><?php echo e($content->sub_title); ?></p>
                </div>

                <div class="why-india-grid">
                    <?php $__currentLoopData = $content->subContents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subContent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="why-india-card">
                            <div class="why-india-icon">
                                <?php if(str_contains((string) $subContent->icon, '<svg')): ?>
                                    <?php echo $subContent->icon; ?>

                                <?php elseif($subContent->icon): ?>
                                    <i class="<?php echo e($subContent->icon); ?>" aria-hidden="true"></i>
                                <?php endif; ?>
                            </div>
                            <h3><?php echo e($subContent->heading); ?></h3>
                            <p><?php echo e($subContent->description); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if($trip): ?>
        <section class="medical-journey-section">
            <div class="container medical-iner">
                <div class="medical-journey-header">
                    <h2><?php echo e($trip->title); ?></h2>
                    <p><?php echo e($trip->sub_title); ?></p>
                </div>

                <div class="steps-grid hspt-intr">
                    <?php $__currentLoopData = $trip->contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $tripContent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="step-card">
                            <div class="step-number">
                                <div class="step-orde">
                                    <div class="number"><?php echo e(sprintf('%02d', $index + 1)); ?></div>
                                    <div class="step-icon">
                                        <?php if(str_contains((string) $tripContent->icon, '<svg')): ?>
                                            <?php echo $tripContent->icon; ?>

                                        <?php elseif($tripContent->icon): ?>
                                            <img src="<?php echo e(asset($tripContent->icon)); ?>" alt="" style="display:block; width:100%; height:100%;">
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="step-detai">
                                    <h3><?php echo e($tripContent->heading); ?></h3>
                                    <p><?php echo e($tripContent->description); ?></p>
                                </div>
                            </div>

                            <div class="step-content">
                                <?php if($tripContent->subcontents->count()): ?>
                                    <ul class="step-features">
                                        <?php $__currentLoopData = $tripContent->subcontents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subContent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li>
                                                <span class="feature-check" aria-hidden="true">
                                                    <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M3 8L6.2 11L13 4" stroke="currentColor" stroke-width="1.8"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </span>
                                                <span><?php echo e($subContent->text); ?></span>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if($support): ?>
        <?php
            $supportCallNumber = preg_replace('/\D+/', '', (string) $support->call_number);
            $supportWhatsappNumber = preg_replace('/\D+/', '', (string) $support->whatsapp_number);
        ?>
        <section class="international-support-banner"
            <?php if($support->background_image): ?> style="background-image: url('<?php echo e(asset($support->background_image)); ?>');" <?php endif; ?>>
            <div class="support-overlay"></div>
            <div class="support-content">
                <h2><?php echo e($support->title); ?></h2>
                <p><?php echo e($support->description); ?></p>
                <div class="support-buttons">
                    <a href="tel:<?php echo e($supportCallNumber); ?>" class="support-btn call-btn">
                        <?php echo e($support->call_button_text); ?>

                    </a>
                    <a href="https://wa.me/<?php echo e($supportWhatsappNumber); ?>" class="support-btn whatsapp-btn"
                        target="_blank" rel="noopener noreferrer">
                        <?php echo e($support->whatsapp_button_text); ?>

                    </a>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <script>
        document.querySelectorAll('.scroll-link').forEach(link => {
            link.addEventListener('click', function(event) {
                event.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));

                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 120,
                        behavior: 'smooth'
                    });
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const tabData = <?php echo json_encode($tabData, 15, 512) ?>;
            const tabs = document.querySelectorAll('.icu-tab');
            const panel = document.getElementById('medical-turism-panel');
            const beds = document.getElementById('medical-turism-beds');
            const body = document.getElementById('medical-turism-tab-body');

            if (!tabs.length || !panel || !beds || !body) {
                return;
            }

            function renderTabContent(content) {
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
                const item = tabData[index];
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
                renderTabContent(item.content);
                panel.setAttribute('aria-labelledby', 'medical-turism-tab-' + item.id);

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

<?php echo $__env->make('frondend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/frondend/medical-turism/index.blade.php ENDPATH**/ ?>