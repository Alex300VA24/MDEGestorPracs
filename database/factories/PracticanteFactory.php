<?php

namespace Database\Factories;

require_once __DIR__ . '/Factory.php';

class PracticanteFactory extends Factory
{
    public static function create(array $overrides = []): int
    {
        $faker = self::faker();
        
        $nombres = $faker->nombre();
        $apellidoPaterno = $faker->apellido();
        $apellidoMaterno = $faker->apellido();
        $email = $faker->email($nombres);

        $data = [
            'dni' => $faker->dni(),
            'nombres' => $nombres,
            'apellidoPaterno' => $apellidoPaterno,
            'apellidoMaterno' => $apellidoMaterno,
            'genero' => $faker->genero(),
            'carrera' => $faker->carrera(),
            'email' => $email,
            'telefono' => $faker->telefono(),
            'direccion' => $faker->direccion(),
            'universidad' => $faker->universidad(),
            'fechaEntrada' => $overrides['fechaEntrada'] ?? $faker->fechaPasada(60, 180),
            'fechaSalida' => $overrides['fechaSalida'] ?? $faker->fechaFutura(30, 150),
            'fechaRegistro' => $faker->fechaPasada(30, 365),
            'estadoID' => $overrides['estadoID'] ?? $faker->estadoID([1, 2]),
        ];

        return self::insert('Practicante', array_merge($data, $overrides));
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