
document.addEventListener('DOMContentLoaded', function () {

    const parentSelect = document.getElementById('parent_category');
    const subcategorySelect = document.getElementById('subcategory');

    // Filter subcategories based on parent category
    function filterSubcategories() {

        const selectedParent = parentSelect.value;
        const selectedSubcategory = subcategorySelect.value;

        const options = subcategorySelect.querySelectorAll('option');

        let selectedOptionExists = false;

        options.forEach(option => {

            if (option.value === '') {
                option.hidden = false;
                return;
            }

            const parentId = option.dataset.parent;

            const shouldShow =
                selectedParent === '' || parentId === selectedParent;

            option.hidden = !shouldShow;

            if (option.value === selectedSubcategory && shouldShow) {
                selectedOptionExists = true;
            }

        });

        if (!selectedOptionExists) {
            subcategorySelect.value = '';
        }

    }

    // Listen for parent category changes
    parentSelect.addEventListener('change', filterSubcategories);

    // Run filter on page load
    filterSubcategories();


    // Auto dismiss Bootstrap alerts after 3 seconds
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(function (alert) {

        setTimeout(function () {

            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();

        }, 3000);

    });

});
