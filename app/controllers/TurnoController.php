<?php

namespace App\Controllers;

use App\Contracts\TurnoServiceInterface;

class TurnoController extends BaseController
{
    private TurnoServiceInterface $service;

    public function __construct(TurnoServiceInterface $service)
    {
        $this->service = $service;
    }

    public function listar()
    {
        try {
            $turnos = $this->service->listarTurnos();
            $this->jsonResponse([
                'success' => true,
                'data' => $turnos
            ]);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function obtenerPorPracticante($practicanteID)
    {
        try {
            $turnos = $this->service->obtenerTurnosPracticante($practicanteID);
            $this->jsonResponse([
                'success' => true,
                'data' => $turnos
            ]);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
