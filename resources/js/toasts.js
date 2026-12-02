for (const toast of document.querySelectorAll('[data-toast]')) {
    const close = toast.querySelector('[data-toast-dismiss]');
    let remaining = 5000;
    let timer;
    let started;
    let isHovered = toast.matches(':hover');
    let hasFocus = toast.matches(':focus-within');

    function updateTimer() {
        if (timer !== undefined) {
            clearTimeout(timer);
            remaining -= performance.now() - started;
            timer = undefined;
        }

        if (!isHovered && !hasFocus && !document.hidden) {
            started = performance.now();
            timer = setTimeout(dismiss, Math.max(0, remaining));
        }
    }

    function dismiss() {
        clearTimeout(timer);
        document.removeEventListener('visibilitychange', updateTimer);

        const stack = toast.parentElement;
        toast.remove();
        if (stack.childElementCount === 0) {
            stack.remove();
        }
    }

    close.hidden = false;
    close.addEventListener('click', dismiss);
    toast.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            dismiss();
        }
    });

    toast.addEventListener('mouseenter', () => {
        isHovered = true;
        updateTimer();
    });
    toast.addEventListener('mouseleave', () => {
        isHovered = false;
        updateTimer();
    });
    toast.addEventListener('focusin', () => {
        hasFocus = true;
        updateTimer();
    });
    toast.addEventListener('focusout', (event) => {
        hasFocus = toast.contains(event.relatedTarget);
        updateTimer();
    });
    document.addEventListener('visibilitychange', updateTimer);
    updateTimer();
}
