<?php
function render_asistencia_modal() {
?>
<div id="modalAsistencia" class="modal-overlay hidden">
    <div class="modal-content max-w-md mx-auto">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-600 p-5 rounded-t-2xl flex justify-between items-center">
            <h2 id="modalTitulo" class="text-white text-lg font-bold">Control de Asistencia</h2>
            <button class="text-white/80 hover:text-white text-2xl leading-none transition-colors modal-close" data-action="asistenciasModule.cerrarModal">&times;</button>
        </div>
        
        <div class="p-6">
            <div class="text-center mb-6">
                <h3 id="nombrePracticante" class="text-xl font-bold text-slate-800"></h3>
                <p id="estadoActual" class="text-sm text-slate-500 mt-1"></p>
            </div>

            <div class="bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl p-6 mb-6 text-center">
                <div class="cronometro text-4xl font-bold text-white font-mono tracking-wider" id="cronometro">00:00:00</div>
                <div class="text-blue-100 text-sm mt-2">Tiempo de práctica</div>
            </div>

            <div class="turno-selector mb-4">
                <label class="form-label mb-3">Turno:</label>
                <div class="flex flex-col sm:flex-row gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="turno" value="1" checked class="w-4 h-4 text-blue-600">
                        <span class="text-sm text-slate-700">Mañana (8:00 - 13:15)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="turno" value="2" class="w-4 h-4 text-blue-600">
                        <span class="text-sm text-slate-700">Tarde (14:00 - 16:30)</span>
                    </label>
                </div>
            </div>

            <div class="hora-manual mb-6 p-4 bg-slate-50 rounded-xl border border-slate-200">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="checkHoraManual" class="w-4 h-4 text-blue-600 rounded">
                    <span class="text-sm font-medium text-slate-700">Registrar hora manualmente</span>
                </label>
                <div id="horaManualContainer" class="hidden mt-3 p-3 bg-white rounded-lg border border-slate-200">
                    <label class="form-label text-xs text-slate-500 mb-1" for="inputHoraManual">Especifique la hora de registro</label>
                    <input type="time" id="inputHoraManual" step="1" disabled class="form-input w-full">
                    <p class="text-xs text-slate-400 mt-1">Formato: HH:MM:SS (24 horas)</p>
                </div>
            </div>

            <div id="pausasContainer" class="hidden mb-4">
                <h4 class="text-sm font-semibold text-slate-700 mb-2">Pausas registradas</h4>
                <div id="listaPausas" class="space-y-2"></div>
            </div>

            <div class="flex flex-col gap-3">
                <button class="btn-success w-full" id="btnRegistrarEntrada" data-action="asistenciasModule.registrarEntrada">
                    <i class="fas fa-sign-in-alt"></i> Registrar Entrada
                </button>
                <button class="btn-warning w-full hidden" id="btnPausa" data-action="asistenciasModule.togglePausa">
                    <i class="fas fa-pause"></i> Pausar
                </button>
                <button class="btn-danger w-full hidden" id="btnRegistrarSalida" data-action="asistenciasModule.registrarSalida">
                    <i class="fas fa-sign-out-alt"></i> Registrar Salida
                </button>
            </div>
        </div>
    </div>
</div>
<?php
}
