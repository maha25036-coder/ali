document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
    }

    const reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && reveals.length) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        reveals.forEach((item) => observer.observe(item));
    } else {
        reveals.forEach((item) => item.classList.add('is-visible'));
    }

    const filterButtons = document.querySelectorAll('.filter-btn');
    const filterCards = document.querySelectorAll('.filter-card');

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.filter || 'all';
            filterButtons.forEach((btn) => btn.classList.remove('active'));
            button.classList.add('active');

            filterCards.forEach((card) => {
                const category = card.dataset.category || '';
                const show = filter === 'all' || category === filter;
                card.style.display = show ? '' : 'none';
            });
        });
    });

    const pageInputs = document.querySelectorAll('input[name="page_url"]');
    pageInputs.forEach((input) => {
        input.value = window.location.href;
    });

    const forms = document.querySelectorAll('.lead-form');
    forms.forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.textContent = 'جارٍ الإرسال...';
            }
        });
    });
});
