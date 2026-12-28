import './charts.js';

/* The size of one dot of the screen, and of a line of whole dots. At 125% a line of 1px is one dot here and two there. */
const measureDots = () => {
    const { style } = document.documentElement;

    style.setProperty('--sk-dot', `${1 / devicePixelRatio}px`);
    style.setProperty('--sk-hair', `${Math.max(1, Math.floor(devicePixelRatio)) / devicePixelRatio}px`);
};

measureDots();
window.addEventListener('resize', measureDots);

const isStill = () => matchMedia('(prefers-reduced-motion: reduce)').matches;

const fadeOver = (change) =>
    document.startViewTransition && !isStill() ? document.startViewTransition(change).ready.catch(() => {}) : change();

window.addEventListener('theme-changed', (event) => {
    if (event.isFading || !document.startViewTransition) return;

    event.stopImmediatePropagation();

    const again = new CustomEvent('theme-changed', { detail: event.detail });

    fadeOver(() => window.dispatchEvent(Object.assign(again, { isFading: true })));
});

/* Tells which tables have a bar to scroll sideways, for the Firefox rule in core.css. */
if (!CSS.supports('selector(::-webkit-scrollbar)')) {
    const tables = new ResizeObserver((entries) =>
        entries.forEach(({ target }) =>
            target.toggleAttribute('data-has-bar', target.offsetHeight - target.clientHeight > 3)
        )
    );
    const watch = () => document.querySelectorAll('.fi-ta-content-ctn').forEach((table) => tables.observe(table));

    new MutationObserver(watch).observe(document.documentElement, {
        subtree: true,
        childList: true,
        attributeFilter: ['data-has-bar']
    });
}

const slideTabMark = (changes) => {
    if (isStill()) return;

    const tabs = changes.filter(({ target }) => target.classList.contains('fi-tabs-item'));
    const from = tabs.find(
        ({ target, oldValue }) => /\bfi-active\b/.test(oldValue) && !target.classList.contains('fi-active')
    )?.target;
    const row = from?.closest('.fi-tabs');
    const to = row?.querySelector('.fi-tabs-item.fi-active');

    if (!to?.offsetWidth || !from.offsetWidth) return;

    const move = `translate(${from.offsetLeft - to.offsetLeft}px, ${from.offsetTop - to.offsetTop}px)`;
    const scale = `scale(${from.offsetWidth / to.offsetWidth}, ${from.offsetHeight / to.offsetHeight})`;

    row.animate(
        { transform: [`${move} ${scale}`, 'none'] },
        { duration: 320, easing: 'cubic-bezier(.2, 0, 0, 1)', pseudoElement: '::before' }
    );
};

new MutationObserver(slideTabMark).observe(document.documentElement, {
    subtree: true,
    attributeFilter: ['class'],
    attributeOldValue: true
});

window.addEventListener('look-changed', ({ detail: { css, data } }) => {
    const look = document.getElementById('sk-look');

    fadeOver(() => {
        look.textContent = css;

        for (const name of ['beside', 'heading', 'body']) {
            name in data ? (look.dataset[name] = data[name]) : delete look.dataset[name];
        }

        window.repaintCharts();
    });
});

const fadeBetweenPages = () => document.documentElement.setAttribute('wire:transition.navigate', '');

fadeBetweenPages();
document.addEventListener('alpine:navigating', ({ detail }) => detail.onSwap(fadeBetweenPages));

/* The menu is a list, and its groups are between the list and their item. For a screen reader the group is then the item. */
const nameMenuGroups = () =>
    document.querySelectorAll('.fi-topbar-nav-groups > .fi-dropdown').forEach((group) => {
        group.setAttribute('role', 'listitem');
        group.querySelector(':scope > .fi-dropdown-trigger > li')?.setAttribute('role', 'presentation');
    });

nameMenuGroups();
document.addEventListener('livewire:navigated', nameMenuGroups);
