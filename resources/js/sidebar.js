const menuToggle = document.getElementById('menu-toggle');
const sidebar = document.querySelector('.sidebar');
const content = document.querySelector('.content');
const toggleButton = document.querySelector('.user-profile');

document.addEventListener('DOMContentLoaded', function () {
    // Verificamos que el sidebar existe antes de modificar clases
    if (!sidebar) return;

    adjustSidebar();

    // Escuchar cambios en el tamaño de la ventana
    window.addEventListener('resize', adjustSidebar);

    // Asegurar que el botón existe antes de agregar eventos
    if (menuToggle) {
        menuToggle.addEventListener('click', toggleSidebar);
    }

    if (content) {
        content.addEventListener('click', hideSidebarOnClick);
        content.addEventListener('scroll', hideSidebarOnScroll);
    }

    if (toggleButton) {
        toggleButton.addEventListener('click', hideSidebarOnClick);
    }
});

function adjustSidebar() {
    if (window.innerWidth <= 700) {
        sidebar.classList.remove('mobile-visible');
        sidebar.classList.add('mobile-collapsed');
    } else {
        sidebar.classList.remove('mobile-collapsed');
        sidebar.classList.remove('desktop-collapsed');
    }
}

function toggleSidebar() {
    if (!sidebar) return;

    if (window.innerWidth <= 1141) {
        sidebar.classList.toggle('mobile-visible');
        sidebar.classList.toggle('mobile-collapsed');
    } else {
        sidebar.classList.toggle('desktop-collapsed');
    }
}

function hideSidebarOnClick() {
    if (!sidebar) return;

    if (window.innerWidth <= 1141) {
        sidebar.classList.remove('mobile-visible');
        sidebar.classList.add('mobile-collapsed');
    }
}

function hideSidebarOnScroll() {
    if (!sidebar) return;

    if (window.innerWidth <= 1141) {
        sidebar.classList.remove('mobile-visible');
        sidebar.classList.add('mobile-collapsed');
    }
}
