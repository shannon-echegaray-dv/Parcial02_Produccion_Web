const dialog = document.getElementById('confirm-dialog');

if (dialog && typeof dialog.showModal === 'function') {
    const message = dialog.querySelector('[data-confirm-message]');

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed) {
            return;
        }

        event.preventDefault();
        message.textContent = form.dataset.confirm;
        dialog.returnValue = '';
        dialog.addEventListener('close', () => {
            if (dialog.returnValue === 'ok') {
                form.dataset.confirmed = '1';
                form.requestSubmit();
            }
        }, { once: true });
        dialog.showModal();
    });
}
