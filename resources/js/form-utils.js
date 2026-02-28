/**
 * Enterprise Form Utilities
 * Professional form handling with validation, loading states, and UX enhancements
 */

document.addEventListener('DOMContentLoaded', () => {
    initializeFormLoadingStates();
    initializeCharacterCounters();
    initializeInputFormatting();
    initializeUnsavedChangesWarning();
    initializeFormValidation();
    initializeAutoSave();
});

/**
 * Initialize loading states for all forms with submit buttons
 */
function initializeFormLoadingStates() {
    document.querySelectorAll('form[method="POST"]').forEach(form => {
        const submitButtons = form.querySelectorAll('button[type="submit"]');

        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                return;
            }

            submitButtons.forEach(btn => {
                setLoadingState(btn, true);
            });
        });

        window.addEventListener('pageshow', function() {
            submitButtons.forEach(btn => {
                setLoadingState(btn, false);
            });
        });
    });
}

/**
 * Set loading state on a button
 */
function setLoadingState(button, isLoading) {
    if (isLoading) {
        button.disabled = true;
        button.dataset.loading = 'true';

        if (!button.dataset.originalContent) {
            button.dataset.originalContent = button.innerHTML;
        }

        const spinner = `<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>`;

        const content = button.textContent.trim();
        button.innerHTML = spinner + '<span>' + content + '</span>';
        button.classList.add('opacity-75', 'cursor-not-allowed');
    } else {
        button.disabled = false;
        button.dataset.loading = 'false';

        if (button.dataset.originalContent) {
            button.innerHTML = button.dataset.originalContent;
            delete button.dataset.originalContent;
        }

        button.classList.remove('opacity-75', 'cursor-not-allowed');
    }
}

/**
 * Initialize character counters for text inputs
 */
function initializeCharacterCounters() {
    document.querySelectorAll('textarea[maxlength], input[maxlength]').forEach(input => {
        const maxLength = input.getAttribute('maxlength');
        if (!maxLength) return;

        const wrapper = input.closest('div');
        if (!wrapper) return;

        let counter = wrapper.querySelector('.char-counter');
        if (!counter) {
            counter = document.createElement('p');
            counter.className = 'char-counter text-xs text-gray-500 mt-1 text-right';
            wrapper.insertBefore(counter, input.nextSibling);
        }

        const updateCounter = () => {
            const currentLength = input.value.length;
            const remaining = maxLength - currentLength;

            counter.textContent = `${currentLength}/${maxLength} characters`;

            counter.classList.remove('text-red-600', 'text-yellow-600', 'text-gray-500');
            if (remaining < 0) {
                counter.classList.add('text-red-600');
            } else if (remaining <= 10) {
                counter.classList.add('text-yellow-600');
            } else {
                counter.classList.add('text-gray-500');
            }
        };

        updateCounter();
        input.addEventListener('input', updateCounter);
    });
}

/**
 * Initialize input formatting (phone, currency, etc.)
 */
function initializeInputFormatting() {
    // Phone formatting
    document.querySelectorAll('input[data-type="phone"]').forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');

            if (value.length > 0 && !value.startsWith('08')) {
                if (value.startsWith('8')) {
                    value = '0' + value;
                } else {
                    value = '08' + value;
                }
            }

            if (value.length > 12) {
                value = value.substring(0, 12);
            }

            e.target.value = value;
        });
    });

    // Currency formatting
    document.querySelectorAll('input[data-type="currency"]').forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d.]/g, '');
            const parts = value.split('.');
            
            if (parts.length > 2) {
                value = parts[0] + '.' + parts.slice(1).join('');
            }
            
            if (parts[0].length > 10) {
                value = parts[0].substring(0, 10) + (parts[1] ? '.' + parts[1] : '');
            }
            
            e.target.value = value;
        });
    });

    // Uppercase input
    document.querySelectorAll('input[data-transform="uppercase"]').forEach(input => {
        input.addEventListener('input', function(e) {
            e.target.value = e.target.value.toUpperCase();
        });
    });
}

/**
 * Initialize unsaved changes warning
 */
