<?php

namespace App\Providers;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Directiva para mostrar la tarjeta de prestamo
        Blade::directive('PrestamoCard', function ($expression) {
            return "<?php echo view('components.prestamos.card', $expression)->render(); ?>";
        });

        Blade::directive('endPrestamoCard', function () {
            return ''; // esta directiva solo sirve para cerrar la llamada y no necesita contenido
        });

        // Directiva para mostrar la tarjeta Inventarios
        Blade::directive('InventarioCard', function ($expression) {
            return "<?php echo view('components.Inventarios.card', $expression)->render(); ?>";
        });

        Blade::directive('endInventarioCard', function () {
            return '';
        });
    }
}
