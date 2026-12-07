
document.addEventListener('DOMContentLoaded', function () {

    // Category Elements
    const parentCategory = document.getElementById('parentCategory');
    const subcategory = document.getElementById('subcategory');
    const categoryId = document.getElementById('categoryId');

    if (!parentCategory || !subcategory || !categoryId) {
        return;
    }

    // Keep original subcategory options
    const allSubcategories = Array.from(subcategory.options)
        .filter(option => option.dataset.parent);

    // Get selected category from Blade data attribute
    const selectedCategory = parentCategory.dataset.selectedCategory;

    function updateSubcategories(selectedSubcategory = '') {

        const parentId = parentCategory.value;

        // Reset subcategory list
        subcategory.innerHTML =
            '<option value="">Select Subcategory</option>';

        // No main category selected
        if (!parentId) {

            subcategory.disabled = true;
            categoryId.value = '';

            return;
        }

        // Get children of selected parent
        const matchingSubcategories = allSubcategories.filter(option => {
            return option.dataset.parent === parentId;
        });

        matchingSubcategories.forEach(option => {

            const newOption = option.cloneNode(true);

            if (String(newOption.value) === String(selectedSubcategory)) {
                newOption.selected = true;
            }

            subcategory.appendChild(newOption);

        });

        subcategory.disabled = matchingSubcategories.length === 0;

        // Save selected category ID
        categoryId.value = selectedSubcategory || parentId;

    }

    // Main category changes
    parentCategory.addEventListener('change', function () {

        updateSubcategories('');

    });

    // Subcategory changes
    subcategory.addEventListener('change', function () {

        categoryId.value = this.value || parentCategory.value;

    });

    // Initialize existing category when editing
    updateSubcategories(
        String(selectedCategory) !== String(parentCategory.value)
            ? selectedCategory
            : ''
    );


    // Image Preview
    const imageInput = document.getElementById('productImages');
    const imagePreview = document.getElementById('imagePreview');

    if (imageInput && imagePreview) {

        imageInput.addEventListener('change', function () {

            imagePreview.innerHTML = '';

            const files = Array.from(this.files);

            // Maximum 10 images
            if (files.length > 10) {

                alert('You can upload a maximum of 10 images.');

                this.value = '';

                return;
            }

            // Validate images
            for (const file of files) {

                if (![
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ].includes(file.type)) {

                    alert(file.name + ' is not a supported image type.');

                    this.value = '';
                    imagePreview.innerHTML = '';

                    return;
                }

                if (file.size > 2 * 1024 * 1024) {

                    alert(file.name + ' exceeds the 2MB limit.');

                    this.value = '';
                    imagePreview.innerHTML = '';

                    return;
                }

            }

            // Preview selected images
            files.forEach(file => {

                const reader = new FileReader();

                reader.onload = function (event) {

                    const img = document.createElement('img');

                    img.src = event.target.result;
                    img.classList.add('preview-image');
                    img.alt = file.name;

                    imagePreview.appendChild(img);

                };

                reader.readAsDataURL(file);

            });

        });

    }

});
