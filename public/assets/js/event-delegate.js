/**
 * event-delegate.js
 * Delegador central de eventos para reemplazar todos los inline handlers (onclick="...").
 * Usa data-action="functionName" y data-args="arg1,arg2" en los elementos HTML.
 *
 * Ejemplos de uso en HTML:
 *   <button data-action="showPage" data-args="inicio">Inicio</button>
 *   <button data-action="usuariosModule.verUsuario" data-args="42">Ver</button>
 *   <button data-action="asistenciasModule.cerrarModal">Cerrar</button>
 */
(function () {
    'use strict';

    /**
     * Resuelve una función por nombre con soporte de un nivel de namespace.
     * "showPage"                    → window.showPage
     * "usuariosModule.verUsuario"   → window.usuariosModule.verUsuario
     * "asistenciasModule?.cerrarModal" → window.asistenciasModule?.cerrarModal (optional chain)
     */
    function resolveAction(actionStr) {
        // Limpiar optional chaining (?.) para la resolución
        var clean = actionStr.replace(/\?\./g, '.');
        var parts = clean.split('.');

        if (parts.length === 1) {
            return typeof window[parts[0]] === 'function' ? window[parts[0]] : null;
        }

        var ns = window[parts[0]];
        if (!ns) return null;
        return typeof ns[parts[1]] === 'function' ? ns[parts[1]].bind(ns) : null;
    }

    document.addEventListener('click', function (e) {
        var el = e.target.closest('[data-action]');
        if (!el) return;

        var action = el.dataset.action;
        var argsRaw = el.dataset.args;

        // Parsear args: soporta números y strings separados por coma
        var args = [];
        if (argsRaw !== undefined && argsRaw !== '') {
            args = argsRaw.split(',').map(function (a) {
                var trimmed = a.trim();
                var num = Number(trimmed);
                return isNaN(num) ? trimmed : num;
            });
        }

        var fn = resolveAction(action);
        if (fn) {
            e.preventDefault();
            // For showPage, also pass the clicked element for active state
            if (action === 'showPage') {
                args.push(el);
            }
            fn.apply(null, args);
        } else {
            // Función aún no cargada — reintentar en el próximo tick
            // (útil si el módulo se carga después del click)
            setTimeout(function () {
                var retryFn = resolveAction(action);
                if (retryFn) retryFn.apply(null, args);
            }, 50);
        }
    });

}());
