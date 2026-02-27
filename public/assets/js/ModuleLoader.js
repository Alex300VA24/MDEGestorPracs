/**
 * ModuleLoader - Sistema de carga dinámica de módulos
 * Reemplaza la carga estática de todos los módulos por carga bajo demanda
 */

class ModuleLoader {
    constructor() {
        this.modules = new Map();
        this.currentModule = null;
        this.moduleCache = new Map();
        this.initialized = false;
    }

    /**
     * Inicializa el sistema de carga de módulos
     */
    init() {
        if (this.initialized) return;
        
        this.setupModuleRegistry();
        this.hideAllContainers();
        this.initialized = true;
        console.log('✅ ModuleLoader inicializado');
    }

    /**
     * Oculta todos los contenedores de páginas al iniciar
     */
    hideAllContainers() {
        const containers = document.querySelectorAll('.page-content');
        containers.forEach(container => {
            container.classList.remove('active');
            container.classList.add('hidden');
            container.style.display = 'none';
        });
        console.log('🔒 Todos los contenedores ocultos');
    }

    /**
     * Registra los módulos disponibles y sus configuraciones
     */
    setupModuleRegistry() {
        // Registro de módulos con sus configuraciones
        this.registerModule('inicio', {
            script: 'inicio.js',
            hasModal: false,
            dependencies: []
        });

        this.registerModule('practicantes', {
            script: 'practicantes.js',
            hasModal: true,
            modalIds: ['PracticanteModal', 'modalAceptarPracticante', 'modalMensajes', 'modalEnviarSolicitudPracticante', 'modalVerPracticante'],
            dependencies: []
        });

        this.registerModule('asistencias', {
            script: 'asistencias.js',
            hasModal: true,
            modalIds: ['modalAsistencia'],
            dependencies: []
        });

        this.registerModule('documentos', {
            script: 'documentos.js',
            hasModal: true,
            modalIds: ['modalSubirDocumento', 'modalEnviarSolicitud', 'dialogCarta'],
            dependencies: []
        });

        this.registerModule('reportes', {
            script: 'reportes.js',
            hasModal: false,
            dependencies: []
        });

        this.registerModule('certificados', {
            script: 'certificados.js',
            hasModal: true,
            modalIds: ['modalGenerarCertificado'],
            dependencies: []
        });

        this.registerModule('usuarios', {
            script: 'usuarios.js',
            hasModal: true,
            modalIds: ['modalUsuario', 'modalCambiarPassword'],
            dependencies: []
        });
    }

    /**
     * Registra un módulo en el sistema
     */
    registerModule(name, config) {
        this.modules.set(name, {
            name,
            config,
            instance: null,
            state: 'unloaded', // unloaded, loading, loaded, error
            container: null
        });
    }

    /**
     * Carga un módulo de forma dinámica
     */
    async loadModule(moduleName) {
        const module = this.modules.get(moduleName);
        
        if (!module) {
            console.error(`❌ Módulo "${moduleName}" no registrado`);
            return false;
        }

        try {
            // Si el módulo ya está cargado, solo lo mostramos
            if (module.state === 'loaded' && module.instance) {
                await this.showModule(moduleName);
                return true;
            }

            // Marcar como cargando
            module.state = 'loading';
            console.log(`📦 Cargando módulo: ${moduleName}`);

            // Obtener el contenedor del módulo
            const containerId = `page${this.capitalize(moduleName)}`;
            const container = document.getElementById(containerId);
            
            if (!container) {
                throw new Error(`Contenedor "${containerId}" no encontrado`);
            }

            module.container = container;

            // Descargar el módulo anterior si existe
            if (this.currentModule && this.currentModule !== moduleName) {
                await this.unloadModule(this.currentModule);
            }

            // Mostrar el contenedor
            this.showContainer(container);

            // Inicializar el módulo usando ModuleManager
            if (window.moduleManager) {
                const success = await window.moduleManager.load(moduleName);
                
                if (!success) {
                    throw new Error(`Error al inicializar módulo ${moduleName}`);
                }

                module.instance = window.moduleManager.getInstance(moduleName);
            }

            // Marcar como cargado
            module.state = 'loaded';
            this.currentModule = moduleName;

            console.log(`✅ Módulo "${moduleName}" cargado exitosamente`);
            return true;

        } catch (error) {
            module.state = 'error';
            console.error(`❌ Error al cargar módulo "${moduleName}":`, error);
            
            if (typeof mostrarAlerta === 'function') {
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error al cargar módulo',
                    mensaje: `No se pudo cargar ${moduleName}: ${error.message}`
                });
            }
            
