<?php

namespace App\Controllers;

use App\Contracts\AreaServiceInterface;
use App\Services\AreaService;

class AreaController extends BaseController
{
    private $service;

    public function __construct(?AreaServiceInterface $service = null)
    {
        $this->service = $service ?? new AreaService();
    }

    public function listar()
    {
        try {
            $areas = $this->service->listarAreas();
            $this->jsonResponse([
                'success' => true,
                'data' => $areas
            ]);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
