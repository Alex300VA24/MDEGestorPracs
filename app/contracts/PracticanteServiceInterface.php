<?php

namespace App\Contracts;

interface PracticanteServiceInterface
{
    public function listarPracticantes();
    public function obtenerPorId($practicanteID);
    public function registrarPracticante($datos);
    public function actualizar($id, $data);
    public function eliminar($id);
    public function filtrarPracticantes($nombre = null, $areaID = null);
    public function aceptarPracticante($practicanteID, $solicitudID, $areaID, $fechaEntrada, $fechaSalida, $mensajeRespuesta);
    public function rechazarPracticante($practicanteID, $solicitudID, $mensajeRespuesta);
    public function listarNombresPracticantes();
}
