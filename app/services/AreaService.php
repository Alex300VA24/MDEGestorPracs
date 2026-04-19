<?php

namespace App\Services;

use App\Contracts\AreaRepositoryInterface;
use App\Contracts\AreaServiceInterface;

class AreaService implements AreaServiceInterface
{
    private $repository;

    public function __construct(AreaRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listarAreas()
    {
        return $this->repository->listarAreas();
    }
}
