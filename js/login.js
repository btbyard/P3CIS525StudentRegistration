
// Client-side validation for login form
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action="login.php"]');
    if (!form) return;

    // Validate form fields before submission
    form.addEventListener('submit', function(e) {
        let valid = true;
        // Remove any previous error messages
        document.querySelectorAll('.js-error').forEach(el => el.remove());

        // Validate UMID (must be 8 digits)
        const umid = form.umid.value.trim();
        if (!/^\d{8}$/.test(umid)) {
            showError(form.umid, 'UMID must be exactly 8 digits.');
            valid = false;
        }
        // Validate password length
        if (form.password.value.length < 8) {
            showError(form.password, 'Password must be at least 8 characters.');
            valid = false;
        }
        // Prevent form submission if any field is invalid
        if (!valid) e.preventDefault();
    });

    // Helper to show error message next to input
    function showError(input, msg) {
        const span = document.createElement('span');
        span.className = 'js-error error-msg';
        span.textContent = msg;
        input.classList.add('error');
        input.parentNode.insertBefore(span, input.nextSibling);
    }
});
