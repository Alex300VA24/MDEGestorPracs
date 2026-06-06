<?php
// Session is already started by SecurityMiddleware::initialize() in index.php
// Do NOT call session_name() or session_start() here

if (isset($_SESSION['authenticated']) && $_SESSION['authenticated']) {
    header('Location: ' . BASE_URL . 'dashboard');
    exit;
}

$sesionExpirada = false;
$mensajeExpiracion = '';
if (isset($_SESSION['sesion_expirada'])) {
    $sesionExpirada = true;
    $mensajeExpiracion = $_SESSION['sesion_expirada'];
    unset($_SESSION['sesion_expirada']);
}
if (isset($_GET['expired']) && $_GET['expired'] === '1') {
    $sesionExpirada = true;
    $mensajeExpiracion = 'Su sesión ha expirado. Por favor, inicie sesión nuevamente.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Gestión de Practicantes</title>
    <link rel="icon" href="<?= BASE_URL ?>assets/images/logopracs.svg" type="image/x-icon">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/fontawesome/css/all.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
    <style>
        /* =============================================
           LOGIN PAGE - Responsive Design
           ============================================= */

        /* --- Layout Container --- */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* --- LEFT Panel (Branding) --- */
        .login-left {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 2rem 1rem;
        }

        /* --- RIGHT Panel (Form) --- */
        .login-right {
            background-color: #f8fafc;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            flex: 1;
        }

        /* --- Login Card --- */
        .login-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
        }

        /* --- Form Inputs --- */
        .login-input {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #0f172a;
            padding: 0.625rem 1rem 0.625rem 2.5rem;
            width: 100%;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }
        .login-input::placeholder { color: #94a3b8; }
        .login-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
            background: #ffffff;
        }
        .cui-input {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #0f172a;
        }
        .login-label {
            color: #475569;
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            margin-top: 0.5rem;
        }
        .input-icon {
            position: absolute;
            left: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            width: 1rem;
            text-align: center;
            pointer-events: none;
            line-height: 1;
        }
        .toggle-icon {
            position: absolute;
            right: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            line-height: 1;
        }
        .toggle-icon:hover { color: #64748b; }

        /* --- Module Cards --- */
        .module-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.375rem;
            border-radius: 0.75rem;
            padding: 0.625rem 0.375rem;
            background: rgba(255,255,255,.06);
        }
        .module-card i {
            font-size: 1rem;
            line-height: 1;
            display: block;
        }
        .module-card p {
            font-size: 0.65rem;
            color: #94a3b8;
            line-height: 1;
            margin: 0;
        }

        /* --- Login Button --- */
        .login-btn {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            transition: opacity .2s, box-shadow .2s;
            width: 100%;
            padding: 0.625rem 1rem;
            color: white;
            font-weight: 600;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            border: none;
            cursor: pointer;
            margin-top: 1rem;
            box-shadow: 0 4px 6px -1px rgba(99,102,241,.25);
        }
        .login-btn:hover { opacity: .92; box-shadow: 0 8px 24px rgba(99,102,241,.35); }

        /* Modal CUI buttons override */
        #modalValidarCUI .login-btn {
            width: auto;
            margin-top: 0;
            padding: 0.625rem 1rem;
        }

        /* --- Decorative orbs --- */
        .orb {
            position: absolute;
            border-radius: 9999px;
            filter: blur(72px);
            opacity: .18;
            pointer-events: none;
        }

        /* --- Module Grid --- */
        .module-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.5rem;
            margin-top: 1.25rem;
        }

        /* --- Dots Divider --- */
        .dots-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        .dots-divider .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }
        .dots-divider .line {
            width: 2.5rem;
            height: 1px;
            background: #475569;
        }

        /* --- Logo Badge --- */
        .logo-badge {
            width: 3.5rem;
            height: 3.5rem;
            margin: 0 auto 1rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,.25);
            background: rgba(255,255,255,.07);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,.1);
        }
        .logo-badge img {
            width: 2rem;
            height: 2rem;
            object-fit: contain;
        }

        /* --- Branding Text --- */
        .brand-title {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.025em;
            color: white;
            margin-bottom: 0.25rem;
        }
        .brand-subtitle {
            color: #94a3b8;
            font-size: 0.75rem;
        }

        /* --- Divider Line (desktop only) --- */
        .login-divider {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 1px;
            background: rgba(71, 85, 105, 0.6);
            display: none;
        }

        /* --- Form Card Header --- */
        .form-header { text-align: center; margin-bottom: 1.5rem; }
        .form-header img { width: 3.5rem; height: 3.5rem; margin: 0 auto 0.75rem; }
        .form-header h2 { font-size: 1.125rem; font-weight: 700; color: #1e293b; }
        .form-header p { color: #64748b; font-size: 0.8125rem; margin-top: 0.25rem; }

        /* --- Form Groups --- */
        .login-form-group { margin-bottom: 1.25rem; }
        .login-form-group .relative { position: relative; }

        /* --- Footer --- */
        .login-footer {
            text-align: center;
            margin-top: 1.25rem;
            color: #94a3b8;
            font-size: 0.6875rem;
        }

        /* --- Card max width --- */
        .login-card-wrapper {
            width: 100%;
            max-width: 28rem;
        }

        /* =============================================
           RESPONSIVE: Small (>=640px)
           ============================================= */
        @media (min-width: 640px) {
            .login-left { padding: 2.5rem 1.5rem; }
            .login-right { padding: 2rem 1.5rem; }
            .login-card { padding: 2rem; }
            .logo-badge { width: 5rem; height: 5rem; border-radius: 1rem; }
            .logo-badge img { width: 3rem; height: 3rem; }
            .brand-title { font-size: 1.875rem; }
            .brand-subtitle { font-size: 0.875rem; }
            .module-grid { grid-template-columns: repeat(5, 1fr); gap: 0.75rem; margin-top: 1.5rem; }
            .module-card { padding: 0.75rem 0.5rem; }
            .module-card i { font-size: 1.125rem; }
            .module-card p { font-size: 0.7rem; }
            .dots-divider { gap: 0.75rem; margin-top: 1.5rem; }
            .dots-divider .dot { width: 8px; height: 8px; }
            .dots-divider .line { width: 3.5rem; }
            .form-header img { width: 4rem; height: 4rem; margin-bottom: 1rem; }
            .form-header h2 { font-size: 1.25rem; }
            .form-header { margin-bottom: 2rem; }
        }

        /* =============================================
           RESPONSIVE: Large (>=1024px) — Desktop
           ============================================= */
        @media (min-width: 1024px) {
            .login-wrapper {
                flex-direction: row;
            }
            .login-left {
                width: 50%;
                padding: 3rem;
                min-height: 100vh;
            }
            .login-right {
                width: 50%;
                padding: 2rem;
                min-height: 100vh;
            }
            .login-divider { display: block; }
            .logo-badge { width: 6rem; height: 6rem; margin-bottom: 2rem; }
            .logo-badge img { width: 4rem; height: 4rem; }
            .brand-title { font-size: 2.25rem; margin-bottom: 0.5rem; }
            .brand-subtitle { font-size: 1rem; }
            .dots-divider { margin-top: 2rem; }
            .dots-divider .line { width: 4rem; }
            .module-grid { margin-top: 2.5rem; }
        }

        /* --- Orb sizes by breakpoint --- */
        .orb-1 { width: 10rem; height: 10rem; top: -2.5rem; left: -2.5rem; }
        .orb-2 { width: 8rem; height: 8rem; bottom: 0; right: 0; }
        .orb-3 { width: 6rem; height: 6rem; top: 50%; left: 50%; transform: translate(-50%, -50%); }

        @media (min-width: 640px) {
            .orb-1 { width: 15rem; height: 15rem; }
            .orb-2 { width: 14rem; height: 14rem; }
            .orb-3 { width: 9rem; height: 9rem; }
        }
        @media (min-width: 1024px) {
            .orb-1 { width: 20rem; height: 20rem; top: -5rem; left: -5rem; }
            .orb-2 { width: 18rem; height: 18rem; }
            .orb-3 { width: 12rem; height: 12rem; }
        }
    </style>
</head>
<body data-sesion-expirada="<?= $sesionExpirada ? '1' : '0' ?>"
      data-mensaje-expiracion="<?= htmlspecialchars($mensajeExpiracion, ENT_QUOTES, 'UTF-8') ?>"
      style="margin:0; min-height:100vh;">

<div class="login-wrapper">

    <!-- LEFT — Branding Panel -->
    <div class="login-left">
        <!-- decorative orbs -->
        <div class="orb orb-1 bg-blue-500"></div>
        <div class="orb orb-2 bg-indigo-500"></div>
        <div class="orb orb-3 bg-purple-600"></div>

        <!-- divider line (desktop only) -->
        <div class="login-divider"></div>

        <div style="position:relative; z-index:10; text-align:center; color:white; width:100%; user-select:none;">
            <!-- logo badge -->
            <div class="logo-badge">
                <img src="<?= BASE_URL ?>/assets/images/muni2.png" alt="Logo MDE">
            </div>

            <h1 class="brand-title">MDE</h1>
            <p class="brand-subtitle">Municipalidad Distrital de la Esperanza</p>

            <div class="dots-divider">
                <span class="dot" style="background:#60a5fa;"></span>
                <span class="line"></span>
                <span class="dot" style="background:#818cf8;"></span>
                <span class="line"></span>
                <span class="dot" style="background:#c084fc;"></span>
            </div>

            <div class="module-grid">
                <div class="module-card">
                    <i class="fas fa-users text-blue-400"></i>
                    <p>Practicantes</p>
                </div>
                <div class="module-card">
                    <i class="fas fa-clipboard-check text-emerald-400"></i>
                    <p>Asistencias</p>
                </div>
                <div class="module-card">
                    <i class="fas fa-file-alt text-amber-400"></i>
                    <p>Documentos</p>
                </div>
                <div class="module-card">
                    <i class="fas fa-chart-bar text-cyan-400"></i>
                    <p>Reportes</p>
                </div>
                <div class="module-card">
                    <i class="fas fa-certificate text-purple-400"></i>
                    <p>Certificados</p>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT — Login Form -->
    <div class="login-right">
        <div class="login-card-wrapper">
            <div class="login-card">
                <div class="form-header">
                    <img src="<?= BASE_URL ?>assets/images/logopracs.svg" alt="Logo PRACS">
                    <h2>Sistema de Gestión de Practicantes</h2>
                    <p>Ingresa tus credenciales para continuar</p>
                </div>

                <form id="formLogin" method="post">

                    <div class="login-form-group">
                        <label for="username" class="login-label">Usuario</label>
                        <div class="relative">
                            <span class="input-icon"><i class="fas fa-user fa-sm"></i></span>
                            <input type="text" id="username" name="username" autocomplete="off"
                                   placeholder="ejemplo: alopezv" required
                                   class="login-input">
                        </div>
                    </div>

                    <div class="login-form-group">
                        <label for="password" class="login-label">Contraseña</label>
                        <div class="relative">
                            <span class="input-icon"><i class="fas fa-lock fa-sm"></i></span>
                            <input type="password" id="password" name="password"
                                   placeholder="••••••••" required
                                   class="login-input" style="padding-right: 2.5rem;">
                            <button type="button" id="togglePassword" class="toggle-icon">
                                <i class="fas fa-eye-slash fa-sm"></i>
                            </button>
                        </div>
                    </div>

                    <button id="btnLogin" type="submit" class="login-btn">
                        <i class="fas fa-sign-in-alt"></i>
                        Ingresar al sistema
                    </button>

                </form>
            </div>

            <p class="login-footer">
                © <?= date('Y') ?> Municipalidad Distrital de la Esperanza. Todos los derechos reservados.
            </p>
        </div>
    </div>
</div>

<!-- Modal CUI -->
<div id="modalValidarCUI" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden z-[9999] overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4 py-8">
        <div class="bg-white rounded-2xl w-full max-w-md border border-slate-200 shadow-xl" style="padding: clamp(1.5rem, 5vw, 2rem);">
            <h5 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-shield-alt text-blue-500"></i>
                Autenticación de Doble Factor — CUI
            </h5>
            <form id="validarCUIForm" method="post">
                <div class="mb-4 sm:mb-6">
                    <p class="text-slate-500 text-sm mb-3 sm:mb-4">
                        Busca tu Código Único de Identificación (CUI) en tu DNI e ingrésalo a continuación.
                    </p>
                    <div class="bg-slate-50 rounded-xl p-3 sm:p-4 mb-3 sm:mb-4 border border-slate-200">
                        <img src="<?= BASE_URL ?>assets/images/dniGuiCUI.svg" alt="Guía CUI DNI" class="w-full max-w-[200px] sm:max-w-xs mx-auto">
                    </div>
                    <label for="cui" class="login-label block text-sm font-medium mb-2">Código único de Identificación (CUI):</label>
                    <input type="text" id="cui" maxlength="1" autocomplete="off" required
                           class="cui-input w-14 h-14 sm:w-16 sm:h-16 mx-auto block text-center text-2xl sm:text-3xl font-bold rounded-xl transition-all tracking-widest"
                           inputmode="numeric" pattern="[0-9]">
                </div>
                <div class="flex gap-3">
                    <button type="button" id="btnCancelarCUI"
                            class="flex-1 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors text-sm flex items-center justify-center">
                        Cancelar
                    </button>
                    <button type="submit" id="btnConfirmarCUI"
                            class="login-btn flex-1 py-2.5 px-4 text-white font-medium rounded-lg text-sm">
                        Confirmar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Loading overlay -->
<div id="loadingOverlay" class="loading-overlay loading-overlay--login" style="display:none;">
    <div class="flex flex-col items-center gap-6">
        <div class="loading-brand">
            <img src="<?= BASE_URL ?>/assets/images/muni2.png" alt="">
        </div>
        <div class="flex flex-col items-center gap-3">
            <div class="loading-spinner loading-spinner--lg"></div>
            <p id="loadingText" class="text-slate-400 text-sm font-medium">Verificando credenciales...</p>
            <div class="loading-bar">
                <div class="loading-bar-inner"></div>
            </div>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>assets/js/api.js"></script>
<script src="<?= BASE_URL ?>assets/js/login.js"></script>
<script src="<?= BASE_URL ?>assets/js/sweetalert2/dist/sweetalert2.all.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/login-init.js"></script>
</body>
</html>
