<?php
/**
 * Componente: Fila de Usuario
 * Renderiza una fila de tabla de usuario con acciones
 * 
 * @param array $usuario Datos del usuario
 * @param callable $mostrarBadgeEstado Función para mostrar badge de estado
 */
function render_usuario_row($usuario) {
    $estadoBadge = (int)$usuario['Activo'] 
        ? '<span class="badge badge-success"><i class="fas fa-check"></i> Activo</span>'
        : '<span class="badge badge-danger"><i class="fas fa-times"></i> Inactivo</span>';
    
    $nombreCompleto = $usuario['Nombres'] . ' ' . $usuario['ApellidoPaterno'] . ' ' . $usuario['ApellidoMaterno'];
    $fechaRegistro = $usuario['FechaRegistro'] ? date('d/m/Y', strtotime($usuario['FechaRegistro'])) : '-';
    ?>
    <tr data-usuario-id="<?= htmlspecialchars($usuario['UsuarioID']) ?>">
        <td><strong><?= htmlspecialchars($usuario['NombreUsuario']) ?></strong></td>
        <td><?= htmlspecialchars($nombreCompleto) ?></td>
        <td><?= htmlspecialchars($usuario['DNI']) ?></td>
        <td><?= htmlspecialchars($usuario['NombreCargo'] ?? '-') ?></td>
        <td><?= htmlspecialchars($usuario['NombreArea'] ?? '-') ?></td>
        <td><?= htmlspecialchars($fechaRegistro) ?></td>
        <td><?= $estadoBadge ?></td>
        <td>
            <div class="btn-group">
                <button onclick="usuariosModule.verUsuario(<?= $usuario['UsuarioID'] ?>)" 
                        class="btn-view" 
                        title="Ver detalles"
                        type="button">
                    <i class="fas fa-eye"></i>
                </button>
                <button onclick="usuariosModule.editarUsuario(<?= $usuario['UsuarioID'] ?>)" 
                        class="btn-edit" 
                        title="Editar"
                        type="button">
                    <i class="fas fa-edit"></i>
                </button>
                <button onclick="usuariosModule.cambiarPasswordUsuario(<?= $usuario['UsuarioID'] ?>)" 
                        class="btn-warning btn-sm" 
                        title="Cambiar contraseña"
                        type="button">
                    <i class="fas fa-key"></i>
                </button>
                <button onclick="usuariosModule.confirmarEliminarUsuario(<?= $usuario['UsuarioID'] ?>)" 
                        class="btn-delete" 
                        title="Eliminar"
                        type="button">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </td>
    </tr>
    <?php
}

/**
 * Renderiza una tabla vacía con mensaje
 */
function render_usuario_empty_state($mensaje = 'No hay usuarios registrados') {
    ?>
    <tr>
        <td colspan="8" class="text-center">
            <div class="empty-state">
                <i class="fas fa-users empty-state-icon"></i>
                <p class="empty-state-text"><?= htmlspecialchars($mensaje) ?></p>
            </div>
        </td>
    </tr>
    <?php
}

/**
 * Renderiza un estado de error en la tabla
 */
function render_usuario_error_state($mensaje = 'Error al cargar usuarios') {
    ?>
    <tr>
        <td colspan="8" class="text-center">
            <div class="empty-state">
                <i class="fas fa-exclamation-triangle empty-state-icon" style="color: #ef4444;"></i>
                <p class="empty-state-text"><?= htmlspecialchars($mensaje) ?></p>
                <button onclick="usuariosModule.cargarUsuarios()" class="btn-primary" style="margin-top: 1rem;">
                    <i class="fas fa-sync"></i> Reintentar
                </button>
            </div>
        </td>
    </tr>
    <?php
}
