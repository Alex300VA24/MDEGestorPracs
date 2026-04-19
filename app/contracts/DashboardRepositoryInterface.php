<?php

namespace App\Contracts;

interface DashboardRepositoryInterface
{
    public function obtenerTotalPracticantes($areaID = null);
    public function obtenerPendientesAprobacion($areaID = null);
    public function obtenerPracticantesActivos($areaID = null);
    public function obtenerAsistenciasHoy($areaID = null);
    public function obtenerActividadReciente($limite = 10, $usuarioID = null, $areaID = null, $cargoID = null);
    public function establecerContextoUsuario($usuarioID): void;
}
