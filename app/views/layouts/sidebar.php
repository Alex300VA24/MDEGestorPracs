<?php
require_once __DIR__ . '/../components/modals/modal-logout.php';

$cargo = $_SESSION['nombreCargo'] ?? '';
$area = $_SESSION['nombreArea'] ?? '';
$cargoID = $_SESSION['cargoID'] ?? null;

$accesoTotal = ($cargo === 'Gerente RRHH');
$accesoArea = ($cargo === 'Gerente de Área');
$accesoBasico = ($cargo === 'Usuario de Área');
$accesoAreaUsuario = ($cargo === 'Gerente de Sistemas');

$iniciales = '';
$nombres = explode(' ', $_SESSION['nombreUsuario'] ?? 'U');
foreach ($nombres as $n) {
    if (strlen($iniciales) < 2) $iniciales .= strtoupper(substr($n, 0, 1));
}
if (strlen($iniciales) < 2) $iniciales = 'U';
?>

<aside id="sidebar" class="fixed left-0 top-0 h-full text-white z-50 flex flex-col shadow-2xl overflow-hidden">
    
    <div class="h-20 flex items-center border-b border-slate-700/50 relative">
        <div class="flex items-center gap-3 px-4 w-[260px]">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-yellow-400 via-red-500 to-purple-600 flex items-center justify-center shadow-lg flex-shrink-0 ring-2 ring-white/20">
                <i class="fas fa-landmark text-white text-sm"></i>
            </div>
            <div class="nav-text">
                <h1 class="font-bold text-lg tracking-tight">MDE</h1>
                <p class="text-xs text-slate-400">Gestión de Practicantes</p>
            </div>
        </div>
    </div>

    <nav class="flex-1 py-6 px-2 space-y-1 overflow-y-auto overflow-x-hidden">
        
        <a href="#" class="nav-item active" onclick="showPage('inicio', this); return false;">
            <div class="nav-icon bg-blue-500/20">
                <i class="fas fa-home text-blue-400 text-sm"></i>
            </div>
            <span class="nav-text font-medium text-sm">Inicio</span>
        </a>

        <?php if ($accesoArea || $accesoTotal || $accesoAreaUsuario): ?>
        <a href="#" class="nav-item" onclick="showPage('practicantes', this); return false;">
            <div class="nav-icon">
                <i class="fas fa-users text-indigo-400 text-sm"></i>
            </div>
            <span class="nav-text font-medium text-sm">Practicantes</span>
        </a>
        <?php endif; ?>

        <?php if ($accesoBasico || $accesoArea || $accesoTotal || $accesoAreaUsuario): ?>
        <a href="#" class="nav-item" onclick="showPage('asistencias', this); return false;">
            <div class="nav-icon">
                <i class="fas fa-clipboard-check text-emerald-400 text-sm"></i>
            </div>
            <span class="nav-text font-medium text-sm">Asistencias</span>
        </a>
        <?php endif; ?>

        <?php if ($accesoTotal): ?>
        <a href="#" class="nav-item" onclick="showPage('documentos', this); return false;">
            <div class="nav-icon">
                <i class="fas fa-file-alt text-amber-400 text-sm"></i>
            </div>
            <span class="nav-text font-medium text-sm">Documentos</span>
        </a>

        <a href="#" class="nav-item" onclick="showPage('reportes', this); return false;">
            <div class="nav-icon">
                <i class="fas fa-chart-bar text-cyan-400 text-sm"></i>
            </div>
            <span class="nav-text font-medium text-sm">Reportes</span>
        </a>

        <a href="#" class="nav-item" onclick="showPage('certificados', this); return false;">
            <div class="nav-icon">
                <i class="fas fa-certificate text-purple-400 text-sm"></i>
            </div>
            <span class="nav-text font-medium text-sm">Certificados</span>
        </a>
        <?php endif; ?>

        <?php if ($accesoAreaUsuario): ?>
        <a href="#" class="nav-item" onclick="showPage('usuarios', this); return false;">
            <div class="nav-icon">
                <i class="fas fa-users-cog text-pink-400 text-sm"></i>
            </div>
            <span class="nav-text font-medium text-sm">Usuarios</span>
        </a>
        <?php endif; ?>
    </nav>

    <div class="p-4 border-t border-slate-700/50 w-[260px]">
        <div class="flex items-center gap-3 mb-4 px-2">
            <div class="relative flex-shrink-0">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center ring-2 ring-white/10">
                    <span class="font-bold text-sm"><?= $iniciales ?></span>
                </div>
                <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-500 rounded-full border-2 border-slate-800 pulse-indicator"></div>
            </div>
            <div class="user-info-collapsed">
                <p class="font-semibold text-sm text-white"><?= htmlspecialchars($nombreUsuario) ?></p>
                <p class="text-xs text-slate-400 leading-tight"><?= htmlspecialchars($cargo) ?></p>
                <p class="text-[10px] text-slate-500"><?= htmlspecialchars($area) ?></p>
            </div>
        </div>
        
        <button id="btnLogout" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-400 hover:text-red-300 transition-all border border-red-500/20 min-w-[240px] group">
            <i class="fas fa-sign-out-alt text-sm w-5 text-center flex-shrink-0 group-hover:translate-x-1 transition-transform"></i>
            <span class="nav-text text-sm font-medium">Cerrar Sesión</span>
        </button>
    </div>
</aside>

<?php render_logout_modal(); ?>
