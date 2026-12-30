import 'bootstrap/dist/js/bootstrap.bundle.min.js';

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.documentElement.classList.add('motion-ready');

requestAnimationFrame(() => {
    document.body.classList.add('page-ready');
});

const revealGroups = [
    { selector: '.section-heading', direction: 'up', stagger: false },
    { selector: '.category-card', direction: 'up', stagger: true },
    { selector: '.product-card-link', direction: 'up', stagger: true },
    { selector: '.benefit-card', direction: 'up', stagger: true },
    { selector: '.testimonial-card', direction: 'up', stagger: true },
    { selector: '.catalog-filter', direction: 'up', stagger: false },
    { selector: '.catalog-results-heading', direction: 'up', stagger: false },
    { selector: '.catalog-empty', direction: 'up', stagger: false },
    { selector: '.cart-item', direction: 'up', stagger: true },
    { selector: '.cart-summary', direction: 'right', stagger: false },
    { selector: '.checkout-panel', direction: 'left', stagger: false },
    { selector: '.checkout-summary', direction: 'right', stagger: false },
    { selector: '.checkout-success-card', direction: 'up', stagger: false },
    { selector: '.account-sidebar', direction: 'left', stagger: false },
    { selector: '.account-panel', direction: 'up', stagger: false },
    { selector: '.account-stat-card', direction: 'up', stagger: true },
    { selector: '.admin-stat-card', direction: 'up', stagger: true },
    { selector: '.admin-panel', direction: 'up', stagger: true },
];

revealGroups.forEach(({ selector, direction, stagger }) => {
    document.querySelectorAll(selector).forEach((element, index) => {
        if (!element.hasAttribute('data-reveal')) {
            element.setAttribute('data-reveal', direction);
        }

        if (stagger) {
            element.setAttribute('data-reveal-delay', String(Math.min(index % 4, 3) * 70));
        }
    });
});

if (!prefersReducedMotion && 'IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            const delay = Number(entry.target.dataset.revealDelay ?? 0);
            window.setTimeout(() => {
                entry.target.classList.add('is-visible');
            }, delay);
            observer.unobserve(entry.target);
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -48px',
    });

    document.querySelectorAll('[data-reveal]').forEach((element) => {
        revealObserver.observe(element);
    });
} else {
    document.querySelectorAll('[data-reveal]').forEach((element) => {
        element.classList.add('is-visible');
    });
}

const storeNavbar = document.querySelector('.store-nav');
const updateNavbarState = () => {
    storeNavbar?.classList.toggle('is-scrolled', window.scrollY > 16);
};

updateNavbarState();
window.addEventListener('scroll', updateNavbarState, { passive: true });

const setButtonLoading = (button, text) => {
    if (!(button instanceof HTMLButtonElement) || button.disabled) {
        return;
    }

    button.dataset.originalText = button.textContent.trim();
    button.textContent = text;
    button.disabled = true;
    button.classList.add('is-loading');
};

document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (prefersReducedMotion) {
            return;
        }

        if (!form.checkValidity()) {
            return;
        }

        const submitButton = form.querySelector('[type="submit"]');

        if (form.classList.contains('cart-update-form')) {
            event.preventDefault();

            const cartItem = form.closest('.cart-item');
            cartItem?.classList.add('is-updating');
            setButtonLoading(submitButton, 'Memperbarui...');

            window.setTimeout(() => form.submit(), 180);
            return;
        }

        if (form.method?.toLowerCase() === 'post'
            && form.action.includes('/cart/items/')
            && form.querySelector('[name="_method"][value="DELETE"]')) {
            event.preventDefault();

            const cartItem = form.closest('.cart-item');
            cartItem?.classList.add('is-removing');
            window.setTimeout(() => form.submit(), 220);
            return;
        }

        if (form.classList.contains('product-purchase-panel')
            || form.closest('.product-purchase-panel')) {
            event.preventDefault();
            setButtonLoading(submitButton, 'Menambahkan...');
            window.setTimeout(() => form.submit(), 220);
            return;
        }

        if (submitButton instanceof HTMLButtonElement) {
            setButtonLoading(submitButton, 'Memproses...');
        }
    });
});

document.querySelectorAll('a[href^="/"], a[href^="http://127.0.0.1"], a[href^="http://localhost"]').forEach((link) => {
    link.addEventListener('click', (event) => {
        if (prefersReducedMotion
            || event.defaultPrevented
            || event.metaKey
            || event.ctrlKey
            || event.shiftKey
            || event.altKey
            || link.target === '_blank'
            || link.hasAttribute('download')) {
            return;
        }

        const url = new URL(link.href, window.location.href);
        if (url.origin !== window.location.origin
            || url.pathname === window.location.pathname
            && url.hash) {
            return;
        }

        event.preventDefault();
        document.body.classList.add('page-leaving');

        window.setTimeout(() => {
            window.location.assign(url.href);
        }, 180);
    });
});
