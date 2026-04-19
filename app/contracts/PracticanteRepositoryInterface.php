<?php

namespace App\Contracts;

use App\Models\Practicante;

interface PracticanteRepositoryInterface
{
    public function listarPracticantes();
    public function obtenerPorID($practicanteID);
    public function registrarPracticante(Practicante $p, $areaID = null);
    public function actualizar($id, $data);
    public function eliminar($id);
    public function filtrarPracticantes($nombre = null, $areaID = null);
    public function listarNombresPracticantes();
    public function aceptarPracticante($practicanteID, $solicitudID, $areaID, $fechaEntrada, $fechaSalida, $mensajeRespuesta);
    public function rechazarPracticante($practicanteID, $solicitudID, $mensajeRespuesta);
}
