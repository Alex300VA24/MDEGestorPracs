<?php

use App\Helpers\Permisos;
require_once __DIR__ . '/../../helpers/Permisos.php';

$cargoID = $_SESSION['cargoID'];
$permisos = Permisos::obtenerPermisos($cargoID);
?>

<?php $titulo = "Dashboard Principal"; ?>
<?php include __DIR__ . "/../layouts/header.php"; ?>

<div class="flex min-h-screen bg-slate-50" id="dashboardContainer">
    <?php include __DIR__ . "/../layouts/sidebar.php"; ?>

    <div id="dashboardLoading" class="loading-overlay loading-overlay--dashboard" style="display:none;">
        <div class="flex flex-col items-center gap-5">
            <div class="loading-brand">
                <img src="<?= BASE_URL ?>/assets/images/muni2.png" alt="">
            </div>
            <div class="loading-spinner loading-spinner--lg"></div>
            <p id="dashboardLoadingText" class="text-slate-500 text-sm font-medium">Cargando...</p>
            <div class="loading-dots">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>

    <main id="main-content" class="flex-1 transition-all duration-300 min-h-screen p-4 md:p-6 lg:p-8 overflow-y-auto">
        
        <?php if (in_array('inicio', $permisos)): ?>
        <div id="pageInicio" class="page-content active w-full">
            <?php include __DIR__ . "/pages/inicio.php"; ?>
        </div>
        <?php endif; ?>

        <?php if (in_array('practicantes', $permisos)): ?>
        <div id="pagePracticantes" class="page-content hidden w-full">
            <?php include __DIR__ . "/pages/practicantes.php"; ?>
        </div>
        <?php endif; ?>

        <?php if (in_array('asistencias', $permisos)): ?>
        <div id="pageAsistencias" class="page-content hidden w-full">
            <?php include __DIR__ . "/pages/asistencias.php"; ?>
        </div>
        <?php endif; ?>

        <?php if (in_array('documentos', $permisos)): ?>
        <div id="pageDocumentos" class="page-content hidden w-full">
            <?php include __DIR__ . "/pages/documentos.php"; ?>
        </div>
        <?php endif; ?>

        <?php if (in_array('reportes', $permisos)): ?>
        <div id="pageReportes" class="page-content hidden w-full">
            <?php include __DIR__ . "/pages/reportes.php"; ?>
        </div>
        <?php endif; ?>

        <?php if (in_array('certificados', $permisos)): ?>
        <div id="pageCertificados" class="page-content hidden w-full">
            <?php include __DIR__ . "/pages/certificados.php"; ?>
        </div>
        <?php endif; ?>

        <?php if (in_array('usuarios', $permisos)): ?>
        <div id="pageUsuarios" class="page-content hidden w-full">
            <?php include __DIR__ . "/pages/usuarios.php"; ?>
        </div>
        <?php endif; ?>

    </main>
</div>

<?php include __DIR__ . "/../layouts/footer.php"; ?>
