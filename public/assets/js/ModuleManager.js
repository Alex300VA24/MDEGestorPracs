class ModuleManager {
    constructor() {
        this.modules = new Map();
        this.currentModule = null;
        this.initialized = false;
        this._loadingTimer = null;
        this._loadingVisible = false;
    }

    register(name, moduleDefinition) {
        if (this.modules.has(name)) {
            console.warn(`⚠️ Módulo "${name}" ya está registrado. Se sobrescribirá.`);
        }
        
        this.modules.set(name, {
            definition: moduleDefinition,
            instance: null,
            state: 'unloaded'
        });
    }

    async load(moduleName) {
        const module = this.modules.get(moduleName);
        
        if (!module) {
            console.error(`❌ Módulo "${moduleName}" no encontrado`);
            return false;
        }

        if (module.state === 'loading') {
            return false;
        }

        try {
            module.state = 'loading';
            this._scheduleLoading(moduleName);

            if (this.currentModule && this.currentModule !== moduleName) {
                await this.unload(this.currentModule);
            }

            if (module.state === 'loaded' && module.instance && module.instance.recargar) {
                await module.instance.recargar();
                this._cancelLoading();
                this.currentModule = moduleName;
                return true;
            }

            const instance = await module.definition.init();
            
            module.instance = instance;
            module.state = 'loaded';
            this.currentModule = moduleName;

            this._cancelLoading();
            return true;

        } catch (error) {
            module.state = 'error';
            this._cancelLoading();
            console.error(`❌ Error al cargar módulo "${moduleName}":`, error);
            
            mostrarAlerta({
                tipo: 'error',
                titulo: 'Error al cargar módulo',
                mensaje: `No se pudo cargar ${moduleName}: ${error.message}`
            });
            
            return false;
        }
    }

    async unload(moduleName) {
        const module = this.modules.get(moduleName);
        
        if (!module || !module.instance) {
            return;
        }

        try {
            if (module.definition.destroy && module.instance) {
                await module.definition.destroy(module.instance);
            }

            module.instance = null;
            module.state = 'unloaded';

            if (this.currentModule === moduleName) {
                this.currentModule = null;
            }

        } catch (error) {
            console.error(`❌ Error al limpiar módulo "${moduleName}":`, error);
        }
    }

    async reload(moduleName) {
        await this.unload(moduleName);
        return await this.load(moduleName);
    }

    getInstance(moduleName) {
        const module = this.modules.get(moduleName);
        return module?.instance || null;
    }

    _getModuleLabel(name) {
        var labels = {
            'inicio': 'Cargando panel de inicio...',
            'practicantes': 'Cargando practicantes...',
            'asistencias': 'Cargando asistencias...',
            'documentos': 'Cargando documentos...',
            'reportes': 'Cargando reportes...',
            'certificados': 'Cargando certificados...',
            'usuarios': 'Cargando usuarios...'
        };
        return labels[name] || 'Cargando...';
    }

    _scheduleLoading(moduleName) {
        this._cancelLoadingTimer();
        var self = this;
        this._loadingTimer = setTimeout(function() {
            self._loadingTimer = null;
            var el = document.getElementById('dashboardLoading');
            var txt = document.getElementById('dashboardLoadingText');
            if (el) {
                if (txt) txt.textContent = self._getModuleLabel(moduleName);
                el.classList.remove('is-hiding');
                el.style.display = 'flex';
                self._loadingVisible = true;
            }
        }, 300);
    }

    _cancelLoading() {
        this._cancelLoadingTimer();
        if (!this._loadingVisible) return;
        var el = document.getElementById('dashboardLoading');
        if (!el || el.style.display === 'none') {
            this._loadingVisible = false;
            return;
        }
        el.classList.add('is-hiding');
        var self = this;
        var done = false;
        function hide() {
            if (done) return;
            done = true;
            el.style.display = 'none';
            el.classList.remove('is-hiding');
            self._loadingVisible = false;
        }
        el.addEventListener('animationend', function handler() {
            el.removeEventListener('animationend', handler);
            hide();
        });
        setTimeout(hide, 350);
    }

    _cancelLoadingTimer() {
        if (this._loadingTimer) {
            clearTimeout(this._loadingTimer);
            this._loadingTimer = null;
        }
    }
}

window.moduleManager = new ModuleManager();
