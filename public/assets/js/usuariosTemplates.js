/**
 * usuariosTemplates.js - Templates y utilidades de renderizado para el módulo de Usuarios
 * Centraliza toda la generación de HTML para mantener separación MVC
 */

const usuariosTemplates = {
    /**
     * Genera una fila de usuario para la tabla
     */
    usuarioRow: (usuario) => {
        const estadoBadge = parseInt(usuario.Activo)
            ? '<span class="badge badge-success"><i class="fas fa-check"></i> Activo</span>'
            : '<span class="badge badge-danger"><i class="fas fa-times"></i> Inactivo</span>';

        const nombreCompleto = `${usuario.Nombres} ${usuario.ApellidoPaterno} ${usuario.ApellidoMaterno}`;
        const fechaRegistro = usuario.FechaRegistro
            ? new Date(usuario.FechaRegistro).toLocaleDateString('es-PE')
            : '-';

        return `
            <tr data-usuario-id="${usuario.UsuarioID}">
                <td><strong>${escapeHtml(usuario.NombreUsuario)}</strong></td>
                <td>${escapeHtml(nombreCompleto)}</td>
                <td>${escapeHtml(usuario.DNI)}</td>
                <td>${escapeHtml(usuario.NombreCargo || '-')}</td>
                <td>${escapeHtml(usuario.NombreArea || '-')}</td>
                <td>${escapeHtml(fechaRegistro)}</td>
                <td>${estadoBadge}</td>
                <td>
                    <div class="btn-group">
                        <button onclick="usuariosModule.verUsuario(${usuario.UsuarioID})" 
                                class="btn-view" 
                                title="Ver detalles"
                                type="button">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button onclick="usuariosModule.editarUsuario(${usuario.UsuarioID})" 
                                class="btn-edit" 
                                title="Editar"
                                type="button">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="usuariosModule.cambiarPasswordUsuario(${usuario.UsuarioID})" 
                                class="btn-warning btn-sm" 
                                title="Cambiar contraseña"
                                type="button">
                            <i class="fas fa-key"></i>
                        </button>
                        <button onclick="usuariosModule.confirmarEliminarUsuario(${usuario.UsuarioID})" 
                                class="btn-delete" 
                                title="Eliminar"
                                type="button">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    },

    /**
     * Genera HTML para estado vacío
     */
    emptyState: (mensaje = 'No hay usuarios registrados') => {
        return `
            <tr>
                <td colspan="8" class="text-center">
                    <div class="empty-state">
                        <i class="fas fa-users empty-state-icon"></i>
                        <p class="empty-state-text">${escapeHtml(mensaje)}</p>
                    </div>
                </td>
            </tr>
        `;
    },

    /**
     * Genera HTML para estado de error
     */
    errorState: (mensaje = 'Error al cargar usuarios') => {
        return `
            <tr>
                <td colspan="8" class="text-center">
                    <div class="empty-state">
                        <i class="fas fa-exclamation-triangle empty-state-icon" style="color: #ef4444;"></i>
                        <p class="empty-state-text">${escapeHtml(mensaje)}</p>
                        <button onclick="usuariosModule.cargarUsuarios()" class="btn-primary" style="margin-top: 1rem;">
                            <i class="fas fa-sync"></i> Reintentar
                        </button>
                    </div>
                </td>
            </tr>
        `;
    },

    /**
     * Genera HTML para el modal de información del usuario
     */
    usuarioInfo: (usuario) => {
        const nombreCompleto = `${usuario.Nombres} ${usuario.ApellidoPaterno} ${usuario.ApellidoMaterno}`;
        const fechaRegistro = new Date(usuario.FechaRegistro).toLocaleDateString('es-PE');
        const estadoTexto = parseInt(usuario.Activo) 
            ? '<span style="color: #10b981;"><i class="fas fa-check-circle"></i> Activo</span>'
            : '<span style="color: #ef4444;"><i class="fas fa-times-circle"></i> Inactivo</span>';

        return `
            <div style="text-align: left; padding: 1rem;">
                <div style="margin-bottom: 1rem; display: grid; grid-template-columns: 150px 1fr; gap: 1rem;">
                    <strong><i class="fas fa-id-badge text-blue-500"></i> ID:</strong>
                    <span>${usuario.UsuarioID}</span>
                    
                    <strong><i class="fas fa-user text-purple-500"></i> Usuario:</strong>
                    <span>${escapeHtml(usuario.NombreUsuario)}</span>
                    
                    <strong><i class="fas fa-id-card text-indigo-500"></i> Nombre Completo:</strong>
                    <span>${escapeHtml(nombreCompleto)}</span>
                    
                    <strong><i class="fas fa-document-id text-cyan-500"></i> DNI:</strong>
                    <span>${escapeHtml(usuario.DNI)}</span>
                    
                    <strong><i class="fas fa-user-tag text-pink-500"></i> Cargo:</strong>
                    <span>${escapeHtml(usuario.NombreCargo || '-')}</span>
                    
                    <strong><i class="fas fa-building text-green-500"></i> Área:</strong>
                    <span>${escapeHtml(usuario.NombreArea || '-')}</span>
                    
                    <strong><i class="fas fa-calendar text-yellow-500"></i> Fecha Registro:</strong>
                    <span>${fechaRegistro}</span>
                    
                    <strong><i class="fas fa-toggle-on text-red-500"></i> Estado:</strong>
                    <span>${estadoTexto}</span>
                </div>
            </div>
        `;
    }
};

/**
 * Función auxiliar para escapear HTML y prevenir XSS
 */
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
