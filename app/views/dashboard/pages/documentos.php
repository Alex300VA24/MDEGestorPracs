<div class="max-w-7xl mx-auto">
    
    <div class="gradient-border p-8 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-amber-400/10 to-orange-400/10 rounded-full blur-3xl -mr-32 -mt-32 pointer-events-none"></div>
        
        <div class="relative z-10">
            <h1 class="text-3xl lg:text-4xl font-bold text-gradient mb-2">
                <i class="fas fa-file-alt text-amber-500 mr-2"></i>Gestión de Documentos
            </h1>
            <p class="text-slate-500 text-lg">Administrar documentos requeridos y cartas de aceptación</p>
        </div>
    </div>

    <!-- Filtros -->
    <div class="content-card">
        <h3 class="card-title">Filtros</h3>
        <div class="filter-row">
            <div class="filter-group">
                <label class="form-label" for="filtroNombreDoc">Buscar por nombre:</label>
                <input type="text" id="filtroNombreDoc" class="form-input" placeholder="Ingrese nombre...">
            </div>
            <div class="filter-group">
                <label class="form-label" for="filtroAreaDoc">Filtrar por área:</label>
                <select id="filtroAreaDoc" class="form-input">
                    <option value="">Todas las áreas</option>
                </select>
            </div>
            <button class="btn-primary self-end" id="btnAplicarFiltrosDoc">
                <i class="fas fa-filter"></i> Aplicar Filtros
            </button>
        </div>
    </div>

    <div class="content-card">
        <h3 class="card-title">Documentos por Practicante</h3>
        <div class="table-container">
            <table id="tablaDocumentos" class="data-table">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Nombre Completo</th>
                        <th>Carrera</th>
                        <th>Universidad</th>
                        <th>Área</th>
                        <th>CV</th>
                        <th>DNI</th>
                        <th>Carnet Vac.</th>
                        <th>Carta Pres.</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="10" class="text-center py-8 text-slate-400">
                            <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                            <p>Cargando practicantes...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="pagination-container" id="paginacionDocumentos">
            <div class="pagination-info" id="infoPaginacionDocumentos"></div>
            <div class="pagination-controls" id="controlesPaginacionDocumentos"></div>
        </div>
    </div>
</div>

<!-- Modal Subir Documentos -->
<div id="modalSubirDocumento" class="modal-overlay hidden">
    <div class="modal-content max-w-2xl">
        <div class="bg-gradient-to-r from-amber-500 to-orange-500 p-5 rounded-t-2xl flex justify-between items-center">
            <h3 class="text-white text-lg font-bold flex items-center gap-2">
                <i class="fas fa-upload"></i> Subir Documentos del Practicante
            </h3>
            <button class="text-white/80 hover:text-white text-2xl leading-none transition-colors modal-close">&times;</button>
        </div>
        
        <div class="p-6">
            <form id="formSubirDocumentos" enctype="multipart/form-data">
                <input type="hidden" id="practicanteIDDocumento" name="practicanteID">
                <input type="hidden" id="solicitudID" name="solicitudID">
                
                <div class="mb-4 p-4 bg-slate-50 rounded-xl">
                    <h4 id="nombrePracticanteDocumento" class="font-semibold text-slate-700"></h4>
                </div>
                
                <div id="contenedorDocumentos" class="space-y-4">
                     
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <label class="flex items-center gap-2 font-medium text-slate-700 mb-2">
                            <i class="fas fa-file-alt text-blue-500"></i> Curriculum Vitae (CV)
                            <span class="text-xs px-2 py-0.5 bg-red-100 text-red-600 rounded-full">Obligatorio</span>
                        </label>
                        <div class="file-input-wrapper">
                            <input type="file" id="archivo_cv" name="archivo_cv" accept=".pdf,.doc,.docx">
                            <div class="file-input-button">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Seleccionar archivo</span>
                            </div>
                            <div class="file-name" id="file-name_cv"></div>
                        </div>
                        <div id="preview_cv" class="mt-2"></div>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <label class="flex items-center gap-2 font-medium text-slate-700 mb-2">
                            <i class="fas fa-id-card text-blue-500"></i> DNI
                            <span class="text-xs px-2 py-0.5 bg-red-100 text-red-600 rounded-full">Obligatorio</span>
                        </label>
                        <div class="file-input-wrapper">
                            <input type="file" id="archivo_dni" name="archivo_dni" accept=".pdf,.jpg,.png">
                            <div class="file-input-button">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Seleccionar archivo</span>
                            </div>
                            <div class="file-name" id="file-name_dni"></div>
                        </div>
                        <div id="preview_dni" class="mt-2"></div>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <label class="flex items-center gap-2 font-medium text-slate-700 mb-2">
                            <i class="fas fa-syringe text-blue-500"></i> Carnet de Vacunación COVID
                            <span class="text-xs px-2 py-0.5 bg-red-100 text-red-600 rounded-full">Obligatorio</span>
                        </label>
                        <div class="file-input-wrapper">
                            <input type="file" id="archivo_carnet_vacunacion" name="archivo_carnet_vacunacion" accept=".pdf,.jpg,.png">
                            <div class="file-input-button">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Seleccionar archivo</span>
                            </div>
                            <div class="file-name" id="file-name_carnet_vacunacion"></div>
                        </div>
                        <div id="preview_carnet_vacunacion" class="mt-2"></div>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <label class="flex items-center gap-2 font-medium text-slate-700 mb-2">
                            <i class="fas fa-envelope text-slate-400"></i> Carta de Presentación
                            <span class="text-xs px-2 py-0.5 bg-slate-100 text-slate-500 rounded-full">Opcional</span>
                        </label>
                        <div class="file-input-wrapper">
                            <input type="file" id="archivo_carta_presentacion" name="archivo_carta_presentacion" accept=".pdf,.doc,.docx">
                            <div class="file-input-button">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Seleccionar archivo</span>
                            </div>
                            <div class="file-name" id="file-name_carta_presentacion"></div>
                        </div>
                        <div id="preview_carta_presentacion" class="mt-2"></div>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="submit" class="btn-success flex-1" id="btnGuardarDocumentos">
                        <i class="fas fa-save"></i> Guardar Documentos
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ver Solicitud -->
<div id="modalVerSolicitud" class="modal-overlay hidden">
    <div class="modal-content max-w-2xl">
        <div class="bg-gradient-to-r from-blue-500 to-indigo-500 p-5 rounded-t-2xl flex justify-between items-center">
            <h3 class="text-white text-lg font-bold flex items-center gap-2">
                <i class="fas fa-file-alt"></i> Detalles de Solicitud
            </h3>
            <button class="text-white/80 hover:text-white text-2xl leading-none transition-colors modal-close">&times;</button>
        </div>
        
        <div class="p-6" id="contenidoVerSolicitud">
            <!-- Contenido dinámico -->
        </div>
    </div>
