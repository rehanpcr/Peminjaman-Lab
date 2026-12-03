const drawer = document.querySelector('#mobile-navigation');
const opener = document.querySelector('[data-drawer-open]');
const mobileViewport = window.matchMedia('(max-width: 850px)');

if (drawer && opener) {
    opener.addEventListener('click', () => {
        drawer.showModal();
        opener.setAttribute('aria-expanded', 'true');
    });
    drawer.querySelector('[data-drawer-close]').addEventListener('click', () => drawer.close());
    drawer.addEventListener('close', () => {
        opener.setAttribute('aria-expanded', 'false');
        opener.focus();
    });
    mobileViewport.addEventListener('change', (event) => {
        if (!event.matches && drawer.open) drawer.close();
    });
}

const popovers = document.querySelectorAll('.workspace-popover');
mobileViewport.addEventListener('change', () => {
    for (const popover of popovers) popover.open = false;
});
for (const popover of popovers) {
    popover.addEventListener('toggle', () => {
        if (!popover.open) return;
        for (const other of popovers) {
            if (other !== popover) other.open = false;
        }
    });
    popover.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !popover.open) return;
        popover.open = false;
        popover.querySelector('summary').focus();
    });
}

document.addEventListener('click', (event) => {
    for (const popover of popovers) {
        if (!popover.contains(event.target)) popover.open = false;
    }
});
