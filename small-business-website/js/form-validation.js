document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const formMessage = document.getElementById('formMessage');

    if (!form) return;

    // Validation rules
    const validationRules = {
        name: {
            required: true,
            minLength: 2,
            pattern: /^[a-zA-Z\s]+$/,
            errorMessage: 'Please enter a valid name (letters only)'
        },
        email: {
            required: true,
            pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
            errorMessage: 'Please enter a valid email address'
        },
        phone: {
            required: false,
            pattern: /^[\d\s\-\+\(\)]*$/,
            errorMessage: 'Please enter a valid phone number'
        },
        subject: {
            required: true,
            minLength: 3,
            errorMessage: 'Subject must be at least 3 characters long'
        },
        message: {
            required: true,
            minLength: 10,
            errorMessage: 'Message must be at least 10 characters long'
        }
    };

    // Validate individual field
    function validateField(fieldName) {
        const field = document.getElementById(fieldName);
        const value = field.value.trim();
        const rules = validationRules[fieldName];
        const errorElement = document.getElementById(`${fieldName}Error`);

        // Clear previous error
        errorElement.textContent = '';
        field.classList.remove('error');

        // Required validation
        if (rules.required && !value) {
            errorElement.textContent = `${fieldName.charAt(0).toUpperCase() + fieldName.slice(1)} is required`;
            field.classList.add('error');
            return false;
        }

        // Min length validation
        if (rules.minLength && value && value.length < rules.minLength) {
            errorElement.textContent = rules.errorMessage;
            field.classList.add('error');
            return false;
        }

        // Pattern validation
        if (rules.pattern && value && !rules.pattern.test(value)) {
            errorElement.textContent = rules.errorMessage;
            field.classList.add('error');
            return false;
        }

        return true;
    }

    // Add real-time validation
    Object.keys(validationRules).forEach(fieldName => {
        const field = document.getElementById(fieldName);
        field.addEventListener('blur', () => validateField(fieldName));
        field.addEventListener('input', () => validateField(fieldName));
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Validate all fields
        let isValid = true;
        Object.keys(validationRules).forEach(fieldName => {
            if (!validateField(fieldName)) {
                isValid = false;
            }
        });

        if (!isValid) {
            showMessage('Please fix the errors above', 'error');
            return;
        }

        // Submit form via AJAX
        const formData = new FormData(form);

        fetch('php/contact-handler.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage('Message sent successfully! We will get back to you soon.', 'success');
                form.reset();
            } else {
                showMessage(data.message || 'Error sending message', 'error');
            }
        })
        .catch(error => {
            showMessage('Error sending message. Please try again.', 'error');
            console.error('Error:', error);
        });
    });

    function showMessage(message, type) {
        formMessage.textContent = message;
        formMessage.className = `form-message ${type}`;
        formMessage.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

        if (type === 'success') {
            setTimeout(() => {
                formMessage.classList.add('hidden');
            }, 5000);
        }
    }
});