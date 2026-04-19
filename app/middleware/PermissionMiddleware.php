<?php

namespace App\Middleware;

use App\Core\Request;
use App\Security\Authorization;

/**
 * Middleware de autorización por permiso.
 * Se usa en rutas que requieren un permiso específico:
 *
 *   $router->get('/api/usuarios', 'UsuarioController@listar', [
 *       'permission' => 'usuarios.leer'
 *   ]);
 *
 * El router debe pasar el atributo 'permission' al Request antes de ejecutar
 * este middleware (igual que hace con 'skip_csrf').
 */
class PermissionMiddleware
{
    private string $permission;

    public function __construct(string $permission)
    {
        $this->permission = $permission;
    }

    public function handle(Request $request): bool
    {
        if (!Authorization::isAuthenticated()) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No autenticado']);
            return false;
        }

        if (!Authorization::hasPermission($this->permission)) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'No tienes permiso para realizar esta acción',
            ]);
            return false;
        }

        return true;
    }
}
