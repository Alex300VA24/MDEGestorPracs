<?php

namespace Database\Factories;

require_once __DIR__ . '/Factory.php';

class TurnoFactory extends Factory
{
    private static array $turnos = [
        ['descripcion' => 'Mañana', 'horaInicio' => '08:00:00', 'horaFin' => '13:00:00'],
        ['descripcion' => 'Tarde', 'horaInicio' => '14:00:00', 'horaFin' => '16:30:00'],
    ];

    public static function create(array $overrides = []): int
    {
        $data = $overrides['descripcion'] ?? self::$turnos[array_rand(self::$turnos)];
        if (is_array($data)) {
            $turno = $data;
        } else {
            $turno = self::$turnos[array_rand(self::$turnos)];
        }

        return self::insert('Turno', array_merge($turno, $overrides));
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