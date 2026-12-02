const menuToggle = document.querySelector('[data-menu-toggle]');
const mobileMenu = document.querySelector('#mobile-menu');

if (menuToggle instanceof HTMLButtonElement && mobileMenu instanceof HTMLElement) {
    const openIcon = menuToggle.querySelector('[data-menu-open-icon]');
    const closeIcon = menuToggle.querySelector('[data-menu-close-icon]');

    const setMenuOpen = (isOpen) => {
        mobileMenu.classList.toggle('hidden', !isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        openIcon?.classList.toggle('hidden', isOpen);
        closeIcon?.classList.toggle('hidden', !isOpen);
    };

    menuToggle.addEventListener('click', () => {
        setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
    });

    mobileMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenuOpen(false));
    });
}

const passwordToggle = document.querySelector('[data-password-toggle]');
const passwordInput = document.querySelector('#password');

if (passwordToggle instanceof HTMLButtonElement && passwordInput instanceof HTMLInputElement) {
    passwordToggle.addEventListener('click', () => {
        const isPasswordVisible = passwordInput.type === 'password';

        passwordInput.type = isPasswordVisible ? 'text' : 'password';
        passwordToggle.setAttribute('aria-label', isPasswordVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        passwordToggle.setAttribute('aria-pressed', String(isPasswordVisible));
    });
}
