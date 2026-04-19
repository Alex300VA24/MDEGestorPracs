<?php

namespace Database\Factories;

require_once __DIR__ . '/Factory.php';

class AreaFactory extends Factory
{
    private static array $areas = [
        ['nombreArea' => 'Gerencia de Recursos Humanos', 'descripcion' => 'Gestion de personal y talento humano'],
        ['nombreArea' => 'Subgerencia de Informatica y Sistemas', 'descripcion' => 'Tecnologias de informacion y comunicaciones'],
        ['nombreArea' => 'Subgerencia de Contabilidad', 'descripcion' => 'Gestion financiera y contable'],
        ['nombreArea' => 'Legal', 'descripcion' => 'Asesoria juridica y gestion documental'],
        ['nombreArea' => 'Gestion de Proyectos', 'descripcion' => 'Planificacion y ejecucion de proyectos'],
        ['nombreArea' => 'Atencion al Cliente', 'descripcion' => 'Soporte y atencion al ciudadano'],
        ['nombreArea' => 'Marketing', 'descripcion' => 'Promocion y comunicaciones institucionales'],
        ['nombreArea' => 'Logistica', 'descripcion' => 'Gestion de recursos y Cadena de suministro'],
    ];

    public static function create(array $overrides = []): int
    {
        $data = self::faker()->bool() 
            ? self::$areas[array_rand(self::$areas)] 
            : array_merge(self::$areas[array_rand(self::$areas)], [
                'nombreArea' => self::faker()->area() . ' ' . random_int(1, 99),
                'descripcion' => 'Area generada automaticamente'
            ]);

        return self::insert('Area', array_merge($data, $overrides));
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