
// Configurar eventos al cargar el DOM
document.addEventListener('DOMContentLoaded', function () {
    setupSearchButton();
    setupFileInput();
});


// Configura el evento del botón de búsqueda por usuario.
function setupSearchButton() {
    const button = document.getElementById("btnBuscarUser");
    if (!button) return;

    button.addEventListener("click", function (event) {
        event.preventDefault();
        redirectToUserCertificates();
    });
}


//  Redirige a la URL de certificados según la cédula ingresada.
function redirectToUserCertificates() {
    const cedulaInput = document.getElementById("cedula");
    if (!cedulaInput) return;

    const id = cedulaInput.value.trim();
    if (id) {
        let url = '';
        if (window.location.href.includes('volantes')) {
            url = `/volantes/upload/${id}`;
        } else if (window.location.href.includes('certificados')) {
            url = `/certificados/upload/${id}`;
        } else if (window.location.href.includes('transporte')) {
            url = `/transporte/upload/${id}`;
        }

        console.log(`Redirigiendo a: ${url}`);
        window.location.href = url;
    } else {
        alert("Por favor, ingrese una cédula válida.");
    }
}


//  Configura el evento para mostrar los nombres de archivos seleccionados.
function setupFileInput() {
    const fileInput = document.getElementById('archivos');
    const fileNamesDisplay = document.getElementById('file-names');
    if (!fileInput || !fileNamesDisplay) return;

    fileInput.addEventListener('change', function () {
        updateFileNamesDisplay(this.files, fileNamesDisplay);
    });
}


//  Actualiza el texto que muestra los nombres de los archivos seleccionados.

function updateFileNamesDisplay(files, displayElement) {
    const fileNames = Array.from(files)
        .map(file => file.name)
        .join(', ');

    displayElement.textContent = fileNames
        ? fileNames
        : 'No se ha seleccionado ningún archivo';
}