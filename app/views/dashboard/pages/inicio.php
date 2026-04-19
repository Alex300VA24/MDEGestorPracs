<div class="max-w-7xl mx-auto">
    
    <div class="gradient-border p-8 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-blue-400/10 to-purple-400/10 rounded-full blur-3xl -mr-32 -mt-32 pointer-events-none"></div>
        
        <div class="relative z-10">
            
            <h1 class="text-3xl lg:text-4xl font-bold text-gradient mb-2 flex items-center gap-3"><i class="fas fa-id-card"></i>Sistema de Gestión de Practicantes</h1>
            <p class="text-slate-500 text-lg">Panel de control del sistema de gestión de practicantes</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <?php require_once __DIR__ . '/../../components/cards/stat-card.php'; ?>
        
        <div class="stat-card group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl -mr-8 -mt-8 transition-all group-hover:bg-blue-500/20"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30 flex-shrink-0">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800" id="totalPracticantes">0</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Practicantes</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-amber-500/10 rounded-full blur-2xl -mr-8 -mt-8 transition-all group-hover:bg-amber-500/20"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center shadow-lg shadow-amber-500/30 flex-shrink-0">
                    <i class="fas fa-clock text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800" id="pendientesAprobacion">0</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pendientes de Aprobación</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl -mr-8 -mt-8 transition-all group-hover:bg-emerald-500/20"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/30 flex-shrink-0">
                    <i class="fas fa-check-circle text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800" id="practicantesActivos">0</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Practicantes Vigentes</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-cyan-500/10 rounded-full blur-2xl -mr-8 -mt-8 transition-all group-hover:bg-cyan-500/20"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-cyan-400 to-cyan-600 flex items-center justify-center shadow-lg shadow-cyan-500/30 flex-shrink-0">
                    <i class="fas fa-calendar-check text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800" id="asistenciaHoy">0</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Asistencias Hoy</p>
                </div>
            </div>
        </div>
    </div>

    <div class="glass-card rounded-2xl p-6 lg:p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-blue-500 to-purple-500 rounded-full"></div>
            <h2 class="text-xl font-bold text-slate-800">Actividad Reciente</h2>
            <span class="ml-auto px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-medium">Últimas 24 horas</span>
        </div>

        <div id="actividadReciente" class="space-y-4">
            <div class="text-center py-8 text-slate-400">
                <i class="fas fa-inbox text-4xl mb-3"></i>
                <p>Cargando actividad...</p>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-slate-100 text-center">
            <button class="text-sm font-medium text-blue-600 hover:text-blue-700 transition-colors inline-flex items-center gap-2 group">
                Ver toda la actividad
                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </button>
        </div>
    </div>
</div>
