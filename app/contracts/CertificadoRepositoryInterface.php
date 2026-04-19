<?php

namespace App\Contracts;

interface CertificadoRepositoryInterface
{
    public function obtenerEstadisticas();
    public function listarPracticantesParaCertificado();
    public function obtenerInformacionCompleta($practicanteID);
    public function cambiarEstadoAFinalizado($practicanteID);
    public function registrarCertificadoGenerado($practicanteID, $nombreArchivo, $numeroExpediente);
    public function obtenerHistorialCertificados($practicanteID = null);
}
