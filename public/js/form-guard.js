/**
 * Protection client anti-double clic sur les formulaires POST.
 * Verrouille les boutons de soumission lors de l'envoi et affiche un spinner SVG.
 */
(function () {
    const SPINNER_SVG =
        '<svg class="w-4 h-4 animate-spin inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">' +
        '<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>' +
        '<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>' +
        '</svg>';

    function lockForm(form) {
        if (form.dataset.submitting === 'true') {
            return false;
        }
        form.dataset.submitting = 'true';

        const submitButtons = form.querySelectorAll('button[type="submit"], input[type="submit"]');
        submitButtons.forEach((btn) => {
            btn.disabled = true;
            btn.classList.add('opacity-70', 'cursor-not-allowed');
            if (btn.tagName === 'BUTTON') {
                btn.dataset.originalHtml = btn.innerHTML;
                const label = btn.dataset.loadingText || 'Traitement...';
                btn.innerHTML = '<span class="inline-flex items-center gap-2">' + SPINNER_SVG + '<span>' + label + '</span></span>';
            }
        });
        return true;
    }

    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) return;
        document.querySelectorAll('form[data-submitting="true"]').forEach((form) => {
            delete form.dataset.submitting;
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((btn) => {
                btn.disabled = false;
                btn.classList.remove('opacity-70', 'cursor-not-allowed');
                if (btn.tagName === 'BUTTON' && btn.dataset.originalHtml) {
                    btn.innerHTML = btn.dataset.originalHtml;
                }
            });
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('form[method="POST"], form[method="post"], form[data-guard="true"]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (!form.checkValidity()) {
                    return;
                }
                if (!lockForm(form)) {
                    event.preventDefault();
                }
            });
        });
    });
})();
