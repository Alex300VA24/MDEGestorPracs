<?php

namespace App\Contracts;

interface CertificadoServiceInterface
{
    public function obtenerEstadisticas();
    public function listarPracticantesParaCertificado();
    public function obtenerInformacionCompleta($practicanteID);
    public function generarCertificado($practicanteID, $numeroExpediente, $formato);
    public function obtenerHistorialCertificados($practicanteID = null);
}
