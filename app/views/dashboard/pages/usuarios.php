<div class="max-w-7xl mx-auto">
    
    <div class="gradient-border p-8 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-pink-400/10 to-rose-400/10 rounded-full blur-3xl -mr-32 -mt-32 pointer-events-none"></div>
        
        <div class="relative z-10">
            <h1 class="text-3xl lg:text-4xl font-bold text-gradient mb-2">
                <i class="fas fa-users-cog text-pink-500 mr-2"></i>Gestión de Usuarios
            </h1>
            <p class="text-slate-500 text-lg">Administrar usuarios y permisos del sistema</p>
        </div>
    </div>

    <div class="flex gap-3 mb-6">
        <button class="btn-primary" id="btnNuevoUsuario">
            <i class="fas fa-user-plus"></i> Nuevo Usuario
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="stat-card group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl -mr-8 -mt-8 transition-all group-hover:bg-blue-500/20"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30 flex-shrink-0">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800" id="totalUsuarios">0</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Usuarios</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl -mr-8 -mt-8 transition-all group-hover:bg-emerald-500/20"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/30 flex-shrink-0">
                    <i class="fas fa-user-check text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800" id="usuariosActivos">0</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Usuarios Activos</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-red-500/10 rounded-full blur-2xl -mr-8 -mt-8 transition-all group-hover:bg-red-500/20"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center shadow-lg shadow-red-500/30 flex-shrink-0">
                    <i class="fas fa-user-times text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800" id="usuariosInactivos">0</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Usuarios Inactivos</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card group">
            <div class="absolute top-0 right-0 w-24 h-24 bg-amber-500/10 rounded-full blur-2xl -mr-8 -mt-8 transition-all group-hover:bg-amber-500/20"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center shadow-lg shadow-amber-500/30 flex-shrink-0">
                    <i class="fas fa-user-tie text-white text-xl"></i>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-800" id="gerentesArea">0</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Gerentes de Área</p>
                </div>
            </div>
        </div>
    </div>

    <div class="content-card mb-6">
        <h3 class="card-title">
            <i class="fas fa-filter text-cyan-500"></i> Filtros
        </h3>
        <div class="filter-row">
            <div class="filter-group">
                <label class="form-label" for="filtroUsuario">Buscar:</label>
                <input type="text" id="filtroUsuario" class="form-input" placeholder="Nombre o usuario..." autocomplete="off">
            </div>
            <div class="filter-group">
                <label class="form-label" for="filtroRol">Cargo:</label>
                <select id="filtroRol" class="form-input">
                    <option value="">Todos los roles</option>
                    <option value="gerente_rrhh">Gerente RRHH</option>
                    <option value="gerente_area">Gerente de Área</option>
                    <option value="usuario_area">Usuario de Área</option>
                </select>
            </div>
            <div class="filter-group">
                <label class="form-label" for="filtroAreaUsuario">Área:</label>
                <select id="filtroAreaUsuario" class="form-input">
                    <option value="">Todas las áreas</option>
                </select>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="flex justify-between items-center mb-4">
            <h3 class="card-title mb-0 border-0 pb-0">
                <i class="fas fa-list text-indigo-500"></i> Lista de Usuarios
            </h3>
            <span class="badge-info" id="totalRegistrosUsuarios">0 usuarios</span>
        </div>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Nombre Completo</th>
                        <th>CUI</th>
                        <th>Cargo</th>
                        <th>Área</th>
                        <th>Fecha Registro</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaUsuariosBody">
                    <tr>
                        <td colspan="8" class="text-center py-8 text-slate-400">
                            <i class="fas fa-spinner fa-spin text-2xl mb-2 block"></i>
                            Cargando usuarios...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="pagination-container" id="paginacionUsuarios">
            <div class="pagination-info" id="infoPaginacionUsuarios"></div>
            <div class="pagination-controls" id="controlesPaginacionUsuarios"></div>
        </div>
    </div>
</div>

