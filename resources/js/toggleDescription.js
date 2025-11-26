document.addEventListener("DOMContentLoaded", function () {
    function initToggleForMobile() {
        const isMobile = window.matchMedia("(max-width: 700px)").matches;
        const cards = document.querySelectorAll(".card-body");

        if (isMobile) {
            // Agregar evento si es móvil
            cards.forEach(card => {
                card.addEventListener("click", toggleDescription);
            });
        } else {
            // Quitar eventos si no es móvil
            cards.forEach(card => {
                card.removeEventListener("click", toggleDescription);
            });
        }
    }

    function toggleDescription() {
        const shortDescription = this.querySelector('.description.short');
        const fullDescription = this.querySelector('.description.full');

        if (fullDescription.style.display === 'none' || fullDescription.style.display === '') {
            fullDescription.style.display = 'block';
            shortDescription.style.display = 'none';
        } else {
            fullDescription.style.display = 'none';
            shortDescription.style.display = 'inline';
        }
    }

    // Ejecutar la función al cargar la página
    initToggleForMobile();

    // Volver a comprobar cuando la pantalla cambie de tamaño
    window.addEventListener("resize", initToggleForMobile);
});
