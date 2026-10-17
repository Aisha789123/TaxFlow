// On small screens the sidebar menu is hidden; the "Menu" button opens and closes it.
// From the md breakpoint the sidebar is always visible through its md:flex class.
const menuButton = document.querySelector('[aria-controls="hoofdmenu"]');
const menu = document.getElementById('hoofdmenu');

if (menuButton && menu) {
    const setOpen = (open) => {
        menu.classList.toggle('hidden', ! open);
        menu.classList.toggle('flex', open);
        menuButton.setAttribute('aria-expanded', String(open));
    };

    menuButton.addEventListener('click', () => {
        setOpen(menuButton.getAttribute('aria-expanded') !== 'true');
    });

    // Escape closes the open menu and puts the focus back on the button.
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            menuButton.focus();
        }
    });
}
