<?php

namespace App\Controllers;

use App\Contracts\AreaServiceInterface;

class AreaController extends BaseController
{
    private AreaServiceInterface $service;

    public function __construct(AreaServiceInterface $service)
    {
        $this->service = $service;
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
