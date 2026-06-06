// documentos.js - Refactorizado con lifecycle management

(function() {
    'use strict';

    // ==================== FUNCIONES GLOBALES PARA CSP ====================
    // Estas funciones permiten usar event handlers inline sin 'unsafe-inline'
    window._docVerArchivo = function(archivo) {
        if (window.documentosModule) {
            window.documentosModule.verDocumento(archivo);
        }
    };
    
    window._docEliminarDoc = function(docId, tipo) {
        if (window.documentosModule) {
            window.documentosModule.eliminarDocumento(docId, tipo);
        }
    };
    
    window._docEliminarDocModal = function(docId, tipo, practicanteId) {
        if (window.documentosModule) {
            window.documentosModule.eliminarDocumentoModal(docId, tipo, practicanteId);
        }
    };
    
    window._docAbrirEnviar = function(solicitudId) {
        if (window.documentosModule) {
            window.documentosModule.abrirModalEnviarSolicitud(solicitudId);
        }
    };
    
    window._docAbrirDialogCarta = function() {
        if (window.documentosModule) {
            window.documentosModule.abrirDialogCarta();
        }
    };
    
    window._docVerHistorial = function(practicanteId) {
        if (window.documentosModule) {
            window.documentosModule.mostrarHistorialSolicitudes(practicanteId);
        }
    };
    
    window._docIrPagina = function(pagina) {
        if (window.documentosModule) {
            window.documentosModule.irPagina(pagina);
        }
    };

    // ==================== CONFIGURACIÓN DEL MÓDULO ====================
    
    const MODULE_NAME = 'documentos';
    
    // Estado privado del módulo
    let moduleState = {
        solicitudIDActual: null,
        enviandoSolicitud: false,
        eventListeners: [],
        practicantesCache: null,
        areasCache: null,
        paginaActual: 1,
        registrosPorPagina: 10,
        totalRegistros: 0
    };

    // Constantes
    const TIPOS_DOCUMENTO = ['cv', 'dni', 'carnet_vacunacion', 'carta_presentacion'];
    const DOCUMENTOS_OBLIGATORIOS = ["CV", "DNI", "Carnet_Vacunacion"];

    // ==================== CLASE PRINCIPAL DEL MÓDULO ====================
    
    class DocumentosModule {
        constructor() {
            this.state = moduleState;
            this.initialized = false;
        }

        // ============ INICIALIZACIÓN ============
        
        async init() {
            if (this.initialized) {
                console.warn('⚠️ Módulo Documentos ya inicializado');
                return this;
            }

            try {
                // Cargar datos iniciales
                await this.cargarPracticantes();
                await this.cargarAreas();
                
                // Configurar event listeners
                this.configurarEventListeners();
                
                // Marcar como inicializado
                this.initialized = true;             
                return this;
                
            } catch (error) {
                console.error('❌ Error al inicializar módulo Documentos:', error);
                throw error;
            }
        }

        // ============ CARGAR DATOS ============
        
        async cargarPracticantes() {
            try {
                // Cargar practicantes para la tabla
                const response = await api.listarNombrePracticantes();
                
                if (!response || !response.data) {
                    throw new Error('Respuesta inválida del servidor');
                }
                
                // Para cada practicante, obtener sus documentos
                for (const p of response.data) {
                    try {
                        const solicitudResult = await api.obtenerSolicitudActiva(p.PracticanteID);
                        console.log('Practicante', p.PracticanteID, 'solicitud:', solicitudResult);
                        if (solicitudResult.success && solicitudResult.data) {
                            p.solicitudID = solicitudResult.data.SolicitudID;
                            
                            // Obtener documentos
                            const docsResult = await api.obtenerDocumentosPorPracticante(p.PracticanteID);
                            console.log('Docs para practicante', p.PracticanteID, ':', docsResult);
                            if (docsResult.success && docsResult.data && docsResult.data.data) {
                                const docs = docsResult.data.data;
                                console.log('Docs array:', docs);
                                p.Documentos = {
                                    CV: docs.find(d => d.tipo === 'cv'),
                                    DNI: docs.find(d => d.tipo === 'dni'),
                                    Carnet_Vacunacion: docs.find(d => d.tipo === 'carnet_vacunacion'),
                                    Carta_Presentacion: docs.find(d => d.tipo === 'carta_presentacion')
                                };
                                console.log('Documentos asignados:', p.Documentos);
                            } else {
                                console.log('No hay docs o estructura diferente:', docsResult);
                            }
                        }
                    } catch (e) {
                        console.warn('Error cargando docs para practicante', p.PracticanteID, e);
                    }
                }
                
                const datosVisibles = this._filtrarPorArea(response.data);
                this.state.practicantesCache = datosVisibles;
                this.state.totalRegistros = datosVisibles.length;
                this.state.paginaActual = 1;
                
                console.log('Practicantes con documentos:', response.data.map(p => ({
                    id: p.PracticanteID,
                    documentos: p.Documentos
                })));
                
                // Renderizar tabla
                this.renderizarTablaDocumentos(datosVisibles);
                this.renderizarPaginacion();
                
            } catch (error) {
                console.error('❌ Error al cargar practicantes:', error);
                this.mostrarErrorTabla();
            }
        }

        async cargarAreas() {
            try {
                const response = await api.listarAreas();
                
                if (!response.success) {
                    throw new Error('Error al cargar áreas');
                }
                
                this.state.areasCache = response.data;
                
                // Renderizar select de filtro de áreas
                const selectAreaFiltro = document.getElementById('filtroAreaDoc');
                if (selectAreaFiltro) {
                    selectAreaFiltro.innerHTML = '<option value="">Todas las áreas</option>';
                    response.data.forEach(area => {
                        const option = document.createElement('option');
                        option.value = area.AreaID;
                        option.textContent = area.NombreArea;
                        selectAreaFiltro.appendChild(option);
                    });
                }
                
                // Renderizar select de áreas para enviar solicitud
                const selectAreaDestino = document.getElementById('areaDestino');
                if (selectAreaDestino) {
                    selectAreaDestino.innerHTML = '<option value="">Seleccionar área...</option>';
                    response.data.forEach(area => {
                        const option = document.createElement('option');
                        option.value = area.AreaID;
                        option.textContent = area.NombreArea;
                        selectAreaDestino.appendChild(option);
                    });
                }
                
            } catch (error) {
                console.error('❌ Error al cargar áreas:', error);
            }
        }

        // ============ TABLA Y PAGINACIÓN ============
        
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

        renderizarTablaDocumentos(practicantes) {
            const tbody = document.querySelector('#tablaDocumentos tbody');
            if (!tbody) return;

            tbody.innerHTML = '';

            if (!practicantes || practicantes.length === 0) {
                tbody.innerHTML = '<tr><td colspan="10" class="text-center">No hay practicantes registrados</td></tr>';
                return;
            }

            const nombreArea = sessionStorage.getItem('nombreArea');
            const esRRHH = nombreArea === 'Gerencia de Recursos Humanos';

            const inicio = (this.state.paginaActual - 1) * this.state.registrosPorPagina;
            const fin = inicio + this.state.registrosPorPagina;
            const practicantesPaginados = practicantes.slice(inicio, fin);

            practicantesPaginados.forEach(p => {
                const fila = this.crearFilaDocumento(p, esRRHH);
                tbody.appendChild(fila);
            });
        }

        crearFilaDocumento(p, esRRHH) {
            const fila = document.createElement('tr');
            
            const nombreCompleto = p.NombreCompleto || `${p.Nombres || ''} ${p.ApellidoPaterno || ''} ${p.ApellidoMaterno || ''}`.trim();
            const areaNombre = p.NombreArea || p.Area || '-';
            const documentos = p.Documentos || {};
            
            console.log('crearFilaDocumento - practicante:', p.PracticanteID, 'documentos:', documentos);
            
            const tieneCV = !!documentos.CV;
            const tieneDNI = !!documentos.DNI;
            const tieneCarnet = !!documentos.Carnet_Vacunacion;
            const tieneCarta = !!documentos.Carta_Presentacion;
            const docsCompletos = tieneCV && tieneDNI && tieneCarnet;

            fila.innerHTML = `
                <td>${p.DNI || '-'}</td>
                <td>${nombreCompleto}</td>
                <td>${p.Carrera || '-'}</td>
                <td>${p.Universidad || '-'}</td>
                <td>${areaNombre}</td>
                <td>${tieneCV ? '<i class="fas fa-check-circle text-green-500"></i>' : '<i class="fas fa-times-circle text-red-400"></i>'}</td>
                <td>${tieneDNI ? '<i class="fas fa-check-circle text-green-500"></i>' : '<i class="fas fa-times-circle text-red-400"></i>'}</td>
                <td>${tieneCarnet ? '<i class="fas fa-check-circle text-green-500"></i>' : '<i class="fas fa-times-circle text-red-400"></i>'}</td>
                <td>${tieneCarta ? '<i class="fas fa-check-circle text-green-500"></i>' : '<i class="fas fa-minus-circle text-slate-400"></i>'}</td>
                <td class="action-buttons">
                    ${esRRHH ? `<button class="btn-success btn-subir-docs" title="Subir Documentos" data-id="${p.PracticanteID}"><i class="fas fa-upload"></i></button>` : ''}
                    ${docsCompletos ? `<button class="btn-warning btn-generar-carta-tabla" title="Generar Carta de Aceptaci\u00F3n" data-id="${p.PracticanteID}" data-solicitud="${p.solicitudID || ''}"><i class="fas fa-file-contract"></i></button>` : ''}
                    <button class="btn-primary btn-ver-solicitud" title="Ver Solicitud" data-id="${p.PracticanteID}"><i class="fas fa-eye"></i></button>
                </td>
            `;

            if (esRRHH) {
                const btnSubir = fila.querySelector('.btn-subir-docs');
                if (btnSubir) {
                    btnSubir.addEventListener('click', () => this.abrirModalSubirDocumento(p.PracticanteID));
                }
            }

            if (docsCompletos) {
                const btnCarta = fila.querySelector('.btn-generar-carta-tabla');
                if (btnCarta) {
                    btnCarta.addEventListener('click', () => {
                        this.state.solicitudIDActual = parseInt(btnCarta.dataset.solicitud);
                        this.abrirDialogCarta();
                    });
                }
            }

            const btnVer = fila.querySelector('.btn-ver-solicitud');
            if (btnVer) {
                btnVer.addEventListener('click', () => this.verSolicitud(p.PracticanteID));
            }

            return fila;
        }

        renderizarPaginacion() {
            const totalPaginas = Math.ceil(this.state.totalRegistros / this.state.registrosPorPagina);
            const infoDiv = document.getElementById('infoPaginacionDocumentos');
            const controlesDiv = document.getElementById('controlesPaginacionDocumentos');
            
            if (!infoDiv || !controlesDiv) return;

            if (this.state.totalRegistros === 0) {
                infoDiv.textContent = 'Mostrando 0-0 de 0 registros';
                controlesDiv.innerHTML = '';
                return;
            }
            
            const inicio = (this.state.paginaActual - 1) * this.state.registrosPorPagina + 1;
            const fin = Math.min(this.state.paginaActual * this.state.registrosPorPagina, this.state.totalRegistros);
            infoDiv.textContent = `Mostrando ${inicio}-${fin} de ${this.state.totalRegistros} registros`;
            
            let html = '';
            
            html += `<button class="pagination-btn" data-page="${this.state.paginaActual - 1}" ${this.state.paginaActual === 1 ? 'disabled' : ''}>
                <i class="fas fa-chevron-left"></i>
            </button>`;
            
            for (let i = 1; i <= totalPaginas; i++) {
                if (i === 1 || i === totalPaginas || (i >= this.state.paginaActual - 2 && i <= this.state.paginaActual + 2)) {
                    html += `<button class="pagination-btn ${i === this.state.paginaActual ? 'active' : ''}" data-page="${i}">${i}</button>`;
                } else if (i === this.state.paginaActual - 3 || i === this.state.paginaActual + 3) {
                    html += `<span class="pagination-ellipsis">...</span>`;
                }
            }
            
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
            this.renderizarTablaDocumentos(this.state.practicantesCache);
            this.renderizarPaginacion();
        }

        mostrarErrorTabla() {
            const tbody = document.querySelector('#tablaDocumentos tbody');
            if (tbody) {
                tbody.innerHTML = '<tr><td colspan="10" class="text-center text-danger">Error al cargar practicantes</td></tr>';
            }
        }

        // ============ FILTROS ============
        
        async aplicarFiltros() {
            const nombre = document.getElementById('filtroNombreDoc')?.value || '';
            let areaID = document.getElementById('filtroAreaDoc')?.value;

            const areaIDUsuario = parseInt(sessionStorage.getItem('areaID')) || null;
            const nombreAreaUsuario = sessionStorage.getItem('nombreArea');
            const esRRHH = nombreAreaUsuario === 'Gerencia de Recursos Humanos';

            if (!esRRHH && (!areaID || areaID === 'null')) {
                areaID = areaIDUsuario;
            }

            try {
                const filtros = { nombre: nombre || null, areaID: areaID || null };
                const response = await api.filtrarPracticantes(filtros);

                if (response.success) {
                    const datosVisibles = this._filtrarPorArea(response.data || []);
                    this.state.practicantesCache = datosVisibles;
                    this.state.totalRegistros = datosVisibles.length;
                    this.state.paginaActual = 1;
                    this.renderizarTablaDocumentos(datosVisibles);
                    this.renderizarPaginacion();
                }
            } catch (error) {
                console.error('Error al filtrar:', error);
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

            // Botón aplicar filtros
            const btnAplicarFiltros = document.getElementById('btnAplicarFiltrosDoc');
            addListener(btnAplicarFiltros, 'click', () => this.aplicarFiltros());

            // Formulario de subir documentos
            const formSubir = document.getElementById('formSubirDocumentos');
            addListener(formSubir, 'submit', (e) => this.handleSubmitDocumentos(e));

            // Cerrar modal subir documentos
            const btnCerrarSubir = document.querySelector('#modalSubirDocumento .modal-close');
            addListener(btnCerrarSubir, 'click', () => this.cerrarModal('modalSubirDocumento'));

            // Cerrar modal ver solicitud
            const btnCerrarVer = document.querySelector('#modalVerSolicitud .modal-close');
            addListener(btnCerrarVer, 'click', () => this.cerrarModal('modalVerSolicitud'));

            // Detectar cambios en archivos
            TIPOS_DOCUMENTO.forEach(tipo => {
                const input = document.getElementById(`archivo_${tipo}`);
                addListener(input, 'change', (e) => this.handleCambioArchivo(e, tipo));
            });

            // Formulario de enviar solicitud - Usar botón en lugar de submit del form
            const btnEnviarSolicitud = document.getElementById('btnEnviarSolicitud');
            if (btnEnviarSolicitud) {
                addListener(btnEnviarSolicitud, 'click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    this.handleEnviarSolicitud(e);
                });
                console.log('✓ Event listener de btnEnviarSolicitud configurado');
            } else {
                console.warn('⚠️ Botón btnEnviarSolicitud no encontrado al inicializar');
            }

            // También prevenir submit del formulario
            const formEnviar = document.getElementById('formEnviarSolicitud');
            if (formEnviar) {
                addListener(formEnviar, 'submit', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('⚠️ Submit del formulario interceptado (no debería llegar aquí)');
                    return false;
                });
            }

            // Cerrar modal enviar solicitud cancelar
            const btnCancelarEnviar = document.getElementById('btnCancelarEnviar');
            addListener(btnCancelarEnviar, 'click', () => this.cerrarModalEnviarSolicitud());

            // Cerrar modal enviar solicitud (X)
            const btnCerrarEnviarX = document.getElementById('btnCerrarEnviarX');
            addListener(btnCerrarEnviarX, 'click', () => this.cerrarModalEnviarSolicitud());

            // Botón generar carta
            const btnAbrirCarta = document.getElementById('btnGenerarCarta');
            addListener(btnAbrirCarta, 'click', () => this.abrirDialogCarta());

            // Boton para el metodo generar carta de aceptacion
            const btnGenerarCartaAceptar = document.getElementById('btnGenerarCartaDialog');
            addListener(btnGenerarCartaAceptar, 'click', () => this.generarCartaAceptacion(this.state.solicitudIDActual));

            const btnCancelarCarta = document.getElementById('btnCancelarCarta');
            addListener(btnCancelarCarta, 'click', () => this.cerrarDialogCarta());
        }

        // ============ SELECCIÓN DE PRACTICANTE EN LISTA ============
        
        async handleSeleccionPracticanteDocumento(e) {
            const practicanteID = e.target.value;
            const listaDocumentos = document.getElementById('listaDocumentos');
            
            if (!practicanteID) {
                listaDocumentos.innerHTML = '<p>Seleccione un practicante...</p>';
                this.state.solicitudIDActual = null;
                return;
            }

            try {
                // Obtener solicitud activa
                const result = await api.obtenerSolicitudActiva(practicanteID);
                
                if (result.success && result.data) {
                    this.state.solicitudIDActual = result.data.SolicitudID;
                    const documentos = await api.obtenerDocumentosPorPracticante(practicanteID);
                    await this.renderDocumentos(documentos.data.data, this.state.solicitudIDActual);
                } else {
                    this.state.solicitudIDActual = null;
                    await this.renderDocumentos(null, null);
                }
            } catch (error) {
                console.error('❌ Error al obtener solicitud:', error);
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: error.message || 'Error al obtener la información del practicante'
                });
                this.state.solicitudIDActual = null;
            }
        }

        // ============ SELECCIÓN DE PRACTICANTE EN MODAL ============
        
        async handleSeleccionPracticanteModal(e) {
            const practicanteID = e.target.value;
            const contenedorDocumentos = document.getElementById('contenedorDocumentos');
            const btnGuardar = document.getElementById('btnGuardarDocumentos');
            
            if (!practicanteID) {
                contenedorDocumentos.classList.add('hidden');
                btnGuardar.classList.add('hidden');
                return;
            }

            try {
                const solicitudActivaResult = await api.obtenerSolicitudActiva(practicanteID);
                
                if (solicitudActivaResult.success && solicitudActivaResult.data) {
                    // Ya tiene solicitud activa
                    this.state.solicitudIDActual = solicitudActivaResult.data.SolicitudID;
                    
                    mostrarAlerta({
                        tipo: 'info',
                        titulo: 'Solicitud Existente',
                        mensaje: `Continuará trabajando con la Solicitud ID #${this.state.solicitudIDActual} (Estado: ${solicitudActivaResult.data.EstadoSolicitudDesc})`
                    });
                } else {
                    // No tiene solicitud activa - crear una nueva
                    await this.crearNuevaSolicitud(practicanteID);
                }

                // Configurar solicitud actual
                document.getElementById('solicitudID').value = this.state.solicitudIDActual;
                window.solicitudActualID = this.state.solicitudIDActual;
                
                // Cargar documentos existentes
                await this.cargarDocumentosExistentes(practicanteID);
                
                // Mostrar controles
                contenedorDocumentos.classList.remove('hidden');
                btnGuardar.classList.remove('hidden');

            } catch (error) {
                console.error('❌ Error procesando solicitud:', error);
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: error.message || 'Error al procesar la solicitud del practicante'
                });
                
                // Limpiar selección
                e.target.value = '';
                contenedorDocumentos.classList.add('hidden');
                btnGuardar.classList.add('hidden');
            }
        }

        // ============ CREAR NUEVA SOLICITUD ============
        
        async crearNuevaSolicitud(practicanteID) {
            const historialResponse = await api.obtenerHistorialSolicitudes(practicanteID);
            const tieneHistorial = historialResponse.success && 
                                  historialResponse.data && 
                                  historialResponse.data.length > 0;
            
            let mensaje = 'Este practicante no tiene una solicitud activa. ¿Desea crear una nueva solicitud?';
            let textoConfirm = 'Sí, crear nueva';
            
            if (tieneHistorial) {
                const ultimaSolicitud = historialResponse.data[0];
                mensaje = `Este practicante no tiene una solicitud activa, pero tiene solicitudes anteriores.

                <div style="background: #f0f7ff; padding: 10px; border-radius: 5px; margin: 10px 0;">
                    <strong>Última solicitud:</strong> #${ultimaSolicitud.SolicitudID} (${ultimaSolicitud.EstadoDesc})
                </div>

                ¿Desea crear una nueva solicitud y <strong>transferir los documentos</strong> de la solicitud anterior?

                <div style="color: #666; font-size: 0.9em; margin-top: 10px;">
                    ℹ️ Los documentos se moverán automáticamente a la nueva solicitud para evitar duplicados.
                </div>`;
                textoConfirm = 'Sí, crear y transferir documentos';
            }

            const confirmacion = await mostrarAlerta({
                tipo: 'question',
                titulo: 'Crear Nueva Solicitud',
                html: mensaje,
                showCancelButton: true,
                confirmText: textoConfirm,
                cancelText: 'Cancelar',
                width: '600px'
            });
            
            if (!confirmacion.isConfirmed) {
                throw new Error('Operación cancelada por el usuario');
            }
            
            mostrarAlerta({
                tipo: 'info',
                titulo: 'Procesando...',
                html: tieneHistorial 
                    ? 'Creando solicitud y transfiriendo documentos...' 
                    : 'Creando nueva solicitud...',
                showConfirmButton: false,
                allowOutsideClick: false
            });

            const response = await api.crearNuevaSolicitud(practicanteID, tieneHistorial);
            
            if (!response.success) {
                throw new Error(response.mensaje || response.message || 'Error al crear solicitud');
            }
            
            this.state.solicitudIDActual = response.data.solicitudID;
            
            let mensajeExito = `Nueva solicitud #${this.state.solicitudIDActual} creada exitosamente`;
            
            if (response.data.documentosMigrados && response.data.documentosMigrados > 0) {
                mensajeExito += `\n\n Se transfirieron ${response.data.documentosMigrados} documento(s) de la solicitud anterior.`;
            }
            
            mostrarAlerta({
                tipo: 'success',
                titulo: 'Solicitud Creada',
                mensaje: mensajeExito
            });
        }

        // ============ CARGAR DOCUMENTOS EXISTENTES ============
        
        async cargarDocumentosExistentes(practicanteID) {
            if (!this.state.solicitudIDActual) {
                console.warn('⚠️ No hay solicitudID activa');
                TIPOS_DOCUMENTO.forEach(tipo => {
                    const previewDiv = document.getElementById(`preview_${tipo}`);
                    if (previewDiv) previewDiv.innerHTML = '';
                });
                return;
            }
            
            for (const tipo of TIPOS_DOCUMENTO) {
                try {
                    const result = await api.obtenerDocumentoPorTipoYSolicitud(
                        this.state.solicitudIDActual,
                        tipo
                    );
                    
                    const previewDiv = document.getElementById(`preview_${tipo}`);
                    
                    if (result.success && result.data) {
                        const docId = result.data.DocumentoID;
                        const archivo = result.data.Archivo;
                        previewDiv.innerHTML = `
                            <div class="archivo-actual">
                                <span>
                                    <i class="fas fa-check-circle" style="color: green;"></i>
                                    Documento subido (${result.data.FechaSubida})
                                </span>
                                <div class="btn-group">
                                    <button type="button" class="btn-view btn-ver-doc" data-archivo="${archivo}">
                                        <i class="fas fa-eye"></i> Ver
                                    </button>
                                    <button type="button" class="btn-delete btn-eliminar-doc" data-doc-id="${docId}" data-tipo="${tipo}" data-practicante="${practicanteID}">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                </div>
                            </div>
                        `;
                        
                        // Agregar event listeners
                        const btnVer = previewDiv.querySelector('.btn-ver-doc');
                        const btnEliminar = previewDiv.querySelector('.btn-eliminar-doc');
                        
                        if (btnVer) {
                            btnVer.addEventListener('click', () => this.verDocumento(archivo));
                        }
                        if (btnEliminar) {
                            btnEliminar.addEventListener('click', () => this.eliminarDocumentoModal(docId, tipo, practicanteID));
                        }
                    } else {
                        previewDiv.innerHTML = '';
                    }
                } catch (err) {
                    console.error(`❌ Error al cargar documento ${tipo}:`, err);
                    const previewDiv = document.getElementById(`preview_${tipo}`);
                    if (previewDiv) previewDiv.innerHTML = '';
                }
            }
        }

        // ============ MANEJO DE CAMBIOS EN ARCHIVOS ============
        
        handleCambioArchivo(e, tipo) {
            const input = e.target;
            const preview = document.getElementById(`preview_${tipo}`);
            
            const fileWrapper = input.closest('.file-input-wrapper');
            const fileNameEl = document.getElementById(`file-name_${tipo}`);
            
            if (input.files.length > 0) {
                const fileName = input.files[0].name;
                const fileSize = (input.files[0].size / 1024).toFixed(1);
                
                if (fileWrapper) {
                    fileWrapper.classList.add('has-file');
                }
                
                if (fileNameEl) {
                    fileNameEl.textContent = `${fileName} (${fileSize} KB)`;
                    fileNameEl.classList.add('show');
                }
                
                if (preview) {
                    const existingPreview = preview.querySelector('.archivo-actual');
                    
                    if (existingPreview) {
                        preview.innerHTML = `
                            ${existingPreview.outerHTML}
                            <div style="color: orange; padding: 5px; margin-top: 5px;">
                                <i class="fas fa-file"></i> Se reemplazará con: ${fileName}
                            </div>
                        `;
                    } else {
                        preview.innerHTML = `
                            <div style="color: #4CAF50; padding: 5px;">
                                <i class="fas fa-file"></i> Nuevo archivo: ${fileName}
                            </div>
                        `;
                    }
                }
            } else {
                if (fileWrapper) {
                    fileWrapper.classList.remove('has-file');
                }
                
                if (fileNameEl) {
                    fileNameEl.textContent = '';
                    fileNameEl.classList.remove('show');
                }
            }
        }

        // ============ SUBMIT DOCUMENTOS ============
        
        async handleSubmitDocumentos(e) {
            e.preventDefault();

            const practicanteIDInput = document.getElementById('practicanteIDDocumento');
            const practicanteID = practicanteIDInput ? practicanteIDInput.value : null;
            
            if (!practicanteID) {
                mostrarAlerta({tipo: 'info', mensaje: 'Por favor selecciona un practicante'});
                return;
            }
            
            // Si no tenemos solicitudID, obtenerla
            if (!this.state.solicitudIDActual) {
                await this.obtenerSolicitudParaDocumentos(practicanteID);
                
                if (!this.state.solicitudIDActual) {
                    mostrarAlerta({tipo: 'error', mensaje: 'El practicante no tiene una solicitud activa'});
                    return;
                }
            }

            const btn = document.getElementById('btnGuardarDocumentos');
            
            try {
                await ejecutarUnaVez(btn, async () => {
                    let documentosSubidos = 0;
                    
                    for (const tipo of TIPOS_DOCUMENTO) {
                        const input = document.getElementById(`archivo_${tipo}`);
                        
                        if (input && input.files.length > 0) {
                            console.log('Subiendo documento:', tipo, 'solicitudID:', this.state.solicitudIDActual);
                            
                            const formData = new FormData();
                            formData.append('solicitudID', this.state.solicitudIDActual);
                            formData.append('tipoDocumento', tipo);
                            formData.append('archivoDocumento', input.files[0]);
                            formData.append('practicanteID', practicanteID);

                            const existente = await api.obtenerDocumentoPorTipoYPracticante(practicanteID, tipo);
                            console.log('Documento existente:', existente);
                            
                            let response;
                            if (existente.success && existente.data) {
                                response = await api.actualizarDocumento(formData);
                                console.log('Respuesta actualizar:', response);
                            } else {
                                response = await api.subirDocumento(formData);
                                console.log('Respuesta subir:', response);
                            }

                            if (!response.ok) {
                                let errorMsg = `Error al subir el documento ${tipo}`;
                                try {
                                    const errorData = await response.json();
                                    errorMsg = errorData.message || errorData.error || errorMsg;
                                } catch (e) {
                                    const text = await response.text();
                                    if (text) errorMsg = text;
                                }
                                throw new Error(errorMsg);
                            }
                            
                            documentosSubidos++;
                        }
                    }
                    
                    if (documentosSubidos === 0) {
                        throw new Error('No se seleccionó ningún documento para subir');
                    }
                });

                mostrarAlerta({tipo: 'success', titulo: 'Guardado', mensaje: 'Documentos guardados correctamente'});

                // Recargar practicantes para actualizar la tabla
                await this.cargarPracticantes();

                // Limpiar inputs
                TIPOS_DOCUMENTO.forEach(tipo => {
                    const input = document.getElementById(`archivo_${tipo}`);
                    if (input) input.value = '';
                    
                    const wrapper = input?.closest('.file-input-wrapper');
                    const fileNameEl = document.getElementById(`file-name_${tipo}`);
                    if (wrapper) wrapper.classList.remove('has-file');
                    if (fileNameEl) {
                        fileNameEl.textContent = '';
                        fileNameEl.classList.remove('show');
                    }
                });

                this.cerrarModal('modalSubirDocumento');

            } catch (err) {
                mostrarAlerta({tipo: 'error', titulo: 'Error', mensaje: err.message});
            }
        }

        // ============ ENVIAR SOLICITUD A ÁREA ============
        
        async handleEnviarSolicitud(e) {
            console.log('🎯 handleEnviarSolicitud INICIADO');
            
            // Prevenir cualquier comportamiento por defecto
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }

            console.log('📤 Iniciando envío de solicitud...');

            if (this.state.enviandoSolicitud) {
                console.warn('⚠️ Ya hay una solicitud en proceso');
                return false;
            }

            const btn = document.getElementById('btnEnviarSolicitud');
            const solicitudID = document.getElementById('solicitudEnvioID').value;
            const destinatarioAreaID = document.getElementById('areaDestino').value;
            const contenido = document.getElementById('mensajeSolicitud').value;
            const remitenteAreaID = sessionStorage.getItem('areaID') || 1;

            console.log('📋 Datos del formulario:', {
                solicitudID,
                destinatarioAreaID,
                contenido,
                remitenteAreaID
            });

            if (!destinatarioAreaID) {
                mostrarAlerta({
                    tipo: 'warning',
                    titulo: 'Campo requerido',
                    mensaje: 'Por favor seleccione un área destino'
                });
                return false;
            }

            if (!solicitudID) {
                mostrarAlerta({
                    tipo: 'warning',
                    titulo: 'Error',
                    mensaje: 'No se ha seleccionado una solicitud válida'
                });
                return false;
            }

            try {
                this.state.enviandoSolicitud = true;
                
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
                }

                console.log('🚀 Enviando solicitud a la API...');
                
                const response = await api.enviarSolicitudArea({
                    solicitudID: parseInt(solicitudID),
                    remitenteAreaID: parseInt(remitenteAreaID),
                    destinatarioAreaID: parseInt(destinatarioAreaID),
                    contenido: contenido || ''
                });

                console.log('📥 Respuesta de la API:', response);

                if (!response.success) {
                    throw new Error(response.message || 'Error al enviar la solicitud');
                }

                mostrarAlerta({
                    tipo: 'success',
                    titulo: 'Solicitud Enviada',
                    mensaje: 'Solicitud enviada correctamente al área'
                });
                
                this.cerrarModalEnviarSolicitud();
                
                // Recargar vista
                const selectPracticanteDoc = document.getElementById('selectPracticanteDoc');
                const practicanteID = selectPracticanteDoc.value;
                if (practicanteID) {
                    const documentos = await api.obtenerDocumentosPorPracticante(practicanteID);
                    await this.renderDocumentos(documentos.data.data, solicitudID, true);
                }
                
                if (window.recargarPracticantes) {
                    window.recargarPracticantes();
                }
            } catch (error) {
                console.error('❌ Error al enviar solicitud:', error);
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error al enviar solicitud',
                    mensaje: error.message || 'Error desconocido al enviar la solicitud'
                });
            } finally {
                this.state.enviandoSolicitud = false;
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-paper-plane"></i> Enviar';
                }
            }

            return false;
        }

        // ============ RENDER DOCUMENTOS ============
        
        async renderDocumentos(documentos, solicitudID, forzarEnviada = false) {
            const contenedor = document.getElementById('listaDocumentos');
            
            // Filtrar documentos por solicitud actual
            if (documentos && Array.isArray(documentos) && solicitudID) {
                documentos = documentos.filter(doc => 
                    doc.solicitudID === solicitudID || doc.SolicitudID === solicitudID
                );
            }

            if (!documentos || !Array.isArray(documentos) || documentos.length === 0) {
                const practicanteID = document.getElementById('selectPracticanteDoc')?.value;
                contenedor.innerHTML = `
                    <div style="text-align: center; padding: 20px;">
                        <p style="color: #666;">No hay documentos registrados para esta solicitud.</p>
                        ${practicanteID ? `
                            <button class="btn-info btn-historial-docs" data-id="${practicanteID}" style="margin-top: 10px;">
                                <i class="fas fa-history"></i> Ver Historial de Solicitudes
                            </button>
                        ` : ''}
                    </div>
                `;
                this._vincularAccionesDocumentos(contenedor);
                return;
            }

            const normalizar = str =>
                str.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

            const tiposSubidos = documentos.map(doc => normalizar(doc.tipo));
            const faltantes = DOCUMENTOS_OBLIGATORIOS.filter(req =>
                !tiposSubidos.includes(normalizar(req))
            );
            const todosCompletos = faltantes.length === 0;

            let solicitudEnviada = forzarEnviada;
            let solicitudAprobada = false;
            let solicitudRechazada = false;
            
            if (solicitudID) {
                try {
                    const estadoResponse = await api.verificarEstadoSolicitud(solicitudID);
                    if (estadoResponse.success && estadoResponse.data) {
                        solicitudEnviada = estadoResponse.data.enviada === true || forzarEnviada;
                        solicitudAprobada = estadoResponse.data.aprobada;
                        solicitudRechazada = estadoResponse.data.estado && 
                                            estadoResponse.data.estado.descripcion === 'Negada';
                    }
                } catch (error) {
                    console.warn('No se pudo verificar estado de solicitud:', error);
                }
            }

            const practicanteID = document.getElementById('selectPracticanteDoc')?.value;
            
            const tabla = `
            <div class="table-container">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h4 style="margin: 0;">Documentos de Solicitud ID #${solicitudID || 'N/A'}</h4>
                    ${practicanteID ? `
                        <button class="btn-info btn-historial-docs" data-id="${practicanteID}" style="padding: 8px 15px;">
                            <i class="fas fa-history"></i> Ver Historial
                        </button>
                    ` : ''}
                </div>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Importancia</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${documentos.map(doc => {
                            const obligatorio = DOCUMENTOS_OBLIGATORIOS.some(req =>
                                normalizar(req) === normalizar(doc.tipo)
                            );

                            return `
                                <tr>
                                    <td>${doc.tipo}</td>
                                    <td style="color: ${obligatorio ? '#FF664A' : '#7575FA'}; font-weight: bold;">
                                        ${obligatorio ? 'Obligatorio' : 'Opcional'}
                                    </td>
                                    <td>
                                        <button class="btn-view btn-ver-archivo" data-archivo="${doc.archivo}">
                                            <i class="fas fa-eye"></i> Ver
                                        </button>
                                        <button class="btn-delete btn-eliminar-doc" data-id="${doc.documentoID}" data-tipo="${normalizar(doc.tipo)}">
                                            <i class="fas fa-trash"></i> Eliminar
                                        </button>
                                    </td>
                                </tr>
                            `;
                        }).join('')}
                    </tbody>
                </table>

                <div class="enviar-solicitud-container" style="margin-top: 20px; text-align: center;">
                    <button id="btnEnviarSolicitudArea" 
                            class="btn-info btn-enviar-solicitud-area" 
                            ${todosCompletos && (!solicitudEnviada || solicitudRechazada) ? '' : 'disabled'}
                            data-id="${solicitudID}">
                        <i class="fas fa-${solicitudEnviada && !solicitudRechazada ? 'check' : 'paper-plane'}"></i> 
                        ${solicitudEnviada && !solicitudRechazada ? 'Solicitud Enviada' : 'Enviar Solicitud a Área'}
                    </button>
                    <button id="btnGenerarCarta" 
                            class="btn-success btn-generar-carta" 
                            ${solicitudAprobada ? '' : 'disabled'}
                            style="margin-left: 10px;">
                        <i class="fas fa-file-contract"></i> Generar Carta de Aceptación
                    </button>
                    ${
                        !todosCompletos
                        ? `<p class='msg-warn'>Faltan documentos obligatorios: ${faltantes.join(', ')}</p>`
                        : solicitudRechazada
                        ? "<p class='msg-warn'>Solicitud <strong>RECHAZADA</strong>. Puede crear una nueva solicitud desde el modal de subir documentos.</p>"
                        : !solicitudEnviada
                        ? "<p class='msg-ok'>Documentos completos. Ahora puede enviar la solicitud.</p>"
                        : solicitudAprobada
                        ? "<p class='msg-ok'>Solicitud <strong>APROBADA</strong>. Puede generar la carta de aceptación.</p>"
                        : "<p class='msg-info'>Solicitud enviada. Esperando aprobación del área.</p>"
                    }
                </div>
            </div>
            `;

            contenedor.innerHTML = tabla;
            this._vincularAccionesDocumentos(contenedor);
        }

        _vincularAccionesDocumentos(contenedor) {
            contenedor.querySelectorAll('.btn-historial-docs').forEach(btn => {
                const id = parseInt(btn.dataset.id);
                btn.addEventListener('click', () => this.mostrarHistorialSolicitudes(id));
            });
            contenedor.querySelectorAll('.btn-ver-archivo').forEach(btn => {
                const archivo = btn.dataset.archivo;
                btn.addEventListener('click', () => this.verDocumento(archivo));
            });
            contenedor.querySelectorAll('.btn-eliminar-doc').forEach(btn => {
                const docId = parseInt(btn.dataset.id);
                const tipo = btn.dataset.tipo;
                btn.addEventListener('click', () => this.eliminarDocumento(docId, tipo));
            });
            contenedor.querySelectorAll('.btn-enviar-solicitud-area:not([disabled])').forEach(btn => {
                const id = parseInt(btn.dataset.id);
                btn.addEventListener('click', () => this.abrirModalEnviarSolicitud(id));
            });
            contenedor.querySelectorAll('.btn-generar-carta:not([disabled])').forEach(btn => {
                btn.addEventListener('click', () => this.abrirDialogCarta());
            });
        }

        // ============ HISTORIAL DE SOLICITUDES ============
        
        async mostrarHistorialSolicitudes(practicanteID) {
            try {
                const response = await api.obtenerHistorialSolicitudes(practicanteID);
                
                if (response.success && response.data && response.data.length > 0) {
                    const getBadgeStyle = (estadoAbrev) => {
                        const estilos = {
                            'PEN': 'background: #6c757d; color: white;',
                            'ENV': 'background: #0dcaf0; color: white;',
                            'REV': 'background: #ffc107; color: black;',
                            'APR': 'background: #198754; color: white;',
                            'FIN': 'background: #28a745; color: white;',
                            'NEG': 'background: #dc3545; color: white;'
                        };
                        return estilos[estadoAbrev] || 'background: #6c757d; color: white;';
                    };

                    const formatFecha = (fecha) => {
                        const [y, m, d] = fecha.split('-');
                        return `${d}/${m}/${y}`;
                    };

                    const html = `
                        <div class="historial-solicitudes" style="max-height: 500px; overflow-y: auto;">
                            <table class="table" style="width: 100%; border-collapse: collapse;">
                                <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                                    <tr>
                                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">ID</th>
                                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">Fecha</th>
                                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">Estado</th>
                                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">Área</th>
                                        <th style="padding: 10px; border-bottom: 2px solid #ddd;">Detalle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${response.data.map(sol => `
                                        <tr>
                                            <td style="padding: 10px; border-bottom: 1px solid #eee;">#${sol.SolicitudID}</td>
                                            <td style="padding: 10px; border-bottom: 1px solid #eee;">${formatFecha(sol.FechaSolicitud)}</td>
                                            <td style="padding: 10px; border-bottom: 1px solid #eee;">
                                                <span style="padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: bold; ${getBadgeStyle(sol.EstadoAbrev)}">
                                                    ${sol.EstadoDesc}
                                                </span>
                                            </td>
                                            <td style="padding: 10px; border-bottom: 1px solid #eee;">${sol.NombreArea || 'Sin asignar'}</td>
                                            <td style="padding: 10px; border-bottom: 1px solid #eee; font-size: 13px; color: #666;">
                                                ${sol.Detalle || 'Sin detalles adicionales'}
                                            </td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    `;

                    mostrarAlerta({
                        tipo: 'info',
                        titulo: 'Historial de Solicitudes',
                        html: html,
                        width: '900px',
                        confirmText: 'Cerrar'
                    });
                } else {
                    mostrarAlerta({
                        tipo: 'info',
                        titulo: 'Sin Historial',
                        mensaje: 'Este practicante no tiene solicitudes registradas'
                    });
                }
            } catch (error) {
                console.error('Error al cargar historial:', error);
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: 'Error al cargar el historial: ' + error.message
                });
            }
        }

        // ============ MODALES ============
        
        abrirModalSubirDocumento(practicanteID) {
            var modal = document.getElementById('modalSubirDocumento');
            if (modal) {
                modal.className = 'modal-overlay';
                modal.removeAttribute('style');
                
                document.getElementById('practicanteIDDocumento').value = practicanteID || '';
                this.state.solicitudIDActual = null;
                
                // Mostrar nombre del practicante
                const p = this.state.practicantesCache?.find(x => x.PracticanteID === practicanteID);
                const nombreEl = document.getElementById('nombrePracticanteDocumento');
                if (p && nombreEl) {
                    const nombre = p.NombreCompleto || `${p.Nombres || ''} ${p.ApellidoPaterno || ''} ${p.ApellidoMaterno || ''}`.trim();
                    nombreEl.textContent = nombre;
                }
                
                // Limpiar inputs
                TIPOS_DOCUMENTO.forEach(tipo => {
                    var input = document.getElementById(`archivo_${tipo}`);
                    var preview = document.getElementById(`preview_${tipo}`);
                    if (input) input.value = '';
                    if (preview) preview.innerHTML = '';
                    
                    var wrapper = input?.closest('.file-input-wrapper');
                    var fileNameEl = document.getElementById(`file-name_${tipo}`);
                    if (wrapper) wrapper.classList.remove('has-file');
                    if (fileNameEl) {
                        fileNameEl.textContent = '';
                        fileNameEl.classList.remove('show');
                    }
                });
                
                // Obtener solicitud activa y cargar documentos existentes
                this.obtenerSolicitudParaDocumentos(practicanteID);
            }
        }
        
        async obtenerSolicitudParaDocumentos(practicanteID) {
            try {
                const result = await api.obtenerSolicitudActiva(practicanteID);
                if (result.success && result.data) {
                    this.state.solicitudIDActual = result.data.SolicitudID;
                    console.log('SolicitudID obtenido:', this.state.solicitudIDActual);
                    
                    // Cargar documentos existentes después de obtener el solicitudID
                    await this.cargarDocumentosExistentes(practicanteID);
                } else {
                    console.warn('No se encontró solicitud activa para el practicante');
                }
            } catch (err) {
                console.error('Error al obtener solicitud activa:', err);
            }
        }

        verSolicitud(practicanteID) {
            const modal = document.getElementById('modalVerSolicitud');
            const contenido = document.getElementById('contenidoVerSolicitud');
            
            if (!modal || !contenido) return;

            const p = this.state.practicantesCache?.find(x => x.PracticanteID === practicanteID);
            if (!p) {
                mostrarAlerta({ tipo: 'error', titulo: 'Error', mensaje: 'Practicante no encontrado' });
                return;
            }

            const nombre = p.NombreCompleto || `${p.Nombres || ''} ${p.ApellidoPaterno || ''} ${p.ApellidoMaterno || ''}`.trim();
            const documentos = p.Documentos || {};
            
            contenido.innerHTML = `
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div><strong>DNI:</strong> ${p.DNI || '-'}</div>
                        <div><strong>Nombre:</strong> ${nombre}</div>
                        <div><strong>Carrera:</strong> ${p.Carrera || '-'}</div>
                        <div><strong>Universidad:</strong> ${p.Universidad || '-'}</div>
                        <div><strong>Área:</strong> ${p.NombreArea || p.Area || '-'}</div>
                        <div><strong>Email:</strong> ${p.Email || '-'}</div>
                        <div><strong>Teléfono:</strong> ${p.Telefono || '-'}</div>
                    </div>
                    <div class="mt-4">
                        <h4 class="font-semibold mb-2">Documentos:</h4>
                        <div class="grid grid-cols-2 gap-2">
                            <div>CV: ${documentos.CV ? '<i class="fas fa-check text-green-500"></i>' : '<i class="fas fa-times text-red-400"></i>'}</div>
                            <div>DNI: ${documentos.DNI ? '<i class="fas fa-check text-green-500"></i>' : '<i class="fas fa-times text-red-400"></i>'}</div>
                            <div>Carnet Vacunación: ${documentos.Carnet_Vacunacion ? '<i class="fas fa-check text-green-500"></i>' : '<i class="fas fa-times text-red-400"></i>'}</div>
                            <div>Carta Presentación: ${documentos.Carta_Presentacion ? '<i class="fas fa-check text-green-500"></i>' : '<i class="fas fa-minus text-slate-400"></i>'}</div>
                        </div>
                    </div>
                </div>
            `;

            modal.classList.remove('hidden');
            modal.style.display = 'flex';
        }

        abrirModalEnviarSolicitud(solicitudID) {
            console.log('📂 Abriendo modal de enviar solicitud con ID:', solicitudID);
            
            const hiddenInput = document.getElementById('solicitudEnvioID');
            const modal = document.getElementById('modalEnviarSolicitud');
            const areaDestino = document.getElementById('areaDestino');
            const mensajeSolicitud = document.getElementById('mensajeSolicitud');
            
            if (!solicitudID) {
                console.error('❌ No se proporcionó solicitudID');
                mostrarAlerta({
                    tipo: 'error',
                    titulo: 'Error',
                    mensaje: 'No se pudo identificar la solicitud'
                });
                return;
            }
            
            if (hiddenInput) {
                hiddenInput.value = solicitudID;
                console.log('✓ SolicitudID configurado:', hiddenInput.value);
            } else {
                console.error('❌ Campo solicitudEnvioID no encontrado');
            }
            
            // Resetear campos
            if (areaDestino) areaDestino.value = '';
            if (mensajeSolicitud) mensajeSolicitud.value = '';
            
            if (modal) {
                modal.classList.remove('hidden');
                modal.style.display = 'flex';
                console.log('✓ Modal abierto');
            } else {
                console.error('❌ Modal modalEnviarSolicitud no encontrado');
            }
        }

        cerrarModalEnviarSolicitud() {
            const modal = document.getElementById('modalEnviarSolicitud');
            if (modal) {
                modal.classList.add('hidden');
                modal.style.display = 'none';
            }
            
            // Resetear formulario
            const form = document.getElementById('formEnviarSolicitud');
            if (form) {
                form.reset();
            }
            
            // Limpiar campos específicos
            const solicitudEnvioID = document.getElementById('solicitudEnvioID');
            const areaDestino = document.getElementById('areaDestino');
            const mensajeSolicitud = document.getElementById('mensajeSolicitud');
            
            if (solicitudEnvioID) solicitudEnvioID.value = '';
            if (areaDestino) areaDestino.value = '';
            if (mensajeSolicitud) mensajeSolicitud.value = '';
            
            console.log('✓ Modal de enviar solicitud cerrado y limpiado');
        }

        abrirDialogCarta() {
            document.getElementById('numeroExpedienteCarta').value = '';
            document.getElementById('formatoDocumentoCarta').value = 'word';
            document.getElementById('mensajeEstadoCarta').classList.remove('visible');
            const dialog = document.getElementById('dialogCarta');
            if (dialog) {
                dialog.classList.remove('hidden');
                dialog.style.display = 'flex';
            }
        }

        cerrarDialogCarta() {
            const dialog = document.getElementById('dialogCarta');
            if (dialog) {
                dialog.classList.add('hidden');
                dialog.style.display = 'none';
            }
            const btnGenerar = document.getElementById('btnGenerarCarta');
            const mensajeEstado = document.getElementById('mensajeEstadoCarta');
            if (mensajeEstado) mensajeEstado.style.display = 'none';
            if (btnGenerar) {
                btnGenerar.disabled = false;
                btnGenerar.innerHTML = '<i class="fas fa-file-contract"></i> Generar Carta de Aceptación';
                btnGenerar.style.background = '';
            }
        }

        abrirModal(id) {
            var modal = document.getElementById(id);
            if (modal) {
                modal.className = modal.className.replace(/\bhidden\b/g, '').trim();
                modal.removeAttribute('style');
            }
        }

        cerrarModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.add('hidden');
                modal.removeAttribute('style');
            }
        }

        // ============ ACCIONES DE DOCUMENTOS ============
        
        verDocumento(base64) {
            const tipoMime = base64.startsWith('JVBER') ? 'application/pdf'
                            : base64.startsWith('/9j/') ? 'image/jpeg'
                            : base64.startsWith('iVBOR') ? 'image/png'
                            : 'application/octet-stream';
            
            const blob = this.b64toBlob(base64, tipoMime);
            const url = URL.createObjectURL(blob);
            window.open(url, '_blank');
        }

        async eliminarDocumentoModal(documentoID, tipo, practicanteID) {
            const confirmacion = await mostrarAlerta({
                tipo: 'warning',
                titulo: '¿Estás seguro?',
                mensaje: '¿Seguro que deseas eliminar este documento?',
                showCancelButton: true
            });
            
            if (!confirmacion.isConfirmed) return;
            
            try {
                const response = await api.eliminarDocumento(documentoID);
                
                if (response.success) {
                    mostrarAlerta({tipo: 'success', mensaje: 'Documento eliminado correctamente'});
                    
                    // Recargar preview en el modal
                    const previewDiv = document.getElementById(`preview_${tipo}`);
                    if (previewDiv) previewDiv.innerHTML = '';
                    
                    // Si está en la lista, recargar
                    const selectPracticanteDoc = document.getElementById('selectPracticanteDoc');
                    if (selectPracticanteDoc.value == practicanteID) {
                        const documentos = await api.obtenerDocumentosPorPracticante(practicanteID);
                        await this.renderDocumentos(documentos.data.data, this.state.solicitudIDActual);
                    }
                } else {
                    mostrarAlerta({tipo: 'error', titulo: 'Error', mensaje: response.message});
                }
            } catch (error) {
                mostrarAlerta({tipo: 'error', titulo: 'Error', mensaje: error.message || 'Error al eliminar documento'});
            }
        }

        async eliminarDocumento(documentoID, tipo) {
            const confirmacion = await mostrarAlerta({
                tipo: 'warning',
                titulo: '¿Estás seguro?',
                mensaje: '¿Seguro que deseas eliminar este documento?',
                showCancelButton: true
            });
            
            if (!confirmacion.isConfirmed) return;
            
            try {
                const response = await api.eliminarDocumento(documentoID);
                
                if (response.success) {
                    mostrarAlerta({tipo: 'success', mensaje: 'Documento eliminado correctamente'});
                    
                    // Recargar la lista
                    const selectPracticanteDoc = document.getElementById('selectPracticanteDoc');
                    const practicanteID = selectPracticanteDoc.value;
                    if (practicanteID) {
                        const documentos = await api.obtenerDocumentosPorPracticante(practicanteID);
                        await this.renderDocumentos(documentos.data.data, this.state.solicitudIDActual);
                    }
                } else {
                    mostrarAlerta({tipo: 'error', titulo: 'Error al eliminar', mensaje: response.message});
                }
            } catch (error) {
                mostrarAlerta({tipo: 'error', titulo: 'Error al eliminar documento', mensaje: error.message || 'Error desconocido'});
            }
        }

        // ============ GENERAR CARTA DE ACEPTACIÓN ============
        
        async generarCartaAceptacion(solicitudID) {
            const inputExpediente = document.getElementById('numeroExpedienteCarta');
            const inputDirector = document.getElementById('nombreDirectorCarta');
            const inputCargo = document.getElementById('cargoDirectorCarta');
            const selectFormato = document.getElementById('formatoDocumentoCarta');
            const btnGenerar = document.getElementById('btnGenerarCarta');
            const mensajeEstado = document.getElementById('mensajeEstadoCarta');

            inputExpediente.focus();

            const mostrarMensaje = (mensaje, tipo) => {
                mensajeEstado.style.display = 'block';
                mensajeEstado.textContent = mensaje;
                
                if (tipo === 'error') {
                    mensajeEstado.style.background = '#ffebee';
                    mensajeEstado.style.color = '#c62828';
                    mensajeEstado.style.border = '1px solid #ef5350';
                } else if (tipo === 'exito') {
                    mensajeEstado.style.background = '#e8f5e9';
                    mensajeEstado.style.color = '#2e7d32';
                    mensajeEstado.style.border = '1px solid #66bb6a';
                } else {
                    mensajeEstado.style.background = '#e3f2fd';
                    mensajeEstado.style.color = '#1565c0';
                    mensajeEstado.style.border = '1px solid #42a5f5';
                }
            };

            const numeroExpediente = inputExpediente.value.trim();
            const nombreDirector = inputDirector.value.trim().toUpperCase();
            const cargoDirector = inputCargo.value.trim().toUpperCase();
            const formato = selectFormato.value;

            // Validaciones
            if (!numeroExpediente) {
                mostrarMensaje('Por favor, ingrese el número de expediente', 'error');
                inputExpediente.focus();
                return;
            }

            const regexExpediente = /^\d{5,6}-\d{4}-\d{1,2}$/;
            if (!regexExpediente.test(numeroExpediente)) {
                mostrarMensaje('Formato de expediente inválido. Use: XXXXX-YYYY-X o XXXXXX-YYYY-X', 'error');
                inputExpediente.focus();
                return;
            }

            if (!nombreDirector) {
                mostrarMensaje('Por favor, ingrese el nombre del director', 'error');
                inputDirector.focus();
                return;
            }

            if (!cargoDirector) {
                mostrarMensaje('Por favor, ingrese el cargo del director', 'error');
                inputCargo.focus();
                return;
            }

            try {
                btnGenerar.disabled = true;
                btnGenerar.textContent = 'Generando...';
                btnGenerar.style.background = '#999';
                mostrarMensaje('Generando carta de aceptación...', 'info');

                const resultado = await api.generarCartaAceptacion(
                    solicitudID,
                    numeroExpediente,
                    formato,
                    nombreDirector,
                    cargoDirector
                );

                if (resultado.success) {
                    mostrarMensaje('Carta generada exitosamente', 'exito');
                
                    if (!resultado.data.archivo || !resultado.data.archivo.url) {
                        throw new Error('El archivo de la carta no está disponible en el servidor.');
                    }

                    const link = document.createElement('a');
                    link.href = resultado.data.archivo.url;
                    link.download = resultado.data.archivo.nombre;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    setTimeout(() => {
                        this.cerrarDialogCarta();
                        
                        if (typeof mostrarNotificacion === 'function') {
                            mostrarNotificacion('Carta descargada correctamente', 'success');
                        }
                    }, 2000);
                } else {
                    console.error('❌ Error en resultado:', resultado);
                    mostrarMensaje('❌ ' + resultado.message, 'error');
                    btnGenerar.disabled = false;
                    btnGenerar.textContent = 'Generar Carta';
                    btnGenerar.style.background = '#4CAF50';
                }

            } catch (error) {
                console.error('💥 Error al generar carta:', error);
                
                let mensajeError = error.message || 'Error desconocido';
                
                if (error.response) {
                    console.error('Response data:', error.response);
                    mensajeError = error.response.message || mensajeError;
                }
                
                mostrarMensaje('❌ Error al generar la carta: ' + mensajeError, 'error');
                btnGenerar.disabled = false;
                btnGenerar.textContent = 'Generar Carta';
                btnGenerar.style.background = '#4CAF50';
            }
        }

        // ============ UTILIDADES ============
        
        b64toBlob(base64, type) {
            const byteCharacters = atob(base64);
            const byteNumbers = Array.from(byteCharacters, c => c.charCodeAt(0));
            const byteArray = new Uint8Array(byteNumbers);
            return new Blob([byteArray], { type });
        }

        // ============ API PÚBLICA ============
        
        async recargar() {
            if (this.initialized) {
                await this.cargarPracticantes();
                await this.cargarAreas();
            }
        }

        obtenerSolicitudActual() {
            return this.state.solicitudIDActual;
        }

        // ============ LIMPIEZA ============
        
        async destroy() {

            try {
                // Limpiar event listeners
                this.state.eventListeners.forEach(({ element, event, handler, options }) => {
                    if (element) {
                        element.removeEventListener(event, handler, options);
                    }
                });
                this.state.eventListeners = [];

                // Limpiar estado
                this.state.solicitudIDActual = null;
                this.state.enviandoSolicitud = false;
                this.state.practicantesCache = null;
                this.state.areasCache = null;

                // Cerrar modales si están abiertos
                this.cerrarModal('modalSubirDocumento');
                this.cerrarModal('modalEnviarSolicitud');
                
                const dialogCarta = document.getElementById('dialogCarta');
                if (dialogCarta && dialogCarta.classList.contains('active')) {
                    this.cerrarDialogCarta();
                }

                // Limpiar selects
                const selectPracticanteDoc = document.getElementById('selectPracticanteDoc');
                const selectPracticanteModal = document.getElementById('practicanteDocumento');
                
                if (selectPracticanteDoc) {
                    selectPracticanteDoc.innerHTML = '<option value="">Seleccionar practicante...</option>';
                }
                if (selectPracticanteModal) {
                    selectPracticanteModal.innerHTML = '<option value="">Seleccionar practicante...</option>';
                }

                // Limpiar lista de documentos
                const listaDocumentos = document.getElementById('listaDocumentos');
                if (listaDocumentos) {
                    listaDocumentos.innerHTML = '<p>Seleccione un practicante...</p>';
                }

                // Marcar como no inicializado
                this.initialized = false;

            } catch (error) {
                console.error('❌ Error al limpiar módulo Documentos:', error);
            }
        }
    }

    // ==================== REGISTRO DEL MÓDULO ====================
    
    const moduleDefinition = {
        async init() {
            const instance = new DocumentosModule();
            await instance.init();
            
            // Exponer instancia globalmente para compatibilidad
            window.documentosModule = instance;
            
            return instance;
        },
        
        async destroy(instance) {
            if (instance && instance.destroy) {
                await instance.destroy();
                delete window.documentosModule;
            }
        }
    };

    if (window.moduleManager) {
        window.moduleManager.register(MODULE_NAME, moduleDefinition);
    } else {
        console.error('❌ ModuleManager no está disponible para módulo Documentos');
    }

})();