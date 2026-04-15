// resources/js/matriz-charts.js

/**
 * Inicializa los gráficos de la Matriz de Competencias.
 * @param {Object} data - Objeto con los porcentajes calculados (ej: { objSinAsignar: 25, compSinObj: 10 })
 */
window.setupMatrizCharts = function(data) {
    // Log de depuración para verificar la llegada de datos desde el backend en la consola (F12)
    console.log("Cargando analítica visual con datos:", data);

    /**
     * Función auxiliar para generar gráficos circulares (Doughnut) de forma consistente.
     * @param {string} id - ID del elemento <canvas> en el HTML.
     * @param {string} label - Etiqueta para el segmento principal.
     * @param {number} percent - Valor del porcentaje (0 a 100).
     * @param {string} color - Color hexadecimal para el segmento de progreso.
     */
    const createChart = (id, label, percent, color) => {
        const el = document.getElementById(id);
        if (!el) return; // Evita errores si el canvas no existe en la vista actual

        new Chart(el, {
            type: 'doughnut',
            data: {
                labels: [label, 'Progreso'],
                datasets: [{
                    // percent: representa la métrica negativa o pendiente
                    // 100 - percent: representa la base del gráfico
                    data: [percent, 100 - percent],
                    backgroundColor: [color, '#f1f5f9'], // Color dinámico vs gris neutro (Slate-100)
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                cutout: '70%', // Crea el efecto de anillo (doughnut)
                plugins: {
                    legend: {
                        display: false // Mantenemos la UI limpia, la info se suele mostrar en texto adjunto
                    },
                    tooltip: {
                        enabled: true // Permite ver el valor exacto al pasar el mouse
                    }
                },
                maintainAspectRatio: false, // Permite que el gráfico se adapte al contenedor padre
                responsive: true
            }
        });
    };

    // Renderizado de métricas críticas:
    // 1. Objetivos que no han sido vinculados a ningún curso (Alerta Ámbar)
    createChart('chartObjetivos', 'Objetivos sin asignar', data.objSinAsignar, '#f59e0b');

    // 2. Competencias que no tienen objetivos definidos (Alerta Roja)
    createChart('chartCompetencias', 'Competencias sin objetivos', data.compSinObj, '#ef4444');
};
