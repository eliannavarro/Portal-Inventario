import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    setupLogout();
    setupProfileDropdown();
});

function setupLogout() {
    const logoutLink = document.getElementById('logout-link');
    if (!logoutLink) return;

    logoutLink.addEventListener('click', (event) => {
        event.preventDefault();

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = window.logoutConfig.url;

        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = window.logoutConfig.csrfToken;

        form.appendChild(tokenInput);
        document.body.appendChild(form);
        form.submit();
    });
}

function setupProfileDropdown() {
    const profileDropdown = document.getElementById('profile-dropdown');
    const toggleButton = document.querySelector('.user-profile');
    if (!profileDropdown || !toggleButton) return;

    toggleButton.addEventListener('click', (event) => {
        profileDropdown.classList.toggle('d-none');
        profileDropdown.classList.toggle('d-block');
        event.stopPropagation();
    });

    document.addEventListener('click', (event) => {
        if (!profileDropdown.contains(event.target) && !toggleButton.contains(event.target)) {
            profileDropdown.classList.add('d-none');
            profileDropdown.classList.remove('d-block');
        }
    });
}
