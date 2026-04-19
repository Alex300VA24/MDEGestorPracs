<?php

namespace App\Contracts;

interface AsistenciaRepositoryInterface
{
    public function existeAsistenciaTurno($practicanteID, $fecha, $turnoID);
    public function existeAsistencia($practicanteID, $fecha);
    public function registrarEntrada($practicanteID, $fecha, $horaEntrada, $turnoID);
    public function obtenerAsistenciaActiva($practicanteID, $fecha);
    public function registrarSalida($asistenciaID, $horaSalida);
    public function tienePausaActiva($asistenciaID);
    public function iniciarPausa($asistenciaID, $horaInicio, $motivo);
    public function finalizarPausa($pausaID, $horaFin);
    public function obtenerPausas($asistenciaID);
    public function obtenerAsistenciasPorArea($areaID, $fecha = null);
    public function obtenerAsistenciaCompleta($practicanteID, $fecha);
    public function obtenerFechaEntradaPracticante($practicanteID);
}
