<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name('PRACS_SESSION');
    session_start();
}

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
        .login-left {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        }
        .login-right {
            background-color: #f8fafc; /* slate-50 */
        }
        .login-card {
            background: #ffffff;
            border: 1px solid #e2e8f0; /* slate-200 */
        }
        .login-input {
            background: #f1f5f9; /* slate-100 */
            border: 1px solid #cbd5e1; /* slate-300 */
            color: #0f172a;
            padding-left: 35px;
            padding-bottom: 0.875rem;
        }
        .login-input::placeholder { color: #94a3b8; }
        .login-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
            background: #ffffff;
        }
        .cui-input {
            background: #f1f5f9; /* slate-100 */
            border: 1px solid #cbd5e1; /* slate-300 */
            color: #0f172a;
        }
        .login-label { color: #475569; margin-bottom: 10px; margin-top: 10px} /* slate-600 */
        .login-icon  { color: #94a3b8; } /* slate-400 */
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
        .module-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.375rem;
            border-radius: 0.75rem;
            padding: 0.75rem 0.5rem;
            background: rgba(255,255,255,.06);
        }
        .module-card i {
            font-size: 1.125rem;
            line-height: 1;
            display: block;
        }
        .module-card p {
            font-size: 0.7rem;
            color: #94a3b8;
            line-height: 1;
            margin: 0;
        }
        .login-btn {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            transition: opacity .2s, box-shadow .2s;
            margin-bottom: 15px;
            margin-top: 15px;
        }
        .login-btn:hover { opacity: .92; box-shadow: 0 8px 24px rgba(99,102,241,.35); }
        /* Decorative orbs on the left panel */
        .orb {
            position: absolute;
            border-radius: 9999px;
            filter: blur(72px);
            opacity: .18;
            pointer-events: none;
        }
    </style>
</head>
<body class="min-h-screen">

<div class="min-h-screen flex">

    <!-- LEFT — sidebar palette -->
    <div class="login-left hidden lg:flex lg:w-1/2 items-center justify-center p-12 relative overflow-hidden">
        <!-- decorative orbs -->
        <div class="orb w-80 h-80 bg-blue-500  -top-20 -left-20"></div>
        <div class="orb w-72 h-72 bg-indigo-500 bottom-0 right-0"></div>
        <div class="orb w-48 h-48 bg-purple-600 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></div>

        <!-- divider line -->
        <div class="absolute right-0 top-0 h-full w-px bg-slate-700/60"></div>

        <div class="relative z-10 text-center text-white select-none">
            <!-- logo badge -->
            <div class="w-24 h-24 mx-auto mb-8 rounded-2xl flex items-center justify-center shadow-2xl
                        ring-1 ring-white/10"
                 style="background:rgba(255,255,255,.07); backdrop-filter:blur(12px);">
                <img src="<?= BASE_URL ?>/assets/images/muni2.png" alt="Logo MDE" class="w-16 h-16 object-contain">
            </div>

            <h1 class="text-4xl font-bold tracking-tight mb-2">MDE</h1>
            <p class="text-slate-400 text-base">Municipalidad Distrital de la Esperanza</p>

            <div class="mt-8 flex items-center justify-center gap-3">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                <span class="w-16 h-px bg-slate-600"></span>
                <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                <span class="w-16 h-px bg-slate-600"></span>
                <span class="w-2 h-2 rounded-full bg-purple-400"></span>
            </div>

            <div class="mt-10 grid grid-cols-5 gap-3">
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

    <!-- RIGHT — dashboard palette (slate-50) -->
    <div class="login-right w-full lg:w-1/2 flex flex-col items-center justify-center p-8 min-h-screen">

        <div class="w-full max-w-md">

            <!-- card -->
            <div class="login-card rounded-2xl p-8 shadow-sm">

                <div class="text-center mb-8">
                    <img src="<?= BASE_URL ?>assets/images/logopracs.svg" alt="Logo PRACS" class="w-16 h-16 mx-auto mb-4">
                    <h2 class="text-xl font-bold text-slate-800">Sistema de Gestión de Practicantes</h2>
                    <p class="text-slate-500 text-sm mt-1">Ingresa tus credenciales para continuar</p>
                </div>

                <form id="formLogin" method="post" class="space-y-7">

                    <div>
                        <label for="username" class="login-label block text-sm font-medium mb-1.5">Usuario</label>
                        <div class="relative">
                            <span class="input-icon"><i class="fas fa-user fa-sm"></i></span>
                            <input type="text" id="username" name="username" autocomplete="off"
                                   placeholder="ejemplo: alopezv" required
                                   class="login-input w-full pl-10 pr-4 py-2.5 rounded-lg text-sm transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="login-label block text-sm font-medium mb-1.5">Contraseña</label>
                        <div class="relative">
                            <span class="input-icon"><i class="fas fa-lock fa-sm"></i></span>
                            <input type="password" id="password" name="password"
                                   placeholder="••••••••" required
                                   class="login-input w-full pl-10 pr-10 py-2.5 rounded-lg text-sm transition-all">
                            <button type="button" id="togglePassword" class="toggle-icon">
                                <i class="fas fa-eye-slash fa-sm"></i>
                            </button>
                        </div>
                    </div>

                    <button id="btnLogin" type="submit"
                            class="login-btn w-full py-2.5 px-4 text-white font-semibold rounded-lg shadow-md
                                   flex items-center justify-center gap-2 text-sm mt-2">
                        <i class="fas fa-sign-in-alt"></i>
                        Ingresar al sistema
                    </button>

                </form>
            </div>

            <p class="text-center mt-6 text-slate-400 text-xs">
                © <?= date('Y') ?> Municipalidad Distrital de la Esperanza. Todos los derechos reservados.
            </p>
        </div>
    </div>
</div>

<!-- Modal CUI -->
<div id="modalValidarCUI" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden z-[9999]">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full border border-slate-200 shadow-xl">
            <h5 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-shield-alt text-blue-500"></i>
                Autenticación de Doble Factor — CUI
            </h5>
            <form id="validarCUIForm" method="post">
                <div class="mb-6">
                    <p class="text-slate-500 text-sm mb-4">
                        Busca tu Código Único de Identificación (CUI) en tu DNI e ingrésalo a continuación.
                    </p>
                    <div class="bg-slate-50 rounded-xl p-4 mb-4 border border-slate-200">
                        <img src="<?= BASE_URL ?>assets/images/dniGuiCUI.svg" alt="Guía CUI DNI" class="w-full max-w-xs mx-auto">
                    </div>
                    <label for="cui" class="login-label block text-sm font-medium mb-2">Código único de Identificación (CUI):</label>
                    <input type="text" id="cui" maxlength="1" autocomplete="off" required
                           class="cui-input w-16 h-16 mx-auto block text-center text-3xl font-bold rounded-xl transition-all tracking-widest"
                           inputmode="numeric" pattern="[0-9]">
                </div>
                <div class="flex gap-3">
                    <button type="button" id="btnCancelarCUI"
                            class="flex-1 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors text-sm">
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

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon  = this.querySelector('i');
        input.type  = input.type === 'password' ? 'text' : 'password';
        icon.classList.toggle('fa-eye-slash');
        icon.classList.toggle('fa-eye');
    });

    <?php if ($sesionExpirada): ?>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof mostrarAlerta === 'function') {
            mostrarAlerta({
                tipo: 'warning',
                titulo: 'Sesión Expirada',
                mensaje: '<?= htmlspecialchars($mensajeExpiracion, ENT_QUOTES, 'UTF-8') ?>'
            });
        }
    });
    <?php endif; ?>
</script>
</body>
</html>
