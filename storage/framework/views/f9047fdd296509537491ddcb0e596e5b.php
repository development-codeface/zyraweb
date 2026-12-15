<div class="tab-pane fade js-seo-tab-pane <?php echo e(old('active_tab') == 'seoSection' ? 'show active' : ''); ?>"
    id="seoSection" role="tabpanel">
    <div class="editor-section-head cms-section-head">
        <span class="editor-section-kicker">SEO</span>
        <h1 class="editor-section-title">SEO Setup</h1>
    </div>
    <form class="cms-builder-form-shell cms-builder-seo-shell" method="POST"
        action="<?php echo e(route('admin.pages.seo.update', $pageId)); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="active_tab" value="seoSection">
        <input type="hidden" name="existing_seo_image" value="<?php echo e(old('existing_seo_image', $seo?->image)); ?>">

        <?php echo $__env->make('admin.blog.partials.seo-fields', ['seo' => $seo], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="form-group mt-3">
            <button class="btn btn-success" type="submit">
                <?php echo e(trans('global.save')); ?> SEO
            </button>
        </div>
    </form>
</div>

<script>
    (function() {
        const seoPane = document.getElementById('seoSection');

        if (!seoPane) {
            return;
        }

        const tabContents = Array.from(document.querySelectorAll('.tab-content'));
        const tabContent = tabContents.reverse().find(function(content) {
            return content.compareDocumentPosition(seoPane) & Node.DOCUMENT_POSITION_FOLLOWING;
        }) || document.querySelector('.tab-content');
        const tabMenu = document.querySelector('[role="tablist"].list-group');

        if (tabContent && seoPane.parentElement !== tabContent) {
            tabContent.appendChild(seoPane);
        }

        if (tabMenu && !tabMenu.querySelector('a[href="#seoSection"]')) {
            const firstLink = tabMenu.querySelector('a');
            const builderMenu = tabMenu.id === 'aboutMenu' || tabMenu.id === 'icuMenu' ||
                !!tabMenu.closest('.card')?.querySelector('input[name="active_tab"]');
            const nextCount = String(tabMenu.querySelectorAll('a[href^="#"]').length + 1).padStart(2, '0');
            const link = document.createElement('a');
            link.className = 'list-group-item list-group-item-action';
            link.href = '#seoSection';
            link.setAttribute('role', 'tab');
            link.setAttribute('data-toggle', 'tab');
            link.setAttribute('data-bs-toggle', 'tab');

            if (builderMenu || (firstLink && firstLink.classList.contains('about-nav-item'))) {
                link.classList.add('about-nav-item');
                link.innerHTML = '<span class="about-nav-count">' + nextCount +
                    '</span><span class="about-nav-copy"><strong>SEO Setup</strong><small>Search metadata</small></span>';
            } else {
                link.textContent = 'SEO Setup';
            }

            if (seoPane.classList.contains('active')) {
                tabMenu.querySelectorAll('a').forEach(function(item) {
                    item.classList.remove('active');
                });
                link.classList.add('active');
            }

            tabMenu.appendChild(link);
        }

        if (seoPane.classList.contains('active') && tabContent) {
            tabContent.querySelectorAll('.tab-pane').forEach(function(pane) {
                if (pane !== seoPane) {
                    pane.classList.remove('show', 'active');
                }
            });
        }
    })();
</script>
<?php echo $__env->make('admin.partials.additional-sections', ['pageId' => $pageId], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/partials/seo-form.blade.php ENDPATH**/ ?>