document.addEventListener('DOMContentLoaded', function () {

    // Show Store Toast
    window.showStoreToast = function (message, type = 'success') {

        const container = document.getElementById('toast-container');

        if (!container) return;

        const toast = document.createElement('div');

        toast.className = `store-toast toast-${type}`;
        toast.setAttribute('role', type === 'error' ? 'alert' : 'status');

        // Icon
        const icon = document.createElement('div');
        icon.className = 'toast-icon';

        icon.innerHTML = type === 'success'
            ? '<i class="bi bi-check-lg"></i>'
            : '<i class="bi bi-exclamation-lg"></i>';

        // Content
        const content = document.createElement('div');
        content.className = 'toast-content';

        const title = document.createElement('strong');
        title.textContent = type === 'success' ? 'Success' : 'Error';

        const text = document.createElement('span');
        text.textContent = message;

        content.append(title, text);

        // Close Button
        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'toast-close';
        close.setAttribute('aria-label', 'Close');
        close.innerHTML = '<i class="bi bi-x-lg"></i>';

        // Progress
        const progress = document.createElement('div');
        progress.className = 'toast-progress';

        toast.append(icon, content, close, progress);
        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.add('toast-visible');
        });

        let timer;

        function removeToast() {
            clearTimeout(timer);

            toast.classList.remove('toast-visible');
            toast.classList.add('toast-leaving');

            setTimeout(() => toast.remove(), 350);
        }

        timer = setTimeout(removeToast, 4000);

        close.addEventListener('click', removeToast);
    };


    // Existing Flash Toasts (rendered by Blade from the session)
    document.querySelectorAll('[data-toast]').forEach(function (toast) {

        // The CSS keeps toasts hidden (opacity: 0) until they get this class
        requestAnimationFrame(function () {
            toast.classList.add('toast-visible');
        });

        let timer;

        function removeToast() {
            clearTimeout(timer);

            toast.classList.remove('toast-visible');
            toast.classList.add('toast-leaving');

            setTimeout(() => toast.remove(), 350);
        }

        timer = setTimeout(removeToast, 4000);

        toast.querySelector('.toast-close')
            ?.addEventListener('click', removeToast);

    });


    // AJAX Add To Cart
    document.addEventListener('submit', async function (event) {

        const form = event.target.closest('.add-to-cart-form');

        if (!form) return;

        event.preventDefault();

        const button = form.querySelector('button[type="submit"]');

        if (!button || button.disabled) return;

        const originalHTML = button.innerHTML;

        button.disabled = true;
        button.classList.add('is-loading');

        try {

            const response = await fetch(form.action, {
                method: 'POST',

                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },

                body: new FormData(form),
                credentials: 'same-origin'
            });

            // Read Response As Text First
            const responseText = await response.text();

            console.log('HTTP Status:', response.status);
            console.log('Response:', responseText);

            // Extract JSON From Response
            // Handles PHP Notices Before JSON
            let data;

            try {

                const jsonStart = responseText.indexOf('{');
                const jsonEnd = responseText.lastIndexOf('}');

                if (jsonStart === -1 || jsonEnd === -1) {
                    throw new Error('No JSON found in server response.');
                }

                const jsonText = responseText.substring(
                    jsonStart,
                    jsonEnd + 1
                );

                data = JSON.parse(jsonText);

            } catch (parseError) {

                console.error('JSON Parsing Error:', parseError);

                throw new Error(
                    'Unable to read server response. Check Console.'
                );
            }

            // Handle HTTP Errors
            if (!response.ok) {

                const errors = data.errors
                    ? Object.values(data.errors).flat().join(' ')
                    : '';

                throw new Error(
                    errors || data.message || 'Unable to add product.'
                );
            }

            // Update Cart Count
            const cartCount = document.getElementById('cart-count');

            if (cartCount && data.cart_count !== undefined) {
                cartCount.textContent = data.cart_count;
            }

            // Success Toast
            window.showStoreToast(
                data.message || 'Product added to your cart successfully!',
                'success'
            );

        } catch (error) {

            console.error('Add To Cart Error:', error);

            window.showStoreToast(
                error.message || 'Something went wrong!',
                'error'
            );

        } finally {

            button.disabled = false;
            button.classList.remove('is-loading');
            button.innerHTML = originalHTML;

        }

    });

});