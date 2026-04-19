<?php

namespace App\Services;

use App\Contracts\TurnoRepositoryInterface;
use App\Contracts\TurnoServiceInterface;
use App\Repositories\TurnoRepository;

class TurnoService implements TurnoServiceInterface
{
    private $repository;

    public function __construct(?TurnoRepositoryInterface $repository = null)
    {
        $this->repository = $repository ?? new TurnoRepository();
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
