<?php

namespace App\Controllers;

use App\Contracts\MensajeServiceInterface;
use App\Services\MensajeService;

class MensajeController extends BaseController
{
    private $service;

    public function __construct(?MensajeServiceInterface $service = null)
    {
        $this->service = $service ?? new MensajeService();
    }

    public function enviarSolicitud()
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);

            $resultado = $this->service->enviarSolicitudArea(
                $data['solicitudID'],
                $data['remitenteAreaID'],
                $data['destinatarioAreaID'],
                $data['contenido']
            );

            $this->jsonResponse([
                'success' => true,
                'message' => 'Solicitud enviada correctamente',
                'data' => $resultado
            ]);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function responderSolicitud()
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);

            $this->service->responderSolicitud(
                $data['mensajeID'],
                $data['respuesta'],
                $data['contenido']
            );

            $this->jsonResponse([
                'success' => true,
                'message' => 'Respuesta enviada correctamente'
            ]);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function listarMensajes($areaID)
    {
        try {
            $mensajes = $this->service->listarMensajesPorArea($areaID);
            $this->jsonResponse([
                'success' => true,
                'data' => $mensajes
            ]);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function eliminarMensaje($mensajeID)
    {
        try {
            $resultado = $this->service->eliminarMensaje($mensajeID);

            $this->jsonResponse([
                'success' => $resultado['success'],
                'message' => $resultado['message']
            ]);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error en el servidor: ' . $e->getMessage()
            ], 500);
        }
    }
}
