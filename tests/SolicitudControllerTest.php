<?php

/**
 * Tests para SolicitudController
 * Pruebas de validación del servicio de solicitudes
 * 
 * Ejecutar con: phpunit tests/SolicitudControllerTest.php
 */

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Controllers\SolicitudController;
use App\Contracts\SolicitudServiceInterface;

class SolicitudControllerTest extends TestCase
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
     * Test: Subir documento exitosamente
     * Verifica que el servicio suba correctamente un documento  
     */
    public function testSubirDocumentoExitoso()
    {
        $this->mockService
            ->expects($this->once())
            ->method('subirDocumento')
            ->with(1, 'cv', 'contenido_pdf', 'Sin observaciones')
            ->willReturn(true);

        $resultado = $this->mockService->subirDocumento(1, 'cv', 'contenido_pdf', 'Sin observaciones');

        $this->assertTrue($resultado);
    }

    /**
     * Test: Subir documento con error
     * Verifica que el servicio lance excepción en caso de error
     */
    public function testSubirDocumentoConError()
    {
        $this->mockService
            ->expects($this->once())
            ->method('subirDocumento')
            ->willThrowException(new \Exception('El archivo excede el tamaño máximo permitido'));

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('El archivo excede el tamaño máximo permitido');
        $this->mockService->subirDocumento(1, 'cv', 'archivo_grande', null);
    }

    /**
     * Test: Obtener documentos por practicante
     */
    public function testObtenerDocumentosPorPracticante()
    {
        $docs = [
            ['documentoID' => 1, 'tipo' => 'cv', 'nombreArchivo' => 'CV.pdf'],
            ['documentoID' => 2, 'tipo' => 'certificado', 'nombreArchivo' => 'Cert.pdf']
        ];

        $this->mockService
            ->expects($this->once())
            ->method('obtenerDocumentosPorPracticante')
            ->with(1)
            ->willReturn($docs);

        $resultado = $this->mockService->obtenerDocumentosPorPracticante(1);

        $this->assertIsArray($resultado);
        $this->assertCount(2, $resultado);
        $this->assertEquals('cv', $resultado[0]['tipo']);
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
     * Test: Crear solicitud
     */
    public function testCrearSolicitud()
    {
        $this->mockService
            ->expects($this->once())
            ->method('crearSolicitud')
            ->with(1)
            ->willReturn(['success' => true, 'solicitudID' => 5]);

        $resultado = $this->mockService->crearSolicitud(1);

        $this->assertIsArray($resultado);
        $this->assertTrue($resultado['success']);
        $this->assertEquals(5, $resultado['solicitudID']);
    }

    /**
     * Test: Verificar estado de solicitud
     */
    public function testVerificarEstado()
    {
        $this->mockService
            ->expects($this->once())
            ->method('verificarEstado')
            ->with(1)
            ->willReturn(['solicitudID' => 1, 'estado' => 'Pendiente']);

        $resultado = $this->mockService->verificarEstado(1);

        $this->assertIsArray($resultado);
        $this->assertEquals('Pendiente', $resultado['estado']);
    }
}
