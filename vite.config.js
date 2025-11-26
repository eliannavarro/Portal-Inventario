import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // LLAMADO DE SCSS
                // 'resources/sass/app.scss',

                // LLAMADO DE CSS
                'resources/css/errors.css',
                'resources/css/favorites.css',
                'resources/css/indexMain.css',
                'resources/css/layout.css',
                'resources/css/loginStyle.css',
                'resources/css/notifications.css',
                'resources/css/actualizar/actualizar.css',
                'resources/css/devoluciones/devoluciones.css',
                'resources/css/documentos/documentos.css',
                'resources/css/especificas/especifica.css',
                'resources/css/inventarios/inventario.css',
                'resources/css/inventarios/salidas.css',
                'resources/css/inventarios/modal/modal.css',
                'resources/css/lentes/auxLentes.css',
                'resources/css/prestamos/credito_comba.css',
                'resources/css/prestamos/prestamo.css',
                'resources/css/solicitudes/history.css',
                'resources/css/solicitudes/solicitudes_afiliacion.css',
                'resources/css/solicitudes/solicitudes_caja_compensacion.css',
                'resources/css/solicitudes/solicitudes_eps.css',
                'resources/css/solicitudes/solicitudes_lista.css',
                'resources/css/solicitudes/solicitudes_lista_admin.css',
                'resources/css/users/edit.css',
                'resources/css/users/profile.css',
                'resources/css/users/users.css',
                'resources/css/especificas/especifica.css',
                'resources/css/documentos/transporte/transporte.css',
                
                // LLAMADO DE JAVASCRIPT
                'resources/js/bootstrap.js',
                'resources/js/inventarios/modal/modalEntrada.js',
                'resources/js/inventarios/modal/modalSalida.js',
                'resources/js/inventarios/inventario.js',
                'resources/js/documentos.js',
                'resources/js/notification.js',
                'resources/js/sidebar.js',
                'resources/js/toggleDescription.js',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
});
