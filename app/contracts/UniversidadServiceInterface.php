<?php

namespace App\Contracts;

interface UniversidadServiceInterface
{
    public function listarTodos(): array;
    public function crear(string $nombreUniversidad): mixed;
}
