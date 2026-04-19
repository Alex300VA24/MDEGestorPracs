<?php

namespace App\Contracts;

interface UniversidadRepositoryInterface
{
    public function listarTodos(): array;
    public function crear(string $nombreUniversidad);
    public function existe(string $nombreUniversidad): bool;
}
