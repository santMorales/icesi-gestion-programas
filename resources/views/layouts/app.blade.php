<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGC - Icesi</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    {{-- 1. Directiva de Laravel para inyectar estilos específicos desde las vistas hijas (ej. matriz-charts.css) --}}
    @stack('styles')
</head>

<body class="bg-slate-100 h-screen flex overflow-hidden">

    <aside class="w-64 bg-blue-900 text-white flex flex-col shadow-xl">
        <div class="p-6 text-center border-b border-blue-800">
            <h1 class="text-xl font-bold tracking-tighter">ICESI <span class="font-light text-blue-300">Gestión</span></h1>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <p class="text-xs text-blue-400 uppercase font-bold px-2 mb-4 tracking-widest">Principal</p>
            <a href="{{ route('matrix.index') }}"
                class="flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-800 transition {{ request()->routeIs('matrix.index') ? 'bg-blue-800 border-l-4 border-blue-400' : '' }}">
                <i class="fa-solid fa-chart-line w-5"></i>
                <span>Matriz & Análisis</span>
            </a>

            <p class="text-xs text-blue-400 uppercase font-bold px-2 mt-6 mb-4 tracking-widest">Administración</p>

            <a href="{{ route('cursos.index') }}"
                class="flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-800 transition {{ request()->routeIs('cursos.*') ? 'bg-blue-800 border-l-4 border-blue-400' : '' }}">
                <i class="fa-solid fa-book w-5"></i>
                <span>Cursos</span>
            </a>

            <a href="{{ route('competencias.index') }}"
                class="flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-800 transition {{ request()->routeIs('competencias.*') ? 'bg-blue-800 border-l-4 border-blue-400' : '' }}">
                <i class="fa-solid fa-award w-5"></i>
                <span>Competencias</span>
            </a>

            <a href="{{ route('objetivos.index') }}"
                class="flex items-center space-x-3 p-3 rounded-lg hover:bg-blue-800 transition {{ request()->routeIs('objetivos.*') ? 'bg-blue-800 border-l-4 border-blue-400' : '' }}">
                <i class="fa-solid fa-bullseye w-5"></i>
                <span>Objetivos</span>
            </a>
        </nav>

        <div class="p-4 border-t border-blue-800 text-[10px] text-blue-300 text-center uppercase tracking-widest">
            Prueba Técnica 2026
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto">
        <header class="bg-white shadow-sm p-4 flex justify-end sticky top-0 z-10">
            <div class="flex items-center space-x-2 text-sm text-gray-600 font-medium">
                <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold">U</div>
                <span>Usuario Administrador</span>
            </div>
        </header>

        <div class="p-8">
            @yield('content')
        </div>
    </main>

    <div id="modalCompetencia" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="bg-blue-900 p-4 text-white flex justify-between items-center">
                <h3 id="titleComp" class="font-bold uppercase tracking-tight text-sm">Gestión de Competencia</h3>
                <button onclick="closeModal('modalCompetencia')" class="hover:text-red-300 transition text-2xl">&times;</button>
            </div>
            <form id="formCompetencia" onsubmit="saveData(event, 'competencias')" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="id" id="comp_id"> <div>
                    <label class="block text-xs font-black uppercase text-slate-500 mb-1">Nombre</label>
                    <input type="text" name="nombre" id="comp_nombre" class="w-full border-2 rounded-lg p-2 focus:border-blue-500 outline-none transition" required>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-slate-500 mb-1">Descripción</label>
                    <textarea name="descripcion" id="comp_descripcion" rows="4" class="w-full border-2 rounded-lg p-2 focus:border-blue-500 outline-none transition" required></textarea>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal('modalCompetencia')" class="px-4 py-2 text-slate-400 font-bold hover:text-slate-600">Cancelar</button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 shadow-lg shadow-blue-200">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalObjetivo" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-blue-900 p-4 text-white flex justify-between items-center">
                <h3 id="titleObj" class="font-bold uppercase tracking-tight text-sm">Gestión de Objetivo</h3>
                <button onclick="closeModal('modalObjetivo')" class="text-white text-2xl">&times;</button>
            </div>
            <form id="formObjetivo" onsubmit="saveData(event, 'objetivos')" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="id" id="obj_id">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-tighter">Competencia Asociada</label>
                    <select name="competencia_id" id="obj_comp_id" class="w-full border-2 rounded-lg p-2 bg-slate-50" required>
                        @isset($competencias)
                            @foreach($competencias as $comp)
                                <option value="{{ $comp->id }}">{{ $comp->nombre }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-tighter">Nombre del Objetivo</label>
                    <input type="text" name="nombre" id="obj_nombre" class="w-full border-2 rounded-lg p-2" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-tighter">Descripción</label>
                    <textarea name="descripcion" id="obj_descripcion" rows="3" class="w-full border-2 rounded-lg p-2" required></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modalObjetivo')" class="px-4 py-2 font-bold text-slate-400">Cancelar</button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalCurso" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl overflow-hidden">
            <div class="bg-blue-900 p-4 text-white flex justify-between items-center">
                <h3 id="titleCurso" class="font-bold uppercase tracking-tight text-sm">Configuración de Curso</h3>
                <button onclick="closeModal('modalCurso')" class="text-white text-2xl">&times;</button>
            </div>
            <form id="formCurso" onsubmit="saveData(event, 'cursos')" class="p-6">
                @csrf
                <input type="hidden" name="id" id="curso_id">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400">Código</label>
                        <input type="text" name="codigo_curso" id="curso_codigo" class="w-full border-b-2 p-2 outline-none focus:border-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400">Programa</label>
                        <select name="programa_id" id="curso_prog_id" class="w-full border-b-2 p-2 outline-none focus:border-blue-500">
                            @isset($programas)
                                @foreach($programas as $prog)
                                    <option value="{{ $prog->id }}">{{ $prog->nombre }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-[10px] font-black uppercase text-slate-400">Nombre del Curso</label>
                    <input type="text" name="nombre_curso" id="curso_nombre" class="w-full border-b-2 p-2 outline-none focus:border-blue-500" required>
                </div>

                <label class="block text-xs font-black uppercase text-blue-600 mb-2">Relación con Objetivos (I, F, V)</label>
                <div class="max-h-48 overflow-y-auto border rounded-lg p-2 bg-slate-50 space-y-2">
                    @isset($objetivos)
                        @foreach($objetivos as $obj)
                        <div class="flex items-center justify-between bg-white p-2 rounded border border-slate-200">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="objetivos[]" value="{{ $obj->id }}" id="check_obj_{{ $obj->id }}" class="w-4 h-4">
                                <label for="check_obj_{{ $obj->id }}" class="text-[11px] font-medium text-slate-700">{{ $obj->nombre }}</label>
                            </div>
                            <select name="niveles[{{ $obj->id }}]" id="nivel_obj_{{ $obj->id }}" class="text-[10px] border rounded bg-blue-50 p-1 font-bold">
                                <option value="I">I</option>
                                <option value="F">F</option>
                                <option value="V">V</option>
                            </select>
                        </div>
                        @endforeach
                    @endisset
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal('modalCurso')" class="px-4 py-2 font-bold text-slate-400">Cancelar</button>
                    <button type="submit" class="px-8 py-2 bg-blue-600 text-white rounded-lg font-bold shadow-lg">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        /**
         * Abre un modal y lo carga con datos si se trata de una edición.
         * @param {string} modalId - El ID del elemento modal.
         * @param {Object|null} data - Datos del objeto a editar.
         */
        function openModal(modalId, data = null) {
            const modal = document.getElementById(modalId);
            const form = modal.querySelector('form');
            form.reset();

            // Limpieza específica para el modal de cursos (checkboxes)
            if(modalId === 'modalCurso') {
                form.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
            }

            // Población de datos según el tipo de modal
            if (data) {
                if (modalId === 'modalCompetencia') {
                    document.getElementById('comp_id').value = data.id;
                    document.getElementById('comp_nombre').value = data.nombre;
                    document.getElementById('comp_descripcion').value = data.descripcion;
                }
                else if (modalId === 'modalObjetivo') {
                    document.getElementById('obj_id').value = data.id;
                    document.getElementById('obj_nombre').value = data.nombre;
                    document.getElementById('obj_descripcion').value = data.descripcion;
                    document.getElementById('obj_comp_id').value = data.competencia_id;
                }
                else if (modalId === 'modalCurso') {
                    document.getElementById('curso_id').value = data.id;
                    document.getElementById('curso_codigo').value = data.codigo_curso;
                    document.getElementById('curso_nombre').value = data.nombre_curso;
                    document.getElementById('curso_prog_id').value = data.programa_id;

                    // Marcado de objetivos vinculados y sus niveles en el curso
                    if (data.objetivos) {
                        data.objetivos.forEach(obj => {
                            const cb = document.getElementById(`check_obj_${obj.id}`);
                            const sel = document.getElementById(`nivel_obj_${obj.id}`);
                            if(cb) cb.checked = true;
                            if(sel) sel.value = obj.pivot.nivel_contribucion;
                        });
                    }
                }
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        /**
         * Oculta el modal activo.
         */
        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        /**
         * Envía los datos del formulario mediante Fetch API (AJAX).
         * @param {Event} event - Evento de envío del formulario.
         * @param {string} endpoint - Ruta del controlador a la que se envía la petición.
         */
        async function saveData(event, endpoint) {
            event.preventDefault();
            const form = event.target;
            const id = form.querySelector('[name="id"]').value;

            // Si hay ID, usa PUT para actualizar; si no, POST para crear
            const url = id ? `/${endpoint}/${id}` : `/${endpoint}`;

            const formData = new FormData(form);
            if (id) formData.append('_method', 'PUT');

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                if (response.ok) {
                    window.location.reload(); // Recarga para ver cambios
                } else {
                    const errorData = await response.json();
                    alert("Error: " + JSON.stringify(errorData.errors));
                }
            } catch (error) {
                console.error("Error crítico:", error);
            }
        }
    </script>

    {{-- 2. Directiva para inyectar scripts específicos de vistas hijas (ej. Chart.js) --}}
    @stack('scripts')
</body>
</html>
