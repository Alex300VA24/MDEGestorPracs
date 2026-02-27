// inicio.js - Módulo del Dashboard (Inicio)

(function() {
    'use strict';

    // ==================== CONFIGURACIÓN DEL MÓDULO ====================
    
    const MODULE_NAME = 'inicio';
    
    // Estado privado del módulo
    let moduleState = {
        intervalActualizacion: null,
        ultimaActualizacion: null,
        datosCache: null
    };

    // ==================== CLASE PRINCIPAL DEL MÓDULO ====================
    
    class InicioModule {
        constructor() {
            this.state = moduleState;
            this.initialized = false;
            this.INTERVALO_ACTUALIZACION = 60000; // 1 minuto
        }

        // ============ INICIALIZACIÓN ============
        
        async init() {
            if (this.initialized) {
                console.warn('⚠️ Módulo Inicio ya inicializado');
                return this;
            }

            try {
                // Cargar datos del dashboard
                await this.cargarDatosInicio();
                
                // Configurar actualización automática (opcional)
                this.configurarActualizacionAutomatica();
                
                this.initialized = true;
                
                return this;
                
            } catch (error) {
                console.error('❌ Error al inicializar módulo Inicio:', error);
                throw error;
            }
        }

        // ============ CARGA DE DATOS ============
        
        async cargarDatosInicio() {
            try {
                const areaID = sessionStorage.getItem('areaID');
                const nombreArea = sessionStorage.getItem('nombreArea');

                // Si es RRHH, no enviar areaID (ver todo)
                const params = (nombreArea === 'Gerencia de Recursos Humanos' || !areaID) 
                    ? {} 
                    : { areaID: areaID };

                const response = await api.obtenerDatosInicio(params);

                if (!response.success || !response.data) {
                    throw new Error('Respuesta inválida del servidor');
                }

                const data = response.data;
                
                // Guardar en caché
                this.state.datosCache = data;
                this.state.ultimaActualizacion = new Date();

                // Renderizar datos
                this.renderizarEstadisticas(data);
                this.renderizarActividadReciente(data.actividadReciente);

            } catch (error) {
                console.error('❌ Error al cargar datos del dashboard:', error);
                this.mostrarErrorCarga();
                throw error;
            }
        }

        // ============ RENDERIZADO ============
        
        renderizarEstadisticas(data) {
            const estadisticas = {
                'totalPracticantes': data.totalPracticantes || 0,
                'pendientesAprobacion': data.pendientesAprobacion || 0,
                'practicantesActivos': data.practicantesActivos || 0,
                'asistenciaHoy': data.asistenciaHoy || 0
            };

            Object.entries(estadisticas).forEach(([id, valor]) => {
                const elemento = document.getElementById(id);
                if (elemento) {
                    // Animación de contador (opcional)
                    this.animarContador(elemento, valor);
                }
            });
        }

        animarContador(elemento, valorFinal) {
            const valorActual = parseInt(elemento.textContent) || 0;
            
            if (valorActual === valorFinal) {
                return;
            }

            const duracion = 500; // ms
            const pasos = 20;
            const incremento = (valorFinal - valorActual) / pasos;
            const tiempoPorPaso = duracion / pasos;

            let paso = 0;
            const intervalo = setInterval(() => {
                paso++;
                const nuevoValor = Math.round(valorActual + (incremento * paso));
                elemento.textContent = nuevoValor;

                if (paso >= pasos) {
                    elemento.textContent = valorFinal;
                    clearInterval(intervalo);
                }
            }, tiempoPorPaso);
        }

        renderizarActividadReciente(actividades) {
            const actividadDiv = document.getElementById('actividadReciente');
            
            if (!actividadDiv) {
                console.warn('Contenedor de actividad reciente no encontrado');
                return;
            }

            actividadDiv.innerHTML = '';

            if (!actividades || actividades.length === 0) {
                actividadDiv.innerHTML = `
                    <div class="text-center py-8 text-slate-400">
                        <i class="fas fa-inbox text-4xl mb-3 block"></i>
                        <p>No hay actividad reciente.</p>
                    </div>
                `;
                return;
            }

            actividades.forEach(act => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'activity-item flex items-start gap-4 p-4 rounded-xl cursor-pointer';
                
                const tiempo = this.formatearTiempo(act.MinutosTranscurridos);
                const meta = this.obtenerMetaActividad(act.TipoActividad);
                const icono = act.Icono || meta.icon;
                
                itemDiv.innerHTML = `
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br ${meta.gradient} flex items-center justify-center flex-shrink-0 shadow-md">
                        <i class="fas fa-${icono} text-white text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-800 mb-1">${this.escapeHtml(act.Descripcion)}</p>
                        <div class="flex items-center gap-2 text-xs text-slate-500">
                            <i class="far fa-clock"></i>
                            <span>Hace ${tiempo}</span>
                            <span class="px-2 py-0.5 rounded-lg ${meta.badgeBg} ${meta.badgeText} text-xs font-medium sm:hidden">${meta.label}</span>
                        </div>
                    </div>
                    <div class="hidden sm:block flex-shrink-0">
                        <span class="px-2.5 py-1 rounded-lg ${meta.badgeBg} ${meta.badgeText} text-xs font-medium">${meta.label}</span>
                    </div>
                `;
                
                actividadDiv.appendChild(itemDiv);
            });
        }

        mostrarErrorCarga() {
            ['totalPracticantes', 'pendientesAprobacion', 'practicantesActivos', 'asistenciaHoy'].forEach(id => {
                const elemento = document.getElementById(id);
                if (elemento) {
                    elemento.textContent = '-';
                }
            });

            const actividadDiv = document.getElementById('actividadReciente');
            if (actividadDiv) {
                actividadDiv.innerHTML = `
                    <div class="p-4 bg-red-50 border border-red-200 rounded-xl text-red-700">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Error al cargar la actividad reciente
                    </div>
                `;
            }

            mostrarAlerta({
                tipo: 'error',
                titulo: 'Error',
                mensaje: 'No se pudieron cargar los datos del dashboard'
            });
        }

        // ============ ACTUALIZACIÓN AUTOMÁTICA ============
        
        configurarActualizacionAutomatica() {
            // Limpiar intervalo anterior si existe
            if (this.state.intervalActualizacion) {
                clearInterval(this.state.intervalActualizacion);
            }

            // Configurar nuevo intervalo
            this.state.intervalActualizacion = setInterval(async () => {
                try {
                    await this.cargarDatosInicio();
                } catch (error) {
                    console.error('❌ Error en actualización automática:', error);
                }
            }, this.INTERVALO_ACTUALIZACION);
        }

        // ============ UTILIDADES ============
        
        formatearTiempo(minutos) {
            if (minutos < 1) return "justo ahora";
            if (minutos < 60) return `${minutos} minuto${minutos > 1 ? 's' : ''}`;
            
            const horas = Math.floor(minutos / 60);
            if (horas < 24) return `${horas} hora${horas > 1 ? 's' : ''}`;
            
            const dias = Math.floor(horas / 24);
            return `${dias} día${dias > 1 ? 's' : ''}`;
        }

        obtenerMetaActividad(tipo) {
            const meta = {
                'INSERT': {
                    gradient: 'from-emerald-400 to-emerald-600',
                    icon: 'user-plus',
                    label: 'Nuevo',
                    badgeBg: 'bg-emerald-100',
                    badgeText: 'text-emerald-700'
                },
                'UPDATE': {
                    gradient: 'from-amber-400 to-orange-500',
                    icon: 'exchange-alt',
                    label: 'Cambio',
                    badgeBg: 'bg-amber-100',
                    badgeText: 'text-amber-700'
                },
                'DELETE': {
                    gradient: 'from-red-400 to-red-600',
                    icon: 'trash',
                    label: 'Eliminado',
                    badgeBg: 'bg-red-100',
                    badgeText: 'text-red-700'
                },
                'LOGIN': {
                    gradient: 'from-blue-400 to-blue-600',
                    icon: 'sign-in-alt',
                    label: 'Sesión',
                    badgeBg: 'bg-blue-100',
                    badgeText: 'text-blue-700'
                },
                'LOGOUT': {
                    gradient: 'from-slate-400 to-slate-600',
                    icon: 'sign-out-alt',
                    label: 'Cierre',
                    badgeBg: 'bg-slate-100',
                    badgeText: 'text-slate-700'
                },
                'ASISTENCIA': {
                    gradient: 'from-cyan-400 to-cyan-600',
                    icon: 'clipboard-check',
                    label: 'Asistencia',
                    badgeBg: 'bg-cyan-100',
                    badgeText: 'text-cyan-700'
                },
                'SOLICITUD': {
                    gradient: 'from-purple-400 to-purple-600',
                    icon: 'file-signature',
                    label: 'Solicitud',
                    badgeBg: 'bg-purple-100',
                    badgeText: 'text-purple-700'
                },
                'DOCUMENTO': {
                    gradient: 'from-amber-400 to-amber-600',
                    icon: 'file-alt',
                    label: 'Documento',
                    badgeBg: 'bg-amber-100',
                    badgeText: 'text-amber-700'
                },
                'CERTIFICADO': {
                    gradient: 'from-indigo-400 to-indigo-600',
                    icon: 'certificate',
                    label: 'Certificado',
                    badgeBg: 'bg-indigo-100',
                    badgeText: 'text-indigo-700'
                },
                'APROBACION': {
                    gradient: 'from-teal-400 to-teal-600',
                    icon: 'check-double',
                    label: 'Aprobación',
                    badgeBg: 'bg-teal-100',
                    badgeText: 'text-teal-700'
                }
            };
            return meta[tipo] || {
                gradient: 'from-slate-400 to-slate-600',
                icon: 'circle',
                label: 'Actividad',
                badgeBg: 'bg-slate-100',
                badgeText: 'text-slate-700'
            };
        }

        escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // ============ API PÚBLICA ============
        
        async recargar() {
            if (this.initialized) {
                await this.cargarDatosInicio();
            }
        }

        obtenerDatos() {
            return this.state.datosCache;
        }

        // ============ LIMPIEZA ============
        
        async destroy() {

            try {
                // Limpiar intervalo de actualización
                if (this.state.intervalActualizacion) {
                    clearInterval(this.state.intervalActualizacion);
                    this.state.intervalActualizacion = null;
                }

                // Limpiar caché
                this.state.datosCache = null;
                this.state.ultimaActualizacion = null;

                // Marcar como no inicializado
                this.initialized = false;

            } catch (error) {
                console.error('❌ Error al limpiar módulo Inicio:', error);
            }
        }
    }

    // ==================== REGISTRO DEL MÓDULO ====================
    
    const moduleDefinition = {
        async init() {
            const instance = new InicioModule();
            await instance.init();
            return instance;
        },
        
        async destroy(instance) {
            if (instance && instance.destroy) {
                await instance.destroy();
            }
        }
    };

    // Registrar cuando el script se cargue
    if (window.moduleManager) {
        window.moduleManager.register(MODULE_NAME, moduleDefinition);
    } else {
        console.error('❌ ModuleManager no disponible para módulo Inicio');
    }

})();