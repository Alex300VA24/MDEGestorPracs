<?php

namespace Database\Seeders;

require_once __DIR__ . '/../factories/UsuarioFactory.php';
require_once __DIR__ . '/../factories/PracticanteFactory.php';
require_once __DIR__ . '/../factories/AsistenciaFactory.php';
require_once __DIR__ . '/../factories/SolicitudPracticasFactory.php';

use Database\Factories\UsuarioFactory;
use Database\Factories\PracticanteFactory;
use Database\Factories\AsistenciaFactory;
use Database\Factories\SolicitudPracticasFactory;

class UsuarioSeeder
{
    public static function run(?int $cantidad = null): array
    {
        $cantidad = $cantidad ?? 15;
        
        $db = \App\Config\Database::getInstance()->getConnection();
        
        $stmt = $db->query("SELECT cargoID FROM Cargo");
        $cargoIDs = array_column($stmt->fetchAll(), 'cargoID');
        
        $stmt = $db->query("SELECT areaID FROM Area");
        $areaIDs = array_column($stmt->fetchAll(), 'areaID');

        if (empty($cargoIDs) || empty($areaIDs)) {
            echo "UsuarioSeeder: ERROR - No hay cargos o areas definidas\n";
            return [];
        }

        $usuarios = [];
        
        $gerenteRRHH = [
            'NombreUsuario' => 'admin',
            'Nombres' => 'Admin',
            'ApellidoPaterno' => 'Sistema',
            'ApellidoMaterno' => 'MDE',
            'Password' => password_hash('admin123', PASSWORD_DEFAULT),
            'DNI' => '12345678',
            'CUI' => '1',
            'Activo' => 1,
            'EstadoID' => 1,
            'CargoID' => $cargoIDs[0],
            'AreaID' => $areaIDs[0],
        ];

        $gerenteSistemas = [
            'NombreUsuario' => 'adminsis',
            'Nombres' => 'Admin',
            'ApellidoPaterno' => 'Sistema',
            'ApellidoMaterno' => 'MDE',
            'Password' => password_hash('admin123', PASSWORD_DEFAULT),
            'DNI' => '12345678',
            'CUI' => '1',
            'Activo' => 1,
            'EstadoID' => 1,
            'CargoID' => $cargoIDs[3],
            'AreaID' => $areaIDs[1],
        ];
        
        $cols = implode(', ', array_keys($gerenteRRHH));
        $cols2 = implode(', ', array_keys($gerenteSistemas));
        $vals = implode(', ', array_map(fn($k) => ":$k", array_keys($gerenteRRHH)));
        $vals2 = implode(', ', array_map(fn($k) => ":$k", array_keys($gerenteSistemas)));
        $sql = "INSERT INTO Usuario ({$cols}) VALUES ({$vals})";
        $sql2 = "INSERT INTO Usuario ({$cols2}) VALUES ({$vals2})";
        $stmt = $db->prepare($sql);
        $stmt2 = $db->prepare($sql2);
        foreach ($gerenteRRHH as $k => &$v) $stmt->bindValue(":$k", $v);
        foreach ($gerenteSistemas as $k => &$v) $stmt2->bindValue(":$k", $v);
        $stmt->execute();
        $stmt2->execute();
        
        $usuarios[] = $db->lastInsertId();

        for ($i = 1; $i < $cantidad; $i++) {
            $faker = \Database\Factories\Factory::faker();
            $nombres = $faker->nombre();
            $apellidoPaterno = $faker->apellido();
            $apellidoMaterno = $faker->apellido();
            $nombreUsuario = strtolower($nombres[0] . $apellidoPaterno . random_int(1, 99));

            $data = [
                'NombreUsuario' => $nombreUsuario,
                'Nombres' => $nombres,
                'ApellidoPaterno' => $apellidoPaterno,
                'ApellidoMaterno' => $apellidoMaterno,
                'Password' => password_hash('password123', PASSWORD_DEFAULT),
                'DNI' => $faker->dni(),
                'CUI' => (string) random_int(1, 9),
                'Activo' => 1,
                'EstadoID' => $faker->estadoID([1, 2]),
                'CargoID' => $cargoIDs[array_rand($cargoIDs)],
                'AreaID' => $areaIDs[array_rand($areaIDs)],
            ];

            $cols = implode(', ', array_keys($data));
            $vals = implode(', ', array_map(fn($k) => ":$k", array_keys($data)));
            $sql = "INSERT INTO Usuario ({$cols}) VALUES ({$vals})";
            $stmt = $db->prepare($sql);
            foreach ($data as $k => &$v) $stmt->bindValue(":$k", $v);
            $stmt->execute();
            
            $usuarios[] = $db->lastInsertId();
        }

        echo "UsuarioSeeder: " . count($usuarios) . " usuarios insertados\n";
        return $usuarios;
    }
}

