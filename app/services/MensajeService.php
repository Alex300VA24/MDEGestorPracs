<?php

namespace App\Services;

use App\Contracts\MensajeRepositoryInterface;
use App\Contracts\MensajeServiceInterface;
use App\Repositories\MensajeRepository;

class MensajeService implements MensajeServiceInterface
{
    private $repository;

    public function __construct(?MensajeRepositoryInterface $repository = null)
    {
        $this->repository = $repository ?? new MensajeRepository();
    }

    public function enviarSolicitudArea($solicitudID, $remitenteAreaID, $destinatarioAreaID, $contenido)
    {
        return $this->repository->enviarSolicitudArea($solicitudID, $remitenteAreaID, $destinatarioAreaID, $contenido);
    }

    public function responderSolicitud($mensajeID, $respuesta, $contenido)
    {
        return $this->repository->responderSolicitud($mensajeID, $respuesta, $contenido);
    }

    public function listarMensajesPorArea($areaID)
    {
        return $this->repository->listarMensajesPorArea($areaID);
    }
    public function eliminarMensaje($mensajeID)
    {
        return $this->repository->eliminarMensaje($mensajeID);
    }
}
