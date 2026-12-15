(function () {
    if (window.kpuHomeMediaAdmin) return;
    window.kpuHomeMediaAdmin = true;
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.getElementById('mediaTabs');
        const blog = document.getElementById('mediaBlog');
        if (!tabs || !blog) return;
        const nextIndex = nodes => Math.max(-1, ...Array.from(nodes, node => Number(node.dataset.index))) + 1;
        let tabIndex = nextIndex(tabs.querySelectorAll('[data-media-tab]'));
        let sectionIndex = nextIndex(blog.querySelectorAll('[data-media-section]'));
        function setupSection(section) {
            section.mediaItemIndex = nextIndex(section.querySelectorAll('[data-media-item]'));
        }
        function rememberMetadata(section) {
            const type = section.querySelector('[data-media-type]').value;
            const panel = section.querySelector('[data-media-type-panel="' + type + '"]');
            section.querySelectorAll('[data-media-visible-meta]').forEach(input => {
                panel.querySelector('[data-media-meta="' + input.dataset.mediaVisibleMeta + '"]').value = input.value;
            });
        }
        function selectType(section, type) {
            rememberMetadata(section);
            section.querySelector('[data-media-type]').value = type;
            section.querySelectorAll('[data-media-type-button]').forEach(button => {
                const active = button.dataset.mediaTypeButton === type;
                button.classList.toggle('active', active);
                button.setAttribute('aria-selected', String(active));
            });
            section.querySelectorAll('[data-media-type-panel]').forEach(panel => {
                panel.hidden = panel.dataset.mediaTypePanel !== type;
                panel.disabled = panel.hidden;
                if (panel.hidden) panel.querySelectorAll('video').forEach(video => video.pause());
            });
            const panel = section.querySelector('[data-media-type-panel="' + type + '"]');
            section.querySelectorAll('[data-media-visible-meta]').forEach(input => {
                input.value = panel.querySelector('[data-media-meta="' + input.dataset.mediaVisibleMeta + '"]').value;
            });
        }
        blog.querySelectorAll('[data-media-section]').forEach(setupSection);
        blog.querySelector('form').addEventListener('submit', function (event) {
            blog.querySelectorAll('[data-media-section]').forEach(section => {
                rememberMetadata(section);
                // Hidden panels still submit their rows; hiding a panel must not delete its data.
                section.querySelectorAll('[data-media-type-panel]').forEach(panel => { panel.disabled = false; });
            });
            const invalid = this.querySelector('input:invalid, select:invalid, textarea:invalid');
            if (invalid) {
                event.preventDefault();
                const panel = invalid.closest('[data-media-type-panel]');
                if (panel) selectType(panel.closest('[data-media-section]'), panel.dataset.mediaTypePanel);
                blog.querySelectorAll('[data-media-type-panel]').forEach(panel => { panel.disabled = panel.hidden; });
                invalid.reportValidity();
            }
        });
        tabs.addEventListener('click', function (event) {
            if (event.target.closest('[data-media-add-tab]')) {
                tabs.querySelector('[data-media-tabs]').insertAdjacentHTML('beforeend', tabs.querySelector('template').innerHTML.replaceAll('__TAB__', String(tabIndex++)));
            }
            if (event.target.closest('[data-media-remove-tab]')) event.target.closest('[data-media-tab]').remove();
        });
        blog.addEventListener('click', function (event) {
            if (event.target.closest('[data-media-add-section]')) {
                const container = blog.querySelector('[data-media-sections]');
                container.insertAdjacentHTML('beforeend', blog.querySelector('[data-media-section-template]').innerHTML.replaceAll('__SECTION__', String(sectionIndex++)));
                setupSection(container.lastElementChild);
            }
            const section = event.target.closest('[data-media-section]');
            if (!section) return;
            if (event.target.closest('[data-media-remove-section]')) section.remove();
            if (event.target.closest('[data-media-remove-item]')) event.target.closest('[data-media-item]').remove();
            const typeButton = event.target.closest('[data-media-type-button]');
            if (typeButton) {
                selectType(section, typeButton.dataset.mediaTypeButton);
            }
            const add = event.target.closest('[data-media-add-item]');
            if (add) {
                const type = add.dataset.mediaAddItem;
                const template = blog.querySelector('[data-media-item-template="' + type + '"]');
                const html = template.innerHTML.replaceAll('__SECTION__', section.dataset.index).replaceAll('__ITEM__', String(section.mediaItemIndex++));
                add.closest('fieldset').querySelector('[data-media-items]').insertAdjacentHTML('beforeend', html);
            }
            if (event.target.closest('[data-media-remove-file]')) {
                const widget = event.target.closest('[data-media-upload]');
                const preview = widget.querySelector('[data-media-preview]');
                if (preview.tagName === 'VIDEO') preview.pause();
                if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
                preview.removeAttribute('src');
                preview.hidden = true;
                widget.querySelector('[data-media-file]').value = '';
                widget.querySelector('[data-media-remove-flag]').value = '1';
                event.target.closest('[data-media-remove-file]').hidden = true;
                const placeholder = widget.querySelector('[data-media-placeholder]');
                if (placeholder) placeholder.hidden = false;
            }
        });
        blog.addEventListener('change', function (event) {
            if (!event.target.matches('[data-media-file]') || !event.target.files[0]) return;
            const widget = event.target.closest('[data-media-upload]');
            const preview = widget.querySelector('[data-media-preview]');
            if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
            preview.dataset.objectUrl = URL.createObjectURL(event.target.files[0]);
            preview.src = preview.dataset.objectUrl;
            preview.hidden = false;
            widget.querySelector('[data-media-remove-flag]').value = '0';
            widget.querySelector('[data-media-remove-file]').hidden = false;
            const placeholder = widget.querySelector('[data-media-placeholder]');
            if (placeholder) placeholder.hidden = true;
        });
    });
})();
