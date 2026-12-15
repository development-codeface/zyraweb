document.addEventListener('DOMContentLoaded', function () {
        const detail = document.getElementById('kpu-blog-detail');
        if (!detail) return;
        const links = Array.from(detail.querySelectorAll('.tj-toc-sidebar a[href^="#"]'));
        const items = links.map(link => ({ link, section: document.getElementById(link.hash.slice(1)) }))
            .filter(item => item.section);
        if (!items.length) return;
        const offset = 120;
        const activate = function (active) {
            items.forEach(item => {
                if (item === active) item.link.setAttribute('aria-current', 'location');
                else item.link.removeAttribute('aria-current');
            });
        };
        items.forEach(item => item.link.addEventListener('click', function (event) {
            event.preventDefault();
            window.scrollTo({
                top: item.section.getBoundingClientRect().top + window.scrollY - offset,
                behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
            });
            activate(item);
        }));
        let scheduled = false;
        const update = function () {
            let active = items[0];
            items.forEach(item => {
                if (item.section.getBoundingClientRect().top <= offset + 20) active = item;
            });
            activate(active);
            scheduled = false;
        };
        window.addEventListener('scroll', function () {
            if (!scheduled) {
                scheduled = true;
                window.requestAnimationFrame(update);
            }
        }, { passive: true });
        update();
    });
