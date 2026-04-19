<?php

namespace App\Contracts;

interface TurnoRepositoryInterface
{
    public function listarTurnos();
    public function obtenerTurnosPracticante($practicanteID);
}
