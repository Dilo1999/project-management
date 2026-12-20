import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initDismissibles();
});

// Off-canvas sidebar for < lg screens
function initSidebar() {
    const sidebar = document.querySelector('[data-sidebar]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const toggleButtons = document.querySelectorAll('[data-sidebar-toggle]');
    const closeButtons = document.querySelectorAll('[data-sidebar-close]');

    if (!sidebar) {
        return;
    }

    const isOpen = () => sidebar.classList.contains('translate-x-0');

    const openSidebar = () => {
        sidebar.classList.remove('-translate-x-full');
        sidebar.classList.add('translate-x-0');
        backdrop?.classList.remove('opacity-0', 'pointer-events-none');
        backdrop?.classList.add('opacity-100');
        toggleButtons.forEach(btn => btn.setAttribute('aria-expanded', 'true'));
        document.body.classList.add('overflow-hidden');
    };

    const closeSidebar = () => {
        sidebar.classList.add('-translate-x-full');
        sidebar.classList.remove('translate-x-0');
        backdrop?.classList.add('opacity-0', 'pointer-events-none');
        backdrop?.classList.remove('opacity-100');
        toggleButtons.forEach(btn => btn.setAttribute('aria-expanded', 'false'));
        document.body.classList.remove('overflow-hidden');
    };

    toggleButtons.forEach(btn => btn.addEventListener('click', () => (isOpen() ? closeSidebar() : openSidebar())));
    closeButtons.forEach(btn => btn.addEventListener('click', closeSidebar));
    backdrop?.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isOpen()) {
            closeSidebar();
        }
    });

    window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => {
        if (e.matches) {
            closeSidebar();
        }
    });
}

// Close buttons on flash alerts
function initDismissibles() {
    document.querySelectorAll('[data-dismiss]').forEach(btn => {
        btn.addEventListener('click', () => btn.closest('.alert')?.remove());
    });
}
