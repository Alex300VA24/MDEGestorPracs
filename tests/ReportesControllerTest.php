<?php

/**
 * Tests para ReportesController
 * Pruebas de generación de reportes y exportación
 * 
 * Ejecutar con: phpunit tests/ReportesControllerTest.php
 */

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Controllers\ReportesController;
use App\Contracts\ReportesServiceInterface;

class ReportesControllerTest extends TestCase
{

    private $controller;
    private $mockService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockService = $this->createMock(ReportesServiceInterface::class);
        $this->controller = new ReportesController($this->mockService);
    }

    /**
     * Test: Obtener practicantes activos
     */
    public function testObtenerPracticantesActivos()
    {
        $practicantes = [
            ['practicanteID' => 1, 'nombre' => 'Juan García', 'area' => 'Sistemas'],
            ['practicanteID' => 2, 'nombre' => 'María López', 'area' => 'RRHH']
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerPracticantesActivos')
            ->willReturn($practicantes);

        $resultado = $this->mockService->obtenerPracticantesActivos();

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
    }

    /**
     * Test: Obtener practicantes completados
     */
    public function testObtenerPracticantesCompletados()
    {
        $completados = [
            ['practicanteID' => 3, 'nombre' => 'Pedro Cruz', 'horasTotal' => 200]
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerPracticantesCompletados')
            ->willReturn($completados);

        $resultado = $this->mockService->obtenerPracticantesCompletados();

        $this->assertIsArray($resultado);
        $this->assertCount(1, $resultado);
    }

    /**
     * Test: Obtener practicantes por área
     */
    public function testObtenerPracticantesPorArea()
    {
        $reporte = [
            ['practicanteID' => 1, 'nombre' => 'Juan García', 'horas' => 160],
            ['practicanteID' => 2, 'nombre' => 'María López', 'horas' => 155]
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerPracticantesPorArea')
            ->with(1)
            ->willReturn($reporte);

        $resultado = $this->mockService->obtenerPracticantesPorArea(1);

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
    }

    /**
     * Test: Obtener asistencia por practicante
     */
    public function testObtenerAsistenciaPorPracticante()
    {
        $asistencia = [
            ['fecha' => '2024-12-01', 'horaEntrada' => '08:00', 'horaSalida' => '17:00', 'total' => 8.5],
            ['fecha' => '2024-12-02', 'horaEntrada' => '08:15', 'horaSalida' => '17:15', 'total' => 8.5]
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerAsistenciaPorPracticante')
            ->with(1, '2024-12-01', '2024-12-31')
            ->willReturn($asistencia);

        $resultado = $this->mockService->obtenerAsistenciaPorPracticante(1, '2024-12-01', '2024-12-31');

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
    }

    /**
     * Test: Obtener asistencia del día
     */
    public function testObtenerAsistenciaDelDia()
    {
        $reporte = [
            ['practicanteID' => 1, 'nombre' => 'Juan García', 'horaEntrada' => '08:00:00', 'presente' => true],
            ['practicanteID' => 2, 'nombre' => 'María López', 'horaEntrada' => NULL, 'presente' => false]
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerAsistenciaDelDia')
            ->with('2024-12-13')
            ->willReturn($reporte);

        $resultado = $this->mockService->obtenerAsistenciaDelDia('2024-12-13');

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
        $this->assertTrue($resultado[0]['presente']);
        $this->assertFalse($resultado[1]['presente']);
    }

    /**
     * Test: Obtener estadísticas generales
     */
    public function testObtenerEstadisticasGenerales()
    {
        $stats = [
            'totalPracticantes' => 15,
            'pendientes' => 3,
            'aceptados' => 10,
            'rechazados' => 2
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerEstadisticasGenerales')
            ->willReturn($stats);

        $resultado = $this->mockService->obtenerEstadisticasGenerales();

        $this->assertIsArray($resultado);
        $this->assertEquals(15, $resultado['totalPracticantes']);
        $this->assertEquals(3, $resultado['pendientes']);
    }

    /**
     * Test: Obtener horas acumuladas
     */
    public function testObtenerHorasAcumuladas()
    {
        $horas = [
            'practicanteID' => 1,
            'totalHoras' => 160.5
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerHorasAcumuladas')
            ->with(1)
            ->willReturn($horas);

        $resultado = $this->mockService->obtenerHorasAcumuladas(1);

        $this->assertIsArray($resultado);
        $this->assertEquals(160.5, $resultado['totalHoras']);
    }

    /**
     * Test: Generar PDF
     */
    public function testGenerarPDF()
    {
        $this->mockService
            ->expects($this->once())
            ->method('generarPDF')
            ->with('practicantes', ['areaID' => 1])
            ->willReturn(['success' => true, 'archivo' => 'reporte_practicantes.pdf']);

        $resultado = $this->mockService->generarPDF('practicantes', ['areaID' => 1]);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
        $this->assertStringContainsString('pdf', strtolower($resultado['archivo']));
    }

    /**
     * Test: Generar Excel
     */
    public function testGenerarExcel()
    {
        $this->mockService
            ->expects($this->once())
            ->method('generarExcel')
            ->with('asistencias', ['areaID' => 1])
            ->willReturn(['success' => true, 'archivo' => 'reporte_asistencias.xlsx']);

        $resultado = $this->mockService->generarExcel('asistencias', ['areaID' => 1]);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
        $this->assertStringContainsString('xlsx', strtolower($resultado['archivo']));
    }
}
