/**
 * Modal Manager - Sistema unificado para gestión de modales
 * Proporciona una API consistente para abrir, cerrar y gestionar modales
 */

class ModalManager {
    constructor() {
        this.activeModals = new Set();
        this.initialized = false;
    }

    /**
     * Inicializa el gestor de modales
     */
    init() {
        if (this.initialized) return;

        // Configurar event listeners globales
        this.setupGlobalListeners();
        
        this.initialized = true;
        console.log('✅ ModalManager inicializado');
    }

    /**
     * Configura listeners globales para cerrar modales
     */
    setupGlobalListeners() {
        // Cerrar modal al hacer clic fuera
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal-overlay')) {
                const modalId = e.target.id;
                if (modalId) {
                    this.close(modalId);
                }
            }
        });

        // Cerrar modal con tecla ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.activeModals.size > 0) {
                const lastModal = Array.from(this.activeModals).pop();
                this.close(lastModal);
            }
        });

        // Configurar botones de cierre
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal-close') || 
                e.target.closest('.modal-close')) {
                const modal = e.target.closest('.modal-overlay');
                if (modal) {
                    this.close(modal.id);
                }
            }
        });
    }

    /**
     * Abre un modal por su ID
     * @param {string} modalId - ID del modal a abrir
     * @param {Object} options - Opciones adicionales
     */
    open(modalId, options = {}) {
        const modal = document.getElementById(modalId);
        
        if (!modal) {
            console.error(`❌ Modal "${modalId}" no encontrado`);
            return false;
        }

        // Remover clase hidden y mostrar
        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        
        // Agregar a modales activos
        this.activeModals.add(modalId);
        
        // Prevenir scroll del body
        if (this.activeModals.size === 1) {
            document.body.style.overflow = 'hidden';
        }

        // Callback de apertura
        if (options.onOpen && typeof options.onOpen === 'function') {
            options.onOpen(modal);
        }

        console.log(`✅ Modal "${modalId}" abierto`);
        return true;
    }

    /**
     * Cierra un modal por su ID
     * @param {string} modalId - ID del modal a cerrar
     * @param {Object} options - Opciones adicionales
     */
    close(modalId, options = {}) {
        const modal = document.getElementById(modalId);
        
        if (!modal) {
            console.error(`❌ Modal "${modalId}" no encontrado`);
            return false;
        }

        // Ocultar modal
        modal.classList.add('hidden');
        modal.style.display = 'none';
        
        // Remover de modales activos
        this.activeModals.delete(modalId);
        
        // Restaurar scroll del body si no hay más modales
        if (this.activeModals.size === 0) {
            document.body.style.overflow = '';
        }

        // Callback de cierre
        if (options.onClose && typeof options.onClose === 'function') {
            options.onClose(modal);
        }

        console.log(`✅ Modal "${modalId}" cerrado`);
        return true;
    }

    /**
     * Alterna el estado de un modal
     * @param {string} modalId - ID del modal
     */
    toggle(modalId) {
        const modal = document.getElementById(modalId);
        
        if (!modal) {
            console.error(`❌ Modal "${modalId}" no encontrado`);
            return false;
        }

        if (this.isOpen(modalId)) {
            return this.close(modalId);
        } else {
            return this.open(modalId);
        }
    }

    /**
     * Verifica si un modal está abierto
     * @param {string} modalId - ID del modal
     * @returns {boolean}
     */
    isOpen(modalId) {
        return this.activeModals.has(modalId);
    }

    /**
     * Cierra todos los modales abiertos
     */
    closeAll() {
        const modals = Array.from(this.activeModals);
        modals.forEach(modalId => this.close(modalId));
    }

    /**
     * Obtiene el número de modales activos
     * @returns {number}
     */
    getActiveCount() {
        return this.activeModals.size;
    }

    /**
     * Configura un modal con opciones personalizadas
     * @param {string} modalId - ID del modal
     * @param {Object} config - Configuración del modal
     */
    configure(modalId, config = {}) {
        const modal = document.getElementById(modalId);
        
        if (!modal) {
            console.error(`❌ Modal "${modalId}" no encontrado`);
            return false;
        }

        // Configurar cierre al hacer clic fuera
        if (config.closeOnOutsideClick !== undefined) {
            if (config.closeOnOutsideClick) {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        this.close(modalId);
                    }
                });
            }
        }

        // Configurar cierre con ESC
        if (config.closeOnEscape !== undefined) {
            modal.dataset.closeOnEscape = config.closeOnEscape;
        }

        // Configurar tamaño
        if (config.size) {
            const content = modal.querySelector('.modal-content');
            if (content) {
                const sizes = {
                    'sm': 'max-w-md',
                    'md': 'max-w-lg',
                    'lg': 'max-w-2xl',
                    'xl': 'max-w-4xl',
                    'full': 'max-w-full'
                };
                
                // Remover clases de tamaño anteriores
                Object.values(sizes).forEach(sizeClass => {
                    content.classList.remove(sizeClass);
                });
                
                // Agregar nueva clase de tamaño
                if (sizes[config.size]) {
                    content.classList.add(sizes[config.size]);
                }
            }
        }

        return true;
    }

    /**
     * Limpia el contenido de un modal
     * @param {string} modalId - ID del modal
     */
    clearContent(modalId) {
        const modal = document.getElementById(modalId);
        
        if (!modal) {
            console.error(`❌ Modal "${modalId}" no encontrado`);
            return false;
        }

        const body = modal.querySelector('.modal-body');
        if (body) {
            body.innerHTML = '';
        }

        return true;
    }

    /**
     * Establece el contenido de un modal
     * @param {string} modalId - ID del modal
     * @param {string|HTMLElement} content - Contenido a establecer
     */
    setContent(modalId, content) {
        const modal = document.getElementById(modalId);
        
        if (!modal) {
            console.error(`❌ Modal "${modalId}" no encontrado`);
            return false;
        }

        const body = modal.querySelector('.modal-body');
        if (body) {
            if (typeof content === 'string') {
                body.innerHTML = content;
            } else if (content instanceof HTMLElement) {
                body.innerHTML = '';
                body.appendChild(content);
            }
        }

        return true;
    }

    /**
     * Establece el título de un modal
     * @param {string} modalId - ID del modal
     * @param {string} title - Título a establecer
     */
    setTitle(modalId, title) {
        const modal = document.getElementById(modalId);
        
        if (!modal) {
            console.error(`❌ Modal "${modalId}" no encontrado`);
            return false;
        }

        const titleElement = modal.querySelector('.modal-title');
        if (titleElement) {
            titleElement.textContent = title;
        }

        return true;
    }
}

// Crear instancia global
window.modalManager = new ModalManager();

// Inicializar cuando el DOM esté listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.modalManager.init();
    });
} else {
    window.modalManager.init();
}

// Exportar para uso en módulos
if (typeof module !== 'undefined' && module.exports) {
    module.exports = ModalManager;
}
