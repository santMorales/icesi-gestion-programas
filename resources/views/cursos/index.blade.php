@extends('layouts.app')

@push('styles')
    {{-- Inyección de estilos específicos para la interfaz de cursos mediante Vite --}}
    {{-- Permite mantener el CSS modular y cargarlo solo cuando se visita esta ruta --}}
    @vite(['resources/css/cursos.css'])
@endpush

@section('content')
    {{-- Header de Sección: Incluye título dinámico y disparador para creación --}}
    {{-- Estructura Flexbox para alinear el título y el botón de acción principal --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Gestión de Cursos</h2>
            <p class="text-sm text-slate-500">Administración de la oferta académica y códigos</p>
        </div>
        {{-- Disparador del modal global definido en app.blade.php sin pasar datos (estado creación) --}}
        <button onclick="openModal('modalCurso')" class="btn-primary">
            <i class="fa-solid fa-plus mr-2"></i> Nuevo Curso
        </button>
    </div>

    {{-- Tabla de Datos: Listado principal con soporte para estados vacíos --}}
    <div class="table-container">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="table-head-th">Código</th>
                    <th class="table-head-th">Nombre del Curso</th>
                    <th class="table-head-th">Programa</th>
                    <th class="table-head-th text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                {{-- Directiva @forelse: Itera sobre la colección y maneja el caso de colección vacía --}}
                @forelse ($cursos as $curso)
                    <tr class="hover:bg-slate-50 transition-colors">
                        {{-- Identificador único del curso con estilo de Badge --}}
                        <td class="p-4">
                            <span class="badge-codigo">
                                {{ $curso->codigo_curso }}
                            </span>
                        </td>
                        <td class="p-4 font-semibold text-slate-700">{{ $curso->nombre_curso }}</td>

                        {{-- Acceso a relación belongsTo: Muestra el nombre del programa asociado --}}
                        {{-- Se asume que el modelo Curso tiene definida la relación programa() --}}
                        <td class="p-4 text-slate-600">
                            <span class="text-sm">{{ $curso->programa->nombre }}</span>
                        </td>

                        <td class="p-4 text-center space-x-3">
                            {{-- Botón Editar: Convierte el modelo a JSON para que el modal lo procese sin latencia --}}
                            {{-- La función openModal mapeará estos datos a los inputs correspondientes --}}
                            <button onclick="openModal('modalCurso', {{ $curso->toJson() }})"
                                    class="action-btn-edit" title="Editar">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>

                            {{-- Formulario de Eliminación: Incluye protección CSRF y método Spoofing (DELETE) --}}
                            {{-- Se usa un onsubmit para validación preventiva antes de enviar la petición --}}
                            <form action="{{ route('cursos.destroy', $curso->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este curso?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn-delete" title="Eliminar">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    {{-- Feedback visual cuando no existen registros en la base de datos (@forelse fallback) --}}
                    <tr>
                        <td colspan="4" class="p-8 text-center text-slate-400 italic">
                            No hay cursos registrados actualmente.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
