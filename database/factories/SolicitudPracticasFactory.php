<?php

namespace Database\Factories;

require_once __DIR__ . '/Factory.php';

class SolicitudPracticasFactory extends Factory
{
    public static function create(array $overrides = []): int
    {
        $faker = self::faker();

        $data = [
            'fechaSolicitud' => $faker->fechaPasada(30, 90),
            'estadoID' => $overrides['estadoID'] ?? $faker->estadoID([1, 2, 3, 4]),
            'practicanteID' => $overrides['practicanteID'] ?? null,
            'areaID' => $overrides['areaID'] ?? null,
        ];

        return self::insert('SolicitudPracticas', array_merge($data, $overrides));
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