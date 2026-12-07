
document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('images');
    const preview = document.getElementById('image-preview');
    const sidePreview = document.getElementById('side-image-preview');
    const emptyPreview = document.getElementById('empty-preview');

    if (!imageInput || !preview || !sidePreview || !emptyPreview) {
        return;
    }

    imageInput.addEventListener('change', function () {

        preview.innerHTML = '';
        sidePreview.innerHTML = '';

        const files = Array.from(this.files);

        // Maximum 10 images
        if (files.length > 10) {

            alert('You can upload a maximum of 10 images.');

            this.value = '';

            emptyPreview.style.display = 'flex';

            return;
        }

        // No images selected
        if (files.length === 0) {

            emptyPreview.style.display = 'flex';

            return;
        }

        emptyPreview.style.display = 'none';

        files.forEach(function (file) {

            if (!file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {

                // Main Preview
                const wrapper = document.createElement('div');
                wrapper.className = 'preview-item';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'Category image preview';

                wrapper.appendChild(img);
                preview.appendChild(wrapper);

                // Side Preview
                const sideWrapper = document.createElement('div');
                sideWrapper.className = 'side-preview-item';

                const sideImg = document.createElement('img');
                sideImg.src = e.target.result;
                sideImg.alt = 'Category image preview';

                sideWrapper.appendChild(sideImg);
                sidePreview.appendChild(sideWrapper);

            };

            reader.readAsDataURL(file);

        });

    });

});
