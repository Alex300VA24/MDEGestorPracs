<?php
function render_ver_practicante_modal() {
?>
<template id="templateVerPracticante">
    <div class="modal-overlay" id="modalVerPracticante">
        <div class="modal-content max-w-2xl">
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-5 rounded-t-2xl flex justify-between items-center">
                <h3 class="text-white text-lg font-bold flex items-center gap-2">
                    <i class="fas fa-user-circle"></i> Detalles del Practicante
                </h3>
                <button class="modal-close text-white/80 hover:text-white text-2xl leading-none transition-colors">&times;</button>
            </div>
            
            <div class="p-6">
                <h4 class="text-center text-xl font-bold text-slate-800 mb-6 pb-3 border-b-2 border-blue-500" data-field="nombre"></h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Género</span>
                        <p class="text-slate-800 font-medium" data-field="genero"></p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <span class="text-xs font-semibold text-slate-500 uppercase">DNI</span>
                        <p class="text-slate-800 font-medium" data-field="dni"></p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Carrera</span>
                        <p class="text-slate-800 font-medium" data-field="carrera"></p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Universidad</span>
                        <p class="text-slate-800 font-medium" data-field="universidad"></p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Área</span>
                        <p class="text-slate-800 font-medium" data-field="area"></p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Dirección</span>
                        <p class="text-slate-800 font-medium" data-field="direccion"></p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Teléfono</span>
                        <p class="text-slate-800 font-medium" data-field="telefono"></p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Email</span>
                        <p class="text-slate-800 font-medium" data-field="email"></p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Fecha Registro</span>
                        <p class="text-slate-800 font-medium" data-field="fechaRegistro"></p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Fecha Entrada</span>
                        <p class="text-slate-800 font-medium" data-field="fechaEntrada"></p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Fecha Salida</span>
                        <p class="text-slate-800 font-medium" data-field="fechaSalida"></p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Estado</span>
                        <p class="font-medium" data-field="estado"></p>
                    </div>
                </div>
                
                <div class="mt-6 text-center">
                    <button class="btn-secondary w-full" id="btnCerrarVerPracticante">
                        <i class="fas fa-times"></i> Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
<?php
}