</div>

<!-- Modal Enviar Solicitud -->
<div id="modalEnviarSolicitud" class="modal-overlay hidden">
    <div class="modal-content max-w-md">
        <div class="bg-gradient-to-r from-cyan-600 to-blue-600 p-5 rounded-t-2xl flex justify-between items-center">
            <h3 class="text-white text-lg font-bold flex items-center gap-2">
                <i class="fas fa-paper-plane"></i> Enviar Solicitud a Área
            </h3>
            <button id="btnCerrarEnviarX" class="text-white/80 hover:text-white text-2xl leading-none transition-colors">&times;</button>
        </div>
        
        <div class="p-6">
            <form id="formEnviarSolicitud">
                <input type="hidden" id="solicitudEnvioID">
                
                <div class="form-group mb-4">
                    <label class="form-label" for="areaDestino">Área Destino:</label>
                    <select id="areaDestino" class="form-input" required>
                        <option value="">Seleccionar área...</option>
                    </select>
                </div>
                
                <div class="form-group mb-6">
                    <label class="form-label" for="mensajeSolicitud">Mensaje (opcional):</label>
                    <textarea id="mensajeSolicitud" rows="3" class="form-input resize-none" placeholder="Mensaje opcional..."></textarea>
                </div>
                
                <div class="flex gap-3">
                    <button type="button" class="btn-secondary flex-1" id="btnCancelarEnviar">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="button" class="btn-primary flex-1" id="btnEnviarSolicitud">
                        <i class="fas fa-paper-plane"></i> Enviar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Dialog Carta de Aceptación -->
<div id="dialogCarta" class="modal-overlay hidden">
    <div class="modal-content max-w-md">
        <div class="bg-gradient-to-r from-indigo-500 to-purple-500 p-5 rounded-t-2xl">
            <h3 class="text-white text-lg font-bold flex items-center gap-2">
                <i class="fas fa-file-contract"></i> Generar Carta de Aceptación
            </h3>
        </div>
        
        <div class="p-6">
            <div class="form-group mb-4">
                <label class="form-label" for="numeroExpedienteCarta">Número de Expediente:</label>
                <input type="text" id="numeroExpedienteCarta" class="form-input" placeholder="Ej: 21600-2025-1" maxlength="14">
                <small class="text-slate-400 text-xs">Formato: XXXXX-YYYY-X</small>
            </div>

            <div class="form-group mb-4">
                <label class="form-label" for="nombreDirectorCarta">Nombre del Director:</label>
                <input type="text" id="nombreDirectorCarta" class="form-input uppercase" placeholder="Ej: VILCA GAVIDIA LUIS AGUSTIN">
                <small class="text-slate-400 text-xs">Nombre completo del Director de Escuela/Facultad</small>
            </div>

            <div class="form-group mb-4">
                <label class="form-label" for="cargoDirectorCarta">Cargo:</label>
                <input type="text" id="cargoDirectorCarta" class="form-input uppercase" placeholder="Ej: DIRECTOR DE ESCUELA" value="DIRECTOR">
                <small class="text-slate-400 text-xs">Cargo o título del destinatario</small>
            </div>

            <div class="form-group mb-6">
                <label class="form-label" for="formatoDocumentoCarta">Formato del documento:</label>
                <select id="formatoDocumentoCarta" class="form-input">
                    <option value="word">Word (.docx)</option>
                    <option value="pdf">PDF (.pdf)</option>
                </select>
            </div>

            <div id="mensajeEstadoCarta" class="mb-4"></div>

            <div class="flex gap-3">
                <button class="btn-secondary flex-1" id="btnCancelarCarta">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button class="btn-primary flex-1" id="btnGenerarCartaDialog">
                    <i class="fas fa-download"></i> Generar Carta
                </button>
            </div>
        </div>
    </div>
</div>
