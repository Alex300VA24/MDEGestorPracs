<?php
namespace App\Controllers;

use App\Services\CarreraService;
use Exception;

class CarreraController extends BaseController
{
    private $service;

    public function __construct($service = null)
    {
        $this->service = $service ?? new CarreraService();
    }

    public function listar()
    {
        $this->executeServiceAction(function() {
            $this->validateMethod('GET');
            $this->requireAuth();

            $carreras = $this->service->listarTodos();

            return [
                'message' => 'Carreras obtenidas exitosamente',
                'data' => $carreras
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

            $carreraID = $this->service->crear($request['nombre']);

            return [
                'message' => 'Carrera creada exitosamente',
                'data' => ['carreraID' => $carreraID],
                'statusCode' => 201
            ];
        });
    }
}