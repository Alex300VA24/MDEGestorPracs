<?php

namespace Database\Factories;

require_once __DIR__ . '/Factory.php';

class UsuarioFactory extends Factory
{
    public static function create(array $overrides = []): int
    {
        $faker = self::faker();
        
        $nombres = $faker->nombre();
        $apellidoPaterno = $faker->apellido();
        $apellidoMaterno = $faker->apellido();
        $nombreUsuario = strtolower($nombres[0] . $apellidoPaterno . random_int(1, 99));

        $data = [
            'nombreUsuario' => $nombreUsuario,
            'nombres' => $nombres,
            'apellidoPaterno' => $apellidoPaterno,
            'apellidoMaterno' => $apellidoMaterno,
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'dni' => $faker->dni(),
            'cui' => $faker->cui(),
            'estado' => 'Activo',
            'estadoID' => $faker->estadoID([1, 2]),
            'cargoID' => $overrides['cargoID'] ?? null,
            'areaID' => $overrides['areaID'] ?? null,
        ];

        return self::insert('Usuario', array_merge($data, $overrides));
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