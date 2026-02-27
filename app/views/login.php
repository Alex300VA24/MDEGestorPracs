<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['authenticated']) && $_SESSION['authenticated']) {
    header('Location: ' . BASE_URL . 'dashboard');
    exit;
}

$etiqueta = 'Practicante';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Gestión de Practicantes</title>
    
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/fontawesome/css/all.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/main.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    
    <div class="min-h-screen flex">
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-600 via-purple-600 to-pink-500 items-center justify-center p-12 relative overflow-hidden">
            <div class="absolute inset-0 bg-black/20"></div>
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 text-center text-white">
                <div class="w-24 h-24 mx-auto mb-8 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-2xl">
                    <i class="fas fa-landmark text-4xl"></i>
                </div>
                <h1 class="text-4xl font-bold mb-4">MDE</h1>
                <p class="text-xl text-white/80">Ministerio de Desarrollo Económico</p>
                <div class="mt-8 w-32 h-1 bg-gradient-to-r from-transparent via-white/50 to-transparent mx-auto"></div>
            </div>
        </div>
        
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
            <div class="w-full max-w-md">
                <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-8 shadow-2xl border border-white/20">
                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-white mb-2">Sistema de Gestión de Practicantes</h2>
                        <p class="text-slate-400">Ingresa tus datos para iniciar sesión</p>
                    </div>
                    
                    <form id="formLogin" method="post" class="space-y-6">
                        <div>
                            <label for="username" class="block text-sm font-medium text-slate-300 mb-2">Usuario</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" id="username" name="username" autocomplete="off" placeholder="ejemplo: alopezv" required
                                    class="w-full pl-12 pr-4 py-3 bg-slate-800/50 border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all">
                            </div>
                        </div>
                        
                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Contraseña</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" id="password" name="password" placeholder="••••••••" required
                                    class="w-full pl-12 pr-12 py-3 bg-slate-800/50 border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all">
                                <button type="button" id="togglePassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white transition-colors">
                                    <i class="fas fa-eye-slash"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button id="btnLogin" type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2">
                            <i class="fas fa-sign-in-alt"></i>
                            Ingresar
                        </button>
                    </form>
                </div>
                
                <p class="text-center mt-8 text-slate-500 text-sm">
                    © <?= date('Y') ?> Ministerio de Desarrollo Económico
                </p>
            </div>
        </div>
    </div>

    <div id="modalValidarCUI" class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden z-[9999]">
        <div class="min-h-screen flex items-center justify-center p-4">
            <div class="bg-slate-800 rounded-2xl p-8 max-w-md w-full border border-slate-700 shadow-2xl">
                <h5 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-shield-alt text-blue-500"></i>
                    Autenticación de Doble Factor - CUI
                </h5>
                
                <form id="validarCUIForm" method="post">
                    <div class="mb-6">
                        <p class="text-slate-300 mb-4">
                            Busca tu código único de Identificación (CUI) en tu DNI e ingrésalo en el cuadro de abajo.
                        </p>
                        <div class="bg-slate-700/50 rounded-xl p-4 mb-4">
                            <img src="<?= BASE_URL ?>assets/images/dniGuiCUI.svg" alt="Guía CUI DNI" class="w-full max-w-xs mx-auto">
                        </div>
                        
                        <label for="cui" class="block text-sm font-medium text-slate-300 mb-2">Código único de Identificación (CUI):</label>
                        <input type="text" id="cui" maxlength="1" autocomplete="off" required
                            class="w-16 h-16 mx-auto block px-0 py-3 bg-slate-700 border-2 border-slate-600 rounded-xl text-white text-center text-3xl font-bold focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all tracking-widest"
                            inputmode="numeric" pattern="[0-9]">
                    </div>
                    
                    <div class="flex gap-3">
                        <button type="button" id="btnCancelarCUI" class="flex-1 py-3 px-4 bg-slate-700 hover:bg-slate-600 text-white font-medium rounded-xl transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" id="btnConfirmarCUI" class="flex-1 py-3 px-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-medium rounded-xl transition-all">
                            Confirmar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="loadingOverlay" class="loading-overlay loading-overlay--login" style="display:none;">
        <div class="flex flex-col items-center gap-6">
            <div class="loading-brand">
                <i class="fas fa-landmark text-white text-2xl"></i>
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
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            icon.classList.toggle('fa-eye-slash');
            icon.classList.toggle('fa-eye');
        });
    </script>
</body>
</html>
