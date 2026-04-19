<?php

namespace App\Services;

use App\Contracts\TurnoRepositoryInterface;
use App\Contracts\TurnoServiceInterface;

class TurnoService implements TurnoServiceInterface
{
    private $repository;

    public function __construct(TurnoRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listarTurnos()
    {
        return $this->repository->listarTurnos();
    }

    public function obtenerTurnosPracticante($practicanteID)
    {
        return $this->repository->obtenerTurnosPracticante($practicanteID);
    }
}
