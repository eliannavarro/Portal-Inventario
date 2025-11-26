<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\FavoriteSection;

class FavoriteSectionController extends Controller
{
    private array $sections = [];

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->sections = $this->getSections();
            return $next($request);
        });
    }

    /**
     * Obtiene las secciones disponibles según el rol del usuario.
     */
    private function getSections(): array
    {
        $user = auth()->user();

        if ($user && $user->hasRole('administrador')) {
            return [
                "Gestión de Inventario" => route('inventarios.index'),
                "Lista de Productos" => route('inventarios.producto.index'),
                "Crear Inventario" => route('inventarios.create.show'),
                "Entradas de Inventario" => route('inventarios.entrada.index'),
                "Registrar Entrada" => route('inventarios.entrada.store'),
                "Salidas de Inventario" => route('inventarios.salida.index'),
                "Registrar Salida" => route('inventarios.salida.store'),
                "Listar Solicitudes" => route('solicitudes.admin.index'),
                "Certificados" => route('certificados.index', ['route' => 'default']),
                "Subir Certificado" => route('certificados.store'),
                "Usuarios" => route('users.index'),
                "Filtrar Usuarios" => route('users.filtrar'),
            ];
        } else {
            return [
                "Préstamos" => route('prestamo.show'),
                "Descargar Préstamo" => route('prestamo.download'),
                "Formato Combarranquilla" => route('prestamo.show.combarranquilla'),
                "Solicitar Préstamo TIC Primas" => route('formulario.users.tic.store.primas'),
                "Solicitar Préstamo TIC Sueldo" => route('formulario.users.tic.store.sueldo'),
                "Solicitar Préstamo RIB Primas" => route('formulario.users.rib.store.primas'),
                "Solicitar Préstamo RIB Sueldo" => route('formulario.users.rib.store.sueldo'),
                "Solicitudes Generales" => route('solicitudes.index'),
                "Solicitudes Específicas" => route('especificas.index'),
                "Afiliación EPS" => route('solicitudes.show.eps'),
                "Afiliación Caja de Compensación" => route('solicitudes.show.caja'),
                "Documentos" => route('documentos.index'),
                "Certificados" => route('certificados.index', ['route' => 'default']),
                "Subir Certificado" => route('certificados.store'),
            ];
        }
    }

    /**
     * Muestra la vista de favoritos del usuario.
     */
    public function favorites()
    {
        $user = Auth::user();
        $favorites = $user->favoriteSections;

        return view('users.favorites', [
            'favorites' => $favorites,
            'sections' => $this->sections
        ]);
    }

    /**
     * Almacena una nueva sección favorita para el usuario.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $validSections = array_keys($this->sections);

        // Validar que la sección seleccionada sea válida
        $request->validate([
            'section_name' => 'required|string|in:' . implode(',', $validSections),
        ]);

        // Verificar que el usuario no tenga más de 3 favoritos
        if ($user->favoriteSections()->count() >= 3) {
            return back()->with('error', 'Solo puedes seleccionar hasta 3 secciones favoritas.');
        }

        // Guardar la nueva sección favorita
        FavoriteSection::create([
            'user_id' => $user->id,
            'section_name' => $request->section_name,
            'section_url' => $this->sections[$request->section_name], // Asignar URL correspondiente
        ]);

        return back()->with('success', 'Sección añadida a favoritos.');
    }

    /**
     * Elimina una sección favorita del usuario.
     */
    public function destroy($id)
    {
        $favorite = FavoriteSection::findOrFail($id);

        if ($favorite->user_id === Auth::id()) {
            $favorite->delete();
            return back()->with('success', 'Sección eliminada de favoritos.');
        }

        return back()->with('error', 'No tienes permiso para eliminar esta sección.');
    }
}
