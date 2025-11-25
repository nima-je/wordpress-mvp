(function () {
    const backToTop = document.querySelector('.back-to-top');
    if (backToTop) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTop.classList.add('is-visible');
            } else {
                backToTop.classList.remove('is-visible');
            }
        });

        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    const mobileToggle = document.querySelector('[data-toggle="offcanvas"]');
    const offcanvas = document.querySelector('.offcanvas');
    if (mobileToggle && offcanvas) {
        mobileToggle.addEventListener('click', (e) => {
            e.preventDefault();
            offcanvas.classList.toggle('is-open');
        });
    }

    document.querySelectorAll('[data-linkshop-countdown]').forEach((timer) => {
        const expires = parseInt(timer.dataset.linkshopCountdown, 10);
        if (!expires) return;
        const tick = () => {
            const now = Math.floor(Date.now() / 1000);
            const diff = expires - now;
            if (diff <= 0) {
                timer.textContent = timer.dataset.finished || 'تمام شد';
                return;
            }
            const hours = Math.floor(diff / 3600);
            const minutes = Math.floor((diff % 3600) / 60);
            const seconds = diff % 60;
            timer.textContent = `${hours.toString().padStart(2, '0')}:${minutes
                .toString()
                .padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            requestAnimationFrame(tick);
        };
        tick();
    });
})();
