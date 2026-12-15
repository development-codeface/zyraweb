(function () {
    if (window.kpuAdminDesignLoaded) return;
    window.kpuAdminDesignLoaded = true;
    function init() {
        document.querySelectorAll('.alert-success').forEach(alert => window.setTimeout(() => alert.remove(), 2000));
        document.querySelectorAll('[data-image-remove-flag]').forEach(flag => {
            if (flag.value === '1') clearImage(flag.closest('[data-blog-upload]'));
        });
    }
    function clearImage(widget) {
        const preview = widget.querySelector('.blog-upload-preview');
        preview.hidden = true;
        preview.removeAttribute('src');
        widget.querySelector('.blog-upload-empty').hidden = false;
        widget.querySelector('input[type=file]').value = '';
        widget.querySelector('[data-image-remove-flag]').value = '1';
        widget.querySelector('[data-image-remove]').hidden = true;
        widget.querySelector('.blog-upload-name').textContent = 'Image removed. Save to apply.';
    }
    document.addEventListener('click', event => {
        const button = event.target.closest('[data-image-remove]');
        if (button) clearImage(button.closest('[data-blog-upload]'));
    });
    document.addEventListener('change', event => {
        if (!event.target.matches('.blog-upload-input') || !event.target.files[0]) return;
        const widget = event.target.closest('[data-blog-upload]');
        const flag = widget.querySelector('[data-image-remove-flag]');
        if (!flag) return;
        flag.value = '0';
        widget.querySelector('[data-image-remove]').hidden = false;
    });
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once:true }); else init();
})();
