<?php

namespace App\Contracts;

interface CarreraRepositoryInterface
{
    public function listarTodos(): array;
    public function crear(string $nombreCarrera);
    public function existe(string $nombreCarrera): bool;
}
