<?php

namespace App\Repositories;

use App\Contracts\CarreraRepositoryInterface;
use App\Models\Carrera;
use PDO;
use PDOException;

class CarreraRepository extends BaseRepository implements CarreraRepositoryInterface
{
    protected $table = 'Carrera';
    protected $primaryKey = 'CarreraID';

    public function listarTodos(): array
    {
        try {
            $query = "SELECT CarreraID, NombreCarrera, Activo, FechaCreacion 
                      FROM Carrera 
                      WHERE Activo = 1 
                      ORDER BY NombreCarrera ASC";
            
            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en CarreraRepository::listarTodos: " . $e->getMessage());
            throw new \Exception("Error al listar carreras");
        }
    }

    public function crear(string $nombreCarrera)
    {
        try {
            $query = "INSERT INTO Carrera (NombreCarrera) VALUES (:nombreCarrera)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nombreCarrera', $nombreCarrera, PDO::PARAM_STR);
            $stmt->execute();
            
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error en CarreraRepository::crear: " . $e->getMessage());
            throw new \Exception("Error al crear carrera");
        }
    }

    public function existe(string $nombreCarrera): bool
    {
        try {
            $query = "SELECT COUNT(*) as total FROM Carrera WHERE NombreCarrera = :nombre AND Activo = 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nombre', $nombreCarrera, PDO::PARAM_STR);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] > 0;
        } catch (PDOException $e) {
            error_log("Error en CarreraRepository::existe: " . $e->getMessage());
            return false;
        }
    }

    public function mapToCarrera($data)
    {
        $carrera = new Carrera();
        $carrera->setCarreraID($data['CarreraID']);
        $carrera->setNombreCarrera($data['NombreCarrera']);
        $carrera->setActivo($data['Activo'] ?? true);
        $carrera->setFechaCreacion($data['FechaCreacion'] ?? null);
        return $carrera;
    }
}