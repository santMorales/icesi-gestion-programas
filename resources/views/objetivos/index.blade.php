@extends('layouts.app')

@push('styles')
    {{-- Carga de recursos CSS específicos para esta vista mediante Vite (compilador de activos) --}}
    @vite(['resources/css/objetivos.css'])
@endpush

@section('content')
    {{-- Header: Encabezado de la sección con título y disparador para el modal de creación --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Gestión de Objetivos de Aprendizaje</h2>
        {{-- Al hacer clic, se llama a la función JS global para mostrar el modal vacío (modo creación) --}}
        <button onclick="openModal('modalObjetivo')" class="btn-primary">
            <i class="fa-solid fa-plus mr-1"></i> Nuevo Objetivo
        </button>
    </div>

    {{-- Tabla de Datos: Contenedor principal para el listado de objetivos --}}
    <div class="table-card">
        <table class="w-full">
            {{-- Encabezados de la tabla con estilos de espaciado y fondo --}}
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="table-th">Nombre</th>
                    <th class="table-th">Competencia</th>
                    <th class="table-th">Descripción</th>
                    <th class="table-th text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                {{-- Directiva @forelse: Itera sobre los objetivos; si no hay, ejecuta el bloque @empty --}}
                @forelse ($objetivos as $obj)
                    <tr class="hover:bg-slate-50 transition">
                        {{-- Columna de Nombre del Objetivo --}}
                        <td class="p-4 font-bold text-slate-800">{{ $obj->nombre }}</td>

                        {{-- Relación BelongsTo: Acceso al nombre de la competencia padre mediante Eloquent --}}
                        <td class="p-4">
                            <span class="badge-competencia">
                                {{ $obj->competencia->nombre }}
                            </span>
                        </td>

                        {{-- Columna de Descripción con formato de lectura optimizado (interlineado ajustado) --}}
                        <td class="p-4 text-slate-500 text-sm leading-tight">
                            {{ $obj->descripcion }}
                        </td>

                        {{-- Acciones: Editar y Eliminar --}}
                        <td class="p-4 text-center space-x-2 whitespace-nowrap">
                            {{-- Botón Editar: Pasa el objeto actual a la función JS para poblar los campos del modal --}}
                            <button onclick="openModal('modalObjetivo', {{ $obj }})" class="action-edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>

                            {{-- Formulario de Eliminación: Utiliza los métodos de Laravel (CSRF y DELETE) por seguridad --}}
                            <form action="{{ route('objetivos.destroy', $obj->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este objetivo?')">
                                @csrf
                                @method('DELETE') {{-- Spoofing de método para que Laravel lo reconozca como DELETE --}}
                                <button type="submit" class="action-delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    {{-- Estado vacío: Mensaje amigable para el usuario cuando la colección no tiene registros --}}
                    <tr>
                        <td colspan="4" class="p-8 text-center text-slate-400 italic">
                            No se han definido objetivos de aprendizaje todavía.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
