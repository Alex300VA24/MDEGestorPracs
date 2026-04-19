<?php

namespace App\Models;

class Carrera
{
    private $carreraID;
    private $nombreCarrera;
    private $activo;
    private $fechaCreacion;

    public function getCarreraID()
    {
        return $this->carreraID;
    }

    public function setCarreraID($carreraID)
    {
        $this->carreraID = $carreraID;
        return $this;
    }

    public function getNombreCarrera()
    {
        return $this->nombreCarrera;
    }

    public function setNombreCarrera($nombreCarrera)
    {
        $this->nombreCarrera = $nombreCarrera;
        return $this;
    }

    public function getActivo()
    {
        return $this->activo;
    }

    public function setActivo($activo)
    {
        $this->activo = $activo;
        return $this;
    }

    public function getFechaCreacion()
    {
        return $this->fechaCreacion;
    }

    public function setFechaCreacion($fechaCreacion)
    {
        $this->fechaCreacion = $fechaCreacion;
        return $this;
    }

    public function toArray()
    {
        return [
            'carreraID' => $this->carreraID,
            'nombreCarrera' => $this->nombreCarrera,
            'activo' => $this->activo,
            'fechaCreacion' => $this->fechaCreacion
        ];
    }
}