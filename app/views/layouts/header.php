<?php
require_once 'C:/xampp7.4/htdocs/MDEGestorPracs/app/config/SecurityConfig.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name('PRACS_SESSION');
    session_start();
}

// Validar sesión antes de renderizar (para detectar expiración por timeout/inactividad)
$sesionExpirada = false;
if (isset($_SESSION['authenticated']) && $_SESSION['authenticated']) {
    // Guardar datos antes de validar (en caso de que expire)
    $tempNombreUsuario = $_SESSION['nombreUsuario'] ?? 'Usuario';
    $tempNombreCargo = $_SESSION['nombreCargo'] ?? 'Sin cargo';
    $tempNombreArea = $_SESSION['nombreArea'] ?? 'Sin área';
    
    try {
        \App\Config\SecurityConfig::validateSession();
    } catch (\Exception $e) {
        $_SESSION['sesion_expirada'] = $e->getMessage();
        $sesionExpirada = true;
    }
    
    if (!$sesionExpirada) {
        $nombreUsuario = $tempNombreUsuario;
        $nombreCargo = $tempNombreCargo;
        $nombreArea = $tempNombreArea;
    }
} else {
    $sesionExpirada = true;
}

if ($sesionExpirada) {
    $mensajeExpiracion = isset($_SESSION['sesion_expirada']) ? $_SESSION['sesion_expirada'] : 'Su sesión ha expirado. Por favor, inicie sesión nuevamente.';
    unset($_SESSION['sesion_expirada']);
    $nombreUsuario = 'Usuario';
    $nombreCargo = 'Sin cargo';
    $nombreArea = 'Sin área';
} else {
    $mensajeExpiracion = null;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestión de Practicantes</title>
    <link rel="icon" href="<?= BASE_URL ?>assets/images/logopracs.svg" type="image/x-icon">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/fontawesome/css/all.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <style>
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-top: 1px solid #e2e8f0;
        }
        .pagination-info {
            color: #64748b;
            font-size: 0.875rem;
        }
        .pagination-controls {
            display: flex;
            gap: 0.25rem;
            align-items: center;
        }
        .pagination-btn {
            padding: 0.5rem 0.75rem;
            border: 1px solid #e2e8f0;
            background: white;
            color: #475569;
            border-radius: 0.375rem;
            cursor: pointer;
            font-size: 0.875rem;
            transition: all 0.2s;
        }
        .pagination-btn:hover:not(:disabled) {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }
        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .pagination-btn.active {
            background: #3b82f6;
            border-color: #3b82f6;
            color: white;
        }
        .pagination-ellipsis {
            padding: 0.5rem;
            color: #64748b;
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen overflow-hidden font-sans">

<?php if ($sesionExpirada && $mensajeExpiracion): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof mostrarAlerta === 'function') {
        mostrarAlerta({
            tipo: 'warning',
            titulo: 'Sesión Expirada',
            mensaje: '<?= htmlspecialchars($mensajeExpiracion, ENT_QUOTES, 'UTF-8') ?>'
        }).then(() => {
            window.location.href = '<?= BASE_URL ?>login';
        });
    } else {
        window.location.href = '<?= BASE_URL ?>login';
    }
});
</script>
<?php elseif ($sesionExpirada): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    window.location.href = '<?= BASE_URL ?>login';
});
</script>
<?php endif; ?>
