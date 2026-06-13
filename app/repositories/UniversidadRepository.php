<?php

namespace App\Repositories;

use App\Contracts\UniversidadRepositoryInterface;
use App\Models\Universidad;
use PDO;
use PDOException;

class UniversidadRepository extends BaseRepository implements UniversidadRepositoryInterface
{
    protected $table = 'Universidad';
    protected $primaryKey = 'UniversidadID';

    public function listarTodos(): array
    {
        try {
            $query = "SELECT UniversidadID, NombreUniversidad, Activo, FechaCreacion 
                      FROM Universidad 
                      WHERE Activo = 1 
                      ORDER BY NombreUniversidad ASC";
            
            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en UniversidadRepository::listarTodos: " . $e->getMessage());
            throw new \Exception("Error al listar universidades");
        }
    }

    public function crear(string $nombreUniversidad)
    {
        try {
            $query = "INSERT INTO Universidad (NombreUniversidad) VALUES (:nombreUniversidad)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nombreUniversidad', $nombreUniversidad, PDO::PARAM_STR);
            $stmt->execute();
            
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error en UniversidadRepository::crear: " . $e->getMessage());
            throw new \Exception("Error al crear universidad");
        }
    }

    public function existe(string $nombreUniversidad): bool
    {
        try {
            $query = "SELECT COUNT(*) as total FROM Universidad WHERE NombreUniversidad = :nombre AND Activo = 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nombre', $nombreUniversidad, PDO::PARAM_STR);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] > 0;
        } catch (PDOException $e) {
            error_log("Error en UniversidadRepository::existe: " . $e->getMessage());
            return false;
        }
    }

    public function mapToUniversidad($data)
    {
        $universidad = new Universidad();
        $universidad->setUniversidadID($data['UniversidadID']);
        $universidad->setNombreUniversidad($data['NombreUniversidad']);
        $universidad->setActivo($data['Activo'] ?? true);
        $universidad->setFechaCreacion($data['FechaCreacion'] ?? null);
        return $universidad;
    }
}