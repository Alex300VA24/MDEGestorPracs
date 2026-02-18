<?php
function render_aceptar_practicante_modal() {
?>
<div id="modalAceptarPracticante" class="modal-overlay hidden">
    <div class="modal-content max-w-2xl">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 p-5 rounded-t-2xl">
            <h3 class="text-white text-lg font-bold flex items-center gap-2">
                <i class="fas fa-user-check"></i> Gestionar Solicitud de Practicante
            </h3>
        </div>
        
        <div class="p-6">
            <form id="formAceptarPracticante">
                <input type="hidden" id="aceptarPracticanteID">
                <input type="hidden" id="aceptarSolicitudID">
                
                <div id="infoPracticante" class="mb-6 p-5 bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl border border-slate-200">
                </div>
                
                <div class="form-group mb-4">
                    <label class="form-label flex items-center gap-2">
                        <i class="fas fa-tasks text-blue-500"></i>
                        Decisión sobre la Solicitud
                    </label>
                    <select id="decisionAceptacion" class="form-input" required>
                        <option value="">-- Seleccionar decisión --</option>
                        <option value="aceptar">Aceptar Practicante</option>
                        <option value="rechazar">Rechazar Solicitud</option>
                    </select>
                </div>
                
                <div id="camposAceptacion" class="hidden mb-4 p-4 bg-blue-50 rounded-xl border border-blue-200">
                    <h4 class="text-sm font-semibold text-blue-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-calendar-check"></i> Periodo de Prácticas
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <label class="form-label">Fecha de Entrada</label>
                            <input type="date" id="fechaEntrada" class="form-input">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Fecha de Salida</label>
                            <input type="date" id="fechaSalida" class="form-input">
                        </div>
                    </div>
                </div>
                
                <div class="form-group mb-6">
                    <label class="form-label flex items-center gap-2">
                        <i class="fas fa-comment-dots text-blue-500"></i>
                        Mensaje de Respuesta
                    </label>
                    <textarea id="mensajeRespuesta" rows="4" class="form-input resize-none" placeholder="Escriba un mensaje explicando su decisión..." required></textarea>
                </div>
                
                <div class="flex gap-3">
                    <button type="button" id="btnCerrarAceptarPracticante" class="btn-secondary flex-1">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="submit" id="btnEnviarRespuesta" class="btn-success flex-1">
                        <i class="fas fa-paper-plane"></i> Enviar Respuesta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
}
