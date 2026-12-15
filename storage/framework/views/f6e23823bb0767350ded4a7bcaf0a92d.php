<script>
    function previewOpinionBenefitImage(input) {
        if (!input.files || !input.files[0]) {
            return;
        }
        const reader = new FileReader();
        reader.onload = function(event) {
            const preview = document.getElementById('benefitImagePreview');
            preview.src = event.target.result;
            preview.style.display = 'block';
            document.getElementById('benefitImagePlaceholder').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.querySelector('.opinion-success-alert');
        if (successAlert) {
            window.setTimeout(function() {
                successAlert.classList.remove('show');
                window.setTimeout(function() {
                    successAlert.remove();
                }, 150);
            }, 2000);
        }

        const addBenefitRow = document.getElementById('addBenefitRow');
        if (addBenefitRow) {
            addBenefitRow.addEventListener('click', function() {
                document.getElementById('benefit-wrapper').insertAdjacentHTML(
                    'beforeend', document.getElementById('benefit-row-template').innerHTML
                );
            });
        }

        const menu = document.getElementById('aboutMenu');
        const content = document.querySelector('.tab-content');
        if (!menu || !content) {
            return;
        }
        const links = Array.from(menu.querySelectorAll('a[href^="#"]'));
        const panes = Array.from(content.querySelectorAll('.tab-pane'));
        const setTab = function(tabKey) {
            const selected = links.find(link => link.getAttribute('href') === '#' + tabKey);
            if (!selected) {
                return;
            }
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
</script>
<?php /**PATH /home/u389277735/domains/cfdev.in/public_html/kpu/resources/views/admin/opinion/builder-script.blade.php ENDPATH**/ ?>