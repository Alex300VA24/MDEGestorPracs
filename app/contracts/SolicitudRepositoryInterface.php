<?php

namespace App\Contracts;

interface SolicitudRepositoryInterface
{
    public function obtenerDocumentosPorPracticante($practicanteID);
    public function obtenerDocumentoPorTipoYPracticante($practicanteID, $tipoDocumento);
    public function obtenerDocumentoPorTipoYSolicitud($solicitudID, $tipoDocumento);
    public function obtenerDocumentosSolicitudActiva($practicanteID);
    public function obtenerPorID($documentoID);
    public function obtenerPorSolicitud($solicitudID);
    public function subirDocumento($solicitudID, $tipo, $archivo, $observaciones = null);
    public function actualizarDocumento($solicitudID, $tipoDocumento, $archivo = null, $observaciones = null);
    public function crearDocumento($solicitudID, $tipoDocumento, $archivo, $observaciones = null);
    public function eliminarDocumento($documentoID);
    public function crearSolicitud($practicanteID);
    public function crearSolicitudMultiple($practicanteID, $estadoID);
    public function obtenerSolicitudPorID($solicitudID);
    public function obtenerSolicitudPorPracticante($practicanteID);
    public function obtenerSolicitudActivaPorPracticante($practicanteID);
    public function obtenerUltimaSolicitudPorPracticante($practicanteID);
    public function tieneSolicitudesActivas($practicanteID);
    public function obtenerHistorialPorPracticante($practicanteID);
    public function obtenerEstado($solicitudID);
    public function migrarDocumentos($solicitudOrigenID, $solicitudDestinoID);
    public function obtenerDatosParaCarta($solicitudID);
    public function verificarSolicitudAprobada($solicitudID);
    public function listarSolicitudesAprobadas();
    public function generarCartaWord($datos, $numeroExpediente, $nombreDirector, $cargoDirector);
    public function generarCartaPDF($datos, $numeroExpediente, $nombreDirector, $cargoDirector);
}
