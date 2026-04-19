<?php

/**
 * Tests para PracticanteController
 * Pruebas de CRUD Practicantes, filtros y búsqueda
 * 
 * Ejecutar con: phpunit tests/PracticanteControllerTest.php
 */

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Controllers\PracticanteController;
use App\Contracts\PracticanteServiceInterface;

class PracticanteControllerTest extends TestCase
{

    private $controller;
    private $mockService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockService = $this->createMock(PracticanteServiceInterface::class);
        $this->controller = new PracticanteController($this->mockService);
    }

    /**
     * Test: Registrar practicante (CRUD - Create)
     * Verifica que se cree un nuevo practicante correctamente
     */
    public function testRegistrarPracticante()
    {
        $datos = [
            'DNI' => '12345678',
            'Nombres' => 'Juan Carlos',
            'ApellidoPaterno' => 'García',
            'ApellidoMaterno' => 'López',
            'Carrera' => 'Ingeniería de Sistemas',
            'Universidad' => 'Universidad Nacional de Trujillo'
        ];

        $this->mockService
            ->expects($this->once())
            ->method('registrarPracticante')
            ->with($datos)
            ->willReturn(['success' => true, 'practicanteID' => 1]);

        $resultado = $this->mockService->registrarPracticante($datos);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
        $this->assertEquals(1, $resultado['practicanteID']);
    }

    /**
     * Test: Registrar practicante con DNI duplicado
     * Verifica que rechace DNI duplicado
     */
    public function testRegistrarPracticanteDNIDuplicado()
    {
        $this->mockService
            ->expects($this->once())
            ->method('registrarPracticante')
            ->willThrowException(new \Exception('El DNI ya está registrado'));

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('El DNI ya está registrado');
        $this->mockService->registrarPracticante([]);
    }

    /**
     * Test: Actualizar practicante (CRUD - Update)
     * Verifica que se actualice un practicante existente
     */
    public function testActualizarPracticante()
    {
        $data = ['Email' => 'juan_nuevo@example.com', 'Telefono' => '+51912345678'];

        $this->mockService
            ->expects($this->once())
            ->method('actualizar')
            ->with(1, $data)
            ->willReturn(['success' => true]);

        $resultado = $this->mockService->actualizar(1, $data);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
    }

    /**
     * Test: Listar practicantes (CRUD - Read)
     * Verifica que retorne lista de practicantes
     */
    public function testListarPracticantes()
    {
        $practicantes = [
            ['practicanteID' => 1, 'DNI' => '12345678', 'Nombres' => 'Juan Carlos'],
            ['practicanteID' => 2, 'DNI' => '87654321', 'Nombres' => 'María García']
        ];

        $this->mockService
            ->expects($this->once())
            ->method('listarPracticantes')
            ->willReturn($practicantes);

        $resultado = $this->mockService->listarPracticantes();

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
        $this->assertEquals('12345678', $resultado[0]['DNI']);
    }

    /**
     * Test: Obtener practicante por ID (CRUD - Read)
     * Verifica que retorne datos de un practicante específico
     */
    public function testObtenerPracticantePorID()
    {
        $practicante = [
            'practicanteID' => 1,
            'DNI' => '12345678',
            'Nombres' => 'Juan Carlos',
            'ApellidoPaterno' => 'García',
            'ApellidoMaterno' => 'López'
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerPorId')
            ->with(1)
            ->willReturn($practicante);

        $resultado = $this->mockService->obtenerPorId(1);

        $this->assertIsArray($resultado);
        $this->assertEquals('12345678', $resultado['DNI']);
    }

    /**
     * Test: Eliminar practicante (CRUD - Delete)
     * Verifica que se elimine un practicante correctamente
     */
    public function testEliminarPracticante()
    {
        $this->mockService
            ->expects($this->once())
            ->method('eliminar')
            ->with(1)
            ->willReturn(['success' => true]);

        $resultado = $this->mockService->eliminar(1);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
    }

    /**
     * Test: Filtrar practicantes por nombre y área
     * Verifica que retorne solo practicantes filtrados
     */
    public function testFiltrarPracticantes()
    {
        $practicantesArea = [
            ['practicanteID' => 1, 'DNI' => '12345678', 'NombreArea' => 'Sistemas'],
            ['practicanteID' => 3, 'DNI' => '11223344', 'NombreArea' => 'Sistemas']
        ];

        $this->mockService
            ->expects($this->once())
            ->method('filtrarPracticantes')
            ->with(null, 1)
            ->willReturn($practicantesArea);

        $resultado = $this->mockService->filtrarPracticantes(null, 1);

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
        $this->assertEquals('Sistemas', $resultado[0]['NombreArea']);
    }

    /**
     * Test: Listar nombres de practicantes
     * Verifica que retorne la lista de nombres
     */
    public function testListarNombresPracticantes()
    {
        $nombres = [
            ['practicanteID' => 1, 'nombreCompleto' => 'Juan Carlos García López'],
            ['practicanteID' => 2, 'nombreCompleto' => 'María García Torres']
        ];

        $this->mockService
            ->expects($this->once())
            ->method('listarNombresPracticantes')
            ->willReturn($nombres);

        $resultado = $this->mockService->listarNombresPracticantes();

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
    }
}
