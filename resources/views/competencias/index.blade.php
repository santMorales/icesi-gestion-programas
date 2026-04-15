@extends('layouts.app')

@push('styles')
    {{-- Estilos específicos para la gestión de competencias cargados vía Vite --}}
    @vite(['resources/css/competencias.css'])
@endpush

@section('content')
    {{-- Encabezado de sección con botón de acción principal --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Gestión de Competencias</h2>
            <p class="text-sm text-slate-500">Definición de macrosaberes del programa</p>
        </div>
        {{-- Trigger para el modal de creación --}}
        <button onclick="openModal('modalCompetencia')" class="btn-primary">
            <i class="fa-solid fa-plus mr-2"></i> Nueva Competencia
        </button>
    </div>

    {{-- Sistema de Feedback: Notificaciones de éxito o error en la sesión --}}
    @if(session('error'))
        <div class="alert-base alert-error">
            <i class="fa-solid fa-circle-exclamation mr-3 text-xl"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(session('success'))
        <div class="alert-base alert-success">
            <i class="fa-solid fa-circle-check mr-3 text-xl"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Tabla Informativa: Listado de competencias con conteos dinámicos --}}
    <div class="card-container">
        <table class="w-full">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="table-th">Nombre</th>
                    <th class="table-th">Descripción</th>
                    <th class="table-th text-center">Objetivos Asociados</th>
                    <th class="table-th text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($competencias as $comp)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-4 font-bold text-blue-900">{{ $comp->nombre }}</td>
                        <td class="p-4 text-slate-600 text-sm">{{ $comp->descripcion }}</td>
                        <td class="p-4 text-center">
                            {{-- Visualización condicional del conteo de objetivos --}}
                            @if($comp->objetivos_count > 0)
                                <span class="badge-count badge-blue">{{ $comp->objetivos_count }}</span>
                            @else
                                <span class="badge-count badge-slate">0</span>
                            @endif
                        </td>
                        <td class="p-4 text-center space-x-2 whitespace-nowrap">
                            {{-- Botón de edición: Pasa el objeto completo al modal mediante JavaScript --}}
                            <button onclick="openModal('modalCompetencia', {{ $comp }})" class="action-edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>

                            {{-- Lógica de Protección de Datos:
                                 Si la competencia tiene objetivos, el botón de eliminar se deshabilita visualmente
                                 para prevenir errores de integridad referencial en la base de datos.
                            --}}
                            @if($comp->objetivos_count > 0)
                                <button type="button" class="action-disabled" title="No se puede eliminar: tiene objetivos asociados">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            @else
                                <form action="{{ route('competencias.destroy', $comp->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar esta competencia?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-12 text-slate-400">
                            No hay competencias registradas aún.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
