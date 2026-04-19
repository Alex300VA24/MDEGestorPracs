<?php

namespace App\Contracts;

interface CarreraServiceInterface
{
    public function listarTodos(): array;
    public function crear(string $nombreCarrera): mixed;
}
