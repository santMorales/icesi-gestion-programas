<?php

namespace App\Http\Controllers;

use App\Models\ObjetivoAprendizaje;
use App\Models\Competencia;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class ObjetivoController extends Controller
{
    /**
     * Renderiza la vista principal de objetivos.
     * Utiliza Eager Loading para optimizar la carga de competencias asociadas.
     */
    public function index(): View
    {
        // Se cargan los objetivos con su relación 'competencia' para evitar el problema de consultas N+1
        $objetivos = ObjetivoAprendizaje::with('competencia')->get();

        // Se obtienen todas las competencias para popular los selectores en los formularios de creación/edición
        $competencias = Competencia::all();

        return view('objetivos.index', compact('objetivos', 'competencias'));
    }

    /**
     * Procesa la creación de un nuevo objetivo.
     * Diseñado para responder a peticiones asíncronas (AJAX/Fetch) desde un modal.
     */
    public function store(Request $request): JsonResponse
    {
        // Validación rigurosa de datos de entrada antes de la persistencia
        $data = $request->validate([
            'nombre'         => 'required|string|max:255',
            'descripcion'    => 'required|string',
            'competencia_id' => 'required|exists:competencias,id' // Valida integridad referencial
        ]);

        ObjetivoAprendizaje::create($data);

        return response()->json(['success' => true, 'message' => 'Objetivo creado con éxito']);
    }

    /**
     * Actualiza un registro existente mediante Route Model Binding.
     * Devuelve una respuesta JSON para facilitar la actualización dinámica de la UI.
     */
    public function update(Request $request, ObjetivoAprendizaje $objetivo): JsonResponse
    {
        $data = $request->validate([
            'nombre'         => 'required|string|max:255',
            'descripcion'    => 'required|string',
            'competencia_id' => 'required|exists:competencias,id'
        ]);

        $objetivo->update($data);

        return response()->json(['success' => true, 'message' => 'Objetivo actualizado']);
    }

    /**
     * Elimina un objetivo de la base de datos.
     * Utiliza una redirección simple con mensaje de sesión para retroalimentar al usuario.
     */
    public function destroy(ObjetivoAprendizaje $objetivo)
    {
        $objetivo->delete();
        return back()->with('success', 'Objetivo eliminado correctamente');
    }
}
