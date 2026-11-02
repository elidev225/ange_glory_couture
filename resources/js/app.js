/**
 * Public site interactions: mobile menu, search panel and WhatsApp floating button.
 */
function toggle(target, button, force) {
    if (!target) {
        return;
    }

    const open = force ?? target.hidden;
    target.hidden = !open;
    button?.setAttribute('aria-expanded', String(open));

    if (open) {
        target.querySelector('input[type="search"]')?.focus();
    }
}

document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-toggle]');

    if (!trigger) {
        return;
    }

    const target = document.getElementById(trigger.dataset.toggle);

    document.querySelectorAll('[data-panel]').forEach((panel) => {
        if (panel !== target && !panel.hidden) {
            toggle(panel, document.querySelector(`[data-toggle="${panel.id}"]`), false);
        }
    });

    toggle(target, trigger);
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    document.querySelectorAll('[data-panel]').forEach((panel) => {
        toggle(panel, document.querySelector(`[data-toggle="${panel.id}"]`), false);
    });
});

const revealObserver = 'IntersectionObserver' in window
    ? new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100', 'translate-y-0');
                entry.target.classList.remove('opacity-0', 'translate-y-6');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 })
    : null;

document.querySelectorAll('[data-reveal]').forEach((element) => {
    if (!revealObserver || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    element.classList.add('opacity-0', 'translate-y-6', 'transition', 'duration-700');
    revealObserver.observe(element);
});

/**
 * Sticky header: shrinks once the visitor scrolls down (with a margin to avoid flickering).
 */
const siteHeader = document.querySelector('[data-site-header]');

if (siteHeader) {
    let ticking = false;

    const updateHeader = () => {
        const scrolled = siteHeader.dataset.scrolled === 'true';

        if (!scrolled && window.scrollY > 80) {
            siteHeader.dataset.scrolled = 'true';
        } else if (scrolled && window.scrollY < 10) {
            siteHeader.dataset.scrolled = 'false';
        }

        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(updateHeader);
            ticking = true;
        }
    }, { passive: true });

    updateHeader();
}
