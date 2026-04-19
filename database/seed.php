<?php

require_once __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/factories/Factory.php';
require_once __DIR__ . '/seeders/TablasBaseSeeder.php';
require_once __DIR__ . '/seeders/EntidadesSeeder.php';

use Database\Seeders\AreaSeeder;
use Database\Seeders\CargoSeeder;
use Database\Seeders\EstadoSeeder;
use Database\Seeders\TurnoSeeder;
use Database\Seeders\UsuarioSeeder;
use Database\Seeders\PracticanteSeeder;
use Database\Seeders\AsistenciaSeeder;
use Database\Seeders\SolicitudSeeder;

class DatabaseSeeder
{
    public static function run(array $options = []): void
    {
        $usuarios = $options['usuarios'] ?? 15;
        $practicantes = $options['practicantes'] ?? 25;
        $asistencias = $options['asistencias'] ?? 100;
        $solicitudes = $options['solicitudes'] ?? 20;

        echo "=====================================\n";
        echo "  DATABASE SEEDER - MDEGestorPracs\n";
        echo "=====================================\n\n";

        echo "=== Tablas Base ===\n";
        AreaSeeder::run();
        CargoSeeder::run();
        EstadoSeeder::run();
        TurnoSeeder::run();

        echo "\n=== Entidades ===\n";
        $usuarioIDs = UsuarioSeeder::run($usuarios);
        $practicanteIDs = PracticanteSeeder::run($practicantes);

        if (!empty($practicanteIDs)) {
            $db = \App\Config\Database::getInstance()->getConnection();
            $stmt = $db->query("SELECT turnoID FROM Turno");
            $turnoIDs = array_column($stmt->fetchAll(), 'turnoID');
            
            if (!empty($turnoIDs)) {
                AsistenciaSeeder::run($asistencias, $practicanteIDs, $turnoIDs);
            }

            $stmt = $db->query("SELECT areaID FROM Area");
            $areaIDs = array_column($stmt->fetchAll(), 'areaID');
            
            if (!empty($areaIDs)) {
                SolicitudSeeder::run($solicitudes, $practicanteIDs, $areaIDs);
            }
        }

        echo "\n=====================================\n";
        echo "  SEED COMPLETADO EXITOSAMENTE\n";
        echo "=====================================\n";
    }

    public static function truncate(array $tablas): void
    {
        $db = \App\Config\Database::getInstance()->getConnection();
        
        echo "Limpiando tablas...\n";
        
        $orden = [
            'DocumentoSolicitud',
            'Mensajes',
            'Asistencia', 
            'PracticanteTurno',
            'SolicitudPracticas', 
            'Practicante', 
            'Usuario', 
            'Turno', 
            'Estado', 
            'Cargo', 
            'Area'
        ];
        
        foreach ($orden as $tabla) {
            if (in_array($tabla, $tablas)) {
                try {
                    $db->exec("DELETE FROM {$tabla}");
                    echo "  - {$tabla} vaciada\n";
                } catch (\Exception $e) {
                    echo "  - {$tabla} ERROR: " . $e->getMessage() . "\n";
                }
            }
        }
        
        echo "Reiniciando identities...\n";
        $tablasIdentity = ['Area', 'Cargo', 'Estado', 'Turno', 'Usuario', 'Practicante', 'SolicitudPracticas', 'Asistencia'];
        foreach ($tablasIdentity as $tabla) {
            try {
                $db->exec("DBCC CHECKIDENT ('[dbo].[{$tabla}]', RESEED, 0)");
                echo "  - {$tabla} identity reiniciada\n";
            } catch (\Exception $e) {
                echo "  - {$tabla} identity: " . $e->getMessage() . "\n";
            }
        }
    }
}

if (php_sapi_name() === 'cli' && isset($argv[1])) {
    $command = $argv[1];
    
    if ($command === 'seed') {
        $options = [];
        if (isset($argv[2])) {
            $parts = explode(':', $argv[2]);
            if (count($parts) === 2) {
                list($key, $value) = $parts;
                $options[$key] = (int) $value;
            }
        }
        DatabaseSeeder::run($options);
    } elseif ($command === 'refresh') {
        $tablas = ['DocumentoSolicitud', 'Mensajes', 'Asistencia', 'PracticanteTurno', 'SolicitudPracticas', 'Practicante', 'Usuario', 'Turno', 'Estado', 'Cargo', 'Area'];
        DatabaseSeeder::truncate($tablas);
        DatabaseSeeder::run();
    } elseif ($command === 'help') {
        echo "Usage:\n";
        echo "  php database/seed.php seed              - Ejecutar seed completo\n";
        echo "  php database/seed.php seed usuarios:10  - Ejecutar con opciones (usuarios:10)\n";
        echo "  php database/seed.php refresh          - Limpiar y reseedear\n";
        echo "  php database/seed.php help             - Mostrar esta ayuda\n";
    } else {
        echo "Comando desconocido: {$command}\n";
        echo "Ejecuta: php database/seed.php help\n";
    }
} else {
    echo "Ejecutar desde CLI: php database/seed.php seed\n";
}