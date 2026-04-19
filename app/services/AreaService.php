<?php

namespace App\Services;

use App\Contracts\AreaRepositoryInterface;
use App\Contracts\AreaServiceInterface;
use App\Repositories\AreaRepository;

class AreaService implements AreaServiceInterface
{
    private $repository;

    public function __construct(?AreaRepositoryInterface $repository = null)
    {
        $this->repository = $repository ?? new AreaRepository();
    }

    public function listarAreas()
    {
        return $this->repository->listarAreas();
    }
}
