<?php

namespace App\Repositories;

use App\Contracts\AreaRepositoryInterface;
use App\Config\Database;
use PDO;

class AreaRepository implements AreaRepositoryInterface
{
    private $conn;

    public function __construct(?PDO $db = null)
    {
        $this->conn = $db ?? Database::getInstance()->getConnection();
    }

    public function listarAreas()
    {
        $stmt = $this->conn->prepare("SELECT AreaID, NombreArea, Descripcion FROM Area ORDER BY NombreArea");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
