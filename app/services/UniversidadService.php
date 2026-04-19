<?php

namespace App\Services;

use App\Contracts\UniversidadServiceInterface;
use App\Contracts\UniversidadRepositoryInterface;
use Exception;

class UniversidadService extends BaseService implements UniversidadServiceInterface
{
    public function __construct(UniversidadRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listarTodos()
    {
        return $this->executeOperation(
            fn() => $this->repository->listarTodos(),
            'Error al listar universidades'
        );
    }

    public function crear($nombreUniversidad)
    {
        if (empty(trim($nombreUniversidad))) {
            throw new Exception("El nombre de la universidad es requerido");
        }

        $nombre = trim($nombreUniversidad);

        if ($this->repository->existe($nombre)) {
            throw new Exception("La universidad ya existe");
        }

        return $this->executeOperation(
            fn() => $this->repository->crear($nombre),
            'Error al crear universidad'
        );
    }
}