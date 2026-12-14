import './components/navbar.js';
import './components/faqs.js';
import './components/typewriter.js';
import './components/marquee.js';
import './components/dropdown.js';
import './components/tabs.js';
// import './components/accordion.js';
import './components/counter.js';
import './components/reveal.js';
import './components/testimonials.js';
import './components/video.js';
import './components/showcase.js';
import './components/scroll-top.js';
import './components/tips-switcher.js';
document.addEventListener('submit', async (event) => {
    const form = event.target;

    if (!form.matches('[data-ajax-form]')) {
        return;
    }

    event.preventDefault();

    const button = form.querySelector('[type="submit"]');
    const message = form.querySelector('[data-form-message]');

    const formData = new FormData(form);

    // Clear previous validation errors
    form.querySelectorAll('[data-error-for]').forEach((error) => {
        error.textContent = '';
    });

    form.querySelectorAll('.is-invalid').forEach((field) => {
        field.classList.remove('is-invalid');
    });

    if (button) {
        button.disabled = true;
        button.classList.add('is-loading');
    }

    if (message) {
        message.textContent = '';
        message.classList.remove('is-success', 'is-error');
    }

    try {
        const response = await fetch(form.action, {
            method: form.method || 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: formData,
        });

        const data = await response.json();

        // Validation errors
        if (response.status === 422) {
            Object.entries(data.errors || {}).forEach(([field, errors]) => {
                const input = form.querySelector(`[name="${field}"]`);
                const errorElement = form.querySelector(
                    `[data-error-for="${field}"]`
                );

                if (input) {
                    input.classList.add('is-invalid');
                }

                if (errorElement) {
                    errorElement.textContent = Array.isArray(errors)
                        ? errors[0]
                        : errors;
                }
            });

            return;
        }

        // Other errors
        if (!response.ok) {
            throw new Error(data.message || 'Something went wrong.');
        }

        // Success
        if (message) {
            message.textContent = data.message || 'Success.';
            message.classList.add('is-success');

            setTimeout(() => {
                message.textContent = '';
                message.classList.remove('is-success');
            }, 3000);
        }

        form.reset();

    } catch (error) {
        console.error('AJAX form error:', error);

        if (message) {
            message.textContent =
                error.message || 'Something went wrong.';
            message.classList.add('is-error');
        }

    } finally {
        if (button) {
            button.disabled = false;
            button.classList.remove('is-loading');
        }
    }
});


