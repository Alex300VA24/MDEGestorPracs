<?php

namespace Database\Factories;

require_once __DIR__ . '/Factory.php';

class EstadoFactory extends Factory
{
    private static array $estados = [
        ['abreviatura' => 'ACT', 'descripcion' => 'Activo', 'entidadAplicable' => 'Usuario'],
        ['abreviatura' => 'INA', 'descripcion' => 'Inactivo', 'entidadAplicable' => 'Usuario'],
        ['abreviatura' => 'PEN', 'descripcion' => 'Pendiente', 'entidadAplicable' => 'Practicante'],
        ['abreviatura' => 'REC', 'descripcion' => 'Rechazado', 'entidadAplicable' => 'Practicante'],
        ['abreviatura' => 'VIG', 'descripcion' => 'Vigente', 'entidadAplicable' => 'Practicante'],
        ['abreviatura' => 'FIN', 'descripcion' => 'Finalizado', 'entidadAplicable' => 'Practicante'],
        ['abreviatura' => 'APR', 'descripcion' => 'Aprobado', 'entidadAplicable' => 'SolicitudPractica'],
        ['abreviatura' => 'REV', 'descripcion' => 'En Revision', 'entidadAplicable' => 'SolicitudPracticas'],
        ['abreviatura' => 'NEG', 'descripcion' => 'Negado', 'entidadAplicable' => 'SolicitudPracticas'],
    ];

    public static function create(array $overrides = []): int
    {
        $data = $overrides['abreviatura'] ?? self::$estados[array_rand(self::$estados)];
        if (is_array($data)) {
            $estado = $data;
        } else {
            $estado = self::$estados[array_rand(self::$estados)];
        }

        return self::insert('Estado', array_merge($estado, $overrides));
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