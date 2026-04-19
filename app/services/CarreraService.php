<?php

namespace App\Services;

use App\Contracts\CarreraServiceInterface;
use App\Contracts\CarreraRepositoryInterface;
use Exception;

class CarreraService extends BaseService implements CarreraServiceInterface
{
    public function __construct(CarreraRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listarTodos()
    {
        return $this->executeOperation(
            fn() => $this->repository->listarTodos(),
            'Error al listar carreras'
        );
    }

    public function crear($nombreCarrera)
    {
        if (empty(trim($nombreCarrera))) {
            throw new Exception("El nombre de la carrera es requerido");
        }

        $nombre = trim($nombreCarrera);

        if ($this->repository->existe($nombre)) {
            throw new Exception("La carrera ya existe");
        }

        return $this->executeOperation(
            fn() => $this->repository->crear($nombre),
            'Error al crear carrera'
        );
    }
}