document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('speciality-tabs-wrapper');
    const editors = new Map();
    const pendingEditors = new Set();
    function initializeEditors(container) {
        if (typeof ClassicEditor === 'undefined') return;
        container.querySelectorAll('textarea.speciality-tab-editor').forEach(function (textarea) {
            if (textarea.dataset.editorReady) return;
            textarea.dataset.editorReady = 'true';
            const pending = ClassicEditor.create(textarea).then(function (editor) {
                if (!textarea.isConnected) { editor.destroy(); return; }
                editors.set(textarea, editor);
            }).catch(function () { delete textarea.dataset.editorReady; });
            pendingEditors.add(pending);
            pending.finally(function () { pendingEditors.delete(pending); });
        });
    }
    if (wrapper) {
        initializeEditors(wrapper);
        let nextIndex = Number(wrapper.dataset.nextIndex);
        document.getElementById('addSpecialityTab').addEventListener('click', function () {
            const template = document.getElementById('speciality-tab-template');
            wrapper.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', nextIndex++));
            initializeEditors(wrapper);
        });
        wrapper.addEventListener('click', function (event) {
            const button = event.target.closest('[data-remove-speciality-tab]');
            if (!button) return;
            const row = button.closest('[data-speciality-tab-row]');
            const textarea = row.querySelector('textarea');
            const editor = editors.get(textarea);
            if (editor) editor.destroy();
            editors.delete(textarea);
            row.remove();
        });
        const form = wrapper.closest('form');
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            await Promise.all(Array.from(pendingEditors));
            editors.forEach(function (editor, textarea) { textarea.value = editor.getData(); });
            HTMLFormElement.prototype.submit.call(form);
        });
    }
    const blogs = document.getElementById('blog-wrapper');
    if (blogs) {
        document.getElementById('addBlogRow').addEventListener('click', function () {
            blogs.insertAdjacentHTML('beforeend', document.getElementById('speciality-blog-template').innerHTML);
        });
        blogs.addEventListener('click', function (event) {
            const button = event.target.closest('[data-remove-speciality-blog]');
            if (button) button.closest('[data-speciality-blog-row]').remove();
        });
    }
});
