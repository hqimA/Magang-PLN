

import Alpine from 'alpinejs';

window.Alpine = Alpine;

const guestShell = document.querySelector('.guest-shell');
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

if (guestShell && !prefersReducedMotion.matches) {
    requestAnimationFrame(() => {
        document.documentElement.classList.add('ui-ready');
    });
}

Alpine.store('sidebar', {
    open: false,
    collapsed: false,

    toggle() {
        this.open = !this.open;
    },

    close() {
        this.open = false;
    },

    toggleCollapsed() {
        this.collapsed = !this.collapsed;
    },
});

Alpine.start();

const dashboardRoot = document.querySelector('.admin-dashboard, .pengelola-dashboard');

if (dashboardRoot && !prefersReducedMotion.matches && 'IntersectionObserver' in window) {
    const dashboardCards = dashboardRoot.querySelectorAll(
        '.admin-dashboard__hero, .admin-dashboard__card, .pengelola-dashboard__hero, .gacor-card',
    );
    const dashboardObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.08,
        rootMargin: '0px 0px -24px 0px',
    });

    dashboardCards.forEach((card, index) => {
        card.classList.add('dashboard-reveal');
        card.style.setProperty('--dashboard-stagger', `${(index % 4) * 45}ms`);
        dashboardObserver.observe(card);
    });

    requestAnimationFrame(() => {
        dashboardRoot.classList.add('dashboard-motion-ready');
    });
}
