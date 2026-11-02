/**
 * Admin interactions: collapsible sidebar, live FR ⇄ EN translation, image previews, confirmations.
 */
const SIDEBAR_KEY = 'agc-admin-sidebar';
const root = document.documentElement;

document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', () => {
    const collapsed = root.classList.toggle('sidebar-collapsed');

    try {
        localStorage.setItem(SIDEBAR_KEY, collapsed ? 'collapsed' : 'expanded');
    } catch (error) {
        // Storage can be unavailable (private browsing): the toggle still works for this page.
    }
});

/**
 * Mobile drawer menu.
 */
const menuButton = document.querySelector('[data-admin-menu-open]');

function setMenu(open) {
    root.classList.toggle('admin-menu-open', open);
    menuButton?.setAttribute('aria-expanded', String(open));

    if (open) {
        document.querySelector('#admin-sidebar [data-admin-menu-close]')?.focus();
    }
}

menuButton?.addEventListener('click', () => setMenu(true));
document.querySelectorAll('[data-admin-menu-close]').forEach((element) => element.addEventListener('click', () => setMenu(false)));
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && root.classList.contains('admin-menu-open')) {
        setMenu(false);
        menuButton?.focus();
    }
});

/**
 * Auto-translation: every translatable field is a pair of inputs sharing `data-translate-group`.
 * Typing in one language fills the other, unless that one was edited by hand.
 */
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
const translateUrl = document.querySelector('meta[name="translate-url"]')?.content;
const timers = new WeakMap();

function partnerOf(input) {
    const group = input.dataset.translateGroup;

    return document.querySelector(`[data-translate-group="${CSS.escape(group)}"]:not([data-lang="${input.dataset.lang}"])`);
}

function setStatus(input, state, text) {
    const status = input.closest('[data-translate-field]')?.querySelector(`[data-translate-status="${input.dataset.lang}"]`);

    if (status) {
        status.dataset.state = state;
        status.textContent = text;
    }
}

async function translateFrom(source) {
    const target = partnerOf(source);
    const text = source.value.trim();

    if (!target || !translateUrl || text === '' || target.dataset.manual === 'true') {
        return;
    }

    setStatus(target, 'loading', 'Traduction');

    try {
        const response = await fetch(translateUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ text, from: source.dataset.lang, to: target.dataset.lang }),
        });
        const data = await response.json();

        if (data.translation && target.dataset.manual !== 'true') {
            target.value = data.translation;
            target.dataset.auto = 'true';
            setStatus(target, 'done', '✨ traduit automatiquement');
        } else if (data.error === 'not_configured') {
            setStatus(target, 'off', 'Traduction automatique inactive (clé DeepL manquante)');
        } else {
            setStatus(target, 'error', 'Traduction indisponible, saisissez-la à la main');
        }
    } catch (error) {
        setStatus(target, 'error', 'Traduction indisponible, saisissez-la à la main');
    }
}

document.querySelectorAll('[data-translate-group]').forEach((input) => {
    input.addEventListener('input', (event) => {
        if (!event.isTrusted) {
            return;
        }

        input.dataset.manual = input.value.trim() === '' ? 'false' : 'true';
        input.dataset.auto = 'false';
        setStatus(input, 'manual', '');

        const partner = partnerOf(input);

        if (partner && partner.dataset.manual !== 'true') {
            clearTimeout(timers.get(input));
            timers.set(input, setTimeout(() => translateFrom(input), 900));
        }
    });

    input.addEventListener('blur', () => {
        clearTimeout(timers.get(input));

        if (input.dataset.manual === 'true') {
            translateFrom(input);
        }
    });

    // A value that already exists counts as written by hand: it is never overwritten.
    input.dataset.manual = input.value.trim() === '' ? 'false' : 'true';
});

document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
    input.addEventListener('change', () => {
        const container = document.getElementById(input.dataset.preview);

        if (!container) {
            return;
        }

        container.replaceChildren();

        [...input.files].forEach((file) => {
            if (!file.type.startsWith('image/')) {
                return;
            }

            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = '';
            image.className = 'size-24 rounded-2xl object-cover';
            container.append(image);
        });
    });
});

document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

/**
 * Re-orderable lists (models of a collection): arrows on every screen, drag and drop on desktop.
 */
document.querySelectorAll('[data-sortable]').forEach((list) => {
    const renumber = () => {
        list.querySelectorAll('[data-sortable-item]').forEach((item, index) => {
            item.querySelector('[data-position]').textContent = String(index + 1);
        });
    };

    list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-move]');

        if (!button) {
            return;
        }

        const item = button.closest('[data-sortable-item]');

        if (button.dataset.move === 'up' && item.previousElementSibling) {
            item.previousElementSibling.before(item);
        } else if (button.dataset.move === 'down' && item.nextElementSibling) {
            item.nextElementSibling.after(item);
        }

        renumber();
        button.focus();
    });

    let dragged = null;

    list.addEventListener('dragstart', (event) => {
        dragged = event.target.closest('[data-sortable-item]');
        dragged.dataset.dragging = 'true';
        event.dataTransfer.effectAllowed = 'move';
    });

    list.addEventListener('dragover', (event) => {
        const target = event.target.closest('[data-sortable-item]');

        if (!dragged || !target || target === dragged) {
            return;
        }

        event.preventDefault();
        const { top, height } = target.getBoundingClientRect();
        (event.clientY - top > height / 2 ? target.after(dragged) : target.before(dragged));
    });

    list.addEventListener('dragend', () => {
        if (dragged) {
            dragged.dataset.dragging = 'false';
            dragged = null;
            renumber();
        }
    });
});
