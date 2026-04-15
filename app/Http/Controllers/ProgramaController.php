<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\ObjetivoAprendizaje;
use App\Models\Competencia;
use App\Models\Programa;
use Illuminate\Http\Request;

class ProgramaController extends Controller
{
    /**
     * Gestiona la visualización de la matriz, aplica filtros de búsqueda
     * y genera indicadores de cumplimiento para el programa académico.
     */
    public function index(Request $request)
    {
        // 1. Carga de datos con Eager Loading para optimizar el rendimiento de la base de datos
        // Se traen los cursos con sus programas, objetivos y las competencias de dichos objetivos.
        $query = Curso::with(['programa', 'objetivos.competencia']);

        // 2. Implementación de buscador funcional por nombre o código de curso
        if ($request->has('buscar') && $request->buscar != '') {
            $query->where('nombre_curso', 'like', '%' . $request->buscar . '%')
                  ->orWhere('codigo_curso', 'like', '%' . $request->buscar . '%');
        }

        $cursos = $query->get();
        $todosLosObjetivos = ObjetivoAprendizaje::all();
        $programa = Programa::first();

        // --- LÓGICA DE ANÁLISIS E INDICADORES ---

        // 1. Análisis de Objetivos: Identifica cuántos objetivos no han sido vinculados a ningún curso
        $totalObjetivos = $todosLosObjetivos->count();
        $listaObjSinAsignar = ObjetivoAprendizaje::doesntHave('cursos')->get(['nombre']);
        $conteoObjSinAsignar = $listaObjSinAsignar->count();

        // Cálculo porcentual de cobertura de objetivos
        $porcentajeObjSinAsignar = $totalObjetivos > 0
            ? ($conteoObjSinAsignar / $totalObjetivos) * 100
            : 0;

        // 2. Análisis de Competencias: Detecta competencias huérfanas (sin objetivos asociados)
        $totalCompetencias = Competencia::count();
        $listaCompSinObj = Competencia::doesntHave('objetivos')->get(['nombre']);
        $conteoCompSinObj = $listaCompSinObj->count();

        // Cálculo porcentual de competencias sin desarrollar
        $porcentajeCompSinObj = $totalCompetencias > 0
            ? ($conteoCompSinObj / $totalCompetencias) * 100
            : 0;

        // Retorno a la vista con el set de datos e indicadores procesados
        return view('matrix.index', compact(
            'cursos',
            'todosLosObjetivos',
            'programa',
            'porcentajeObjSinAsignar',
            'porcentajeCompSinObj',
            'listaObjSinAsignar',
            'listaCompSinObj'
        ));
    }
}
