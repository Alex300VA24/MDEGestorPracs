<?php
function render_logout_modal() {
?>
<div id="logoutModal" class="modal-overlay hidden">
    <div class="modal-content max-w-sm text-center">
        <div class="p-8">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-sign-out-alt text-red-500 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">¿Cerrar sesión?</h3>
            <p class="text-slate-500 mb-6">Tu sesión actual se cerrará y volverás a la pantalla de inicio de sesión.</p>
            
            <div class="flex gap-3">
                <button id="cancelLogout" class="btn-secondary flex-1">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button id="confirmLogout" class="btn-danger flex-1">
                    <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                </button>
            </div>
        </div>
    </div>
</div>
<?php
}
