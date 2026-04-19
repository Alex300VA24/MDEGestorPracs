<?php

namespace Database\Factories;

require_once __DIR__ . '/Factory.php';

class CargoFactory extends Factory
{
    private static array $cargos = [
        ['nombreCargo' => 'Gerente RRHH', 'descripcion' => 'Responsable de la gestion de recursos humanos'],
        ['nombreCargo' => 'Gerente de Área', 'descripcion' => 'Responsable de un area especifica'],
        ['nombreCargo' => 'Usuario de Área', 'descripcion' => 'Usuario operativo de un area'],
        ['nombreCargo' => 'Gerente de Sistemas', 'descripcion' => 'Responsable del area de tecnologias'],
    ];

    public static function create(array $overrides = []): int
    {
        $data = $overrides['nombreCargo'] ?? self::$cargos[array_rand(self::$cargos)];
        if (is_array($data)) {
            $cargo = $data;
        } else {
            $cargo = self::$cargos[array_rand(self::$cargos)];
        }

        return self::insert('Cargo', array_merge($cargo, $overrides));
    }

    public static function createMany(int $count, array $overrides = []): array
    {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $ids[] = self::create($overrides);
        }
        return $ids;
    }
}