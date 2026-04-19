/**
 * login-init.js
 * Inicialización de la página de login.
 * Separado del HTML para cumplir con CSP sin 'unsafe-inline'.
 */
(function () {
    'use strict';

    // Toggle visibilidad de contraseña
    var toggleBtn = document.getElementById('togglePassword');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            var input = document.getElementById('password');
            var icon  = this.querySelector('i');
            input.type = input.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('fa-eye-slash');
            icon.classList.toggle('fa-eye');
        });
    }

    // Alerta de sesión expirada (inyectada desde PHP via data attribute)
    document.addEventListener('DOMContentLoaded', function () {
        var body = document.body;
        var expired = body.dataset.sesionExpirada;
        var mensaje  = body.dataset.mensajeExpiracion;

        if (expired === '1' && mensaje && typeof mostrarAlerta === 'function') {
            mostrarAlerta({
                tipo:   'warning',
                titulo: 'Sesión Expirada',
                mensaje: mensaje,
            });
        }
    });
}());
