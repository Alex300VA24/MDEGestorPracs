<?php

namespace App\Contracts;

interface ReportesRepositoryInterface
{
    public function getPracticantesActivos();
    public function getPracticantesCompletados();
    public function getPracticantesPorArea($areaID = null);
    public function getPracticantesPorUniversidad();
    public function getAsistenciasPorPracticante($practicanteID, $fechaInicio = null, $fechaFin = null);
    public function getPracticanteInfo($practicanteID);
    public function getAsistenciasDelDia($fecha);
    public function getAsistenciasMensuales($mes, $anio);
    public function getAsistenciasAnuales($anio);
    public function getHorasAcumuladas($practicanteID = null);
    public function countPracticantesActivos();
    public function countPracticantesCompletados();
    public function countAreas();
    public function getPromedioHorasDiarias();
    public function getDistribucionPorArea();
    public function getAsistenciasMesActual();
    public function getPromedioHorasPorPracticante();
    public function getComparativoAreas();
}
