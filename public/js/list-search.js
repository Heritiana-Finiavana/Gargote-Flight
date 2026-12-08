/**
 * Recherche textuelle avec délai de déclenchement (debounce 400ms) sur les formulaires GET de listes.
 */
(function () {
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('input[data-debounce-search="true"]').forEach((input) => {
            let timer = null;
            const form = input.closest('form');
            if (!form) return;

            input.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    const pageInput = form.querySelector('input[name="page"]');
                    if (pageInput) {
                        pageInput.value = '1';
                    }
                    form.submit();
                }, 400);
            });
        });
    });
})();
