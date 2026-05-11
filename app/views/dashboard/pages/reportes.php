<div class="max-w-7xl mx-auto">

    <div class="gradient-border p-8 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-cyan-400/10 to-blue-400/10 rounded-full blur-3xl -mr-32 -mt-32 pointer-events-none"></div>

        <div class="relative z-10">
            <h1 class="text-3xl lg:text-4xl font-bold text-gradient mb-2">
                <i class="fas fa-chart-bar text-cyan-500 mr-2"></i>Reportes y Estadísticas
            </h1>
            <p class="text-slate-500 text-lg">Generar informes detallados del sistema</p>
        </div>
    </div>

    <div class="space-y-6">

        <div class="content-card">
            <h3 class="card-title">
                <i class="fas fa-users text-indigo-500"></i> Reportes de Practicantes
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <button class="p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-300 transition-all text-left group" data-action="generarReportePracticantesActivos">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center group-hover:bg-emerald-200 transition-colors">
                            <i class="fas fa-user-check text-emerald-600"></i>
                        </div>
                        <span class="font-semibold text-slate-700">Practicantes Vigentes</span>
                    </div>
                    <small class="text-slate-400 text-xs">Lista de practicantes en proceso</small>
                </button>

                <button class="p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-300 transition-all text-left group" data-action="generarReportePracticantesCompletados">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                            <i class="fas fa-graduation-cap text-blue-600"></i>
                        </div>
                        <span class="font-semibold text-slate-700">Practicantes Finalizados</span>
                    </div>
                    <small class="text-slate-400 text-xs">Histórico de prácticas finalizadas</small>
                </button>

                <button class="p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-300 transition-all text-left group" data-action="generarReportePorArea">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                            <i class="fas fa-building text-purple-600"></i>
                        </div>
                        <span class="font-semibold text-slate-700">Por Área</span>
                    </div>
                    <small class="text-slate-400 text-xs">Distribución por departamento</small>
                </button>

                <button class="p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-300 transition-all text-left group" data-action="generarReportePorUniversidad">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center group-hover:bg-amber-200 transition-colors">
                            <i class="fas fa-university text-amber-600"></i>
                        </div>
                        <span class="font-semibold text-slate-700">Por Universidad</span>
                    </div>
                    <small class="text-slate-400 text-xs">Agrupado por institución</small>
                </button>
            </div>
        </div>

        <div class="content-card">
            <h3 class="card-title">
                <i class="fas fa-calendar-check text-emerald-500"></i> Reportes de Asistencia
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <button class="p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-300 transition-all text-left group" data-action="generarReporteAsistenciaPracticante">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-cyan-100 flex items-center justify-center group-hover:bg-cyan-200 transition-colors">
                            <i class="fas fa-user-clock text-cyan-600"></i>
                        </div>
                        <span class="font-semibold text-slate-700">Por Practicante</span>
                    </div>
                    <small class="text-slate-400 text-xs">Historial completo</small>
                </button>

                <button class="p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-300 transition-all text-left group" data-action="generarReporteAsistenciaDia">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-teal-100 flex items-center justify-center group-hover:bg-teal-200 transition-colors">
                            <i class="fas fa-calendar-day text-teal-600"></i>
                        </div>
                        <span class="font-semibold text-slate-700">Asistencias del Día</span>
                    </div>
                    <small class="text-slate-400 text-xs">Registro diario</small>
                </button>

                <button class="p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-300 transition-all text-left group" data-action="generarReporteAsistenciaMensual">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center group-hover:bg-indigo-200 transition-colors">
                            <i class="fas fa-calendar-alt text-indigo-600"></i>
                        </div>
                        <span class="font-semibold text-slate-700">Mensual</span>
                    </div>
                    <small class="text-slate-400 text-xs">Resumen mensual</small>
                </button>

                <button class="p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-300 transition-all text-left group" data-action="generarReporteAsistenciaAnual">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-pink-100 flex items-center justify-center group-hover:bg-pink-200 transition-colors">
                            <i class="fas fa-calendar text-pink-600"></i>
                        </div>
                        <span class="font-semibold text-slate-700">Anual</span>
                    </div>
                    <small class="text-slate-400 text-xs">Resumen anual</small>
                </button>
            </div>
        </div>

        <div class="content-card">
            <h3 class="card-title">
                <i class="fas fa-chart-pie text-purple-500"></i> Reportes Estadísticos
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <button class="p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-300 transition-all text-left group" onclick="generarReporteEstadisticasGenerales()">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                            <i class="fas fa-chart-line text-blue-600"></i>
                        </div>
                        <span class="font-semibold text-slate-700">Estadísticas Generales</span>
                    </div>
                    <small class="text-slate-400 text-xs">Dashboard completo</small>
                </button>

                <button class="p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-300 transition-all text-left group" onclick="generarReportePromedioHoras()">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-violet-100 flex items-center justify-center group-hover:bg-violet-200 transition-colors">
                            <i class="fas fa-chart-bar text-violet-600"></i>
                        </div>
                        <span class="font-semibold text-slate-700">Promedio de Horas</span>
                    </div>
                    <small class="text-slate-400 text-xs">Análisis de horas</small>
                </button>

                <button class="p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-300 transition-all text-left group" onclick="generarReporteComparativoAreas()">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-orange-100 flex items-center justify-center group-hover:bg-orange-200 transition-colors">
                            <i class="fas fa-balance-scale text-orange-600"></i>
                        </div>
                        <span class="font-semibold text-slate-700">Comparativo Áreas</span>
                    </div>
                    <small class="text-slate-400 text-xs">Rendimiento departamentos</small>
                </button>

                <button class="p-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-300 transition-all text-left group" onclick="generarReporteCompleto()">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center group-hover:bg-red-200 transition-colors">
                            <i class="fas fa-file-pdf text-red-600"></i>
                        </div>
                        <span class="font-semibold text-slate-700">Reporte Completo</span>
                    </div>
                    <small class="text-slate-400 text-xs">Documento PDF completo</small>
                </button>
            </div>
        </div>
    </div>

    <div id="modalResultadosReporte" class="modal-overlay hidden">
        <div class="modal-content max-w-5xl">
            <div class="bg-gradient-to-r from-cyan-600 to-blue-600 p-5 rounded-t-2xl flex justify-between items-center">
                <h3 class="text-white text-lg font-bold flex items-center gap-2">
                    <i class="fas fa-table"></i> Resultados del Reporte
                </h3>
                <button id="btnCerrarReporteModal" class="text-white/80 hover:text-white text-2xl leading-none transition-colors">&times;</button>
            </div>
            <div class="p-6" style="max-height: 65vh; overflow-y: auto;">
                <div id="tablaResultados"></div>
            </div>
            <div class="p-4 border-t border-slate-200 flex justify-end gap-2">
                <button class="btn-success btn-sm" onclick="exportarExcel()">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
                <button class="btn-primary btn-sm" onclick="exportarPDF()">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
                <button class="btn-secondary btn-sm" onclick="imprimirReporte()">
                    <i class="fas fa-print"></i> Imprimir
                </button>
            </div>
        </div>
    </div>
</div>