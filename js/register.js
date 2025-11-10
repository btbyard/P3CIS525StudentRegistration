
// Client-side validation for registration form
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action="register.php"]');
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
        // Validate password strength
        const pw = form.password.value;
        if (pw.length < 8 ||
            !/[A-Z]/.test(pw) ||
            !/[a-z]/.test(pw) ||
            !/[0-9]/.test(pw) ||
            !/[^A-Za-z0-9]/.test(pw)) {
            showError(form.password, 'Password must be at least 8 characters and include uppercase, lowercase, number, and special symbol.');
            valid = false;
        }
        // Validate first name
        if (form.first_name.value.trim() === '') {
            showError(form.first_name, 'First name is required.');
            valid = false;
        }
        // Validate last name
        if (form.last_name.value.trim() === '') {
            showError(form.last_name, 'Last name is required.');
            valid = false;
        }
        // Validate email format
        const email = form.email.value.trim();
        if (!/^\S+@\S+\.\S+$/.test(email)) {
            showError(form.email, 'Invalid email format.');
            valid = false;
        }
        // Validate phone format
        const phone = form.phone.value.trim();
        if (!/^\d{3}-\d{3}-\d{4}$/.test(phone)) {
            showError(form.phone, 'Phone must be in format 999-999-9999.');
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