<div id="modalUsuario" class="modal-overlay hidden">
    <div class="modal-content max-w-2xl">
        <div class="bg-gradient-to-r from-pink-500 to-rose-500 p-5 rounded-t-2xl flex justify-between items-center">
            <h3 class="text-white text-lg font-bold flex items-center gap-2" id="tituloUsuarioModal">
                <i class="fas fa-user-plus"></i> Nuevo Usuario
            </h3>
            <button class="text-white/80 hover:text-white text-2xl leading-none transition-colors" id="btnCerrarModalUsuario">&times;</button>
        </div>
        
        <div class="p-6">
            <form id="formUsuario">
                <input type="hidden" id="usuarioID" name="usuarioID">

                <h4 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                    <i class="fas fa-key text-blue-500"></i> Datos de Acceso
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="form-group">
                        <label class="form-label" for="nombreUsuario">Nombre de Usuario:</label>
                        <input type="text" id="nombreUsuario" name="usuario" class="form-input" placeholder="Ej: jperez" autocomplete="off" required>
                        <small class="text-slate-400 text-xs">Solo letras minúsculas y números, sin espacios</small>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password">Contraseña: <span id="passwordLabel">*</span></label>
                        <input type="password" id="password" name="password" class="form-input" placeholder="••••••••">
                        <small class="text-slate-400 text-xs">Mínimo 8 caracteres</small>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="confirmarPassword">Confirmar Contraseña: <span id="confirmarPasswordLabel">*</span></label>
                        <input type="password" id="confirmarPassword" name="confirmarPassword" class="form-input" placeholder="••••••••">
                    </div>
                </div>

                <h4 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                    <i class="fas fa-id-card text-purple-500"></i> Datos Personales
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="form-group md:col-span-2">
                        <label class="form-label" for="nombreCompleto">Nombre Completo:</label>
                        <input type="text" id="nombreCompleto" name="nombreCompleto" class="form-input" placeholder="Ej: Juan Carlos Pérez García" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="cuiUsuario">Documento de Identidad (DNI):</label>
                        <input type="text" id="cuiUsuario" name="cui" class="form-input" placeholder="9 dígitos del DNI" maxlength="9" required>
                    </div>
                </div>

                <h4 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                    <i class="fas fa-user-shield text-emerald-500"></i> Permisos y Asignación
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="form-group">
                        <label class="form-label" for="rolUsuario">Rol del Usuario:</label>
                        <select id="rolUsuario" name="rol" class="form-input" required>
                            <option value="">-- Seleccionar rol --</option>
                            <option value="gerente_rrhh">Gerente RRHH</option>
                            <option value="gerente_area">Gerente de Área</option>
                            <option value="usuario_area">Usuario de Área</option>
                            <option value="gerente_sistemas">Gerente de Sistemas</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="areaUsuario">Área:</label>
                        <select id="areaUsuario" name="areaID" class="form-input" required>
                            <option value="">-- Seleccionar área --</option>
                        </select>
                    </div>
                </div>
                
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl mb-6">
                    <strong class="text-blue-800 text-sm">Descripción de Roles:</strong>
                    <ul class="text-blue-700 text-sm mt-2 space-y-1">
                        <li>• <strong>Gerente RRHH:</strong> Acceso total al sistema</li>
                        <li>• <strong>Gerente de Área:</strong> Gestiona practicantes de su área</li>
                        <li>• <strong>Usuario de Área:</strong> Registra asistencias y consulta información</li>
                    </ul>
                </div>

                <div class="form-group mb-6" id="estadoUsuarioGroup">
                    <label class="form-label" for="estadoUsuario">Estado:</label>
                    <select id="estadoUsuario" name="estado" class="form-input">
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                </div>

                <div class="flex gap-3">
                    <button type="button" class="btn-secondary flex-1" id="btnCancelarUsuario">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="submit" class="btn-success flex-1">
                        <i class="fas fa-save"></i> Guardar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modalCambiarPassword" class="modal-overlay hidden">
    <div class="modal-content max-w-md">
        <div class="bg-gradient-to-r from-amber-500 to-orange-500 p-5 rounded-t-2xl flex justify-between items-center">
            <h3 class="text-white text-lg font-bold flex items-center gap-2">
                <i class="fas fa-key"></i> Cambiar Contraseña
            </h3>
            <button class="text-white/80 hover:text-white text-2xl leading-none transition-colors" id="btnCerrarModalPassword">&times;</button>
        </div>
        
        <div class="p-6">
            <form id="formCambiarPassword">
                <input type="hidden" id="passwordUsuarioID">
                
                <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl mb-4 flex items-start gap-3">
                    <i class="fas fa-exclamation-triangle text-amber-500 mt-0.5"></i>
                    <div>
                        <strong class="text-amber-800">Atención:</strong>
                        <p class="text-amber-700 text-sm">Esta acción cambiará la contraseña del usuario seleccionado.</p>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label class="form-label">Usuario:</label>
                    <input type="text" id="passwordNombreUsuario" class="form-input" readonly>
                </div>

                <div class="form-group mb-4">
                    <label class="form-label" for="nuevaPassword">Nueva Contraseña:</label>
                    <input type="password" id="nuevaPassword" class="form-input" placeholder="••••••••" required>
                </div>

                <div class="form-group mb-6">
                    <label class="form-label" for="confirmarNuevaPassword">Confirmar Nueva Contraseña:</label>
                    <input type="password" id="confirmarNuevaPassword" class="form-input" placeholder="••••••••" required>
                </div>

                <div class="flex gap-3">
                    <button type="button" class="btn-secondary flex-1" id="btnCancelarPassword">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="submit" class="btn-primary flex-1">
                        <i class="fas fa-key"></i> Cambiar Contraseña
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