            return false;
        }
    }

    /**
     * Descarga un módulo y limpia sus recursos
     */
    async unloadModule(moduleName) {
        const module = this.modules.get(moduleName);
        
        if (!module || module.state !== 'loaded') {
            return;
        }

        try {
            console.log(`🗑️ Descargando módulo: ${moduleName}`);

            // Ocultar el contenedor
            if (module.container) {
                this.hideContainer(module.container);
            }

            // Limpiar modales del módulo
            if (module.config.hasModal && module.config.modalIds) {
                this.cleanupModals(module.config.modalIds);
            }

            // Descargar usando ModuleManager
            if (window.moduleManager) {
                await window.moduleManager.unload(moduleName);
            }

            // Actualizar estado
            module.instance = null;
            module.state = 'unloaded';

            console.log(`✅ Módulo "${moduleName}" descargado`);

        } catch (error) {
            console.error(`❌ Error al descargar módulo "${moduleName}":`, error);
        }
    }

    /**
     * Muestra un módulo ya cargado
     */
    async showModule(moduleName) {
        const module = this.modules.get(moduleName);
        
        if (!module || module.state !== 'loaded') {
            return false;
        }

        // Ocultar módulo actual
        if (this.currentModule && this.currentModule !== moduleName) {
            const currentMod = this.modules.get(this.currentModule);
            if (currentMod && currentMod.container) {
                this.hideContainer(currentMod.container);
            }
        }

        // Mostrar el nuevo módulo
        if (module.container) {
            this.showContainer(module.container);
        }

        // Recargar datos si el módulo tiene método recargar
        if (module.instance && typeof module.instance.recargar === 'function') {
            await module.instance.recargar();
        }

        this.currentModule = moduleName;
        return true;
    }

    /**
     * Limpia los modales de un módulo
     */
    cleanupModals(modalIds) {
        modalIds.forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (modal) {
                // Cerrar el modal si está abierto
                modal.classList.add('hidden');
                modal.style.display = 'none';
                
                // Limpiar el estado del ModalManager
                if (window.modalManager && window.modalManager.isOpen(modalId)) {
                    window.modalManager.close(modalId);
                }
            }
        });
    }

    /**
     * Muestra un contenedor
     */
    showContainer(container) {
        container.classList.remove('hidden');
        container.classList.add('active');
        container.style.display = 'block';
    }

    /**
     * Oculta un contenedor
     */
    hideContainer(container) {
        container.classList.remove('active');
        container.classList.add('hidden');
        container.style.display = 'none';
    }

    /**
     * Recarga un módulo
     */
    async reloadModule(moduleName) {
        await this.unloadModule(moduleName);
        return await this.loadModule(moduleName);
    }

    /**
     * Obtiene la instancia de un módulo
     */
    getModuleInstance(moduleName) {
        const module = this.modules.get(moduleName);
        return module?.instance || null;
    }

    /**
     * Verifica si un módulo está cargado
     */
    isModuleLoaded(moduleName) {
        const module = this.modules.get(moduleName);
        return module?.state === 'loaded';
    }

    /**
     * Capitaliza la primera letra de un string
     */
    capitalize(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    /**
     * Limpia todos los módulos
     */
    async cleanup() {
        const moduleNames = Array.from(this.modules.keys());
        
        for (const moduleName of moduleNames) {
            await this.unloadModule(moduleName);
        }

        this.currentModule = null;
        console.log('✅ Todos los módulos limpiados');
    }
}

// Crear instancia global
window.moduleLoader = new ModuleLoader();

// Inicializar cuando el DOM esté listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.moduleLoader.init();
    });
} else {
    window.moduleLoader.init();
}

// Exportar para uso en módulos
if (typeof module !== 'undefined' && module.exports) {
    module.exports = ModuleLoader;
}
