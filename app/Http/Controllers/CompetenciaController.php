<?php

namespace App\Http\Controllers;

use App\Models\Competencia;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class CompetenciaController extends Controller
{
    /**
     * Muestra el listado de competencias.
     * Utiliza withCount para cargar de forma eficiente el número de objetivos relacionados.
     */
    public function index(): View
    {
        // Se genera automáticamente un atributo 'objetivos_count' sin realizar consultas pesadas
        $competencias = Competencia::withCount('objetivos')->get();
        return view('competencias.index', compact('competencias'));
    }

    /**
     * Registra una nueva competencia mediante una petición asíncrona.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'required|string'
        ]);

        Competencia::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Competencia creada con éxito'
        ]);
    }

    /**
     * Actualiza los datos de una competencia existente.
     */
    public function update(Request $request, Competencia $competencia): JsonResponse
    {
        $data = $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'required|string'
        ]);

        $competencia->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Competencia actualizada con éxito'
        ]);
    }

    /**
     * Elimina una competencia aplicando validaciones de integridad referencial.
     */
    public function destroy(Competencia $competencia): RedirectResponse
    {
        // REGLA DE NEGOCIO: Impedir la eliminación si existen objetivos vinculados.
        // Esto evita dejar registros "huérfanos" en la base de datos.
        if ($competencia->objetivos()->count() > 0) {
            return back()->with('error', 'No se puede eliminar la competencia "' . $competencia->nombre . '" porque tiene objetivos asociados.');
        }

        try {
            $competencia->delete();
            return back()->with('success', 'Competencia eliminada correctamente.');
        } catch (\Exception $e) {
            // Manejo de excepciones para capturar errores inesperados a nivel de servidor o DB
            return back()->with('error', 'Ocurrió un error inesperado al intentar eliminar la competencia.');
        }
    }
}
