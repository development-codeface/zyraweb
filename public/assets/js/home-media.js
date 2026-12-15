(function () {
    function init() {
        const root = document.getElementById('home-media');
        if (!root || root.dataset.ready) return;
        root.dataset.ready = 'true';
        const tabs = Array.from(root.querySelectorAll('[data-home-media-tab]'));
        function activate(tab) {
            tabs.forEach(button => {
                const active = button === tab;
                button.classList.toggle('active', active);
                button.setAttribute('aria-selected', String(active));
                button.tabIndex = active ? 0 : -1;
                const panel = document.getElementById(button.getAttribute('aria-controls'));
                panel.hidden = !active;
                if (!active) panel.querySelectorAll('video').forEach(video => video.pause());
            });
        }
        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activate(tab));
            tab.addEventListener('keydown', event => {
                let next;
                if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
                if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
                if (event.key === 'Home') next = 0;
                if (event.key === 'End') next = tabs.length - 1;
                if (next === undefined) return;
                event.preventDefault();
                activate(tabs[next]); tabs[next].focus();
            });
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once:true }); else init();
})();
