<?php

namespace App\Repositories;

use App\Contracts\TurnoRepositoryInterface;
use App\Config\Database;
use PDO;

class TurnoRepository implements TurnoRepositoryInterface
{
    private $conn;

    public function __construct(?PDO $db = null)
    {
        $this->conn = $db ?? Database::getInstance()->getConnection();
    }

    public function listarTurnos()
    {
        $stmt = $this->conn->prepare("EXEC sp_ListarTurnos");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTurnosPracticante($practicanteID)
    {
        $stmt = $this->conn->prepare("EXEC sp_ObtenerTurnosPracticante ?");
        $stmt->execute([$practicanteID]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
