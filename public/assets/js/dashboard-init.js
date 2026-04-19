/**
 * dashboard-init.js
 * Inicialización del dashboard: sidebar, modales, animaciones y error handlers globales.
 * Separado del HTML para cumplir con CSP sin 'unsafe-inline'.
 * Los datos dinámicos de PHP se leen desde data-* attributes del <body>.
 */
(function () {
    'use strict';

    // ── Sesión expirada ──────────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function () {
        var body    = document.body;
        var expired = body.dataset.sesionExpirada;
        var mensaje  = body.dataset.mensajeExpiracion;
        var loginUrl = body.dataset.loginUrl;

        if (expired === '1') {
            if (mensaje && typeof mostrarAlerta === 'function') {
                mostrarAlerta({
                    tipo:   'warning',
                    titulo: 'Sesión Expirada',
                    mensaje: mensaje,
                }).then(function () {
                    window.location.href = loginUrl || '/login';
                });
            } else {
                window.location.href = loginUrl || '/login';
            }
        }
    });

    // ── Error handlers globales ──────────────────────────────────────────────
    window.addEventListener('unhandledrejection', function (event) {
        console.error('Promise rejection no manejada:', event.reason);
        var mensaje = (event.reason && event.reason.message) ? event.reason.message : String(event.reason);
        if (typeof mostrarAlerta === 'function') {
            mostrarAlerta({ tipo: 'error', titulo: 'Error inesperado', mensaje: mensaje });
        }
    });

    window.addEventListener('error', function (event) {
        console.error('Error global:', event.error);
        if (event.error && event.error.message && typeof mostrarAlerta === 'function') {
            mostrarAlerta({ tipo: 'error', titulo: 'Error', mensaje: event.error.message });
        }
    });

    // ── Sidebar toggle ───────────────────────────────────────────────────────
    var sidebar     = document.getElementById('sidebar');
    var mainContent = document.getElementById('main-content');
    var expandTimeout;

    if (sidebar && mainContent) {
        var isMobile = window.innerWidth < 768;

        if (!isMobile) {
            sidebar.addEventListener('mouseenter', function () {
                clearTimeout(expandTimeout);
                sidebar.classList.add('expanded');
                mainContent.classList.add('expanded');
            });

            sidebar.addEventListener('mouseleave', function () {
                expandTimeout = setTimeout(function () {
                    sidebar.classList.remove('expanded');
                    mainContent.classList.remove('expanded');
                }, 200);
            });
        } else {
            sidebar.classList.add('collapsed');
            mainContent.style.marginLeft  = '0';
            mainContent.style.paddingLeft = '70px';
        }

        window.addEventListener('resize', function () {
            var isMobileNow = window.innerWidth < 768;
            if (isMobileNow) {
                sidebar.classList.remove('expanded');
                mainContent.classList.remove('expanded');
                mainContent.style.marginLeft  = '0';
                mainContent.style.paddingLeft = '70px';
            } else {
                mainContent.style.paddingLeft = '0';
                if (!sidebar.classList.contains('expanded')) {
                    mainContent.style.marginLeft = '';
                }
            }
        });
    }

    // ── Modal close handlers ─────────────────────────────────────────────────
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('modal-close') || e.target.closest('.modal-close')) {
            var modal = e.target.closest('.modal-overlay');
            if (modal) {
                modal.classList.add('hidden');
                modal.removeAttribute('style');
            }
        }
        if (e.target.classList.contains('modal-overlay')) {
            e.target.classList.add('hidden');
            e.target.removeAttribute('style');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            var modals = document.querySelectorAll('.modal-overlay:not(.hidden)');
            modals.forEach(function (modal) {
                modal.classList.add('hidden');
                modal.removeAttribute('style');
            });
        }
    });

    // ── Animaciones de entrada ───────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(function () {
            var cards      = document.querySelectorAll('.stat-card');
            var activities = document.querySelectorAll('.activity-item');

            cards.forEach(function (card, index) {
                card.style.opacity   = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(function () {
                    card.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                    card.style.opacity    = '1';
                    card.style.transform  = 'translateY(0)';
                }, index * 100);
            });

            activities.forEach(function (item, index) {
                item.style.opacity   = '0';
                item.style.transform = 'translateX(-20px)';
                setTimeout(function () {
                    item.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
                    item.style.opacity    = '1';
                    item.style.transform  = 'translateX(0)';
                }, 400 + (index * 100));
            });
        }, 100);
    });

}());
