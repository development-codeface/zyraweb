/* Blog administration only: uploads, repeatable sections and rich text. */
(function () {
    if (window.kpuBlogAdminLoaded) return;
    window.kpuBlogAdminLoaded = true;

    function initialise() {
        const root = document.querySelector('.blog-admin');
        if (!root) return;
        root.querySelectorAll('.blog-success-alert').forEach(alert => window.setTimeout(() => alert.remove(), 2000));

        root.addEventListener('click', function (event) {
            const upload = event.target.closest('[data-blog-upload-trigger]');
            if (upload) upload.closest('[data-blog-upload]').querySelector('input[type="file"]').click();
            const jump = event.target.closest('[data-blog-jump]');
            if (jump) {
                const target = document.getElementById(jump.hash.slice(1));
                if (target) { event.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
            }
        });
        root.addEventListener('change', function (event) {
            const input = event.target;
            if (!input.matches('.blog-upload-input')) return;
            const widget = input.closest('[data-blog-upload]');
            if (!input.files[0]) return;
            const file = input.files[0];
            if (!/^image\//.test(file.type)) {
                input.value = '';
                widget.querySelector('.blog-upload-name').textContent = 'Please choose an image file.';
                return;
            }
            const reader = new FileReader();
            reader.onload = function () {
                const preview = widget.querySelector('.blog-upload-preview');
                preview.src = reader.result;
                preview.hidden = false;
                widget.querySelector('.blog-upload-empty').hidden = true;
                widget.querySelector('.blog-upload-name').textContent = file.name;
                widget.querySelector('[data-blog-upload-trigger]').removeAttribute('aria-invalid');
            };
            reader.readAsDataURL(file);
        });
        root.addEventListener('invalid', function (event) {
            if (!event.target.matches('.blog-upload-input')) return;
            event.preventDefault();
            const tile = event.target.closest('[data-blog-upload]').querySelector('[data-blog-upload-trigger]');
            tile.setAttribute('aria-invalid', 'true');
            tile.focus();
        }, true);
        ['dragover', 'dragleave', 'drop'].forEach(type => root.addEventListener(type, function (event) {
            const widget = event.target.closest('[data-blog-upload]');
            if (!widget) return;
            event.preventDefault();
            widget.classList.toggle('is-dragging', type === 'dragover');
            if (type !== 'drop' || !event.dataTransfer.files[0]) return;
            const transfer = new DataTransfer();
            transfer.items.add(event.dataTransfer.files[0]);
            const input = widget.querySelector('input[type="file"]');
            input.files = transfer.files;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }));

        root.querySelectorAll('[data-blog-confirm]').forEach(form => form.addEventListener('submit', function (event) {
            if (!window.confirm(form.dataset.blogConfirm)) event.preventDefault();
        }));
        if (window.jQuery) window.jQuery(function ($) {
            root.querySelectorAll('[data-blog-table]').forEach(table => {
                if ($.fn.DataTable && !$.fn.dataTable.isDataTable(table) && table.tBodies[0].querySelectorAll('tr[data-blog-record]').length) {
                    $(table).DataTable({
                        // Use one table so the header and body share their column widths.
                        scrollX: false,
                        autoWidth: false,
                        select: false,
                        buttons: [],
                        language: { url: '' },
                        pageLength: 25,
                        order: [[0, 'desc']],
                        dom: '<"blog-table-toolbar"lf><"blog-table-scroll"t><"blog-table-footer"ip>',
                        columnDefs: [
                            { targets: 0, orderable: true, className: '' },
                            { targets: -1, orderable: false, searchable: false, className: '' },
                        ],
                    });
                }
            });
        });

        const wrapper = root.querySelector('#blog-sections');
        if (!wrapper) return;
        const editors = new Map();
        let nextIndex = Math.max(-1, ...Array.from(wrapper.children).map(row => Number(row.dataset.rowIndex))) + 1;
        function initialiseEditors(container) {
            if (typeof ClassicEditor === 'undefined') return;
            container.querySelectorAll('textarea.blog-rich-editor').forEach(function (textarea) {
                if (textarea.dataset.editorReady) return;
                textarea.dataset.editorReady = 'true';
                ClassicEditor.create(textarea).then(editor => {
                    if (!textarea.isConnected) { editor.destroy(); return; }
                    editors.set(textarea, editor);
                }).catch(() => { delete textarea.dataset.editorReady; });
            });
        }
        function numberSections() {
            Array.from(wrapper.children).forEach((row, index) => {
                const label = row.querySelector('[data-blog-section-number]');
                if (label) label.textContent = String(index + 1).padStart(2, '0');
            });
        }
        initialiseEditors(root.querySelector('#blog-post-form'));
        numberSections();
        root.querySelector('#add-blog-section').addEventListener('click', function () {
            const template = root.querySelector('#blog-section-template').innerHTML;
            wrapper.insertAdjacentHTML('beforeend', template.replaceAll('__INDEX__', String(nextIndex++)));
            initialiseEditors(wrapper.lastElementChild);
            numberSections();
        });
        wrapper.addEventListener('click', function (event) {
            const row = event.target.closest('.blog-section-row');
            if (!row) return;
            if (event.target.closest('.remove-blog-section')) {
                row.querySelectorAll('textarea').forEach(textarea => {
                    const editor = editors.get(textarea);
                    if (editor) editor.destroy();
                    editors.delete(textarea);
                });
                row.remove();
            } else if (event.target.closest('.move-blog-section-up') && row.previousElementSibling) {
                wrapper.insertBefore(row, row.previousElementSibling);
            } else if (event.target.closest('.move-blog-section-down') && row.nextElementSibling) {
                wrapper.insertBefore(row.nextElementSibling, row);
            }
            numberSections();
        });
        root.querySelector('#blog-post-form').addEventListener('submit', function () {
            editors.forEach((editor, textarea) => { textarea.value = editor.getData(); });
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialise, { once: true });
    else initialise();
})();
