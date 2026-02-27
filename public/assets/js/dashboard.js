// dashboard.js - SOLO manejo de navegación y logout

document.addEventListener('DOMContentLoaded', async () => {
    const BASE_URL = window.location.origin + '/MDEGestorPracs/public/';

    // ==================== NAVEGACIÓN ====================
    
    window.showPage = async function(pageId, element) {
        try {

            // 1. Ocultar todas las páginas
            document.querySelectorAll('.page-content').forEach(p => {
                p.classList.remove('active');
                p.classList.add('hidden');
            });
            
            const pageEl = document.getElementById('page' + capitalize(pageId));
            if (!pageEl) {
                console.error(`❌ Página "${pageId}" no encontrada`);
                return;
            }
            
            pageEl.classList.remove('hidden');
            pageEl.classList.add('active');

            // 2. Actualizar menú activo
            document.querySelectorAll('.nav-item').forEach(nav => {
                nav.classList.remove('active');
            });
            
            if (element && element.classList.contains('nav-item')) {
                element.classList.add('active');
            }

            // 3. 🔹 Cargar módulo correspondiente usando ModuleManager
            if (window.moduleManager) {
                const success = await window.moduleManager.load(pageId);
                
                if (!success) {
                    console.error(`❌ No se pudo cargar el módulo "${pageId}"`);
                    mostrarAlerta({
                        tipo: 'error',
                        titulo: 'Error',
                        mensaje: `No se pudo cargar el módulo ${pageId}`
                    });
                }
            } else {
                console.error('❌ ModuleManager no está disponible');
            }

            // 4. Guardar página actual
            localStorage.setItem("currentPage", pageId);

        } catch (error) {
            console.error(`❌ Error al cambiar a página "${pageId}":`, error);
            if (window.moduleManager) window.moduleManager._cancelLoading();
            mostrarAlerta({
                tipo: 'error',
                titulo: 'Error de navegación',
                mensaje: 'No se pudo cargar la página solicitada'
            });
        }
    };

    // ==================== HELPERS ====================
    
    function capitalize(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    // ==================== RESTAURAR ÚLTIMA PÁGINA ====================
    
    (async function restoreLastPage() {
        const lastPage = localStorage.getItem("currentPage") || 'inicio';

        try {
            await showPage(lastPage);
        } catch (error) {
            console.error('❌ Error al restaurar página:', error);
            if (window.moduleManager) window.moduleManager._cancelLoading();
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
                var loadingEl = document.getElementById('dashboardLoading');
                var loadingTxt = document.getElementById('dashboardLoadingText');
                if (loadingEl) {
                    if (loadingTxt) loadingTxt.textContent = 'Cerrando sesión...';
                    loadingEl.classList.remove('is-hiding');
                    loadingEl.style.display = 'flex';
                }

                await api.logout();
                
                if (window.moduleManager) {
                    const currentModule = window.moduleManager.currentModule;
                    if (currentModule) {
                        await window.moduleManager.unload(currentModule);
                    }
                }
                
                localStorage.removeItem('currentPage');
                window.location.href = BASE_URL + 'login';
                
            } catch (error) {
                // Ocultar loading en caso de error
                var el = document.getElementById('dashboardLoading');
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