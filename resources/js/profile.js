// On the "Mijn gegevens" page: show the partner fields only when "Ik heb een fiscaal partner" is checked.
document.getElementById('has_partner')?.addEventListener('change', (event) => {
    document.getElementById('partner-fields')?.classList.toggle('hidden', ! event.target.checked);
});
