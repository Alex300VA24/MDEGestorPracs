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
    var resizeTimeout;

    function updateSidebarState() {
        var isMobile = window.innerWidth < 768;
        
        // Limpiar todos los estilos inline primero
        mainContent.style.marginLeft = '';
        mainContent.style.paddingLeft = '';
        
        // Remover todas las clases de estado
        sidebar.classList.remove('expanded', 'collapsed');
        mainContent.classList.remove('expanded', 'collapsed');
        
        if (isMobile) {
            // Modo móvil: sidebar siempre colapsado
            sidebar.classList.add('collapsed');
            mainContent.classList.add('collapsed');
            
            // Remover event listeners de hover para desktop
            sidebar.removeEventListener('mouseenter', handleMouseEnter);
            sidebar.removeEventListener('mouseleave', handleMouseLeave);
        } else {
            // Modo desktop: sidebar normal (colapsado por defecto)
            // Agregar event listeners para hover
            sidebar.addEventListener('mouseenter', handleMouseEnter);
            sidebar.addEventListener('mouseleave', handleMouseLeave);
            
            // Si el sidebar estaba expandido antes de cambiar a móvil, restaurar
            if (sidebar.dataset.wasExpanded === 'true') {
                sidebar.classList.add('expanded');
                mainContent.classList.add('expanded');
                delete sidebar.dataset.wasExpanded;
            }
        }
    }

    function handleMouseEnter() {
        clearTimeout(expandTimeout);
        sidebar.classList.add('expanded');
        mainContent.classList.add('expanded');
    }

    function handleMouseLeave() {
        expandTimeout = setTimeout(function () {
            sidebar.classList.remove('expanded');
            mainContent.classList.remove('expanded');
        }, 200);
    }

    function handleResize() {
        // Debounce para evitar múltiples ejecuciones rápidas
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(updateSidebarState, 100);
    }

    if (sidebar && mainContent) {
        // Estado inicial
        updateSidebarState();
        
        // Manejar redimensionamiento
        window.addEventListener('resize', handleResize);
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
