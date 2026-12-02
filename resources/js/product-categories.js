const category = document.querySelector('#category-select');
const subcategory = document.querySelector('#subcategory-select[data-dependent]');

if (category && subcategory) {
    const options = [...subcategory.options].filter((option) => option.dataset.parentCategory);

    const updateOptions = () => {
        subcategory.disabled = category.value === '';

        for (const option of options) {
            option.disabled = option.dataset.parentCategory !== category.value;
            option.hidden = option.disabled;
        }

        if (subcategory.selectedOptions[0]?.disabled) {
            subcategory.value = '';
        }
    };

    category.addEventListener('change', updateOptions);
    updateOptions();
}