class PracticanteSeeder
{
    public static function run(?int $cantidad = null): array
    {
        $cantidad = $cantidad ?? 25;
        $faker = \Database\Factories\Factory::faker();
        $db = \App\Config\Database::getInstance()->getConnection();

        for ($i = 0; $i < $cantidad; $i++) {
            $nombres = $faker->nombre();
            $apellidoPaterno = $faker->apellido();
            $apellidoMaterno = $faker->apellido();

            $data = [
                'DNI' => $faker->dni(),
                'Nombres' => $nombres,
                'ApellidoPaterno' => $apellidoPaterno,
                'ApellidoMaterno' => $apellidoMaterno,
                'Genero' => $faker->genero(),
                'Carrera' => $faker->carrera(),
                'Email' => $faker->email($nombres),
                'Telefono' => $faker->telefono(),
                'Direccion' => $faker->direccion(),
                'Universidad' => $faker->universidad(),
                'FechaEntrada' => $faker->fechaPasada(60, 180),
                'FechaSalida' => $faker->fechaFutura(30, 150),
                'FechaRegistro' => $faker->fechaPasada(30, 365),
                'EstadoID' => $faker->estadoID([6, 7]),
            ];

            $cols = implode(', ', array_keys($data));
            $vals = implode(', ', array_map(fn($k) => ":$k", array_keys($data)));
            $sql = "INSERT INTO Practicante ({$cols}) VALUES ({$vals})";
            $stmt = $db->prepare($sql);
            foreach ($data as $k => &$v) $stmt->bindValue(":$k", $v);
            $stmt->execute();
        }

        $stmt = $db->query("SELECT practicanteID FROM Practicante");
        $practicantes = array_column($stmt->fetchAll(), 'practicanteID');

        echo "PracticanteSeeder: " . count($practicantes) . " practicantes insertados\n";
        return $practicantes;
    }
}

class AsistenciaSeeder
{
    public static function run(?int $cantidad = null, ?array $practicanteIDs = null, ?array $turnoIDs = null): void
    {
        $db = \App\Config\Database::getInstance()->getConnection();
        $faker = \Database\Factories\Factory::faker();

        if (!$practicanteIDs) {
            $stmt = $db->query("SELECT practicanteID FROM Practicante WHERE EstadoID IN (6, 7)");
            $practicanteIDs = array_column($stmt->fetchAll(), 'practicanteID');
        }
        
        if (!$turnoIDs) {
            $stmt = $db->query("SELECT turnoID FROM Turno");
            $turnoIDs = array_column($stmt->fetchAll(), 'turnoID');
        }

        if (empty($practicanteIDs) || empty($turnoIDs)) {
            echo "AsistenciaSeeder: ERROR - No hay practicantes o turnos\n";
            return;
        }

        $cantidad = $cantidad ?? 100;
        $asistencias = 0;

        for ($i = 0; $i < $cantidad; $i++) {
            $practicanteID = $practicanteIDs[array_rand($practicanteIDs)];
            $turnoID = $turnoIDs[array_rand($turnoIDs)];
            $fecha = $faker->fechaReciente(30);
            $horaEntrada = $faker->horaEntre(7, 10);
            $horaSalida = $faker->horaEntre(15, 20);

            $data = [
                'Fecha' => $fecha,
                'HoraEntrada' => $horaEntrada,
                'HoraSalida' => $horaSalida,
                'PracticanteID' => $practicanteID,
                'TurnoID' => $turnoID,
            ];

            $cols = implode(', ', array_keys($data));
            $vals = implode(', ', array_map(fn($k) => ":$k", array_keys($data)));
            $sql = "INSERT INTO Asistencia ({$cols}) VALUES ({$vals})";
            $stmt = $db->prepare($sql);
            foreach ($data as $k => &$v) $stmt->bindValue(":$k", $v);
            $stmt->execute();
            $asistencias++;
        }

        echo "AsistenciaSeeder: {$asistencias} asistencia(s) insertada(s)\n";
    }
}

class SolicitudSeeder
{
    public static function run(?int $cantidad = null, ?array $practicanteIDs = null, ?array $areaIDs = null): void
    {
        $db = \App\Config\Database::getInstance()->getConnection();
        $faker = \Database\Factories\Factory::faker();

        if (!$practicanteIDs) {
            $stmt = $db->query("SELECT practicanteID FROM Practicante");
            $practicanteIDs = array_column($stmt->fetchAll(), 'practicanteID');
        }
        
        if (!$areaIDs) {
            $stmt = $db->query("SELECT areaID FROM Area");
            $areaIDs = array_column($stmt->fetchAll(), 'areaID');
        }

        if (empty($practicanteIDs) || empty($areaIDs)) {
            echo "SolicitudSeeder: ERROR - No hay practicantes o areas\n";
            return;
        }

        $cantidad = $cantidad ?? 20;
        $solicitudes = 0;

        for ($i = 0; $i < $cantidad; $i++) {
            $data = [
                'FechaSolicitud' => $faker->fechaPasada(30, 90),
                'EstadoID' => $faker->estadoID([3, 4, 9]),
                'PracticanteID' => $practicanteIDs[array_rand($practicanteIDs)],
                'AreaID' => $areaIDs[array_rand($areaIDs)],
            ];

            $cols = implode(', ', array_keys($data));
            $vals = implode(', ', array_map(fn($k) => ":$k", array_keys($data)));
            $sql = "INSERT INTO SolicitudPracticas ({$cols}) VALUES ({$vals})";
            $stmt = $db->prepare($sql);
            foreach ($data as $k => &$v) $stmt->bindValue(":$k", $v);
            $stmt->execute();
            $solicitudes++;
        }

        echo "SolicitudSeeder: {$solicitudes} solicitud(es) insertada(s)\n";
    }
}