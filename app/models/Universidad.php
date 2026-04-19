<?php

namespace App\Models;

class Universidad
{
    private $universidadID;
    private $nombreUniversidad;
    private $activo;
    private $fechaCreacion;

    public function getUniversidadID()
    {
        return $this->universidadID;
    }

    public function setUniversidadID($universidadID)
    {
        $this->universidadID = $universidadID;
        return $this;
    }

    public function getNombreUniversidad()
    {
        return $this->nombreUniversidad;
    }

    public function setNombreUniversidad($nombreUniversidad)
    {
        $this->nombreUniversidad = $nombreUniversidad;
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
            'universidadID' => $this->universidadID,
            'nombreUniversidad' => $this->nombreUniversidad,
            'activo' => $this->activo,
            'fechaCreacion' => $this->fechaCreacion
        ];
    }
}