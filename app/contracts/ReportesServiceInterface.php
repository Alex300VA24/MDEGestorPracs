<?php

namespace App\Contracts;

interface ReportesServiceInterface
{
    public function obtenerPracticantesActivos();
    public function obtenerPracticantesCompletados();
    public function obtenerPracticantesPorArea($areaID = null);
    public function obtenerPracticantesPorUniversidad();
    public function obtenerAsistenciaPorPracticante($practicanteID, $fechaInicio = null, $fechaFin = null);
    public function obtenerAsistenciaDelDia($fecha);
    public function obtenerAsistenciaMensual($mes, $anio);
    public function obtenerAsistenciaAnual($anio);
    public function obtenerHorasAcumuladas($practicanteID = null);
    public function obtenerEstadisticasGenerales();
    public function obtenerPromedioHoras();
    public function obtenerComparativoAreas();
    public function obtenerReporteCompleto();
    public function generarPDF($tipoReporte, $datos);
    public function generarExcel($tipoReporte, $datos);
    public function generarWord($tipoReporte, $datos);
}
