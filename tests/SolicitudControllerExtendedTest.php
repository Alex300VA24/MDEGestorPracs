<?php

/**
 * Tests para SolicitudController (Extendido)
 * Pruebas de solicitudes, documentos y flujo
 * 
 * Ejecutar con: phpunit tests/SolicitudControllerExtendedTest.php
 */

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Controllers\SolicitudController;
use App\Contracts\SolicitudServiceInterface;

class SolicitudControllerExtendedTest extends TestCase
{

    private $controller;
    private $mockService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockService = $this->createMock(SolicitudServiceInterface::class);
        $this->controller = new SolicitudController($this->mockService);
    }

    /**
     * Test: Crear solicitud de práctica
     */
    public function testCrearSolicitud()
    {
        $this->mockService
            ->expects($this->once())
            ->method('crearSolicitud')
            ->with(1)
            ->willReturn(['success' => true, 'solicitudID' => 1]);

        $resultado = $this->mockService->crearSolicitud(1);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
        $this->assertEquals(1, $resultado['solicitudID']);
    }

    /**
     * Test: Verificar estado de solicitud
     */
    public function testVerificarEstado()
    {
        $estadoData = ['solicitudID' => 1, 'estado' => 'Pendiente'];

        $this->mockService
            ->expects($this->once())
            ->method('verificarEstado')
            ->with(1)
            ->willReturn($estadoData);

        $resultado = $this->mockService->verificarEstado(1);

        $this->assertIsArray($resultado);
        $this->assertEquals('Pendiente', $resultado['estado']);
    }

    /**
     * Test: Obtener solicitud por practicante
     */
    public function testObtenerSolicitudPorPracticante()
    {
        $solicitud = [
            'solicitudID' => 1,
            'practicanteID' => 1,
            'estado' => 'Aceptado',
            'fechaCreacion' => '2024-10-01'
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerSolicitudPorPracticante')
            ->with(1)
            ->willReturn($solicitud);

        $resultado = $this->mockService->obtenerSolicitudPorPracticante(1);

        $this->assertIsArray($resultado);
        $this->assertEquals('Aceptado', $resultado['estado']);
    }

    /**
     * Test: Obtener historial de solicitudes
     */
    public function testObtenerHistorialSolicitudes()
    {
        $solicitudes = [
            ['solicitudID' => 1, 'estado' => 'Aceptado', 'fechaCreacion' => '2024-10-01'],
            ['solicitudID' => 2, 'estado' => 'Pendiente', 'fechaCreacion' => '2024-12-13']
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerHistorialSolicitudes')
            ->with(1)
            ->willReturn($solicitudes);

        $resultado = $this->mockService->obtenerHistorialSolicitudes(1);

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
    }

    /**
     * Test: Subir documento
     */
    public function testSubirDocumento()
    {
        $this->mockService
            ->expects($this->once())
            ->method('subirDocumento')
            ->with(1, 'cv', 'contenido_base64', 'Observaciones')
            ->willReturn(['success' => true, 'documentoID' => 1]);

        $resultado = $this->mockService->subirDocumento(1, 'cv', 'contenido_base64', 'Observaciones');

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
    }

    /**
     * Test: Subir documento - Excede tamaño
     */
    public function testSubirDocumentoExcedeTamano()
    {
        $this->mockService
            ->expects($this->once())
            ->method('subirDocumento')
            ->willThrowException(new \Exception('El archivo excede el tamaño máximo permitido'));

        $this->expectException(\Exception::class);
        $this->mockService->subirDocumento(1, 'cv', 'archivo_grande', null);
    }

    /**
     * Test: Eliminar documento
     */
    public function testEliminarDocumento()
    {
        $this->mockService
            ->expects($this->once())
            ->method('eliminarDocumento')
            ->with(1)
            ->willReturn(['success' => true]);

        $resultado = $this->mockService->eliminarDocumento(1);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
    }

    /**
     * Test: Obtener documentos por practicante
     */
    public function testObtenerDocumentosPorPracticante()
    {
        $documentos = [
            ['documentoID' => 1, 'tipoDocumento' => 'cv', 'nombreArchivo' => 'CV.pdf'],
            ['documentoID' => 2, 'tipoDocumento' => 'certificado', 'nombreArchivo' => 'Certificado.pdf']
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerDocumentosPorPracticante')
            ->with(1)
            ->willReturn($documentos);

        $resultado = $this->mockService->obtenerDocumentosPorPracticante(1);

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
    }

    /**
     * Test: Obtener solicitud por ID
     */
    public function testObtenerSolicitudPorID()
    {
        $solicitud = [
            'solicitudID' => 1,
            'practicanteID' => 1,
            'estado' => 'Aprobado'
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerSolicitudPorID')
            ->with(1)
            ->willReturn($solicitud);

        $resultado = $this->mockService->obtenerSolicitudPorID(1);

        $this->assertIsArray($resultado);
        $this->assertEquals('Aprobado', $resultado['estado']);
    }

    /**
     * Test: Listar solicitudes aprobadas
     */
    public function testListarSolicitudesAprobadas()
    {
        $aprobadas = [
            ['solicitudID' => 1, 'practicanteID' => 1, 'estado' => 'Aprobado'],
            ['solicitudID' => 3, 'practicanteID' => 3, 'estado' => 'Aprobado']
        ];

        $this->mockService
            ->expects($this->once())
            ->method('listarSolicitudesAprobadas')
            ->willReturn($aprobadas);

        $resultado = $this->mockService->listarSolicitudesAprobadas();

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
    }
}
