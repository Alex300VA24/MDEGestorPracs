<?php

namespace Database\Factories;

use PDO;

class Factory
{
    protected static ?PDO $db = null;

    protected static function getDb(): PDO
    {
        if (self::$db === null) {
            self::$db = \App\Config\Database::getInstance()->getConnection();
        }
        return self::$db;
    }

    protected static function insert(string $table, array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_map(fn($k) => ":$k", array_keys($data)));

        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $stmt = self::getDb()->prepare($sql);

        foreach ($data as $key => &$value) {
            $stmt->bindValue(":$key", $value);
        }

        $stmt->execute();
        return (int) self::getDb()->lastInsertId();
    }

    protected static function lastId(string $sequence = null): int
    {
        return (int) self::getDb()->lastInsertId($sequence);
    }

    public static function faker(): Faker
    {
        return Faker::getInstance();
    }
}

class Faker
{
    private static ?Faker $instance = null;
    private array $nombres = ['Juan', 'Maria', 'Carlos', 'Ana', 'Luis', 'Sofia', 'Miguel', 'Carmen', 'Pedro', 'Rosa', 'Jorge', 'Lucia', 'Fernando', 'Patricia', 'Ricardo', 'Monica', 'Alberto', 'Silvia', 'Daniel', 'Elena'];
    private array $apellidos = ['Garcia', 'Lopez', 'Rodriguez', 'Martinez', 'Hernandez', 'Gonzalez', 'Perez', 'Sanchez', 'Ramirez', 'Torres', 'Flores', 'Rivera', 'Gomez', 'Diaz', 'Reyes', 'Cruz', 'Morales', 'Ortiz', 'Gutierrez', 'Chavez'];
    private array $carreras = ['Ingenieria de Sistemas', 'Ingenieria Civil', 'Ingenieria Industrial', 'Administracion', 'Contabilidad', 'Economia', 'Derecho', 'Educacion', 'Medicina', 'Enfermeria'];
    private array $universidades = ['Universidad Nacional Mayor de San Marcos', 'Universidad Peruana Cayetano Heredia', 'Universidad de Lima', 'Pontificia Universidad Catolica del Peru', 'Universidad San Martin de Porres', 'Universidad Peruana de Ciencias Aplicadas', 'Universidad Nacional de Ingenieria'];
    private array $direcciones = ['Av. Lima 123', 'Jr. Amazonas 456', 'Av. Javier Prado 789', 'Calle Los Olivos 234', 'Av. Universitaria 567', 'Jr. La Merced 890', 'Av. Venezuela 345', 'Calle San Juan 678'];
    private array $areas = ['Recursos Humanos', 'Sistemas', 'Contabilidad', 'Legal', 'Gestion de Proyectos', 'Atencion al Cliente', 'Marketing', 'Logistica'];
    private array $cargos = ['Gerente RRHH', 'Gerente de Área', 'Usuario de Área', 'Gerente de Sistemas'];
    private array $generos = ['M', 'F'];

    private function __construct() {}

    public static function getInstance(): Faker
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function nombre(): string
    {
        return $this->nombres[array_rand($this->nombres)];
    }

    public function apellido(): string
    {
        return $this->apellidos[array_rand($this->apellidos)];
    }

    public function nombreCompleto(): string
    {
        return $this->nombre() . ' ' . $this->apellido();
    }

    public function dni(): string
    {
        return str_pad((string) random_int(10000000, 99999999), 8, '0', STR_PAD_LEFT);
    }

    public function cui(): string
    {
        return str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT);
    }

    public function email(?string $nombre = null): string
    {
        $nombre = $nombre ?? $this->nombre();
        $apellido = $this->apellido();
        $dominios = ['gmail.com', 'hotmail.com', 'outlook.com', 'university.edu.pe'];
        return strtolower($nombre . '.' . $apellido . '@' . $dominios[array_rand($dominios)]);
    }

    public function telefono(): string
    {
        return '9' . str_pad((string) random_int(100000000, 999999999), 9, '0', STR_PAD_LEFT);
    }

    public function direccion(): string
    {
        return $this->direcciones[array_rand($this->direcciones)] . ', Lima';
    }

    public function carrera(): string
    {
        return $this->carreras[array_rand($this->carreras)];
    }

    public function universidad(): string
    {
        return $this->universidades[array_rand($this->universidades)];
    }

    public function genero(): string
    {
        return $this->generos[array_rand($this->generos)];
    }

    public function area(): string
    {
        return $this->areas[array_rand($this->areas)];
    }

    public function cargo(): string
    {
        return $this->cargos[array_rand($this->cargos)];
    }

    public function fechaPasada(int $diasMin = 30, int $diasMax = 365): string
    {
        $dias = random_int($diasMin, $diasMax);
        return date('Y-m-d', strtotime("-{$dias} days"));
    }

    public function fechaFutura(int $diasMin = 30, int $diasMax = 180): string
    {
        $dias = random_int($diasMin, $diasMax);
        return date('Y-m-d', strtotime("+{$dias} days"));
    }

    public function fechaReciente(int $diasMax = 30): string
    {
        $dias = random_int(0, $diasMax);
        return date('Y-m-d', strtotime("-{$dias} days"));
    }

    public function hora(): string
    {
        return sprintf('%02d:%02d:00', random_int(7, 20), random_int(0, 59));
    }

    public function horaEntre(int $horaMin, int $horaMax): string
    {
        return sprintf('%02d:%02d:00', random_int($horaMin, $horaMax), random_int(0, 59));
    }

    public function bool(): bool
    {
        return random_int(0, 1) === 1;
    }

    public function estadoID(?array $valores = null): int
    {
        $estados = $valores ?? [1, 2, 3, 4];
        return $estados[array_rand($estados)];
    }

    public function randomInt(int $min, int $max): int
    {
        return random_int($min, $max);
    }

    public function randomId(array $ids): int
    {
        return $ids[array_rand($ids)];
    }
}