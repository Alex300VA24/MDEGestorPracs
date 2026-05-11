// dashboard.js - Sistema de navegación modular mejorado

document.addEventListener('DOMContentLoaded', async () => {
    const BASE_URL = window.location.origin + '/MDEGestorPracs/public/';

    // ==================== NAVEGACIÓN MODULAR ====================
    
    window.showPage = async function(pageId, element) {
        try {

            // 1. Actualizar menú activo
            document.querySelectorAll('.nav-item').forEach(nav => {
                nav.classList.remove('active');
            });

            // Si no se pasa element, buscarlo por data-args en el sidebar
            var activeEl = element;
            if (!activeEl) {
                activeEl = document.querySelector('.nav-item[data-args="' + pageId + '"]');
            }
            if (activeEl && activeEl.classList.contains('nav-item')) {
                activeEl.classList.add('active');
            }

            // 2. Cargar módulo usando ModuleLoader
            if (window.moduleLoader) {
                const success = await window.moduleLoader.loadModule(pageId);
                
                if (!success) {
                    console.error(`❌ No se pudo cargar el módulo "${pageId}"`);
                    mostrarAlerta({
                        tipo: 'error',
                        titulo: 'Error',
                        mensaje: `No se pudo cargar el módulo ${pageId}`
                    });
                    return;
                }
            } else {
                console.error('❌ ModuleLoader no está disponible');
                return;
            }

            // 3. Guardar página actual
            localStorage.setItem("currentPage", pageId);

        } catch (error) {
            console.error(`❌ Error al cambiar a página "${pageId}":`, error);
            mostrarAlerta({
                tipo: 'error',
                titulo: 'Error de navegación',
                mensaje: 'No se pudo cargar la página solicitada'
            });
        }
    };

    // ==================== RESTAURAR ÚLTIMA PÁGINA ====================
    
    (async function restoreLastPage() {
        const lastPage = localStorage.getItem("currentPage") || 'inicio';

        try {
            await showPage(lastPage);
        } catch (error) {
            console.error('❌ Error al restaurar página:', error);
        }
    })();

    // ==================== LOGOUT ====================
    
    const btnLogout = document.getElementById('btnLogout');
    const cancelLogout = document.getElementById('cancelLogout');
    const confirmLogout = document.getElementById('confirmLogout');

    if (btnLogout) {
        btnLogout.addEventListener('click', () => {
            if (window.modalManager) {
                window.modalManager.open('logoutModal');
            }
        });
    }

    if (cancelLogout) {
        cancelLogout.addEventListener('click', () => {
            if (window.modalManager) {
                window.modalManager.close('logoutModal');
            }
        });
    }

    if (confirmLogout) {
        confirmLogout.addEventListener('click', async () => {
            if (window.modalManager) {
                window.modalManager.close('logoutModal');
            }
            
            try {
                // Mostrar loading de cierre de sesión
                const loadingEl = document.getElementById('dashboardLoading');
                const loadingTxt = document.getElementById('dashboardLoadingText');
                if (loadingEl) {
                    if (loadingTxt) loadingTxt.textContent = 'Cerrando sesión...';
                    loadingEl.classList.remove('is-hiding');
                    loadingEl.style.display = 'flex';
                }

                await api.logout();
                
                // Limpiar todos los módulos
                if (window.moduleLoader) {
                    await window.moduleLoader.cleanup();
                }
                
                localStorage.removeItem('currentPage');
                window.location.href = BASE_URL + 'login';
                
            } catch (error) {
                // Ocultar loading en caso de error
                const el = document.getElementById('dashboardLoading');
                if (el) {
                    el.style.display = 'none';
                    el.classList.add('is-hiding');
                }
                console.error('❌ Error al cerrar sesión:', error);
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: 'Error al cerrar sesión'
                });
            }
        });
    }

    // ==================== UTILIDAD GLOBAL ====================
    
    window.ejecutarUnaVez = async function(boton, accionAsync) {
        if (!boton) {
            return await accionAsync();
        }

        if (boton.disabled) {
            console.warn('⚠️ Botón ya está deshabilitado');
            return;
        }

        boton.disabled = true;
        const textoOriginal = boton.innerHTML;
        boton.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Procesando...`;

        try {
            const resultado = await accionAsync();
            return resultado;
        } catch (error) {
            console.error("❌ Error:", error);
            throw error;
        } finally {
            boton.disabled = false;
            boton.innerHTML = textoOriginal;
        }
    };
});