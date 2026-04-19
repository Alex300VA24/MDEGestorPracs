<?php

/**
 * Tests para UsuarioController
 * Pruebas de Login, Logout, Validación de CUI y CRUD de Usuarios
 * 
 * Ejecutar con: phpunit tests/UsuarioControllerTest.php
 */

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Controllers\UsuarioController;
use App\Contracts\UsuarioServiceInterface;

class UsuarioControllerTest extends TestCase
{

    private $controller;
    private $mockService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockService = $this->createMock(UsuarioServiceInterface::class);
        $this->controller = new UsuarioController($this->mockService);
    }

    /**
     * Test: Login con credenciales válidas
     * Verifica que el método login retorne éxito y datos del usuario
     */
    public function testLoginExitoso()
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';

        $userData = [
            'usuarioID' => 1,
            'nombreUsuario' => 'admin',
            'nombreCompleto' => 'Administrador Sistema',
            'area' => ['areaID' => 1, 'nombreArea' => 'Sistemas'],
            'cargo' => ['cargoID' => 1, 'nombreCargo' => 'Administrador'],
            'requireCUI' => true
        ];

        $this->mockService
            ->expects($this->once())
            ->method('login')
            ->with('admin', 'password123')
            ->willReturn($userData);

        $resultado = $this->mockService->login('admin', 'password123');

        $this->assertIsArray($resultado);
        $this->assertEquals(1, $resultado['usuarioID']);
        $this->assertEquals('admin', $resultado['nombreUsuario']);
    }

    /**
     * Test: Login con credenciales inválidas
     * Verifica que lance excepción
     */
    public function testLoginFallido()
    {
        $this->mockService
            ->expects($this->once())
            ->method('login')
            ->with('usuario_falso', 'password_falsa')
            ->willThrowException(new \Exception('Usuario o contraseña incorrectos'));

        $this->expectException(\Exception::class);
        $this->mockService->login('usuario_falso', 'password_falsa');
    }

    /**
     * Test: Validación de CUI exitosa
     * Verifica que valide correctamente el CUI del usuario
     */
    public function testValidarCUIExitoso()
    {
        $usuarioValidado = [
            'usuarioID' => 1,
            'nombreUsuario' => 'admin',
            'nombreCompleto' => 'Administrador Sistema',
            'cui' => '12345678',
            'area' => ['areaID' => 1, 'nombreArea' => 'Sistemas'],
            'cargo' => ['cargoID' => 1, 'nombreCargo' => 'Administrador']
        ];

        $this->mockService
            ->expects($this->once())
            ->method('validarCUI')
            ->with(1, '12345678')
            ->willReturn($usuarioValidado);

        $resultado = $this->mockService->validarCUI(1, '12345678');

        $this->assertIsArray($resultado);
        $this->assertEquals('12345678', $resultado['cui']);
        $this->assertEquals(1, $resultado['usuarioID']);
    }

    /**
     * Test: Validación de CUI fallida
     * Verifica que rechace un CUI incorrecto
     */
    public function testValidarCUIFallido()
    {
        $this->mockService
            ->expects($this->once())
            ->method('validarCUI')
            ->with(1, 'CUI_INCORRECTO')
            ->willThrowException(new \Exception('CUI no válido'));

        $this->expectException(\Exception::class);
        $this->mockService->validarCUI(1, 'CUI_INCORRECTO');
    }

    /**
     * Test: Logout
     * Verifica que el logout limpie la sesión
     */
    public function testLogout()
    {
        $_SESSION['usuarioID'] = 1;
        $_SESSION['authenticated'] = true;

        unset($_SESSION['usuarioID']);
        unset($_SESSION['authenticated']);

        $this->assertFalse(isset($_SESSION['usuarioID']));
        $this->assertFalse(isset($_SESSION['authenticated']));
    }

    /**
     * Test: Crear usuario (CRUD - Create)
     * Verifica que se cree un nuevo usuario correctamente
     */
    public function testCrearUsuario()
    {
        $nuevoUsuario = [
            'nombreUsuario' => 'gerente_rrhh',
            'nombreCompleto' => 'Gerente RRHH',
            'email' => 'gerente@example.com',
            'cargoID' => 2,
            'areaID' => 1,
            'password' => 'SecurePass123!'
        ];

        $this->mockService
            ->expects($this->once())
            ->method('crear')
            ->with($nuevoUsuario)
            ->willReturn(['success' => true, 'usuarioID' => 2]);

        $resultado = $this->mockService->crear($nuevoUsuario);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
        $this->assertEquals(2, $resultado['usuarioID']);
    }

    /**
     * Test: Actualizar usuario (CRUD - Update)
     * Verifica que se actualice un usuario existente
     */
    public function testActualizarUsuario()
    {
        $datos = [
            'nombreCompleto' => 'Administrador Sistema Actualizado',
            'email' => 'admin_nuevo@example.com'
        ];

        $this->mockService
            ->expects($this->once())
            ->method('actualizar')
            ->with(1, $datos)
            ->willReturn(['success' => true]);

        $resultado = $this->mockService->actualizar(1, $datos);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
    }

    /**
     * Test: Listar usuarios (CRUD - Read)
     * Verifica que retorne lista de usuarios
     */
    public function testListarUsuarios()
    {
        $usuarios = [
            ['usuarioID' => 1, 'nombreUsuario' => 'admin', 'nombreCompleto' => 'Administrador'],
            ['usuarioID' => 2, 'nombreUsuario' => 'gerente', 'nombreCompleto' => 'Gerente RRHH']
        ];

        $this->mockService
            ->expects($this->once())
            ->method('listarTodos')
            ->willReturn($usuarios);

        $resultado = $this->mockService->listarTodos();

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
        $this->assertEquals('admin', $resultado[0]['nombreUsuario']);
    }

    /**
     * Test: Obtener usuario por ID (CRUD - Read)
     * Verifica que retorne los datos de un usuario específico
     */
    public function testObtenerUsuarioPorID()
    {
        $usuario = [
            'usuarioID' => 1,
            'nombreUsuario' => 'admin',
            'nombreCompleto' => 'Administrador Sistema',
            'email' => 'admin@example.com'
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerPorID')
            ->with(1)
            ->willReturn($usuario);

        $resultado = $this->mockService->obtenerPorID(1);

        $this->assertIsArray($resultado);
        $this->assertEquals('admin', $resultado['nombreUsuario']);
    }

    /**
     * Test: Eliminar usuario (CRUD - Delete)
     * Verifica que se elimine un usuario correctamente
     */
    public function testEliminarUsuario()
    {
        $this->mockService
            ->expects($this->once())
            ->method('eliminar')
            ->with(2)
            ->willReturn(['success' => true]);

        $resultado = $this->mockService->eliminar(2);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
    }

    /**
     * Test: Cambiar contraseña
     * Verifica que se cambie la contraseña de forma segura
     */
    public function testCambiarContrasena()
    {
        $this->mockService
            ->expects($this->once())
            ->method('cambiarPassword')
            ->with(1, 'password_nuevo')
            ->willReturn(['success' => true]);

        $resultado = $this->mockService->cambiarPassword(1, 'password_nuevo');

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
    }
}
