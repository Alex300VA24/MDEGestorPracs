// practicantes.js - Versión completa con todos los métodos

(function() {
    'use strict';

    const MODULE_NAME = 'practicantes';
    
    let moduleState = {
        modoEdicion: false,
        idEdicion: null,
        eventListeners: [],
        intervalos: [],
        timeouts: [],
        practicantesCache: null,
        lastFetchTime: null,
        paginaActual: 1,
        registrosPorPagina: 10,
        totalRegistros: 0
    };

    class PracticantesModule {
        constructor() {
            this.state = moduleState;
            this.initialized = false;
        }

        // ============ INICIALIZACIÓN ============
        
        async init() {
            if (this.initialized) {
                console.warn('⚠️ Módulo Practicantes ya inicializado');
                return this;
            }

            try {
                await this.configurarPermisos();
                await this.cargarDatosIniciales();
                this.configurarEventListeners();
                
                this.initialized = true;
                return this;
                
            } catch (error) {
                console.error('❌ Error al inicializar módulo Practicantes:', error);
                throw error;
            }
        }

        // ============ CONFIGURACIÓN INICIAL ============
        
        async configurarPermisos() {
            const nombreArea = sessionStorage.getItem('nombreArea');
            const esRRHH = nombreArea === 'Gerencia de Recursos Humanos';

            const filtroAreaDiv = document.getElementById('filtroArea')?.closest('div');
            const btnNuevo = document.getElementById('btnNuevoPracticante');

            if (!esRRHH) {
                filtroAreaDiv?.style.setProperty('display', 'none');
                btnNuevo?.style.setProperty('display', 'none');
            } else {
                filtroAreaDiv?.style.removeProperty('display');
                btnNuevo?.style.removeProperty('display');
            }
        }

        async cargarDatosIniciales() {
            await this.cargarAreasFiltro();
            await this.cargarPracticantes();
        }

        // ============ CARGAR ÁREAS PARA FILTROS ============
        
        async cargarAreasFiltro() {
            try {
                
                const response = await api.listarAreas();
                
                if (!response || !response.data) {
                    throw new Error('Respuesta inválida al cargar áreas');
                }
                
                const areas = response.data;
                const selectFiltro = document.getElementById('filtroArea');
                const selectEnvio = document.getElementById('areaDestinoPracticante');
                
                // Limpiar opciones existentes (excepto la primera)
                if (selectFiltro) {
                    while (selectFiltro.options.length > 1) {
                        selectFiltro.remove(1);
                    }
                }
                
                if (selectEnvio) {
                    while (selectEnvio.options.length > 1) {
                        selectEnvio.remove(1);
                    }
                }
                
                // Agregar opciones de áreas
                areas.forEach(area => {
                    if (selectFiltro) {
                        const option = document.createElement('option');
                        option.value = area.AreaID;
                        option.textContent = area.NombreArea;
                        selectFiltro.appendChild(option);
                    }
                    
                    if (selectEnvio) {
                        const option = document.createElement('option');
                        option.value = area.AreaID;
                        option.textContent = area.NombreArea;
                        selectEnvio.appendChild(option);
                    }
                });
            } catch (error) {
                console.error('❌ Error al cargar áreas:', error);
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error al cargar áreas',
                    mensaje: error.message || 'No se pudieron cargar las áreas'
                });
            }
        }

        // ============ CARGAR PRACTICANTES ============
        
        async cargarPracticantes() {
            const ahora = Date.now();
            if (this.state.lastFetchTime && (ahora - this.state.lastFetchTime) < 1000) {
                return;
            }

            try {
                
                const response = await api.getPracticantes();
                const practicantes = response.data || [];

                const datosVisibles = this._filtrarPorArea(practicantes);

                this.state.practicantesCache = datosVisibles;
                this.state.totalRegistros = datosVisibles.length;
                this.state.lastFetchTime = ahora;

                // Resetear a página 1 al cargar nuevos datos
                this.state.paginaActual = 1;
                
                this.renderizarTablaPracticantes(datosVisibles);
                this.renderizarPaginacion();
            } catch (error) {
                console.error('❌ Error al cargar practicantes:', error);
                this.mostrarErrorTabla();
                throw error;
            }
        }

        _filtrarPorArea(practicantes) {
            const nombreArea = sessionStorage.getItem('nombreArea');
            const areaIDUsuario = parseInt(sessionStorage.getItem('areaID')) || null;
            const esRRHH = nombreArea === 'Gerencia de Recursos Humanos';

            if (esRRHH) return practicantes;

            return practicantes.filter(p => {
                if (areaIDUsuario && p.AreaID) return p.AreaID === areaIDUsuario;
                const areaPracticante = p.NombreArea || p.Area;
                return areaPracticante === nombreArea;
            });
        }

        // ============ PAGINACIÓN ============
        
        renderizarPaginacion() {
            const totalPaginas = Math.ceil(this.state.totalRegistros / this.state.registrosPorPagina);
            const infoDiv = document.getElementById('infoPaginacionPracticantes');
            const controlesDiv = document.getElementById('controlesPaginacionPracticantes');
            
            if (!infoDiv || !controlesDiv) return;

            if (this.state.totalRegistros === 0) {
                infoDiv.textContent = 'Mostrando 0-0 de 0 registros';
                controlesDiv.innerHTML = '';
                return;
            }
            
            // Info de registros
            const inicio = (this.state.paginaActual - 1) * this.state.registrosPorPagina + 1;
            const fin = Math.min(this.state.paginaActual * this.state.registrosPorPagina, this.state.totalRegistros);
            infoDiv.textContent = `Mostrando ${inicio}-${fin} de ${this.state.totalRegistros} registros`;
            
            // Controles
            let html = '';
            
            // Botón anterior
            html += `<button class="pagination-btn" data-page="${this.state.paginaActual - 1}" ${this.state.paginaActual === 1 ? 'disabled' : ''}>
                <i class="fas fa-chevron-left"></i>
            </button>`;
            
            // Números de página
            for (let i = 1; i <= totalPaginas; i++) {
                if (i === 1 || i === totalPaginas || (i >= this.state.paginaActual - 2 && i <= this.state.paginaActual + 2)) {
                    html += `<button class="pagination-btn ${i === this.state.paginaActual ? 'active' : ''}" data-page="${i}">${i}</button>`;
                } else if (i === this.state.paginaActual - 3 || i === this.state.paginaActual + 3) {
                    html += `<span class="pagination-ellipsis">...</span>`;
                }
            }
            
            // Botón siguiente
            html += `<button class="pagination-btn" data-page="${this.state.paginaActual + 1}" ${this.state.paginaActual === totalPaginas ? 'disabled' : ''}>
                <i class="fas fa-chevron-right"></i>
            </button>`;
            
            controlesDiv.innerHTML = html;

            controlesDiv.querySelectorAll('.pagination-btn').forEach(btn => {
                const pagina = parseInt(btn.dataset.page);
                btn.addEventListener('click', () => this.irPagina(pagina));
            });
        }

        irPagina(pagina) {
            const totalPaginas = Math.ceil(this.state.totalRegistros / this.state.registrosPorPagina);
            if (pagina < 1 || pagina > totalPaginas) return;
            
            this.state.paginaActual = pagina;
            this.renderizarTablaPracticantes(this.state.practicantesCache);
            this.renderizarPaginacion();
        }

        // ============ RENDERIZAR TABLA ============
        
        renderizarTablaPracticantes(practicantes) {
            const tbody = document.querySelector('#tablaPracticantes tbody');
            if (!tbody) {
                console.error('❌ No se encontró el tbody');
                return;
            }

            tbody.innerHTML = '';

            if (!practicantes || practicantes.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center">No hay practicantes registrados</td></tr>';
                return;
            }

            const nombreArea = sessionStorage.getItem('nombreArea');
            const esRRHH = nombreArea === 'Gerencia de Recursos Humanos';

            // Aplicar paginación
            const inicio = (this.state.paginaActual - 1) * this.state.registrosPorPagina;
            const fin = inicio + this.state.registrosPorPagina;
            const practicantesPaginados = practicantes.slice(inicio, fin);

            practicantesPaginados.forEach(p => {
                const fila = this.crearFilaPracticante(p, esRRHH, nombreArea);
                tbody.appendChild(fila);
            });
        }

        crearFilaPracticante(p, esRRHH, nombreArea) {
            const fila = document.createElement('tr');
            
            const estadoDescripcion = p.EstadoDescripcion || p.Estado || 'Pendiente';
            const areaNombre = p.NombreArea || p.Area || '-';
            const nombreCompleto = p.NombreCompleto || 
                `${p.Nombres || ''} ${p.ApellidoPaterno || ''} ${p.ApellidoMaterno || ''}`.trim();

            const estadoBadge = `<span class="status-badge status-${estadoDescripcion.toLowerCase()}">${estadoDescripcion.toUpperCase()}</span>`;
            const mostrarBotonAceptar = (areaNombre === nombreArea) && estadoDescripcion === 'Pendiente';

            fila.innerHTML = `
                <td>${p.DNI}</td>
                <td>${nombreCompleto}</td>
                <td>${p.Carrera || '-'}</td>
                <td>${p.Universidad || '-'}</td>
                <td>${p.FechaRegistro ? new Date(p.FechaRegistro).toLocaleDateString() : '-'}</td>
                <td>${areaNombre}</td>
                <td>${estadoBadge}</td>
                <td class="action-buttons">
                    ${esRRHH ? '<button class="btn-primary btn-editar" title="Editar"><i class="fas fa-edit"></i></button>' : ''}
                    <button class="btn-success btn-ver" title="Ver"><i class="fas fa-eye"></i></button>
                    ${mostrarBotonAceptar ? '<button class="btn-warning btn-aceptar" title="Aceptar"><i class="fas fa-check"></i></button>' : ''}
                    ${esRRHH ? '<button class="btn-danger btn-eliminar" title="Eliminar"><i class="fas fa-trash"></i></button>' : ''}
                </td>
            `;

            if (esRRHH) {
                const btnEditar = fila.querySelector('.btn-editar');
                const btnEliminar = fila.querySelector('.btn-eliminar');
                
                if (btnEditar) {
                    btnEditar.addEventListener('click', () => this.abrirModalEditar(p.PracticanteID));
                }
                if (btnEliminar) {
                    btnEliminar.addEventListener('click', () => this.eliminarPracticante(p.PracticanteID));
                }
            }

            const btnVer = fila.querySelector('.btn-ver');
            if (btnVer) {
                btnVer.addEventListener('click', () => this.verPracticante(p.PracticanteID));
            }

            if (mostrarBotonAceptar) {
                const btnAceptar = fila.querySelector('.btn-aceptar');
                if (btnAceptar) {
                    btnAceptar.addEventListener('click', () => this.abrirModalAceptar(p.PracticanteID));
                }
            }

            return fila;
        }

        mostrarErrorTabla() {
            const tbody = document.querySelector('#tablaPracticantes tbody');
            if (tbody) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger">Error al cargar practicantes</td></tr>';
            }
        }

        // ============ EVENT LISTENERS ============
        
        configurarEventListeners() {
            const addListener = (element, event, handler, options) => {
                if (!element) return;
                
                element.addEventListener(event, handler, options);
                
                this.state.eventListeners.push({
                    element,
                    event,
                    handler,
                    options
                });
            };

            // Botón nuevo practicante
            const btnNuevo = document.getElementById('btnNuevoPracticante');
            addListener(btnNuevo, 'click', () => this.abrirModalNuevo());

            // Botón aplicar filtros
            const btnAplicarFiltros = document.getElementById('btnAplicarFiltros');
            addListener(btnAplicarFiltros, 'click', () => this.aplicarFiltros());

            // Formulario practicante
            const formPracticante = document.getElementById('formPracticante');
            addListener(formPracticante, 'submit', (e) => this.handleSubmitPracticante(e));

            // Cerrar modal
            const btnCerrarModal = document.querySelector('#PracticanteModal .modal-close');
            addListener(btnCerrarModal, 'click', () => this.cerrarModal());

            // Modal aceptar/rechazar
            const selectDecision = document.getElementById('decisionAceptacion');
            addListener(selectDecision, 'change', () => this.manejarCambioDecision());

            const formAceptar = document.getElementById('formAceptarPracticante');
            addListener(formAceptar, 'submit', (e) => this.handleSubmitAceptar(e));

            // Cerrar Modal Aceptar
            const btnCerrarAceptar = document.getElementById('btnCerrarAceptarPracticante');
            addListener(btnCerrarAceptar, 'click', () => this.cerrarModalAceptar());

            // === MENSAJES ===
    
            const btnMensajes = document.getElementById('btnMensajes');
            addListener(btnMensajes, 'click', () => this.abrirModalMensajes());

            const btnCerrarMensajes = document.getElementById('btnCerrarMensajes');
            addListener(btnCerrarMensajes, 'click', () => this.cerrarModalMensajes());

            const btnCerrarMensajesFooter = document.getElementById('btnCerrarMensajesFooter');
            addListener(btnCerrarMensajesFooter, 'click', () => this.cerrarModalMensajes());



            // Event delegation para botones de eliminar mensaje
            const listaMensajes = document.getElementById('listaMensajes');
            if (listaMensajes) {
                const handlerEliminar = (e) => {
                    if (e.target.closest('.btn-eliminar')) {
                        const mensajeID = e.target.closest('.btn-eliminar').dataset.mensajeId;
                        if (mensajeID) {
                            this.eliminarMensaje(parseInt(mensajeID));
                        }
                    }
                };
                
                addListener(listaMensajes, 'click', handlerEliminar);
            }

            // Event delegation para botones de responder
            if (listaMensajes) {
                const handlerResponder = (e) => {
                    if (e.target.closest('.responder-solicitud')) {
                        const btn = e.target.closest('.responder-solicitud');
                        const mensajeID = btn.dataset.mensajeId;
                        const solicitudID = btn.dataset.solicitudId;
                        if (mensajeID && solicitudID) {
                            this.responderSolicitud(parseInt(mensajeID), parseInt(solicitudID));
                        }
                    }
                };
                
                addListener(listaMensajes, 'click', handlerResponder);
            }

            // === ENVIAR SOLICITUD A ÁREA ===
            
            const btnEnviarSolicitud = document.getElementById('btnEnviarSolicitudArea');
            addListener(btnEnviarSolicitud, 'click', () => this.abrirModalEnviarSolicitud());

const btnCerrarEnvio = document.getElementById('btnCerrarEnvioSolicitudPracticante');
            addListener(btnCerrarEnvio, 'click', () => this.cerrarModalEnviarSolicitud());

            // Cerrar modal de enviar solicitud al hacer clic fuera
            const modalEnviarSolicitud = document.getElementById('modalEnviarSolicitudPracticante');
            if (modalEnviarSolicitud) {
                const handlerClickOutside = (e) => {
                    if (e.target === modalEnviarSolicitud) {
                        this.cerrarModalEnviarSolicitud();
                    }
                };
                addListener(modalEnviarSolicitud, 'click', handlerClickOutside);
            }

            // Botones de agregar carrera y universidad
            const btnAgregarCarrera = document.getElementById('btnAgregarCarrera');
            addListener(btnAgregarCarrera, 'click', () => this.abrirModalAgregarCarrera());

            const btnAgregarUniversidad = document.getElementById('btnAgregarUniversidad');
            addListener(btnAgregarUniversidad, 'click', () => this.abrirModalAgregarUniversidad());

            // Formulario nueva carrera
            const formNuevaCarrera = document.getElementById('formNuevaCarrera');
            addListener(formNuevaCarrera, 'submit', (e) => this.handleSubmitNuevaCarrera(e));

            // Formulario nueva universidad
            const formNuevaUniversidad = document.getElementById('formNuevaUniversidad');
            addListener(formNuevaUniversidad, 'submit', (e) => this.handleSubmitNuevaUniversidad(e));

            // Validaciones
            this.configurarValidacionesInputs();
        }

        configurarValidacionesInputs() {
            const dniInput = document.getElementById('DNI');
            const telefonoInput = document.getElementById('Telefono');

            if (dniInput) {
                const handlerDNI = function() {
                    this.value = this.value.replace(/\D/g, '').slice(0, 8);
                };
                dniInput.addEventListener('input', handlerDNI);
                this.state.eventListeners.push({
                    element: dniInput,
                    event: 'input',
                    handler: handlerDNI
                });
            }

            if (telefonoInput) {
                const handlerFocus = function() {
                    if (!this.value.startsWith('+51')) {
                        this.value = '+51 ';
                    }
                };
                
                const handlerInput = function() {
                    let numeros = this.value.replace(/\D/g, '').slice(0, 11);
                    if (!numeros.startsWith("51")) numeros = "51" + numeros;
                    this.value = "+51 " + numeros.slice(2);
                };

                telefonoInput.addEventListener('focus', handlerFocus);
                telefonoInput.addEventListener('input', handlerInput);
                
                this.state.eventListeners.push(
                    { element: telefonoInput, event: 'focus', handler: handlerFocus },
                    { element: telefonoInput, event: 'input', handler: handlerInput }
                );
            }
        }

        // ============ AGREGAR NUEVA CARRERA ============

        abrirModalAgregarCarrera() {
            document.getElementById('NuevaCarreraModal').classList.remove('hidden');
            document.getElementById('NuevaCarreraModal').style.display = 'flex';
            document.getElementById('nuevaCarrera').value = '';
            document.getElementById('nuevaCarrera').focus();
        }

        cerrarModalAgregarCarrera() {
            const el = document.getElementById('NuevaCarreraModal');
            if (el) {
                el.style.display = 'none';
                el.classList.add('hidden');
            }
        }

        async handleSubmitNuevaCarrera(e) {
            e.preventDefault();
            const nombre = document.getElementById('nuevaCarrera').value.trim();
            
            if (!nombre) {
                mostrarAlerta({ tipo: 'warning', titulo: 'Error', mensaje: 'Ingrese el nombre de la carrera' });
                return;
            }

            try {
                const response = await api.post('/carreras', { nombre });
                
                if (response.success) {
                    mostrarAlerta({ tipo: 'success', titulo: 'Éxito', mensaje: 'Carrera creada correctamente' });
                    this.cerrarModalAgregarCarrera();
                    await this.cargarCarrerasYUniversidades();
                } else {
                    mostrarAlerta({ tipo: 'error', titulo: 'Error', mensaje: response.message });
                }
            } catch (error) {
                mostrarAlerta({ tipo: 'warning', titulo: 'Aviso', mensaje: error.message || 'Error al crear la carrera' });
            }
        }

        // ============ AGREGAR NUEVA UNIVERSIDAD ============

        abrirModalAgregarUniversidad() {
            document.getElementById('NuevaUniversidadModal').classList.remove('hidden');
            document.getElementById('NuevaUniversidadModal').style.display = 'flex';
            document.getElementById('nuevaUniversidad').value = '';
            document.getElementById('nuevaUniversidad').focus();
        }

        cerrarModalAgregarUniversidad() {
            const el = document.getElementById('NuevaUniversidadModal');
            if (el) {
                el.style.display = 'none';
                el.classList.add('hidden');
            }
        }

        async handleSubmitNuevaUniversidad(e) {
            e.preventDefault();
            const nombre = document.getElementById('nuevaUniversidad').value.trim();
            
            if (!nombre) {
                mostrarAlerta({ tipo: 'warning', titulo: 'Error', mensaje: 'Ingrese el nombre de la universidad' });
                return;
            }

            try {
                const response = await api.post('/universidades', { nombre });
                
                if (response.success) {
                    mostrarAlerta({ tipo: 'success', titulo: 'Éxito', mensaje: 'Universidad creada correctamente' });
                    this.cerrarModalAgregarUniversidad();
                    await this.cargarCarrerasYUniversidades();
                } else {
                    mostrarAlerta({ tipo: 'error', titulo: 'Error', mensaje: response.message });
                }
            } catch (error) {
                mostrarAlerta({ tipo: 'warning', titulo: 'Aviso', mensaje: error.message || 'Error al crear la universidad' });
            }
        }

        // ============ FILTROS ============
        
        async aplicarFiltros() {
            const nombre = document.getElementById('filtroNombre')?.value || '';
            let areaID = document.getElementById('filtroArea')?.value;

            const areaIDUsuario = parseInt(sessionStorage.getItem('areaID')) || null;
            const nombreAreaUsuario = sessionStorage.getItem('nombreArea');
            const esRRHH = nombreAreaUsuario === 'Gerencia de Recursos Humanos';

            if (!esRRHH && (!areaID || areaID === 'null')) {
                areaID = areaIDUsuario;
            }

            const filtros = { 
                nombre: nombre || null,
                areaID: areaID || null 
            };

            try {
                const response = await api.filtrarPracticantes(filtros);

                if (response.success) {
                    const datosVisibles = this._filtrarPorArea(response.data || []);
                    this.state.practicantesCache = datosVisibles;
                    this.state.totalRegistros = datosVisibles.length;
                    this.state.paginaActual = 1;
                    this.renderizarTablaPracticantes(datosVisibles);
                    this.renderizarPaginacion();
                } else {
                    mostrarAlerta({
                        tipo: 'error',
                        titulo: 'Error',
                        mensaje: response.message || 'Error al filtrar practicantes'
                    });
                }
            } catch (error) {
                console.error('Error al filtrar:', error);
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error al filtrar',
                    mensaje: error.message || 'No se pudieron cargar los practicantes'
                });
            }
        }

        // ============ MODALES ============
        
        abrirModalNuevo() {
            this.state.modoEdicion = false;
            this.state.idEdicion = null;
            
            document.getElementById("tituloModalPracticante").textContent = "Nuevo Practicante";
            document.getElementById("formPracticante").reset();
            document.getElementById("practicanteID").value = "";
            
            this.cargarCarrerasYUniversidades();
            this.abrirModal();
        }

        async cargarCarrerasYUniversidades() {
            try {
                const [carrerasRes, universidadesRes] = await Promise.all([
                    api.get('/carreras'),
                    api.get('/universidades')
                ]);
                
                const carreraSelect = document.getElementById('Carrera');
                const universidadSelect = document.getElementById('Universidad');
                
                if (carreraSelect && carrerasRes.success && carrerasRes.data) {
                    carreraSelect.innerHTML = '<option value="">Seleccione una carrera...</option>';
                    carrerasRes.data.forEach(c => {
                        const option = document.createElement('option');
                        option.value = c.NombreCarrera;
                        option.textContent = c.NombreCarrera;
                        carreraSelect.appendChild(option);
                    });
                }
                
                if (universidadSelect && universidadesRes.success && universidadesRes.data) {
                    universidadSelect.innerHTML = '<option value="">Seleccione una universidad...</option>';
                    universidadesRes.data.forEach(u => {
                        const option = document.createElement('option');
                        option.value = u.NombreUniversidad;
                        option.textContent = u.NombreUniversidad;
                        universidadSelect.appendChild(option);
                    });
                }
            } catch (error) {
                console.error('Error al cargar carreras y universidades:', error);
            }
        }

        async abrirModalEditar(id) {
            try {
                this.state.modoEdicion = true;
                this.state.idEdicion = id;
                
                document.getElementById("tituloModalPracticante").textContent = "Editar Practicante";

                const res = await api.getPracticante(id);
                const p = res.data;

                await this.cargarCarrerasYUniversidades();

                document.getElementById("practicanteID").value = p.ID || "";
                document.getElementById("Nombres").value = p.Nombres || "";
                document.getElementById("ApellidoPaterno").value = p.ApellidoPaterno || "";
                document.getElementById("ApellidoMaterno").value = p.ApellidoMaterno || "";
                document.getElementById("DNI").value = p.DNI || "";
                document.getElementById("Carrera").value = p.Carrera || "";
                document.getElementById("Universidad").value = p.Universidad || "";
                document.getElementById("Direccion").value = p.Direccion || "";
                document.getElementById("Telefono").value = p.Telefono || "";
                document.getElementById("Email").value = p.Email || "";

                this.abrirModal();
            } catch (err) {
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: "Error al obtener datos del practicante"
                });
            }
        }

        abrirModal() {
            const el = document.getElementById("PracticanteModal");
            if (el) {
                el.classList.remove('hidden');
                el.style.display = "flex";
            }
        }

        cerrarModal() {
            const el = document.getElementById("PracticanteModal");

            if (el) {
                el.style.display = "none";
                el.classList.add('hidden');
            }
            document.getElementById("formPracticante")?.reset();
            
            this.state.modoEdicion = false;
            this.state.idEdicion = null;
        }

        // ============ VER PRACTICANTE ============
        
        async verPracticante(id) {
            try {
                const res = await api.getPracticante(id);
                const p = res.data;

                const template = document.getElementById('templateVerPracticante');
                if (!template) {
                    console.error('Template de ver practicante no encontrado');
                    return;
                }
                
                const clone = template.content.cloneNode(true);
                const overlay = clone.querySelector('#modalVerPracticante');
                
                const genero = p.Genero === 'M' ? 'Masculino' : 'Femenino';
                const fecha = (v) => v && v !== "0000-00-00" ? v : "-";
                const estadoClass = p.Estado === 'Activo' || p.Estado === 'Vigente' ? 'badge-success' : 'badge-warning';
                
                overlay.querySelector('[data-field="nombre"]').textContent = `${p.Nombres} ${p.ApellidoPaterno} ${p.ApellidoMaterno}`;
                overlay.querySelector('[data-field="genero"]').textContent = genero;
                overlay.querySelector('[data-field="dni"]').textContent = p.DNI || '-';
                overlay.querySelector('[data-field="carrera"]').textContent = p.Carrera || '-';
                overlay.querySelector('[data-field="universidad"]').textContent = p.Universidad || '-';
                overlay.querySelector('[data-field="area"]').textContent = p.Area || p.NombreArea || '-';
                overlay.querySelector('[data-field="direccion"]').textContent = p.Direccion || '-';
                overlay.querySelector('[data-field="telefono"]').textContent = p.Telefono || '-';
                overlay.querySelector('[data-field="email"]').textContent = p.Email || '-';
                overlay.querySelector('[data-field="fechaRegistro"]').textContent = fecha(p.FechaRegistro);
                overlay.querySelector('[data-field="fechaEntrada"]').textContent = fecha(p.FechaEntrada);
                overlay.querySelector('[data-field="fechaSalida"]').textContent = fecha(p.FechaSalida);
                
                const estadoEl = overlay.querySelector('[data-field="estado"]');
                estadoEl.innerHTML = `<span class="badge ${estadoClass}">${p.Estado || p.EstadoDescripcion || 'Pendiente'}</span>`;
                
                document.body.appendChild(clone);
                
                const modalOverlay = document.getElementById('modalVerPracticante');
                const closeBtn = modalOverlay.querySelector('.modal-close');
                const cerrarBtn = modalOverlay.querySelector('#btnCerrarVerPracticante');
                const removeOverlay = () => modalOverlay && modalOverlay.remove();
                
                modalOverlay.addEventListener('click', (e) => { 
                    if (e.target === modalOverlay) removeOverlay(); 
                });
                if (closeBtn) closeBtn.addEventListener('click', removeOverlay);
                if (cerrarBtn) cerrarBtn.addEventListener('click', removeOverlay);

            } catch (err) {
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: "Error al obtener practicante: " + err.message
                });
            }
        }

        // ============ ELIMINAR PRACTICANTE ============
        
        async eliminarPracticante(id) {
            const resultado = await mostrarAlerta({
                tipo: 'warning',
                titulo: '¿Estás seguro?',
                mensaje: "¿Seguro que deseas eliminar este practicante?",
                showCancelButton: true
            });

            if (!resultado.isConfirmed) {
                return;
            }

            try {
                const res = await api.delete(`/practicantes/${id}`);
                await this.cargarPracticantes();
                
                mostrarAlerta({
                    tipo: 'success',
                    titulo: 'Eliminado',
                    mensaje: res.message
                });
            } catch (err) {
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: "Error al eliminar: " + err.message
                });
            }
        }

        // ============ MODAL ACEPTAR/RECHAZAR ============
        
        async abrirModalAceptar(practicanteID) {
            try {
                const responseSolicitud = await api.obtenerSolicitudPorPracticante(practicanteID);
                
                if (!responseSolicitud.success || !responseSolicitud.data) {
                    mostrarAlerta({
                        tipo: 'error',
                        titulo: 'Error',
                        mensaje: "No se pudo obtener la solicitud del practicante."
                    });
                    return;
                }
                
                const solicitudID = responseSolicitud.data.SolicitudID;
                
                document.getElementById('aceptarPracticanteID').value = practicanteID;
                document.getElementById('aceptarSolicitudID').value = solicitudID;
                
                const responsePracticante = await api.getPracticante(practicanteID);
                
                if (responsePracticante.success) {
                    this.mostrarInfoPracticante(responsePracticante.data);
                }
                
                this.openModalGenerico('modalAceptarPracticante');
                
            } catch (error) {
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: "Error al cargar información del practicante"
                });
            }
        }

    mostrarInfoPracticante(p) {
        const infoContainer = document.getElementById('infoPracticante');
        
        if (!infoContainer) {
            console.warn('No se encontró el contenedor de información del practicante');
            return;
        }
        
        infoContainer.innerHTML = `
            <h4 class="text-lg font-bold text-slate-800 mb-4 pb-2 border-b border-slate-200">
                <i class="fas fa-user text-blue-500 mr-2"></i>${p.Nombres} ${p.ApellidoPaterno} ${p.ApellidoMaterno}
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div class="p-3 bg-slate-50 rounded-lg">
                    <span class="text-xs text-slate-500">DNI</span>
                    <p class="font-medium text-slate-800">${p.DNI}</p>
                </div>
                <div class="p-3 bg-slate-50 rounded-lg">
                    <span class="text-xs text-slate-500">Carrera</span>
                    <p class="font-medium text-slate-800">${p.Carrera}</p>
                </div>
                <div class="p-3 bg-slate-50 rounded-lg">
                    <span class="text-xs text-slate-500">Universidad</span>
                    <p class="font-medium text-slate-800">${p.Universidad}</p>
                </div>
                <div class="p-3 bg-slate-50 rounded-lg">
                    <span class="text-xs text-slate-500">Email</span>
                    <p class="font-medium text-slate-800">${p.Email}</p>
                </div>
                <div class="p-3 bg-slate-50 rounded-lg md:col-span-2">
                    <span class="text-xs text-slate-500">Teléfono</span>
                    <p class="font-medium text-slate-800">${p.Telefono}</p>
                </div>
            </div>
        `;
    }

        manejarCambioDecision() {
            const decision = document.getElementById('decisionAceptacion');
            const camposAceptacion = document.getElementById('camposAceptacion');
            
            if (!decision || !camposAceptacion) return;

            if (decision.value === 'aceptar') {
                camposAceptacion.classList.remove('hidden');
                camposAceptacion.style.display = 'block';
                
                ['fechaEntrada', 'fechaSalida'].forEach(id => {
                    const campo = document.getElementById(id);
                    if (campo) campo.required = true;
                });
                
            } else {
                camposAceptacion.classList.add('hidden');
                camposAceptacion.style.display = 'none';
                
                ['fechaEntrada', 'fechaSalida'].forEach(id => {
                    const campo = document.getElementById(id);
                    if (campo) campo.required = false;
                });
            }
        }

        async handleSubmitAceptar(e) {
            e.preventDefault();

            const decision = document.getElementById('decisionAceptacion')?.value;
            const practicanteID = document.getElementById('aceptarPracticanteID')?.value;
            const solicitudID = document.getElementById('aceptarSolicitudID')?.value;
            const mensajeRespuesta = document.getElementById('mensajeRespuesta')?.value;

            if (!decision || !practicanteID || !solicitudID) {
                mostrarAlerta({
                    tipo: 'info',
                    mensaje: 'Faltan datos en el formulario'
                });
                return;
            }

            if (decision === 'aceptar') {
                await this.procesarAceptacion(practicanteID, solicitudID, mensajeRespuesta);
            } else if (decision === 'rechazar') {
                await this.procesarRechazo(practicanteID, solicitudID, mensajeRespuesta);
            }
        }

        async procesarAceptacion(practicanteID, solicitudID, mensajeRespuesta) {
            const fechaEntradaVal = document.getElementById('fechaEntrada')?.value;
            const fechaSalidaVal = document.getElementById('fechaSalida')?.value;

            if (!fechaEntradaVal || !fechaSalidaVal) {
                mostrarAlerta({
                    tipo: 'info',
                    mensaje: 'Debes ingresar las fechas de entrada y salida.'
                });
                return false;
            }

            function parseFechaInput(dateStr) {
                const m = dateStr.match(/^(\d{4})-(\d{2})-(\d{2})$/);
                if (!m) return new Date(NaN);
                const year = Number(m[1]);
                const month = Number(m[2]) - 1;
                const day = Number(m[3]);
                return new Date(year, month, day);
            }

            const entrada = parseFechaInput(fechaEntradaVal);
            const salida = parseFechaInput(fechaSalidaVal);

            if (isNaN(entrada) || isNaN(salida)) {
                mostrarAlerta({
                    tipo: 'error',
                    mensaje: 'Formato de fecha inválido.'
                });
                return false;
            }

            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);

            if (entrada < hoy) {
                mostrarAlerta({
                    tipo: 'warning',
                    mensaje: 'La fecha de entrada no puede ser anterior a hoy.'
                });
                return false;
            }

            if (salida <= entrada) {
                mostrarAlerta({
                    tipo: 'warning',
                    mensaje: 'La fecha de salida debe ser posterior a la fecha de entrada.'
                });
                return false;
            }

            const btn = document.getElementById("btnEnviarRespuesta");
            const areaID = sessionStorage.getItem('areaID');

            try {
                const result = await ejecutarUnaVez(btn, async () => {
                    const response = await api.aceptarPracticante({
                        practicanteID: parseInt(practicanteID),
                        solicitudID: parseInt(solicitudID),
                        areaID: parseInt(areaID),
                        fechaEntradaVal,
                        fechaSalidaVal,
                        mensajeRespuesta
                    });

                    if (!response.success) {
                        throw new Error(response.message || "Error al aceptar solicitud");
                    }
                    return response;
                });

                if (result.success) {
                    mostrarAlerta({
                        tipo: 'success',
                        titulo: 'Aceptado',
                        mensaje: 'Practicante aceptado correctamente'
                    });
                    this.cerrarModalAceptar();
                    await this.cargarPracticantes();
                    return true;
                } else {
                    mostrarAlerta({
                        tipo: 'error',
                        titulo: 'Error',
                        mensaje: result.message
                    });
                    return false;
                }
            } catch (error) {
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: 'Error al aceptar practicante: ' + error.message
                });
                return false;
            }
        }

        async procesarRechazo(practicanteID, solicitudID, mensajeRespuesta) {
            const btn = document.getElementById("btnEnviarRespuesta");
            
            try {
                const result = await ejecutarUnaVez(btn, async () => {
                    const response = await api.rechazarPracticante({
                        practicanteID: parseInt(practicanteID),
                        solicitudID: parseInt(solicitudID),
                        mensajeRespuesta
                    });
                    
                    if (!response.success) {
                        throw new Error(response.message || "Error al rechazar solicitud");
                    }
                    return response;
                });

                if (result.success) {
                    mostrarAlerta({
                        tipo: 'info',
                        mensaje: 'Practicante rechazado correctamente'
                    });
                    this.cerrarModalAceptar();
                    await this.cargarPracticantes();
                    return true;
                } else {
                    mostrarAlerta({
                        tipo: 'error',
                        titulo: 'Error',
                        mensaje: result.message
                    });
                    return false;
                }
            } catch (error) {
                mostrarAlerta({
                tipo: 'error',
                titulo: 'Error',
                mensaje: 'Error al rechazar practicante: ' + error.message
            });
            return false;
        }
    }

    cerrarModalAceptar() {
        this.closeModalGenerico('modalAceptarPracticante');
        document.getElementById('formAceptarPracticante')?.reset();
        const camposAceptacion = document.getElementById('camposAceptacion');
        if (camposAceptacion) {
            camposAceptacion.style.display = 'none';
        }
    }

    // ==================== MENSAJES ====================

    async cargarMensajes() {
        try {
            const areaUsuario = sessionStorage.getItem('areaID');
            
            if (!areaUsuario) {
                mostrarAlerta({
                    tipo: 'warning',
                    titulo: 'Área no encontrada',
                    mensaje: 'No se pudo identificar tu área de trabajo. Por favor, vuelve a iniciar sesión.'
                });
                return;
            }
            
            const response = await api.listarMensajes(areaUsuario);
            
            if (response.success) {
                this.mostrarMensajes(response.data);
            } else {
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: 'Error al cargar mensajes: ' + response.message
                });
            }
        } catch (error) {
            console.error('❌ Error al cargar mensajes:', error);
            mostrarAlerta({
                tipo: 'error',
                titulo: 'Error',
                mensaje: 'No se pudieron cargar los mensajes'
            });
        }
    }

    mostrarMensajes(mensajes) {
        const container = document.getElementById('listaMensajes');
        
        if (!container) {
            console.warn('Contenedor de mensajes no encontrado');
            return;
        }
        
        container.innerHTML = '';
        
        if (!mensajes || mensajes.length === 0) {
            container.innerHTML = '<div class="text-center py-8 text-slate-400"><i class="fas fa-inbox text-3xl mb-3"></i><p>No hay mensajes disponibles</p></div>';
            return;
        }
        
        mensajes.forEach(msg => {
            const msgElement = this.crearMensajeHTML(msg);
            container.appendChild(msgElement);
        });
    }

    crearMensajeHTML(msg) {
        const estadoSolicitud = msg.EstadoSolicitud || 'En revisión';
        const estadoClass = this.obtenerClaseEstado(estadoSolicitud);
        
        const div = document.createElement('div');
        div.className = 'p-4 mb-3 bg-white border border-slate-200 rounded-xl hover:border-blue-300 transition-colors';
        
        div.innerHTML = `
            <div class="flex justify-between items-center mb-2">
                <strong class="text-slate-800">${msg.NombrePracticante}</strong>
                <div class="flex items-center gap-2">
                    <span class="badge ${estadoClass}">${estadoSolicitud}</span>
                    <button class="btn-eliminar text-slate-400 hover:text-red-500 transition-colors p-1" 
                            title="Eliminar mensaje" 
                            data-mensaje-id="${msg.MensajeID}">
                        <i class="fas fa-trash text-sm"></i>
                    </button>
                </div>
            </div>
            <p class="text-sm text-slate-600 mb-2"><strong>De:</strong> ${msg.AreaRemitente} <strong>Para:</strong> ${msg.AreaDestino}</p>
            <p class="text-sm text-slate-700 mb-2">${msg.Contenido}</p>
            <small class="text-slate-400">${new Date(msg.FechaEnvio).toLocaleString()}</small>
            ${msg.TipoMensaje === 'solicitud' && !msg.Leido ? 
                `<button class="btn-primary btn-sm mt-3 responder-solicitud" 
                        data-mensaje-id="${msg.MensajeID}" 
                        data-solicitud-id="${msg.SolicitudID}">
                    <i class="fas fa-reply"></i> Responder
                </button>` : ''}
        `;
        
        return div;
    }

    abrirModalMensajes() {
        this.cargarMensajes();
        this.openModalGenerico('modalMensajes');
    }

    cerrarModalMensajes() {
        this.closeModalGenerico('modalMensajes');
    }

    async eliminarMensaje(mensajeID) {
        const resultado = await mostrarAlerta({
            tipo: 'warning',
            titulo: '¿Estás seguro?',
            mensaje: "¿Seguro que deseas eliminar este mensaje?",
            showCancelButton: true
        });

        if (!resultado.isConfirmed) {
            return;
        }

        try {
            const respuesta = await api.eliminarMensaje(mensajeID);
            
            if (respuesta.success) {
                mostrarAlerta({
                    tipo: 'success',
                    titulo: 'Eliminado',
                    mensaje: respuesta.message
                });
                
                // Recargar mensajes
                await this.cargarMensajes();
            } else {
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: respuesta.message || "No se pudo eliminar el mensaje."
                });
            }
        } catch (error) {
            console.error('❌ Error al eliminar mensaje:', error);
            mostrarAlerta({
                tipo: 'error',
                titulo: 'Error',
                mensaje: "Error al eliminar mensaje."
            });
        }
    }

    async responderSolicitud(mensajeID, solicitudID) {
        // Aquí puedes implementar la lógica para responder a una solicitud
        
        // Ejemplo: abrir modal de respuesta
        mostrarAlerta({
            tipo: 'info',
            mensaje: 'Funcionalidad de responder solicitud en desarrollo'
        });
    }

    obtenerClaseEstado(estado) {
        const estados = {
            'Vigente': 'badge-success',
            'Aprobado': 'badge-success',
            'Rechazado': 'badge-danger',
            'Pendiente': 'badge-warning',
            'En revisión': 'badge-warning'
        };
        return estados[estado] || 'badge-secondary';
    }

    // ==================== ENVIAR SOLICITUD A ÁREA ====================

    abrirModalEnviarSolicitud() {
        this.openModalGenerico('modalEnviarSolicitudPracticante');
    }

    cerrarModalEnviarSolicitud() {
        this.closeModalGenerico('modalEnviarSolicitudPracticante');
        const form = document.getElementById('formEnviarSolicitud');
        if (form) form.reset();
    }

    async enviarSolicitudArea() {
        const practicanteID = document.getElementById('practicanteEnvio')?.value;
        const areaDestinoID = document.getElementById('areaDestinoPracticante')?.value;
        const mensaje = document.getElementById('mensajeEnvioPracticante')?.value;

        if (!practicanteID || !areaDestinoID) {
            mostrarAlerta({
                tipo: 'warning',
                mensaje: 'Debe seleccionar un practicante y un área destino'
            });
            return;
        }

        const btnEnviar = document.getElementById('btnConfirmarEnvioSolicitudPracticante');

        try {
            if (btnEnviar) {
                btnEnviar.disabled = true;
                btnEnviar.textContent = 'Enviando...';
            }

            const response = await api.enviarSolicitudArea({
                practicanteID: parseInt(practicanteID),
                areaDestinoID: parseInt(areaDestinoID),
                mensaje: mensaje || 'Solicitud de practicante'
            });

            if (response.success) {
                mostrarAlerta({
                    tipo: 'success',
                    titulo: 'Enviado',
                    mensaje: 'Solicitud enviada correctamente'
                });
                
                this.cerrarModalEnviarSolicitud();
            } else {
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: response.message || 'Error al enviar la solicitud'
                });
            }
        } catch (error) {
            console.error('❌ Error al enviar solicitud:', error);
            mostrarAlerta({
                tipo: 'error',
                titulo: 'Error',
                mensaje: 'Error al enviar la solicitud'
            });
        } finally {
            if (btnEnviar) {
                btnEnviar.disabled = false;
                btnEnviar.textContent = 'Enviar Solicitud';
            }
        }
    }

    // ============ SUBMIT PRACTICANTE ============
    
    async handleSubmitPracticante(e) {
        e.preventDefault();
        
        const btnSubmit = e.target.querySelector('button[type="submit"]');
        
        if (btnSubmit?.disabled) {
            console.warn('⚠️ Formulario ya está procesándose');
            return;
        }

        if (!this.validarFormulario()) {
            return;
        }

        const formData = Object.fromEntries(new FormData(e.target).entries());

        try {
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.dataset.textoOriginal = btnSubmit.textContent;
                btnSubmit.textContent = this.state.modoEdicion ? 'Actualizando...' : 'Registrando...';
            }

            let response;
            if (this.state.modoEdicion) {
                response = await api.actualizarPracticante(this.state.idEdicion, formData);
            } else {
                response = await api.crearPracticante(formData);
            }

            if (response.success) {
                const titulo = this.state.modoEdicion ? 'Actualizado' : 'Registrado';
                const mensaje = this.state.modoEdicion 
                    ? 'Practicante actualizado correctamente'
                    : 'Practicante registrado con éxito';

                await mostrarAlerta({ tipo: 'success', titulo, mensaje });
                
                this.cerrarModal();
                await this.cargarPracticantes();
                
                // Notificar a otros módulos
                if (window.moduleManager) {
                    const docModule = window.moduleManager.getInstance('documentos');
                    if (docModule?.recargar) {
                        docModule.recargar();
                    }
                }
            } else {
                mostrarAlerta({ tipo: 'error', titulo: 'Error', mensaje: response.message });
            }

        } catch (error) {
            console.error('❌ Error en submit:', error);
            mostrarAlerta({ 
                tipo: 'error', 
                titulo: 'Error', 
                mensaje: error.message || 'Error al guardar practicante' 
            });
            
        } finally {
            if (btnSubmit) {
                btnSubmit.disabled = false;
                btnSubmit.textContent = btnSubmit.dataset.textoOriginal || 'Guardar';
            }
        }
    }

    // ============ VALIDACIÓN ============
    
    validarFormulario() {
        const dniInput = document.getElementById('DNI');
        const telefonoInput = document.getElementById('Telefono');
        const emailInput = document.getElementById('Email');
        const carreraInput = document.getElementById('Carrera');
        const universidadInput = document.getElementById('Universidad');

        if (dniInput && dniInput.value.replace(/\D/g, '').length !== 8) {
            mostrarAlerta({
                tipo: 'warning',
                titulo: 'DNI inválido',
                mensaje: 'El DNI debe tener exactamente 8 dígitos'
            });
            dniInput.focus();
            return false;
        }

        if (telefonoInput) {
            const telefonoNumeros = telefonoInput.value.replace(/\D/g, '');
            if (telefonoNumeros.length !== 11) {
                mostrarAlerta({
                    tipo: 'warning',
                    titulo: 'Teléfono inválido',
                    mensaje: 'El teléfono debe tener 9 dígitos después del +51'
                });
                telefonoInput.focus();
                return false;
            }
        }

        if (emailInput) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailInput.value.trim())) {
                mostrarAlerta({
                    tipo: 'warning',
                    titulo: 'Correo inválido',
                    mensaje: 'Por favor ingrese un correo electrónico válido'
                });
                emailInput.focus();
                return false;
            }
        }

        const abreviacionesCarrera = ['ing.', 'lic.', 'adm.', 'cont.', 'arq.', 'med.', 'der.', 'psic.'];
        const carreraValor = (carreraInput?.value || '').toLowerCase().trim();
        
        if (carreraInput && abreviacionesCarrera.some(abrev => carreraValor.includes(abrev))) {
            mostrarAlerta({
                tipo: 'warning',
                titulo: 'Nombre incompleto',
                mensaje: 'Escriba el nombre completo de la carrera sin abreviaciones.'
            });
            carreraInput.focus();
            return false;
        }

        if (carreraInput && carreraValor.length < 8) {
            mostrarAlerta({
                tipo: 'warning',
                titulo: 'Carrera incompleta',
                mensaje: 'La carrera debe tener mínimo 8 caracteres.'
            });
            carreraInput.focus();
            return false;
        }

        const siglasComunes = ['unt','upao','upt','ucv','upc','upn','ulima','pucp','usmp','uap','utp','unfv','unmsm'];
        const excepcionesPalabras = ['de','la','del','y','e','en','para','por','el','los','las'];
        const universidadValor = (universidadInput?.value || '').toLowerCase().trim();

        if (siglasComunes.includes(universidadValor.replace(/\./g, ''))) {
            mostrarAlerta({
                tipo: 'warning',
                titulo: 'Universidad incompleta',
                mensaje: 'Por favor, escriba el nombre completo de la universidad.'
            });
            universidadInput.focus();
            return false;
        }

        const palabras = universidadValor.split(/\s+/).filter(Boolean);
        const tienePalabraCorta = palabras.some(p => p.length <= 3 && !excepcionesPalabras.includes(p));
        
        if (tienePalabraCorta) {
            mostrarAlerta({
                tipo: 'warning',
                titulo: 'Universidad incompleta',
                mensaje: 'Por favor, escriba el nombre completo de la universidad.'
            });
            universidadInput.focus();
            return false;
        }

        if (universidadValor.length < 20) {
            mostrarAlerta({
                tipo: 'warning',
                titulo: 'Universidad incompleta',
                mensaje: 'Debe tener mínimo 20 caracteres.'
            });
            universidadInput.focus();
            return false;
        }

        return true;
    }

    // ============ UTILIDADES DE MODAL ============
    
    openModalGenerico(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('hidden');
            modal.style.display = 'flex';
        }
    }

    closeModalGenerico(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'none';
            modal.classList.add('hidden');
        }
    }

    // ============ API PÚBLICA ============
    
    async recargar() {
        if (this.initialized) {
            await this.cargarPracticantes();
        }
    }

    obtenerPracticantes() {
        return this.state.practicantesCache;
    }

    // ============ LIMPIEZA ============
    
    async destroy() {

        try {
            // Cerrar todos los modales antes de destruir el módulo
            this.closeModalGenerico('modalMensajes');
            this.closeModalGenerico('modalEnviarSolicitudPracticante');
            this.closeModalGenerico('modalAceptarPracticante');
            this.closeModalGenerico('PracticanteModal');
            
            this.state.eventListeners.forEach(({ element, event, handler, options }) => {
                if (element) {
                    element.removeEventListener(event, handler, options);
                }
            });
            this.state.eventListeners = [];

            this.state.intervalos.forEach(clearInterval);
            this.state.intervalos = [];

            this.state.timeouts.forEach(clearTimeout);
            this.state.timeouts = [];

            this.state.practicantesCache = null;
            this.state.lastFetchTime = null;
            this.state.modoEdicion = false;
            this.state.idEdicion = null;

            this.initialized = false;

        } catch (error) {
            console.error('❌ Error al limpiar módulo:', error);
        }
    }
}

// ==================== REGISTRO DEL MÓDULO ====================

const moduleDefinition = {
    async init() {
        const instance = new PracticantesModule();
        await instance.init();
        
        // Exponer instancia globalmente para paginación
        window.practicantesModule = instance;
        
        return instance;
    },
    
    async destroy(instance) {
        if (instance && instance.destroy) {
            await instance.destroy();
            delete window.practicantesModule;
        }
    }
};

if (window.moduleManager) {
    window.moduleManager.register(MODULE_NAME, moduleDefinition);
} else {
    console.error('❌ ModuleManager no está disponible');
}
})();