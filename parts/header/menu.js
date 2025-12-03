document.addEventListener('DOMContentLoaded', () => {
    const menu = document.querySelector('ul.menu, ul#menu-main-menu');
    if (!menu) return;

    // Find alle parent items med submenu
    const parents = menu.querySelectorAll('li.menu-item-has-children');
    if (!parents.length) return;

    parents.forEach(parent => {
        const link = parent.querySelector('a');
        const submenu = parent.querySelector('ul');
        if (!link || !submenu) return;

        const open = () => {
            parent.classList.add('hover-open');
            link.setAttribute('aria-expanded', 'true');
            submenu.setAttribute('aria-hidden', 'false');
        };
        const close = () => {
            parent.classList.remove('hover-open');
            link.setAttribute('aria-expanded', 'false');
            submenu.setAttribute('aria-hidden', 'true');
        };

        parent.addEventListener('mouseenter', open);
        parent.addEventListener('mouseleave', close);
        link.addEventListener('focus', open);
        link.addEventListener('blur', () => {
            setTimeout(() => {
                if (!parent.contains(document.activeElement)) close();
            }, 10);
        });
        submenu.addEventListener('focusout', () => {
            setTimeout(() => {
                if (!parent.contains(document.activeElement)) close();
            }, 10);
        });
    });
});