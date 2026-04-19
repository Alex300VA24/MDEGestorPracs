<?php

namespace Database\Factories;

require_once __DIR__ . '/Factory.php';

class AsistenciaFactory extends Factory
{
    public static function create(array $overrides = []): int
    {
        $faker = self::faker();
        $fecha = $overrides['fecha'] ?? $faker->fechaReciente(30);

        $horaEntrada = $faker->horaEntre(7, 10);
        $horaSalida = $faker->horaEntre(15, 20);

        $data = [
            'fecha' => $fecha,
            'horaEntrada' => $horaEntrada,
            'horaSalida' => $horaSalida,
            'practicanteID' => $overrides['practicanteID'] ?? null,
            'turnoID' => $overrides['turnoID'] ?? null,
        ];

        return self::insert('Asistencia', array_merge($data, $overrides));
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