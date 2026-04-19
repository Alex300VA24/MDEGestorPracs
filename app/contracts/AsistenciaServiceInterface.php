<?php

namespace App\Contracts;

interface AsistenciaServiceInterface
{
    public function registrarEntrada($practicanteID, $turnoID, $horaEntrada = null);
    public function registrarSalida($practicanteID, $horaSalida = null);
    public function iniciarPausa($asistenciaID, $motivo = null);
    public function finalizarPausa($pausaID);
    public function listarAsistencias($areaID, $fecha = null);
    public function obtenerAsistenciaCompleta($practicanteID);
}
