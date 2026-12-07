
document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('images');
    const preview = document.getElementById('image-preview');

    if (!imageInput || !preview) {
        return;
    }

    imageInput.addEventListener('change', function () {

        preview.innerHTML = '';

        const files = Array.from(this.files);

        if (files.length > 10) {
            alert('You can upload a maximum of 10 new images.');
            this.value = '';
            return;
        }

        files.forEach(function (file) {

            if (!file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {

                const wrapper = document.createElement('div');
                wrapper.className = 'preview-item';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'Category image preview';

                wrapper.appendChild(img);
                preview.appendChild(wrapper);
            };

            reader.readAsDataURL(file);

        });

    });

});
