
(function () {

    function initializeProductCreateForm() {

        const parentCategory = document.getElementById('parentCategory');
        const subcategory = document.getElementById('subcategory');
        const categoryId = document.getElementById('categoryId');
        const subcategoryHelp = document.getElementById('subcategoryHelp');

        if (!parentCategory || !subcategory || !categoryId) {
            return;
        }

        // Store all subcategories
        const allSubcategories = Array.from(subcategory.options)
            .filter(option => option.value !== '')
            .map(option => option.cloneNode(true));

        const oldCategoryId = categoryId.value;

        // Filter subcategories by main category
        function updateSubcategories(restoreOldSelection = false) {

            const parentId = parentCategory.value;

            subcategory.innerHTML = '';

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Select Subcategory';

            subcategory.appendChild(placeholder);

            const matchingSubcategories = allSubcategories.filter(option =>
                option.dataset.parent === parentId
            );

            matchingSubcategories.forEach(option => {
                subcategory.appendChild(option.cloneNode(true));
            });

            const hasParent = parentId !== '';
            const hasChildren = matchingSubcategories.length > 0;

            subcategory.disabled = !hasParent || !hasChildren;

            if (!hasParent) {

                categoryId.value = '';

                if (subcategoryHelp) {
                    subcategoryHelp.textContent =
                        'Select a main category first.';
                }

                return;
            }

            if (subcategoryHelp) {
                subcategoryHelp.textContent = hasChildren
                    ? 'You can select a subcategory or keep the main category.'
                    : 'This main category has no subcategories.';
            }

            // Default category is the main category
            categoryId.value = parentId;

            // Restore previous selection after validation error
            if (restoreOldSelection && oldCategoryId) {

                const oldOptionExists = matchingSubcategories.some(option =>
                    option.value === oldCategoryId
                );

                if (oldOptionExists) {
                    subcategory.value = oldCategoryId;
                    categoryId.value = oldCategoryId;
                }
            }
        }

        parentCategory.addEventListener('change', function () {
            updateSubcategories(false);
        });

        subcategory.addEventListener('change', function () {
            categoryId.value = this.value || parentCategory.value;
        });

        // Initialize category selection
        updateSubcategories(true);

        // Product Image Preview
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

                        const wrapper = document.createElement('div');
                        wrapper.className = 'preview-item';

                        const img = document.createElement('img');

                        img.src = event.target.result;
                        img.classList.add('preview-image');
                        img.alt = file.name;

                        wrapper.appendChild(img);
                        imagePreview.appendChild(wrapper);
                    };

                    reader.readAsDataURL(file);
                });
            });
        }
    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializeProductCreateForm
        );

    } else {

        initializeProductCreateForm();
    }

})();
