<?php
require_once 'C:/xampp7.4/htdocs/MDEGestorPracs/app/config/SecurityConfig.php';

// Session is already started by SecurityMiddleware::initialize() in index.php
// Do NOT call session_name() or session_start() here — it would create a different session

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

        /* =============================================
           DASHBOARD RESPONSIVE OVERRIDES
           ============================================= */

        /* Mobile: compact page headers */
        @media (max-width: 768px) {
            .gradient-border {
                padding: 1.25rem !important;
                margin-bottom: 1rem !important;
            }
            .gradient-border h1 {
                font-size: 1.25rem !important;
                line-height: 1.4;
            }
            .gradient-border p {
                font-size: 0.8125rem !important;
            }
            /* Stack filter rows vertically */
            .filter-row {
                flex-direction: column;
            }
            .filter-group {
                min-width: 0 !important;
                width: 100%;
            }
            /* Buttons full-width on mobile */
            .filter-row .btn-primary,
            .filter-row .btn-secondary {
                width: 100%;
                align-self: stretch;
            }
            /* Compact content cards */
            .content-card {
                padding: 1rem;
                margin-bottom: 1rem;
            }
            /* Stat card adjustments */
            .stat-card {
                padding: 1rem;
            }
            .stat-card .text-3xl {
                font-size: 1.5rem;
            }
            /* Pagination stacking */
            .pagination-container {
                flex-direction: column;
                gap: 0.75rem;
                align-items: stretch;
                text-align: center;
            }
            .pagination-controls {
                justify-content: center;
                flex-wrap: wrap;
            }
            /* Glass card compact */
            .glass-card {
                padding: 1rem !important;
            }
            /* Action buttons row below on mobile */
            .flex.gap-3.mb-6 {
                flex-wrap: wrap;
            }
            .flex.gap-3.mb-6 .btn-primary,
            .flex.gap-3.mb-6 .btn-secondary {
                flex: 1 1 auto;
                min-width: 0;
            }
            /* Card title compact */
            .card-title {
                font-size: 1rem;
            }
            /* Certificados info grid stack */
            #practicanteInfo .flex.justify-between {
                flex-direction: column;
                gap: 1rem;
            }
        }

        /* Tablet adjustments */
        @media (min-width: 769px) and (max-width: 1024px) {
            .gradient-border {
                padding: 1.5rem !important;
            }
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen font-sans"
      data-sesion-expirada="<?= $sesionExpirada ? '1' : '0' ?>"
      data-mensaje-expiracion="<?= htmlspecialchars((string)$mensajeExpiracion, ENT_QUOTES, 'UTF-8') ?>"
      data-login-url="<?= BASE_URL ?>login">
