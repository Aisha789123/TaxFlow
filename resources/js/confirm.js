// Ask for confirmation before submitting any form with a data-confirm attribute.
// One listener on the document covers every form, so the views need no inline scripts.
document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-confirm]');

    if (form && ! window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});
