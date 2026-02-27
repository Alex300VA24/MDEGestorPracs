<?php
function render_mensajes_modal() {
?>
<div id="modalMensajes" class="modal-overlay hidden">
    <div class="modal-content max-w-2xl">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-5 rounded-t-2xl flex justify-between items-center">
            <h3 class="text-white text-lg font-bold flex items-center gap-2">
                <i class="fas fa-inbox"></i> Solicitudes Recibidas
            </h3>
            <button id="btnCerrarMensajes" class="text-white/80 hover:text-white text-2xl leading-none transition-colors">&times;</button>
        </div>
        
        <div class="p-6">
            <div id="listaMensajes" class="max-h-96 overflow-y-auto space-y-3">
                <p class="text-center text-slate-500 py-8">Cargando mensajes...</p>
            </div>
        </div>
        
        <div class="p-4 border-t border-slate-200">
            <button type="button" id="btnCerrarMensajesFooter" class="btn-secondary w-full">
                <i class="fas fa-times"></i> Cerrar
            </button>
        </div>
    </div>
</div>
<?php
}

function render_enviar_solicitud_modal() {
?>
<div id="modalEnviarSolicitudPracticante" class="modal-overlay hidden">
    <div class="modal-content max-w-md">
        <div class="bg-gradient-to-r from-cyan-600 to-blue-600 p-5 rounded-t-2xl flex justify-between items-center">
            <h3 class="text-white text-lg font-bold flex items-center gap-2">
                <i class="fas fa-paper-plane"></i> Enviar Solicitud a Área
            </h3>
            <button id="btnCerrarEnvioSolicitudPracticante" class="text-white/80 hover:text-white text-2xl leading-none transition-colors">&times;</button>
        </div>
        
        <div class="p-6">
            <form id="formEnviarSolicitud">
                <div class="form-group mb-4">
                    <label class="form-label">Practicante</label>
                    <select id="practicanteEnvio" class="form-input" required>
                        <option value="">Seleccionar practicante</option>
                    </select>
                </div>
                
                <div class="form-group mb-4">
                    <label class="form-label">Área Destino</label>
                    <select id="areaDestinoPracticante" class="form-input" required>
                        <option value="">Seleccionar área</option>
                    </select>
                </div>
                
                <div class="form-group mb-6">
                    <label class="form-label">Mensaje</label>
                    <textarea id="mensajeEnvioPracticante" rows="3" class="form-input resize-none" placeholder="Mensaje opcional..."></textarea>
                </div>
                
                <div class="flex gap-3">
                    <button type="button" id="btnCerrarEnvioSolicitudPracticanteFooter" class="btn-secondary flex-1">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="button" id="btnConfirmarEnvioSolicitudPracticante" class="btn-primary flex-1">
                        <i class="fas fa-paper-plane"></i> Enviar Solicitud
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
}
