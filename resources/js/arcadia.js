// Petites interactions front pour Zoo Arcadia
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('img[data-image-fallback]').forEach((image) => {
        const placeholder = image.parentElement?.querySelector('[data-image-placeholder]');

        const showPlaceholder = () => {
            image.hidden = true;
            if (placeholder) {
                placeholder.hidden = false;
            }
        };

        image.addEventListener('error', showPlaceholder, { once: true });

        if (image.complete && image.naturalWidth === 0) {
            showPlaceholder();
        }
    });

    const confirmForms = document.querySelectorAll('form[data-confirm]');

    confirmForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Confirmer cette action ?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    const reviewForm = document.querySelector('[data-async-review]');

    if (reviewForm) {
        reviewForm.addEventListener('submit', async (event) => {
            const feedback = reviewForm.querySelector('[data-review-feedback]');
            const submitButton = reviewForm.querySelector('button[type="submit"]');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            if (!csrfToken || !feedback || !submitButton) {
                console.error('Le formulaire d’avis est incomplet pour l’envoi asynchrone.');
                return;
            }

            event.preventDefault();
            feedback.className = 'alert arcadia-feedback';
            feedback.textContent = '';
            submitButton.disabled = true;

            try {
                const response = await fetch(reviewForm.action, {
                    method: reviewForm.method || 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: new FormData(reviewForm),
                });
                const result = await response.json();

                if (!response.ok) {
                    const validationMessages = Object.values(result.errors || {}).flat();
                    throw new Error(validationMessages.join(' ') || result.message || 'Impossible d’envoyer votre avis.');
                }

                feedback.classList.add('alert-success');
                feedback.textContent = result.message;
                reviewForm.reset();
            } catch (error) {
                feedback.classList.add('alert-danger');
                feedback.textContent = error instanceof Error
                    ? error.message
                    : 'Une erreur réseau a empêché l’envoi de votre avis.';
            } finally {
                submitButton.disabled = false;
            }
        });
    }

    document.querySelectorAll('[data-animal-filter]').forEach((filterPanel) => {
        const searchInput = filterPanel.querySelector('[data-animal-search]');
        const habitatSelect = filterPanel.querySelector('[data-habitat-select]');
        const animalItems = document.querySelectorAll('[data-animal-item]');

        const applyFilters = () => {
            const search = (searchInput?.value || '').trim().toLocaleLowerCase();
            const habitatId = habitatSelect?.value || '';

            animalItems.forEach((item) => {
                const matchesSearch = (item.dataset.search || '').toLocaleLowerCase().includes(search);
                const matchesHabitat = !habitatId || item.dataset.habitat === habitatId;
                item.hidden = !matchesSearch || !matchesHabitat;
            });
        };

        searchInput?.addEventListener('input', applyFilters);
        habitatSelect?.addEventListener('change', applyFilters);
    });

    document.querySelectorAll('[data-report-search]').forEach((searchInput) => {
        const reportItems = document.querySelectorAll('[data-report-item]');

        searchInput.addEventListener('input', () => {
            const search = searchInput.value.trim().toLocaleLowerCase();
            reportItems.forEach((item) => {
                item.hidden = !(item.dataset.search || '').toLocaleLowerCase().includes(search);
            });
        });
    });
});