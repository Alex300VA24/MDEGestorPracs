<?php

namespace App\Contracts;

interface MensajeServiceInterface
{
    public function enviarSolicitudArea($solicitudID, $remitenteAreaID, $destinatarioAreaID, $contenido);
    public function responderSolicitud($mensajeID, $respuesta, $contenido);
    public function listarMensajesPorArea($areaID);
    public function eliminarMensaje($mensajeID);
}
