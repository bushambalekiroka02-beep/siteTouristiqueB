// Validation côté client des formulaires
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.auth-form, .contact-form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const errors = [];
            
            // Validation email
            const emailInput = form.querySelector('input[type="email"]');
            if (emailInput) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailInput.value)) {
                    errors.push('Email invalide');
                    emailInput.classList.add('error');
                    isValid = false;
                } else {
                    emailInput.classList.remove('error');
                }
            }
            
            // Validation mot de passe
            const passwordInput = form.querySelector('input[name="password"]');
            if (passwordInput && passwordInput.value.length < 8) {
                errors.push('Le mot de passe doit contenir au moins 8 caractères');
                passwordInput.classList.add('error');
                isValid = false;
            } else if (passwordInput) {
                passwordInput.classList.remove('error');
            }
            
            // Validation champs requis
            const requiredInputs = form.querySelectorAll('[required]');
            requiredInputs.forEach(input => {
                if (!input.value.trim()) {
                    errors.push(`Le champ ${input.name} est requis`);
                    input.classList.add('error');
                    isValid = false;
                } else {
                    input.classList.remove('error');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showErrors(errors);
            }
        });
        
        // Validation en temps réel
        const inputs = form.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });
    });
});

function validateField(field) {
    if (field.type === 'email') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(field.value)) {
            field.classList.add('error');
            showFieldError(field, 'Email invalide');
        } else {
            field.classList.remove('error');
            hideFieldError(field);
        }
    }
    
    if (field.name === 'password' && field.value.length > 0 && field.value.length < 8) {
        field.classList.add('error');
        showFieldError(field, 'Minimum 8 caractères');
    } else if (field.name === 'password') {
        field.classList.remove('error');
        hideFieldError(field);
    }
}

function showFieldError(field, message) {
    let errorDiv = field.nextElementSibling;
    if (!errorDiv || !errorDiv.classList.contains('field-error')) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        field.parentNode.insertBefore(errorDiv, field.nextSibling);
    }
    errorDiv.textContent = message;
}

function hideFieldError(field) {
    const errorDiv = field.nextElementSibling;
    if (errorDiv && errorDiv.classList.contains('field-error')) {
        errorDiv.remove();
    }
}

function showErrors(errors) {
    const existingAlert = document.querySelector('.alert-error');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    const alert = document.createElement('div');
    alert.className = 'alert alert-error';
    alert.innerHTML = errors.join('<br>');
    
    const form = document.querySelector('form');
    form.parentNode.insertBefore(alert, form);
}
