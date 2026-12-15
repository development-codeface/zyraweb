<style>
    .cms-builder-card {
        border: 0;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 24px 70px rgba(7, 53, 60, 0.12);
        background: linear-gradient(180deg, #eef8f7 0%, #ffffff 22%);
    }

    .cms-builder-card .card-header,
    .cms-builder-header {
        padding: 1.35rem 1.75rem;
        border: 0;
        background:
            radial-gradient(circle at top right, rgba(255, 255, 255, 0.26), transparent 24%),
            linear-gradient(135deg, #0b4f5b 0%, #0e6d64 52%, #18a07f 100%);
    }

    .cms-builder-card .card-header p,
    .cms-builder-header p {
        margin: 0;
        color: #ffffff;
        font-size: 1.1rem;
        font-weight: 700;
        letter-spacing: 0.01em;
    }

    .cms-builder-card .card-body,
    .cms-builder-body {
        padding: 1.75rem;
    }

    .cms-builder-card .about-editor-layout,
    .cms-builder-layout {
        align-items: flex-start;
    }

    .cms-builder-card .about-sidebar-col,
    .cms-builder-sidebar {
        align-self: flex-start;
        margin-bottom: 1.5rem;
    }

    .cms-builder-card .about-panel-col,
    .cms-builder-panel {
        margin-bottom: 1.5rem;
    }

    .cms-builder-card #aboutMenu,
    .cms-builder-card #icuMenu,
    .cms-builder-card .cms-builder-menu {
        position: sticky;
        top: 20px;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        padding: 1rem;
        border: 1px solid rgba(14, 109, 100, 0.12);
        border-radius: 24px;
        background: linear-gradient(180deg, #f7fcfb 0%, #eef7f6 100%);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
    }

    .cms-builder-card #aboutMenu .list-group-item,
    .cms-builder-card #icuMenu .list-group-item,
    .cms-builder-card .cms-builder-menu .list-group-item {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        min-height: 76px;
        padding: 1rem 1rem 1rem 0.95rem;
        border: 1px solid transparent;
        border-radius: 18px;
        background: #ffffff;
        color: #24474d;
        box-shadow: 0 14px 32px rgba(9, 42, 49, 0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease,
            background 0.2s ease, color 0.2s ease;
    }

    .cms-builder-card #aboutMenu .list-group-item + .list-group-item,
    .cms-builder-card #icuMenu .list-group-item + .list-group-item,
    .cms-builder-card .cms-builder-menu .list-group-item + .list-group-item {
        margin-top: 0;
    }

    .cms-builder-card #aboutMenu .list-group-item:hover,
    .cms-builder-card #icuMenu .list-group-item:hover,
    .cms-builder-card .cms-builder-menu .list-group-item:hover {
        transform: translateY(-1px);
        border-color: rgba(24, 160, 127, 0.25);
        box-shadow: 0 18px 36px rgba(9, 42, 49, 0.1);
    }

    .cms-builder-card #aboutMenu .list-group-item.active,
    .cms-builder-card #icuMenu .list-group-item.active,
    .cms-builder-card .cms-builder-menu .list-group-item.active {
        border-color: transparent;
        background: linear-gradient(135deg, #0b4f5b 0%, #0f7b6b 58%, #18a07f 100%);
        color: #ffffff;
        box-shadow: 0 22px 40px rgba(11, 79, 91, 0.28);
    }

    .cms-builder-card .about-nav-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 14px;
        background: rgba(11, 79, 91, 0.08);
        color: #0b4f5b;
        font-size: 0.9rem;
        font-weight: 800;
    }

    .cms-builder-card .list-group-item.active .about-nav-count {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
    }

    .cms-builder-card .about-nav-copy {
        display: flex;
        flex-direction: column;
        gap: 0.18rem;
    }

    .cms-builder-card .about-nav-copy strong {
        font-size: 0.98rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .cms-builder-card .about-nav-copy small {
        font-size: 0.78rem;
        color: #6d878b;
        line-height: 1.35;
    }

    .cms-builder-card .list-group-item.active .about-nav-copy small {
        color: rgba(255, 255, 255, 0.82);
    }

    .cms-builder-card .about-tab-content {
        min-height: 100%;
    }

    .cms-builder-card .about-tab-pane,
    .cms-builder-card .cms-builder-pane {
        padding: 0.15rem 0;
    }

    .cms-builder-card .editor-section-head,
    .cms-builder-card .cms-section-head {
        margin-bottom: 1.35rem;
    }

    .cms-builder-card .editor-section-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        background: rgba(24, 160, 127, 0.1);
        color: #0f7b6b;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .cms-builder-card .editor-section-title {
        margin: 1rem 0 0.45rem;
        color: #16393f;
        font-size: 1.8rem;
        font-weight: 800;
        line-height: 1.2;
    }

    .cms-builder-card .editor-section-copy {
        max-width: 780px;
        margin: 0;
        color: #607b80;
        font-size: 0.98rem;
        line-height: 1.7;
    }

    .cms-builder-card hr {
        display: none;
    }

    .cms-builder-card .section-item {
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        background: transparent !important;
    }

    .cms-builder-card .cms-builder-form-shell,
    .cms-builder-card .cms-builder-seo-shell,
    .cms-builder-card .tab-pane > .row > .col-md-12 > form {
        padding: 1.6rem;
        border: 1px solid rgba(15, 77, 87, 0.1);
        border-radius: 24px;
        background: linear-gradient(180deg, #ffffff 0%, #fbfefe 100%);
        box-shadow: 0 18px 44px rgba(10, 49, 56, 0.08);
    }

    .cms-builder-card .form-group {
        margin-bottom: 1.15rem;
    }

    .cms-builder-card label {
        margin-bottom: 0.55rem;
        color: #16393f;
        font-size: 0.94rem;
        font-weight: 700;
    }

    .cms-builder-card .help-block {
        margin-top: 0.35rem;
        color: #6e888c;
        font-size: 0.8rem;
    }

    .cms-builder-card .form-control,
    .cms-builder-card .custom-select,
    .cms-builder-card .select2-selection,
    .cms-builder-card textarea {
        min-height: 52px;
        border: 1px solid rgba(13, 88, 97, 0.15);
        border-radius: 18px;
        background: #fbfffe;
        color: #16393f;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.82);
    }

    .cms-builder-card textarea.form-control {
        min-height: 140px;
        padding-top: 0.9rem;
    }

    .cms-builder-card .form-control:focus,
    .cms-builder-card .custom-select:focus,
    .cms-builder-card textarea:focus {
        border-color: rgba(24, 160, 127, 0.38);
        box-shadow: 0 0 0 0.18rem rgba(24, 160, 127, 0.12);
    }

    .cms-builder-card .image-box {
        border: 1px dashed rgba(24, 160, 127, 0.35);
        border-radius: 22px;
        background: linear-gradient(180deg, #f8fdfd 0%, #eef7f6 100%);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85);
    }

    .cms-builder-card .feature-row,
    .cms-builder-card .home-feature-row,
    .cms-builder-card .spaciality-feature-row {
        padding: 1.15rem !important;
        border: 1px solid rgba(13, 88, 97, 0.12) !important;
        border-radius: 22px !important;
        background: linear-gradient(180deg, #fbfffe 0%, #f5fbfa 100%) !important;
        box-shadow: 0 14px 30px rgba(10, 49, 56, 0.06);
    }

    .cms-builder-card .btn-success,
    .cms-builder-card .btn-primary {
        border: 0;
        border-radius: 16px;
        padding: 0.85rem 1.7rem;
        font-weight: 700;
        letter-spacing: 0.01em;
        box-shadow: 0 18px 34px rgba(11, 79, 91, 0.18);
    }

    .cms-builder-card .btn-success {
        background: linear-gradient(135deg, #0b4f5b 0%, #0f7b6b 58%, #18a07f 100%);
    }

    .cms-builder-card .btn-primary {
        background: linear-gradient(135deg, #0d5e6a 0%, #14907c 100%);
    }

    .cms-builder-card .btn-danger {
        border-radius: 14px;
    }

    .cms-builder-card .alert {
        border-radius: 18px;
    }

    @media (max-width: 991.98px) {
        .cms-builder-card .card-body,
        .cms-builder-body {
            padding: 1.25rem;
        }

        .cms-builder-card #aboutMenu,
        .cms-builder-card #icuMenu,
        .cms-builder-card .cms-builder-menu {
            position: static;
        }
    }

    @media (max-width: 767.98px) {
        .cms-builder-card .editor-section-title {
            font-size: 1.45rem;
        }

        .cms-builder-card .btn-success,
        .cms-builder-card .btn-primary,
        .cms-builder-card .btn-danger {
            width: 100%;
        }

        .cms-builder-card .image-box {
            max-width: 100%;
        }
    }
</style>

<script>
    (function() {
        function normalizeText(value) {
            return (value || '').replace(/\s+/g, ' ').trim();
        }

        function padCount(index) {
            return String(index).padStart(2, '0');
        }

        function isBuilderCard(card) {
            return !!card &&
                !card.classList.contains('about-editor-card') &&
                !!card.querySelector('.list-group[role="tablist"] a[href^="#"]') &&
                !!card.querySelector('input[name="active_tab"]');
        }

        function buildNavItem(link, pane, index) {
            link.classList.add('about-nav-item');

            if (link.querySelector('.about-nav-count')) {
                return;
            }

            const label = normalizeText(link.textContent) || ('Section ' + padCount(index + 1));
            const paneHeading = pane ? normalizeText((pane.querySelector('h1, h2, .section-title, .editor-section-title') || {})
                .textContent) : '';

            const count = document.createElement('span');
            count.className = 'about-nav-count';
            count.textContent = padCount(index + 1);

            const copy = document.createElement('span');
            copy.className = 'about-nav-copy';

            const title = document.createElement('strong');
            title.textContent = label;
            copy.appendChild(title);

            if (paneHeading && paneHeading.toLowerCase() !== label.toLowerCase()) {
                const meta = document.createElement('small');
                meta.textContent = paneHeading;
                copy.appendChild(meta);
            }

            link.textContent = '';
            link.appendChild(count);
            link.appendChild(copy);
        }

        function buildSectionHead(pane, index) {
            if (!pane || pane.querySelector('.cms-section-head')) {
                return;
            }

            const heading = pane.querySelector('h1, h2, .section-title, .editor-section-title');

            if (!heading) {
                return;
            }

            const parent = heading.parentElement;

            if (!parent) {
                return;
            }

            const existingHead = heading.closest('.editor-section-head');
            if (existingHead) {
                heading.classList.add('editor-section-title');
                const existingKicker = existingHead.querySelector('.editor-section-kicker');
                if (!existingKicker) {
                    const kicker = document.createElement('span');
                    kicker.className = 'editor-section-kicker';
                    kicker.textContent = 'Section ' + padCount(index + 1);
                    existingHead.insertBefore(kicker, existingHead.firstChild);
                }
                return;
            }

            const hr = heading.nextElementSibling && heading.nextElementSibling.tagName === 'HR'
                ? heading.nextElementSibling
                : null;

            const sectionHead = document.createElement('div');
            sectionHead.className = 'editor-section-head cms-section-head';

            const kicker = document.createElement('span');
            kicker.className = 'editor-section-kicker';
            kicker.textContent = 'Section ' + padCount(index + 1);

            parent.insertBefore(sectionHead, heading);
            sectionHead.appendChild(kicker);
            heading.classList.add('editor-section-title');
            sectionHead.appendChild(heading);

            if (hr) {
                hr.remove();
            }
        }

        function enhancePrimaryForm(pane) {
            if (!pane) {
                return;
            }

            const primaryForm = pane.querySelector('form');

            if (primaryForm && !primaryForm.classList.contains('about-form-shell')) {
                primaryForm.classList.add('cms-builder-form-shell');
            }
        }

        function markBuilderReady() {
            if (document.body) {
                document.body.classList.add('cms-builder-ready');
            }
        }

        function initCmsBuilderTheme() {
            const cards = Array.from(document.querySelectorAll('.card')).filter(isBuilderCard);

            cards.forEach(function(card) {
                if (card.dataset.cmsBuilderEnhanced === 'true') {
                    return;
                }

                card.dataset.cmsBuilderEnhanced = 'true';

                const menu = card.querySelector('.list-group[role="tablist"]');
                const tabContent = card.querySelector('.tab-content');
                const menuColumn = menu ? menu.closest('[class*="col-"]') : null;
                const panelColumn = tabContent ? tabContent.closest('[class*="col-"]') : null;
                const layoutRow = menuColumn ? menuColumn.parentElement : null;
                const header = card.querySelector(':scope > .card-header');
                const body = card.querySelector(':scope > .card-body');

                card.classList.add('cms-builder-card');

                if (header) {
                    header.classList.add('cms-builder-header');
                }

                if (body) {
                    body.classList.add('cms-builder-body');
                }

                if (layoutRow) {
                    layoutRow.classList.add('about-editor-layout', 'cms-builder-layout');
                }

                if (menuColumn) {
                    menuColumn.classList.add('about-sidebar-col', 'cms-builder-sidebar');
                }

                if (panelColumn) {
                    panelColumn.classList.add('about-panel-col', 'cms-builder-panel');
                }

                if (menu) {
                    menu.classList.add('cms-builder-menu');
                }

                if (tabContent) {
                    tabContent.classList.add('about-tab-content');
                }

                const links = menu ? Array.from(menu.querySelectorAll('a[href^="#"]')) : [];

                links.forEach(function(link, index) {
                    const target = link.getAttribute('href');
                    const pane = target ? card.querySelector(target) : null;
                    buildNavItem(link, pane, index);

                    if (pane) {
                        pane.classList.add('about-tab-pane', 'cms-builder-pane');
                        buildSectionHead(pane, index);
                        enhancePrimaryForm(pane);
                    }
                });
            });

            markBuilderReady();
        }

        initCmsBuilderTheme();

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCmsBuilderTheme);
        }
    })();
</script>

<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/partials/cms-builder-theme.blade.php ENDPATH**/ ?>