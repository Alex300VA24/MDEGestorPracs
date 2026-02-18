<div class="max-w-7xl mx-auto">
    
    <div class="gradient-border p-8 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-purple-400/10 to-pink-400/10 rounded-full blur-3xl -mr-32 -mt-32 pointer-events-none"></div>
        
        <div class="relative z-10">
            <h1 class="text-3xl lg:text-4xl font-bold text-gradient mb-2">
                <i class="fas fa-certificate text-purple-500 mr-2"></i>Certificados de Prácticas
            </h1>
            <p class="text-slate-500 text-lg">Generar y descargar certificados de prácticas preprofesionales</p>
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
                    <p class="text-3xl font-bold text-slate-800" id="totalVigentes">0</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Practicantes Vigentes</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-cyan-500/10 rounded-full blur-2xl -mr-8 -mt-8 transition-all group-hover:bg-cyan-500/20"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-cyan-400 to-cyan-600 flex items-center justify-center shadow-lg shadow-cyan-500/30 flex-shrink-0">
                    <i class="fas fa-user-graduate text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800" id="totalFinalizados">0</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Practicantes Finalizados</p>
                </div>
            </div>
        </div>
    </div>

    <div class="content-card mb-6">
        <h3 class="card-title">
            <i class="fas fa-search text-blue-500"></i> Seleccionar Practicante
        </h3>
        
        <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl mb-4 flex items-start gap-3">
            <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
            <div>
                <strong class="text-blue-800">Información:</strong>
                <p class="text-blue-700 text-sm">Al generar un certificado, el practicante pasará automáticamente al estado "Finalizado" y no podrá registrar más asistencias.</p>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label" for="selectPracticante">Practicante:</label>
            <select id="selectPracticante" class="form-input">
                <option value="">-- Seleccione un practicante --</option>
            </select>
        </div>
    </div>

    <div class="content-card" id="infoSection">
        <div id="emptyState" class="text-center py-12 text-slate-400">
            <i class="fas fa-user-slash text-5xl mb-4"></i>
            <p>Seleccione un practicante para ver su información</p>
        </div>
        
        <div id="practicanteInfo" class="hidden">
            <div class="flex justify-between items-start mb-6 pb-4 border-b border-slate-200">
                <div>
                    <h2 id="nombreCompleto" class="text-2xl font-bold text-slate-800"></h2>
                    <span class="badge mt-2" id="estadoBadge"></span>
                </div>
                <button class="btn-primary" id="btnAbrirDialog" title="Generar certificado">
                    <i class="fas fa-file-contract"></i> Generar Certificado
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-4 bg-slate-50 rounded-xl">
                    <span class="text-xs font-semibold text-slate-500 uppercase">DNI</span>
                    <p class="text-slate-800 font-medium mt-1" id="dni"></p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl">
                    <span class="text-xs font-semibold text-slate-500 uppercase">Carrera</span>
                    <p class="text-slate-800 font-medium mt-1" id="carrera"></p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl">
                    <span class="text-xs font-semibold text-slate-500 uppercase">Universidad</span>
                    <p class="text-slate-800 font-medium mt-1" id="universidad"></p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl">
                    <span class="text-xs font-semibold text-slate-500 uppercase">Área</span>
                    <p class="text-slate-800 font-medium mt-1" id="area"></p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl">
                    <span class="text-xs font-semibold text-slate-500 uppercase">Fecha de Inicio</span>
                    <p class="text-slate-800 font-medium mt-1" id="fechaInicio"></p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl">
                    <span class="text-xs font-semibold text-slate-500 uppercase">Fecha de Término</span>
                    <p class="text-slate-800 font-medium mt-1" id="fechaTermino"></p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl">
                    <span class="text-xs font-semibold text-slate-500 uppercase">Total de Horas</span>
                    <p class="text-slate-800 font-medium mt-1" id="totalHoras"></p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl">
                    <span class="text-xs font-semibold text-slate-500 uppercase">Estado</span>
                    <p class="text-slate-800 font-medium mt-1" id="estado"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="dialogCertificado" class="modal-overlay hidden">
    <div class="modal-content max-w-md">
        <div class="bg-gradient-to-r from-purple-500 to-pink-500 p-5 rounded-t-2xl">
            <h3 class="text-white text-lg font-bold flex items-center gap-2">
                <i class="fas fa-file-contract"></i> Generar Certificado de Horas
            </h3>
        </div>
        
        <div class="p-6">
            <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl mb-4 flex items-start gap-3">
                <i class="fas fa-exclamation-triangle text-amber-500 mt-0.5"></i>
                <div>
                    <strong class="text-amber-800">Advertencia:</strong>
                    <p class="text-amber-700 text-sm">Esta acción cambiará el estado del practicante a "Finalizado".</p>
                </div>
            </div>

            <div class="form-group mb-4">
                <label class="form-label" for="numeroExpedienteCertificado">Número de Expediente:</label>
                <input type="text" id="numeroExpedienteCertificado" class="form-input" placeholder="Ej: 21600-2025-1" maxlength="14">
                <small class="text-slate-400 text-xs">Formato: XXXXX-YYYY-X</small>
            </div>

            <div class="form-group mb-6">
                <label class="form-label" for="formatoDocumentoCertificado">Formato del documento:</label>
                <select id="formatoDocumentoCertificado" class="form-input">
                    <option value="word">Word (.docx)</option>
                    <option value="pdf">PDF (.pdf)</option>
                </select>
            </div>

            <div id="mensajeEstadoCertificado" class="mb-4"></div>

            <div class="flex gap-3">
                <button class="btn-secondary flex-1" id="btnCancelarCertificado">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button class="btn-primary flex-1" id="btnGenerarCertificado">
                    <i class="fas fa-download"></i> Generar Certificado
                </button>
            </div>
        </div>
    </div>
</div>
