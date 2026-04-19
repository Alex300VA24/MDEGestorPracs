<?php

namespace App\Contracts;

interface DocumentoRepositoryInterface
{
    public function obtenerDocumentosSolicitudActiva($practicanteID);
    public function obtenerPorID($documentoID);
    public function obtenerPorSolicitud($solicitudID);
    public function crearDocumento($solicitudID, $tipoDocumento, $archivo, $observaciones = null);
    public function eliminarDocumento($documentoID);
}
