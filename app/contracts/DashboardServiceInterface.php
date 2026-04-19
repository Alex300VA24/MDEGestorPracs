<?php

namespace App\Contracts;

interface DashboardServiceInterface
{
    public function obtenerDatosInicio($usuarioID = null, $areaID = null, $cargoID = null);
    public function establecerContextoUsuario($usuarioID): void;
}
