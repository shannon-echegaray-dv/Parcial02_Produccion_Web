const button = document.querySelector('[data-menu-toggle]');

if (button) {
    const menu = document.getElementById(button.getAttribute('aria-controls'));

    button.addEventListener('click', () => {
        const isHidden = menu.classList.toggle('hidden');
        button.setAttribute('aria-expanded', String(!isHidden));
        button.setAttribute('aria-label', isHidden ? 'Abrir menú' : 'Cerrar menú');
    });

    menu.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
            button.click();
            button.focus();
        }
    });
}
