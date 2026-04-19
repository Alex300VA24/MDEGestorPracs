<?php

namespace App\Contracts;

interface EstadoRepositoryInterface
{
    public function obtenerEstadoIDPorAbreviatura($abreviatura);
    public function obtenerTodos();
    public function obtenerPorID($estadoID);
}
