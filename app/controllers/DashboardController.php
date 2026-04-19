<?php

namespace App\Controllers;

use App\Contracts\DashboardServiceInterface;

class DashboardController extends BaseController
{
    private DashboardServiceInterface $service;

    public function __construct(DashboardServiceInterface $service)
    {
        $this->service = $service;
    }

    public function obtenerDatosInicio()
    {
        header('Content-Type: application/json');

        try {
            $areaID    = $_GET['areaID'] ?? null;
            $usuarioID = $_SESSION['usuarioID'] ?? null;
            $cargoID   = $_SESSION['cargoID']   ?? null;

            if ($usuarioID) {
                $this->service->establecerContextoUsuario($usuarioID);
            }

            $data = $this->service->obtenerDatosInicio($usuarioID, $areaID, $cargoID);

            echo json_encode(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
