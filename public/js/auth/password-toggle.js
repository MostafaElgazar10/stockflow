
function togglePassword(inputId, button) {

    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');

    if (!input || !icon) {
        return;
    }

    if (input.type === 'password') {

        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');

        button.setAttribute('aria-label', 'Hide password');
        button.setAttribute('aria-pressed', 'true');

    } else {

        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');

        button.setAttribute('aria-label', 'Show password');
        button.setAttribute('aria-pressed', 'false');

    }
}
