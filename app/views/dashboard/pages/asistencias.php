<?php 
require_once __DIR__ . '/../../components/modals/modal-asistencia.php';
?>

<div class="max-w-7xl mx-auto">
    
    <div class="gradient-border p-8 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-emerald-400/10 to-teal-400/10 rounded-full blur-3xl -mr-32 -mt-32 pointer-events-none"></div>
        
        <div class="relative z-10">
            <h1 class="text-3xl lg:text-4xl font-bold text-gradient mb-2">
                <i class="fas fa-calendar-check text-emerald-500 mr-2"></i>Control de Asistencias
            </h1>
            <p class="text-slate-500 text-lg">Gestionar registro de entrada y salida de practicantes</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="stat-card group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl -mr-8 -mt-8 transition-all group-hover:bg-emerald-500/20"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/30 flex-shrink-0">
                    <i class="fas fa-user-check text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800" id="presentesHoy">0</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Presentes Hoy</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-red-500/10 rounded-full blur-2xl -mr-8 -mt-8 transition-all group-hover:bg-red-500/20"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center shadow-lg shadow-red-500/30 flex-shrink-0">
                    <i class="fas fa-user-times text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800" id="ausentesHoy">0</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Ausentes Hoy</p>
                </div>
            </div>
        </div>
    </div>

    <div class="content-card mb-6">
        <div class="flex flex-wrap gap-4 items-end">
            <div class="filter-group">
                <label class="form-label" for="fechaFiltro">Seleccionar Fecha:</label>
                <input type="date" id="fechaFiltro" class="form-input">
            </div>
            <button class="btn-primary" id="btnFiltrarFecha">
                <i class="fas fa-filter"></i> Filtrar
            </button>
            <button class="btn-secondary" id="btnLimpiarFiltros">
                <i class="fas fa-calendar-day"></i> Hoy
            </button>
        </div>
    </div>

    <div class="content-card">
        <h3 class="card-title" id="asistenciaFechaID">Registro de Asistencia - Hoy</h3>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Practicante</th>
                        <th>Turno(s)</th>
                        <th>Hora Entrada</th>
                        <th>Hora Salida</th>
                        <th>Tiempo Efectivo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableAsistenciasBody">
                    <tr>
                        <td colspan="8" class="text-center py-8 text-slate-400">
                            <i class="fas fa-spinner fa-spin text-2xl mb-2 block"></i>
                            Cargando datos...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="pagination-container" id="paginacionAsistencias">
            <div class="pagination-info" id="infoPaginacionAsistencias"></div>
            <div class="pagination-controls" id="controlesPaginacionAsistencias"></div>
        </div>
    </div>
</div>

<?php render_asistencia_modal(); ?>
