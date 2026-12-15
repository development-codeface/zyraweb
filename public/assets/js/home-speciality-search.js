(() => {
    const toggle = document.getElementById('home-speciality-toggle');
    const panel = document.getElementById('home-speciality-search');
    if (!toggle || !panel) return;

    // Keep the dropdown outside the mobile booking bar's overflow clipping.
    document.body.appendChild(panel);
    const input = panel.querySelector('input');
    const rows = Array.from(panel.querySelectorAll('li'));
    const empty = panel.querySelector('[role="status"]');
    const visibleLinks = () => rows.filter(row => !row.hidden).map(row => row.querySelector('a'));

    function position() {
        const rect = toggle.getBoundingClientRect();
        const width = Math.min(Math.max(rect.width, 300), window.innerWidth - 24);
        panel.style.width = `${width}px`;
        panel.style.left = `${Math.max(12, Math.min(rect.left, window.innerWidth - width - 12))}px`;
        const height = panel.offsetHeight;
        const below = rect.bottom + 8;
        const top = below + height <= window.innerHeight - 12 ? below : rect.top - height - 8;
        panel.style.top = `${Math.max(12, top)}px`;
    }

    function filter() {
        const query = input.value.trim().toLocaleLowerCase();
        rows.forEach(row => { row.hidden = !row.textContent.toLocaleLowerCase().includes(query); });
        empty.hidden = rows.some(row => !row.hidden);
        panel.querySelector('ul').scrollTop = 0;
        position();
    }

    function close(restoreFocus = false) {
        panel.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        if (restoreFocus) toggle.focus();
    }

    function open() {
        panel.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        input.value = '';
        filter();
        input.focus({ preventScroll: true });
    }

    toggle.addEventListener('click', () => panel.hidden ? open() : close());
    toggle.addEventListener('keydown', event => {
        if (['Enter', ' ', 'ArrowDown'].includes(event.key)) {
            event.preventDefault();
            open();
        }
    });
    input.addEventListener('input', filter);
    panel.addEventListener('keydown', event => {
        const links = visibleLinks();
        const index = links.indexOf(document.activeElement);
        if (event.key === 'Enter' && event.target === input) {
            event.preventDefault();
            if (links.length) links[0].click();
        } else if (event.key === 'ArrowDown' && links.length) {
            event.preventDefault();
            links[(index + 1) % links.length].focus();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            if (index > 0) links[index - 1].focus();
            else input.focus();
        }
    });
    document.addEventListener('keydown', event => {
        if (!panel.hidden && event.key === 'Escape') close(true);
    });
    document.addEventListener('click', event => {
        if (!panel.contains(event.target) && !toggle.contains(event.target)) close();
    });
    document.addEventListener('focusin', event => {
        if (!panel.hidden && !panel.contains(event.target) && !toggle.contains(event.target)) close();
    });
    window.addEventListener('resize', () => { if (!panel.hidden) position(); });
    window.addEventListener('scroll', event => {
        if (!panel.hidden && !panel.contains(event.target)) close();
    }, true);
})();
