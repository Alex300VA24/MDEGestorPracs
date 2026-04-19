<?php
namespace App\Controllers;

use App\Contracts\CarreraServiceInterface;
use Exception;

class CarreraController extends BaseController
{
    private CarreraServiceInterface $service;

    public function __construct(CarreraServiceInterface $service)
    {
        $this->service = $service;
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