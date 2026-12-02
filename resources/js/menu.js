for (const button of document.querySelectorAll('[data-menu-toggle]')) {
    const menu = document.getElementById(button.getAttribute('aria-controls'));

    if (!menu) {
        continue;
    }

    menu.dataset.collapsibleMenu = '';
    button.hidden = false;

    function setOpen(isOpen) {
        menu.toggleAttribute('data-menu-open', isOpen);
        button.setAttribute('aria-expanded', String(isOpen));
        button.setAttribute('aria-label', isOpen ? 'Cerrar menú' : 'Abrir menú');
    }

    button.addEventListener('click', () => setOpen(button.getAttribute('aria-expanded') !== 'true'));
    menu.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            button.focus();
        }
    });
}
