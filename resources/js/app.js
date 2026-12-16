// Shared UI enhancements for the E-Katalog app.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-submit-once]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');

            if (!button) {
                return;
            }

            button.disabled = true;
            button.classList.add('cursor-not-allowed', 'opacity-70');
            button.dataset.originalLabel = button.textContent.trim();
            button.textContent = 'Menyimpan...';
        });
    });
});
