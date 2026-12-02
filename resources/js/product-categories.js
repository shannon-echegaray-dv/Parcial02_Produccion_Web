export function syncSubcategories(form, selected) {
    const category = form.querySelector('#category-select');
    const subcategory = form.querySelector('#subcategory-select[data-dependent]');

    if (!category || !subcategory) {
        return;
    }

    let hasSubcategories = false;
    for (const option of subcategory.options) {
        if (!option.dataset.parentCategory) {
            continue;
        }

        const matches = option.dataset.parentCategory === category.value;
        option.disabled = !matches;
        option.hidden = !matches;
        hasSubcategories ||= matches;
    }

    subcategory.disabled = !hasSubcategories;

    if (selected !== undefined) {
        const index = [...subcategory.options].findIndex(option => !option.disabled && option.value === selected);
        subcategory.selectedIndex = Math.max(0, index);
    } else if (subcategory.selectedOptions[0]?.disabled) {
        subcategory.selectedIndex = 0;
    }
}

const category = document.getElementById('category-select');
if (category?.form) {
    syncSubcategories(category.form);
    category.addEventListener('change', () => syncSubcategories(category.form));
}
