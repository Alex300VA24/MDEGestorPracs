<?php

namespace App\Contracts;

interface SolicitudServiceInterface
{
    public function obtenerDocumentosPorPracticante($practicanteID);
    public function subirDocumento($solicitudID, $tipo, $archivo, $observaciones = null);
    public function actualizarDocumento($solicitudID, $tipo, $archivo = null, $observaciones = null);
    public function obtenerDocumentoPorTipoYPracticante($practicanteID, $tipoDocumento);
    public function obtenerDocumentoPorTipoYSolicitud($solicitudID, $tipoDocumento);
    public function obtenerSolicitudPorPracticante($practicanteID);
    public function crearSolicitud($practicanteID);
    public function obtenerSolicitudPorID($solicitudID);
    public function eliminarDocumento($documentoID);
    public function verificarEstado($solicitudID);
    public function generarCartaAceptacion($solicitudID, $numeroExpediente, $formato, $nombreDirector, $cargoDirector);
    public function verificarSolicitud($solicitudID);
    public function listarSolicitudesAprobadas();
    public function obtenerSolicitudActiva($practicanteID);
    public function crearNuevaSolicitud($practicanteID, $migrarDocumentos = false);
    public function obtenerHistorialSolicitudes($practicanteID);
    public function obtenerDocumentosSolicitudActiva($practicanteID);
}
