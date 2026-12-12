document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.toggle');
    const nav = document.querySelector('.nav nav');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', event => {
            if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
                event.preventDefault();
                return;
            }

            if (form.checkValidity()) {
                const button = form.querySelector('button[type="submit"],button:not([type])');

                if (button && !button.disabled) {
                    button.dataset.originalText = button.textContent;
                    button.textContent = 'Please wait…';
                    button.disabled = true;
                }
            }
        });
    });

    const photoInput = document.querySelector('input[type="file"][name="photos[]"]');

    if (photoInput) {
        photoInput.addEventListener('change', () => {
            const feedback = document.querySelector('.file-feedback');
            const files = [...photoInput.files];
            const invalid = files.filter(file =>
                file.size > 5 * 1024 * 1024
                || !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)
            );

            if (files.length > 5 || invalid.length) {
                feedback.textContent = 'Choose no more than 5 JPG, PNG or WebP images, each up to 5 MB.';
                photoInput.setCustomValidity('Please check your selected photos.');
            } else {
                feedback.textContent = files.length ? `${files.length} photo(s) selected.` : '';
                photoInput.setCustomValidity('');
            }
        });
    }
});