function initializeUnsavedChangesWarning() {
    const forms = document.querySelectorAll('form[data-unsaved-warning]');

    forms.forEach(form => {
        const inputs = form.querySelectorAll('input, select, textarea');
        const initialValues = new Map();

        inputs.forEach(input => {
            initialValues.set(input.name, input.value);
        });

        let hasChanges = false;

        const checkChanges = () => {
            inputs.forEach(input => {
                if (initialValues.get(input.name) !== input.value) {
                    hasChanges = true;
                }
            });
        };

        form.addEventListener('input', checkChanges);
        form.addEventListener('change', checkChanges);

        form.addEventListener('submit', () => {
            hasChanges = false;
        });

        window.addEventListener('beforeunload', (e) => {
            if (hasChanges) {
                e.preventDefault();
                e.returnValue = '';
                return '';
            }
        });
    });
}

/**
 * Initialize real-time form validation
 */
function initializeFormValidation() {
    document.querySelectorAll('input[data-validate], select[data-validate], textarea[data-validate]').forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });

        input.addEventListener('input', function() {
            if (this.parentElement.querySelector('.form-error')) {
                validateField(this);
            }
        });
    });
}

/**
 * Validate a single field
 */
function validateField(field) {
    const errorElement = field.parentElement.querySelector('.form-error');
    let errorMessage = null;

    // Required validation
    if (field.required && !field.value.trim()) {
        errorMessage = 'This field is required';
    }

    // Email validation
    if (field.type === 'email' && field.value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(field.value)) {
            errorMessage = 'Please enter a valid email address';
        }
    }

    // Min length validation
    if (field.minLength > 0 && field.value.length < field.minLength) {
        errorMessage = `Minimum ${field.minLength} characters required`;
    }

    // Max length validation
    if (field.maxLength > 0 && field.value.length > field.maxLength) {
        errorMessage = `Maximum ${field.maxLength} characters allowed`;
    }

    // Custom pattern validation
    if (field.pattern && field.value) {
        const regex = new RegExp(field.pattern);
        if (!regex.test(field.value)) {
            errorMessage = field.dataset.patternMessage || 'Invalid format';
        }
    }

    // Update UI
    if (errorMessage) {
        field.classList.add('form-input-error');
        if (errorElement) {
            errorElement.textContent = errorMessage;
        } else {
            const error = document.createElement('p');
            error.className = 'form-error';
            error.textContent = errorMessage;
            field.parentElement.appendChild(error);
        }
    } else {
        field.classList.remove('form-input-error');
        if (errorElement) {
            errorElement.remove();
        }
    }

    return !errorMessage;
}

/**
 * Initialize auto-save functionality
 */
function initializeAutoSave() {
    const autoSaveForms = document.querySelectorAll('form[data-auto-save]');

    autoSaveForms.forEach(form => {
        const interval = parseInt(form.dataset.autoSave) || 30000;
        let timeoutId = null;

        const saveForm = () => {
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            localStorage.setItem('autosave_' + form.id, JSON.stringify(data));

            // Show subtle save indicator
            const indicator = form.querySelector('.autosave-indicator');
            if (indicator) {
                indicator.textContent = 'Saved';
                indicator.classList.add('opacity-100');
                setTimeout(() => {
                    indicator.classList.remove('opacity-100');
                }, 2000);
            }
        };

        form.addEventListener('input', () => {
            if (timeoutId) {
                clearTimeout(timeoutId);
            }
            timeoutId = setTimeout(saveForm, 5000);
        });

        // Restore saved data
        const savedData = localStorage.getItem('autosave_' + form.id);
        if (savedData) {
            try {
                const data = JSON.parse(savedData);
                Object.keys(data).forEach(key => {
                    const input = form.querySelector(`[name="${key}"]`);
                    if (input) {
                        input.value = data[key];
                    }
                });
            } catch (e) {
                console.error('Failed to restore autosaved data');
            }
        }

        // Clear autosave on successful submit
        form.addEventListener('submit', () => {
            localStorage.removeItem('autosave_' + form.id);
        });
    });
}

/**
 * Debounce utility function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle utility function
 */
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Make utilities globally available
window.FormUtils = {
    debounce,
    throttle,
    validateField,
    setLoadingState,
};
