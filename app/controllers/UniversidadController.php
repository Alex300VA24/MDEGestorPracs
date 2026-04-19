<?php
namespace App\Controllers;

use App\Services\UniversidadService;
use Exception;

class UniversidadController extends BaseController
{
    private $service;

    public function __construct($service = null)
    {
        $this->service = $service ?? new UniversidadService();
    }

    public function listar()
    {
        $this->executeServiceAction(function() {
            $this->validateMethod('GET');
            $this->requireAuth();

            $universidades = $this->service->listarTodos();

            return [
                'message' => 'Universidades obtenidas exitosamente',
                'data' => $universidades
            ];
        });
    }

    public function crear()
    {
        $this->executeServiceAction(function() {
            $this->validateMethod('POST');
            $this->requireAuth();

            $request = $this->getJsonInput();
            $this->validateRequired($request, ['nombre']);
            $request = $this->sanitizeData($request);

            $universidadID = $this->service->crear($request['nombre']);

            return [
                'message' => 'Universidad creada exitosamente',
                'data' => ['universidadID' => $universidadID],
                'statusCode' => 201
            ];
        });
    }
}