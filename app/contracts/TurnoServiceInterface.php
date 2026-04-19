<?php

namespace App\Contracts;

interface TurnoServiceInterface
{
    public function listarTurnos();
    public function obtenerTurnosPracticante($practicanteID);
}
