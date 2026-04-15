<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\ObjetivoAprendizaje;
use App\Models\Programa;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CursoGestionController extends Controller
{
    /**
     * Carga la vista de gestión de cursos con sus relaciones y datos para los formularios.
     */
    public function index() {
        // Eager loading para optimizar el rendimiento y evitar múltiples consultas a la BD
        $cursos = Curso::with(['programa', 'objetivos'])->get();
        $programas = Programa::all();
        $objetivos = ObjetivoAprendizaje::with('competencia')->get();

        return view('cursos.index', compact('cursos', 'programas', 'objetivos'));
    }

    /**
     * Registra un nuevo curso y sincroniza sus objetivos de aprendizaje.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nombre_curso' => 'required|string|max:255',
            'codigo_curso' => 'required|unique:cursos,codigo_curso',
            'programa_id'  => 'required|exists:programas,id',
            'objetivos'    => 'array'
        ]);

        // Creación del registro principal
        $curso = Curso::create($request->only('nombre_curso', 'codigo_curso', 'programa_id'));

        // Lógica de sincronización Many-to-Many con atributos adicionales en la tabla pivote
        if ($request->has('objetivos')) {
            $syncData = [];
            foreach ($request->objetivos as $objId) {
                // Se asigna el nivel de contribución (I, F, V) extraído dinámicamente del request
                $syncData[$objId] = ['nivel_contribucion' => $request->niveles[$objId] ?? 'I'];
            }
            // sync() se encarga de insertar las relaciones en la tabla 'objetivos_curso'
            $curso->objetivos()->sync($syncData);
        }

        return response()->json(['success' => true, 'message' => 'Curso creado exitosamente']);
    }

    /**
     * Actualiza la información del curso y refresca la relación de objetivos.
     */
    public function update(Request $request, Curso $curso): JsonResponse
    {
        $request->validate([
            'nombre_curso' => 'required|string|max:255',
            'codigo_curso' => 'required|unique:cursos,codigo_curso,' . $curso->id, // Ignora el ID actual en la validación unique
            'programa_id'  => 'required|exists:programas,id',
        ]);

        $curso->update($request->only('nombre_curso', 'codigo_curso', 'programa_id'));

        // Sincronización dinámica: actualiza, añade o elimina relaciones según lo seleccionado
        if ($request->has('objetivos')) {
            $syncData = [];
            foreach ($request->objetivos as $objId) {
                $syncData[$objId] = ['nivel_contribucion' => $request->niveles[$objId] ?? 'I'];
            }
            $curso->objetivos()->sync($syncData);
        } else {
            // Si no se envían objetivos, se limpian todas las relaciones existentes
            $curso->objetivos()->detach();
        }

        return response()->json(['success' => true, 'message' => 'Curso actualizado']);
    }

    /**
     * Elimina el registro del curso.
     */
    public function destroy(Curso $curso) {
        $curso->delete(); // Las relaciones en la tabla pivote se eliminan automáticamente si se definió 'onDelete cascade' en la migración
        return back()->with('success', 'Curso eliminado');
    }
}
