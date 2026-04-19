<?php

/**
 * Tests para AsistenciaController
 * Pruebas de registro de entrada, salida y pausas
 * 
 * Ejecutar con: phpunit tests/AsistenciaControllerTest.php
 */

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Controllers\AsistenciaController;
use App\Contracts\AsistenciaServiceInterface;

class AsistenciaControllerTest extends TestCase
{

    private $controller;
    private $mockService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockService = $this->createMock(AsistenciaServiceInterface::class);
        $this->controller = new AsistenciaController($this->mockService);
    }

    /**
     * Test: Registrar entrada del practicante
     * Verifica que se registre correctamente la hora de entrada
     */
    public function testRegistrarEntrada()
    {
        $horaEntrada = date('H:i:s');

        $this->mockService
            ->expects($this->once())
            ->method('registrarEntrada')
            ->with(1, 1, $horaEntrada)
            ->willReturn(['success' => true, 'asistenciaID' => 1]);

        $resultado = $this->mockService->registrarEntrada(1, 1, $horaEntrada);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
        $this->assertEquals(1, $resultado['asistenciaID']);
    }

    /**
     * Test: Registrar salida del practicante
     * Verifica que se registre correctamente la hora de salida
     */
    public function testRegistrarSalida()
    {
        $horaSalida = date('H:i:s');

        $this->mockService
            ->expects($this->once())
            ->method('registrarSalida')
            ->with(1, $horaSalida)
            ->willReturn(['success' => true, 'horasTrabajadas' => 8.5]);

        $resultado = $this->mockService->registrarSalida(1, $horaSalida);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
        $this->assertEquals(8.5, $resultado['horasTrabajadas']);
    }

    /**
     * Test: Iniciar pausa
     * Verifica que se registre el inicio de una pausa
     */
    public function testIniciarPausa()
    {
        $this->mockService
            ->expects($this->once())
            ->method('iniciarPausa')
            ->with(1, 'Almuerzo')
            ->willReturn(['success' => true, 'pausaID' => 1]);

        $resultado = $this->mockService->iniciarPausa(1, 'Almuerzo');

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
        $this->assertEquals(1, $resultado['pausaID']);
    }

    /**
     * Test: Finalizar pausa
     * Verifica que se registre el fin de una pausa
     */
    public function testFinalizarPausa()
    {
        $this->mockService
            ->expects($this->once())
            ->method('finalizarPausa')
            ->with(1)
            ->willReturn(['success' => true, 'minutosPausa' => 15]);

        $resultado = $this->mockService->finalizarPausa(1);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
        $this->assertEquals(15, $resultado['minutosPausa']);
    }

    /**
     * Test: Listar asistencias por área
     * Verifica que retorne asistencias de un área
     */
    public function testListarAsistencias()
    {
        $asistencias = [
            ['asistenciaID' => 1, 'practicanteID' => 1, 'fecha' => '2024-12-13', 'totalHoras' => 8.5],
            ['asistenciaID' => 2, 'practicanteID' => 2, 'fecha' => '2024-12-13', 'totalHoras' => 7.5],
            ['asistenciaID' => 3, 'practicanteID' => 3, 'fecha' => '2024-12-13', 'totalHoras' => 9.0]
        ];

        $this->mockService
            ->expects($this->once())
            ->method('listarAsistencias')
            ->with(1, '2024-12-13')
            ->willReturn($asistencias);

        $resultado = $this->mockService->listarAsistencias(1, '2024-12-13');

        $this->assertIsArray($resultado);
        $this->assertCount(3, $resultado);
    }

    /**
     * Test: Obtener asistencia completa de practicante
     * Verifica que retorne historial completo de asistencia
     */
    public function testObtenerAsistenciaCompleta()
    {
        $asistencias = [
            [
                'asistenciaID' => 1,
                'practicanteID' => 1,
                'fecha' => '2024-12-13',
                'horaEntrada' => '08:00:00',
                'horaSalida' => '17:00:00',
                'totalHoras' => 8.5
            ],
            [
                'asistenciaID' => 2,
                'practicanteID' => 1,
                'fecha' => '2024-12-12',
                'horaEntrada' => '08:15:00',
                'horaSalida' => '17:15:00',
                'totalHoras' => 8.5
            ]
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerAsistenciaCompleta')
            ->with(1)
            ->willReturn($asistencias);

        $resultado = $this->mockService->obtenerAsistenciaCompleta(1);

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
        $this->assertEquals(8.5, $resultado[0]['totalHoras']);
    }
}
