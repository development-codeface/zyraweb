(function () {
    'use strict';

    const config = document.getElementById('cms-form-field-settings');
    if (!config) return;
    const settings = JSON.parse(config.textContent);
    const mainText = name => !name.startsWith('seo_') && /(^|[._])(titles?|sub_?titles?|headings?)([._]|$)/i.test(name.replace(/\[/g, '.').replace(/\]/g, ''));
    const imageInputs = 'input[type="file"]';

    function imagePath(source) {
        if (!source || /^(blob:|data:)/.test(source)) return '';
        try {
            const url = new URL(source, document.baseURI);
            const base = new URL(settings.assetBase, document.baseURI);
            if (url.origin !== base.origin || !url.pathname.startsWith(base.pathname)) return '';
            return decodeURIComponent(url.pathname.slice(base.pathname.length));
        } catch (_) {
            return '';
        }
    }

    function removalFlag(form, path) {
        if (!path) return;
        const flags = Array.from(form.querySelectorAll('input[name="_cms_remove_images[]"]'));
        if (flags.some(flag => flag.value === path)) return;
        const flag = document.createElement('input');
        flag.type = 'hidden';
        flag.name = '_cms_remove_images[]';
        flag.value = path;
        form.appendChild(flag);
    }

    function prepareImage(input) {
        if (input.dataset.cmsImageReady || !input.form || /video|pdf|document/i.test(input.accept + ' ' + input.name)) return;
        input.dataset.cmsImageReady = '1';
        const group = input.closest('[data-blog-upload], [data-media-upload], .form-group') || input.parentElement;
        // These upload widgets already include their own removal control and save flag.
        if (group.querySelector('[data-additional-image-remove], [data-media-remove-file], [data-image-remove]')) return;
        const preview = group.querySelector('.image-box img, .image-preview, img');
        const currentLink = group.querySelector('a[href]');
        const savedImage = imagePath(preview?.getAttribute('src') || currentLink?.getAttribute('href'));
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-danger btn-sm mt-2';
        button.textContent = 'Remove Image';
        button.setAttribute('aria-label', 'Remove ' + (group.querySelector('label')?.textContent.trim() || 'image'));
        button.title = 'Remove this image when you save the section';
        button.hidden = !savedImage && !input.files.length;
        input.insertAdjacentElement('afterend', button);

        function clearImage() {
            input.value = '';
            if (preview) {
                preview.removeAttribute('src');
                preview.hidden = true;
                preview.style.display = 'none';
            }
            group.querySelectorAll('.triangle-placeholder, .blog-upload-empty').forEach(placeholder => {
                placeholder.hidden = false;
                placeholder.style.display = '';
            });
            if (currentLink && imagePath(currentLink.href) === savedImage) currentLink.parentElement.hidden = true;
            button.hidden = true;
        }

        button.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            removalFlag(input.form, savedImage);
            clearImage();
        });
        input.addEventListener('change', function () {
            if (!input.files.length) return;
            button.hidden = false;
            if (preview) preview.hidden = false;
        });
        if (settings.removedImages.includes(savedImage)) {
            removalFlag(input.form, savedImage);
            clearImage();
        }
    }

    function enhance() {
        document.querySelectorAll('form').forEach(form => {
            if (!form.querySelector('input[name="_token"]')) return;
            form.querySelectorAll('input[name], textarea[name], select[name]').forEach(input => {
                if (input.type === 'hidden' || input.dataset.cmsFieldReady) return;
                input.dataset.cmsFieldReady = '1';
                const required = mainText(input.name) && input.type !== 'file';
                if (!required) input.removeAttribute('required');
                const group = input.closest('.form-group');
                const label = input.labels?.[0] || group?.querySelector('label');
                if (label) label.classList.toggle('required', required);
                if (input.matches('input[type="text"], input[type="url"], input[type="email"], input:not([type]), textarea')) {
                    const limit = required ? settings.shortLimit : /url|link/i.test(input.name) ? settings.urlLimit
                        : input.tagName === 'TEXTAREA' || /description|content|answer|body/i.test(input.name) ? settings.longLimit : settings.shortLimit;
                    if (!input.hasAttribute('maxlength')) input.maxLength = limit;
                }
            });
            form.querySelectorAll(imageInputs).forEach(prepareImage);
        });
    }

    function start() {
        enhance();
        let queued = false;
        new MutationObserver(function (mutations) {
            if (queued || !mutations.some(mutation => Array.from(mutation.addedNodes).some(node => node.nodeType === 1))) return;
            queued = true;
            setTimeout(function () {
                queued = false;
                enhance();
            }, 0);
        }).observe(document.body, { childList: true, subtree: true });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
    else start();
}());
