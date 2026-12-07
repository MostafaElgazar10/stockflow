// Product colors selection limit
const colorCheckboxes = document.querySelectorAll(
    '.product-color-checkbox'
);

colorCheckboxes.forEach((checkbox) => {

    checkbox.addEventListener('change', function () {

        const selectedColors = document.querySelectorAll(
            '.product-color-checkbox:checked'
        );

        if (selectedColors.length > 4) {

            this.checked = false;

            alert('You can select up to 4 colors only.');
        }
    });

});