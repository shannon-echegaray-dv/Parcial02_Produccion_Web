for (const input of document.querySelectorAll('input[type="file"][data-image-preview]')) {
    const target = document.querySelector(input.dataset.imagePreview);
    if (!target) {
        continue;
    }

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (file && file.type.startsWith('image/')) {
            target.src = URL.createObjectURL(file);
            target.closest('[hidden]')?.removeAttribute('hidden');
        }
    });
}
