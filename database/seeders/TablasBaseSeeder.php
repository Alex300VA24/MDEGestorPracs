<?php

namespace Database\Seeders;

require_once __DIR__ . '/../factories/CargoFactory.php';
require_once __DIR__ . '/../factories/AreaFactory.php';
require_once __DIR__ . '/../factories/EstadoFactory.php';
require_once __DIR__ . '/../factories/TurnoFactory.php';

use Database\Factories\CargoFactory;
use Database\Factories\AreaFactory;
use Database\Factories\EstadoFactory;
use Database\Factories\TurnoFactory;

class AreaSeeder
{
    public static function run(): void
    {
        $areas = [
            ['NombreArea' => 'Gerencia de Recursos Humanos', 'Descripcion' => 'Área encargada del personal'],
            ['NombreArea' => 'Subgerencia de Informatica y Sistemas', 'Descripcion' => 'Área de soporte y desarrollo de software'],
            ['NombreArea' => 'Subgerencia de Contabilidad', 'Descripcion' => 'Área de gestión contable y financiera'],
            ['NombreArea' => 'Gerencia de Administracion y Finanzas', 'Descripcion' => ''],
            ['NombreArea' => 'Gerencia de Administracion Tributaria', 'Descripcion' => ''],
            ['NombreArea' => 'Gerencia de Fiscalizacion y Control', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Tesoreria', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Abastecimiento y Control Patrimonial', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Recaudacion y Registro Tributario', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Control y Fiscalizacion Tributaria', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Desarrollo de RRHH', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Supervision, Seguridad y Salud en el Trabajo', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Fiscalizacion', 'Descripcion' => ''],
            ['NombreArea' => 'Gerencia de Asesoria Juridica', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Planificacion y Modernizacion Institucional', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Presupuesto y Estadistica', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Licencias y Comercializacion', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Turismo, Promocion e Impulso Empresarial', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Educacion', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Juventud, Deporte y Cultura', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Salud', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Programas Sociales e Inclusion', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Habilitacion Urbana y Catastro', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Estudios y Proyectos de Infraestructuras', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Obras', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Mantenimiento y Obras Publicas', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Limpieza Publica', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Areas Verdes', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Seguridad Ciudadana', 'Descripcion' => ''],
            ['NombreArea' => 'Subgerencia de Defensa Civil y GRD.', 'Descripcion' => ''],
            ['NombreArea' => 'Secretaria General', 'Descripcion' => ''],
            ['NombreArea' => 'Gerencia Municipal', 'Descripcion' => ''],
            ['NombreArea' => 'Procuraduria Publica Municipal', 'Descripcion' => ''],
            ['NombreArea' => 'Alcaldia', 'Descripcion' => ''],
            ['NombreArea' => 'Organo de Control Institucional', 'Descripcion' => ''],
        ];

        foreach ($areas as $area) {
            $db = \App\Config\Database::getInstance()->getConnection();
            $cols = implode(', ', array_keys($area));
            $vals = implode(', ', array_map(fn($k) => ":$k", array_keys($area)));
            $sql = "INSERT INTO Area ({$cols}) VALUES ({$vals})";
            $stmt = $db->prepare($sql);
            foreach ($area as $k => &$v) $stmt->bindValue(":$k", $v);
            $stmt->execute();
        }
        echo "AreaSeeder: " . count($areas) . " areas insertadas\n";
    }
}

class CargoSeeder
{
    public static function run(): void
    {
        $cargos = [
            ['nombreCargo' => 'Gerente RRHH', 'descripcion' => 'Responsable de la gestion de recursos humanos'],
            ['nombreCargo' => 'Gerente de Área', 'descripcion' => 'Responsable de un area especifica'],
            ['nombreCargo' => 'Usuario de Área', 'descripcion' => 'Usuario operativo de un area'],
            ['nombreCargo' => 'Gerente de Sistemas', 'descripcion' => 'Responsable del area de tecnologias'],
        ];

        $db = \App\Config\Database::getInstance()->getConnection();
        foreach ($cargos as $cargo) {
            $cols = implode(', ', array_keys($cargo));
            $vals = implode(', ', array_map(fn($k) => ":$k", array_keys($cargo)));
            $sql = "INSERT INTO Cargo ({$cols}) VALUES ({$vals})";
            $stmt = $db->prepare($sql);
            foreach ($cargo as $k => &$v) $stmt->bindValue(":$k", $v);
            $stmt->execute();
        }
        echo "CargoSeeder: " . count($cargos) . " cargos insertados\n";
    }
}

class EstadoSeeder
{
    public static function run(): void
    {
        $estados = [
            ['Abreviatura' => 'ACT', 'Descripcion' => 'Activo', 'EntidadAplicable' => 'Usuario'],
            ['Abreviatura' => 'INA', 'Descripcion' => 'Inactivo', 'EntidadAplicable' => 'Usuario'],
            ['Abreviatura' => 'REV', 'Descripcion' => 'En Revision', 'EntidadAplicable' => 'SolicitudPracticas'],
            ['Abreviatura' => 'APR', 'Descripcion' => 'Aprobado', 'EntidadAplicable' => 'SolicitudPracticas'],
            ['Abreviatura' => 'REC', 'Descripcion' => 'Rechazado', 'EntidadAplicable' => 'Practicante'],
            ['Abreviatura' => 'PEN', 'Descripcion' => 'Pendiente', 'EntidadAplicable' => 'Practicante'],
            ['Abreviatura' => 'VIG', 'Descripcion' => 'Vigente', 'EntidadAplicable' => 'Practicante'],
            ['Abreviatura' => 'FIN', 'Descripcion' => 'Finalizado', 'EntidadAplicable' => 'Practicante'],
            ['Abreviatura' => 'NEG', 'Descripcion' => 'Negada', 'EntidadAplicable' => 'SolicitudPracticas'],
        ];

        $db = \App\Config\Database::getInstance()->getConnection();
        foreach ($estados as $estado) {
            $cols = implode(', ', array_keys($estado));
            $vals = implode(', ', array_map(fn($k) => ":$k", array_keys($estado)));
            $sql = "INSERT INTO Estado ({$cols}) VALUES ({$vals})";
            $stmt = $db->prepare($sql);
            foreach ($estado as $k => &$v) $stmt->bindValue(":$k", $v);
            $stmt->execute();
        }
        echo "EstadoSeeder: " . count($estados) . " estados insertados\n";
    }
}

class TurnoSeeder
{
    public static function run(): void
    {
        $turnos = [
            ['descripcion' => 'Mañana', 'horaInicio' => '08:00:00', 'horaFin' => '13:00:00'],
        ['descripcion' => 'Tarde', 'horaInicio' => '14:00:00', 'horaFin' => '16:30:00'],

        ];

        $db = \App\Config\Database::getInstance()->getConnection();
        foreach ($turnos as $turno) {
            $cols = implode(', ', array_keys($turno));
            $vals = implode(', ', array_map(fn($k) => ":$k", array_keys($turno)));
            $sql = "INSERT INTO Turno ({$cols}) VALUES ({$vals})";
            $stmt = $db->prepare($sql);
            foreach ($turno as $k => &$v) $stmt->bindValue(":$k", $v);
            $stmt->execute();
        }
        echo "TurnoSeeder: " . count($turnos) . " turnos insertados\n";
    }
}