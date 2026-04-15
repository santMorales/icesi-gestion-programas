@extends('layouts.app')

@push('styles')
    {{-- Carga de estilos específicos para la matriz mediante Vite --}}
    @vite(['resources/css/matriz.css'])
@endpush

@section('content')
<div class="max-w-full mx-auto bg-white shadow-xl rounded-lg overflow-hidden border border-gray-200">

    {{-- Encabezado: Muestra el nombre del programa dinámicamente --}}
    <div class="bg-blue-900 p-4 text-white text-center">
        <h1 class="text-xl font-bold uppercase tracking-widest">Matriz de Competencias y Objetivos de Aprendizaje</h1>
        <p class="text-sm opacity-80">Programa: {{ $programa->nombre ?? 'Ingeniería de Sistemas' }}</p>
    </div>

    {{-- Filtro de Búsqueda: Permite filtrar los cursos en tiempo real --}}
    <div class="p-4 bg-gray-50 border-b">
        <form action="{{ route('matrix.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="buscar" placeholder="Buscar curso..." value="{{ request('buscar') }}"
                class="flex-1 p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition font-semibold text-sm">
                Buscar
            </button>
            @if (request('buscar'))
                <a href="{{ route('matrix.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg text-sm flex items-center">Limpiar</a>
            @endif
        </form>
    </div>

    {{-- Matriz Dinámica: Generación de tabla cruzada (Cursos vs Objetivos) --}}
    <div class="overflow-x-auto">
        <table class="w-full border-collapse matriz-table">
            <thead>
                {{-- Nivel 1 de Cabecera: Agrupación por Competencias --}}
                <tr class="bg-gray-100 text-[10px] uppercase">
                    <th rowspan="2" class="border p-4 w-64 text-left italic bg-gray-200">Curso</th>
                    @php
                        // Lógica de presentación: Agrupación para calcular el colspan dinámico
                        $objetivosAgrupados = $todosLosObjetivos->groupBy('competencia_id');
                    @endphp
                    @foreach ($objetivosAgrupados as $comp_id => $objs)
                        @php $competencia = $objs->first()->competencia; @endphp
                        <th colspan="{{ $objs->count() }}" class="border p-2 bg-blue-50 text-blue-800 border-b-2 border-b-blue-200">
                            {{ $competencia->nombre }}
                        </th>
                    @endforeach
                </tr>
                {{-- Nivel 2 de Cabecera: Listado individual de Objetivos --}}
                <tr class="bg-gray-50 text-[9px]">
                    @foreach ($todosLosObjetivos as $obj)
                        <th class="border p-2 w-32 font-semibold text-gray-700">
                            {{ $obj->nombre }}
                            <p class="font-normal text-[8px] text-gray-400 mt-1 leading-tight lowercase">
                                {{ Str::limit($obj->descripcion, 50) }}
                            </p>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($cursos as $curso)
                    <tr class="hover:bg-blue-50/30 transition-colors">
                        <td class="border p-3 font-bold text-gray-800 bg-gray-50/30">
                            {{ $curso->nombre_curso }}
                            <span class="block text-[10px] font-mono text-gray-400 uppercase">{{ $curso->codigo_curso }}</span>
                        </td>

                        {{-- Verificación de relación curso-objetivo y nivel de contribución --}}
                        @foreach ($todosLosObjetivos as $obj)
                            <td class="border p-3 text-center">
                                @php
                                    $relacion = $curso->objetivos->where('id', $obj->id)->first();
                                @endphp

                                @if ($relacion)
                                    {{-- Badge dinámico según el nivel (I, F, V) --}}
                                    <span class="nivel-badge nivel-{{ strtolower($relacion->pivot->nivel_contribucion) }}">
                                        {{ $relacion->pivot->nivel_contribucion }}
                                    </span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td colspan="100" class="p-10 text-center text-gray-400 italic">No se encontraron cursos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Leyenda de la Matriz --}}
    <div class="p-4 bg-gray-50 text-[10px] flex gap-6 justify-center border-t border-gray-100 text-gray-500 uppercase font-bold">
        <span class="flex items-center"><span class="w-2 h-2 bg-yellow-400 rounded-full mr-2"></span> I: Introduce</span>
        <span class="flex items-center"><span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span> F: Fortalece</span>
        <span class="flex items-center"><span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span> V: Valida</span>
    </div>

    {{-- Dashboard de Indicadores: Análisis gráfico del estado del programa --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 px-4 py-4">
        {{-- Métrica de Objetivos sin cobertura --}}
        <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
            <h3 class="text-sm font-bold text-gray-500 uppercase mb-4 text-center">Objetivos sin Asignar</h3>
            <div class="relative h-40"><canvas id="chartObjetivos"></canvas></div>
            <p class="text-center mt-2 text-xs font-semibold text-gray-400">{{ number_format($porcentajeObjSinAsignar, 1) }}%</p>

            @if($listaObjSinAsignar->isNotEmpty())
                <div class="mt-4 p-2 bg-red-50 rounded text-[9px] text-red-700">
                    <strong>Pendientes:</strong> {{ $listaObjSinAsignar->pluck('nombre')->implode(', ') }}
                </div>
            @endif
        </div>

        {{-- Métrica de Competencias sin desarrollo --}}
        <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
            <h3 class="text-sm font-bold text-gray-500 uppercase mb-4 text-center">Competencias sin Objetivos</h3>
            <div class="relative h-40"><canvas id="chartCompetencias"></canvas></div>
            <p class="text-center mt-2 text-xs font-semibold text-gray-400">{{ number_format($porcentajeCompSinObj, 1) }}%</p>

            @if($listaCompSinObj->isNotEmpty())
                <div class="mt-4 p-2 bg-amber-50 rounded text-[9px] text-amber-700">
                    <strong>Sin Objetivos:</strong> {{ $listaCompSinObj->pluck('nombre')->implode(', ') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
    {{-- Librería de gráficos y script personalizado para inicialización --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/js/matriz-charts.js'])
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Comunicación de datos de PHP/Laravel hacia JavaScript
            window.setupMatrizCharts({
                objSinAsignar: {{ $porcentajeObjSinAsignar }},
                compSinObj: {{ $porcentajeCompSinObj }},
                detallesObj: @json($listaObjSinAsignar->pluck('nombre')),
                detallesComp: @json($listaCompSinObj->pluck('nombre'))
            });
        });
    </script>
@endpush
