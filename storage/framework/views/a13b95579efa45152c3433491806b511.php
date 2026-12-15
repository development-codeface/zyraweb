<script>
    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.querySelector('.leadership-success-alert');
        if (successAlert) {
            window.setTimeout(() => successAlert.remove(), 2000);
        }

        const wrapper = document.getElementById('leaders-wrapper');
        let nextIndex = 0;
        wrapper.querySelectorAll('[data-row-index]').forEach(function(row) {
            const index = Number(row.dataset.rowIndex);
            if (Number.isInteger(index) && index >= nextIndex) nextIndex = index + 1;
        });
        document.getElementById('addLeaderRow').addEventListener('click', function() {
            const template = document.getElementById('leader-row-template').innerHTML;
            wrapper.insertAdjacentHTML('beforeend', template.replaceAll('__INDEX__', String(nextIndex++)));
        });
        document.addEventListener('click', function(event) {
            const remove = event.target.closest('.remove-row');
            if (remove) {
                remove.closest('.feature-row').remove();
            }
            const trigger = event.target.closest('.image-trigger');
            if (trigger) {
                trigger.closest('.feature-row').querySelector('.image-input').click();
            }
        });
        document.addEventListener('change', function(event) {
            if (!event.target.matches('.image-input') || !event.target.files[0]) return;
            const row = event.target.closest('.feature-row');
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = row.querySelector('.image-preview');
                preview.src = e.target.result;
                preview.style.display = 'block';
                const placeholder = row.querySelector('.triangle-placeholder');
                if (placeholder) placeholder.style.display = 'none';
            };
            reader.readAsDataURL(event.target.files[0]);
        });

        const menu = document.getElementById('aboutMenu');
        const content = document.querySelector('.tab-content');
        const links = Array.from(menu.querySelectorAll('a[href^="#"]'));
        const panes = Array.from(content.querySelectorAll('.tab-pane'));
        const setTab = function(tabKey) {
            const selected = links.find(link => link.getAttribute('href') === '#' + tabKey);
            if (!selected) return;
            links.forEach(link => link.classList.toggle('active', link === selected));
            panes.forEach(function(pane) {
                pane.classList.toggle('active', pane.id === tabKey);
                pane.classList.toggle('show', pane.id === tabKey);
            });
            window.history.replaceState(null, '', window.location.pathname + window.location.search + '#' + tabKey);
        };
        links.forEach(function(link) {
            link.removeAttribute('data-bs-toggle');
            link.removeAttribute('data-toggle');
            link.addEventListener('click', function(event) {
                event.preventDefault();
                setTab(link.getAttribute('href').slice(1));
            });
        });
        setTab(<?php echo json_encode($requestedActiveTab, 15, 512) ?> || window.location.hash.slice(1) || <?php echo json_encode($activeTab, 15, 512) ?>);
    });

    function previewImage(input) {
        if (!input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = function(event) {
            const preview = document.getElementById('imagePreview');
            preview.src = event.target.result;
            preview.style.display = 'block';
            const placeholder = document.getElementById('trianglePlaceholder');
            if (placeholder) placeholder.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
</script>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/leadership/builder-script.blade.php ENDPATH**/ ?>