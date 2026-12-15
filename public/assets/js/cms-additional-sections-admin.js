(function () {
    'use strict';
    const panes = Array.from(document.querySelectorAll('[data-additional-pane]'));
    const seo = document.getElementById('seoSection');
    const content = (seo && seo.closest('.tab-content')) || document.querySelector('.tab-content');
    const menu = document.querySelector('[role="tablist"].list-group');
    if (menu) menu.addEventListener('click', function (event) {
        const link = event.target.closest('a,button');
        if (!link || (link.getAttribute('href') || '').startsWith('#additional-')) return;
        menu.querySelectorAll('a[href^="#additional-"]').forEach(function (item) { item.classList.remove('active'); });
        panes.forEach(function (pane) { pane.classList.remove('active', 'show'); });
    }, true);
    panes.forEach(function (pane) {
        if (!content || !menu) {
            pane.classList.add('cms-additional-standalone');
            return;
        }
        content.appendChild(pane);
        const link = document.createElement('a');
        link.className = 'list-group-item list-group-item-action';
        link.href = '#' + pane.id;
        link.setAttribute('role', 'tab');
        link.setAttribute('data-toggle', 'tab');
        link.setAttribute('data-bs-toggle', 'tab');
        const first = menu.querySelector('a,button');
        if (first && (first.classList.contains('about-nav-item') || first.querySelector('.about-nav-count'))) {
            link.classList.add('about-nav-item');
            const number = document.createElement('span');
            number.className = 'about-nav-count';
            number.textContent = String(menu.querySelectorAll('a,button').length + 1).padStart(2, '0');
            const copy = document.createElement('span');
            copy.className = 'about-nav-copy';
            const title = document.createElement('strong');
            title.textContent = pane.dataset.label;
            copy.appendChild(title);
            link.append(number, copy);
        } else {
            link.textContent = pane.dataset.label;
        }
        function activate() {
            pane.querySelector('input[name="active_tab"]').value = pane.id;
            if (window.history && window.history.replaceState) {
                window.history.replaceState(null, '', '#' + pane.id);
            }
            menu.querySelectorAll('a,button').forEach(function (item) {
                item.classList.toggle('active', item === link);
                item.setAttribute('aria-selected', item === link ? 'true' : 'false');
            });
            Array.from(content.children).forEach(function (item) {
                if (item.classList.contains('tab-pane')) {
                    item.classList.toggle('active', item === pane);
                    item.classList.toggle('show', item === pane);
                }
            });
        }
        link.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopImmediatePropagation();
            activate();
        }, true);
        const seoLink = menu.querySelector('a[href="#seoSection"],button[data-tab-target="seoSection"]');
        menu.insertBefore(link, seoLink);
        if (pane.classList.contains('active')) activate();
    });
    if (menu && content && seo) {
        content.appendChild(seo);
        menu.querySelectorAll('a[href^="#"],button[data-tab-target]').forEach(function (link, index) {
            const number = link.querySelector('.about-nav-count,.blog-step');
            if (number) number.textContent = String(index + 1).padStart(2, '0');
        });
        const seoNumber = seo.querySelector('.blog-panel-heading .blog-step');
        if (seoNumber) seoNumber.textContent = String(menu.querySelectorAll('a[href^="#"],button[data-tab-target]').length).padStart(2, '0');
    }

    function initialize() {
        const editors = new Map();
        function enhance(scope) {
            scope.querySelectorAll('[data-additional-editor]').forEach(function (field) {
                if (field.dataset.editorStarted || typeof ClassicEditor === 'undefined') return;
                field.dataset.editorStarted = '1';
                ClassicEditor.create(field, {
                    toolbar: field.dataset.additionalEditor === 'title'
                        ? ['bold', 'italic', 'link', 'undo', 'redo']
                        : ['heading', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo']
                }).then(function (editor) {
                    if (!field.isConnected) { editor.destroy(); return; }
                    editors.set(field, editor);
                    editor.model.document.on('change:data', function () { field.value = editor.getData(); });
                }).catch(function () { delete field.dataset.editorStarted; });
            });
        }
        panes.forEach(function (pane) {
            const form = pane.querySelector('[data-additional-form]');
            const rows = form.querySelector('[data-additional-rows]');
            let nextIndex = Math.max(-1, ...Array.from(rows.querySelectorAll('textarea[name]')).map(function (field) {
                return Number(field.name.match(/items\[(\d+)\]/)[1]);
            })) + 1;
            enhance(form);
            form.querySelector('[data-additional-add]').addEventListener('click', function () {
                const template = form.querySelector('[data-additional-template]').innerHTML.replace(/__INDEX__/g, String(nextIndex++));
                rows.insertAdjacentHTML('beforeend', template);
                enhance(rows.lastElementChild);
            });
            form.addEventListener('click', function (event) {
                const button = event.target.closest('[data-additional-remove]');
                if (!button) return;
                const row = button.closest('[data-additional-row]');
                row.querySelectorAll('[data-additional-editor]').forEach(function (field) {
                    const editor = editors.get(field);
                    if (editor) { editors.delete(field); editor.destroy(); }
                });
                row.remove();
            });
            form.addEventListener('submit', function () {
                form.querySelector('input[name="active_tab"]').value = pane.id;
                editors.forEach(function (editor, field) { if (form.contains(field)) field.value = editor.getData(); });
            });
            let previewUrl;
            const imageInput = form.querySelector('[data-additional-image]');
            const image = form.querySelector('[data-additional-preview]');
            const placeholder = form.querySelector('[data-additional-image-placeholder]');
            const removeImage = form.querySelector('[data-additional-image-remove]');
            const removeFlag = form.querySelector('[data-additional-image-remove-flag]');
            form.querySelector('[data-additional-image-trigger]').addEventListener('click', function () {
                imageInput.click();
            });
            imageInput.addEventListener('change', function (event) {
                if (!event.target.files[0]) return;
                if (previewUrl) URL.revokeObjectURL(previewUrl);
                previewUrl = URL.createObjectURL(event.target.files[0]);
                image.src = previewUrl;
                image.hidden = false;
                placeholder.hidden = true;
                removeImage.hidden = false;
                removeFlag.value = '0';
            });
            removeImage.addEventListener('click', function () {
                if (previewUrl) { URL.revokeObjectURL(previewUrl); previewUrl = null; }
                imageInput.value = '';
                image.removeAttribute('src');
                image.hidden = true;
                placeholder.hidden = false;
                removeImage.hidden = true;
                removeFlag.value = '1';
            });
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize, { once: true });
    else initialize();
})();
