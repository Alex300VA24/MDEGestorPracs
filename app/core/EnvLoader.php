<?php

namespace App\Core;

/**
 * Cargador de variables de entorno desde archivo .env
 * Centraliza el parsing para evitar duplicación en Database y config/app.php
 */
class EnvLoader
{
    private static bool $loaded = false;

    /**
     * Carga el archivo .env en $_ENV y getenv().
     * Idempotente: solo carga una vez por ciclo de vida del proceso.
     */
    public static function load(string $envFile): void
    {
        if (self::$loaded) {
            return;
        }

        if (!file_exists($envFile)) {
            return;
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $line = trim($line);

            // Ignorar comentarios y líneas sin '='
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }

            [$name, $value] = explode('=', $line, 2);
            $name  = trim($name);
            $value = trim($value);

            // Eliminar comillas opcionales del valor
            if (strlen($value) >= 2 && $value[0] === '"' && $value[-1] === '"') {
                $value = substr($value, 1, -1);
            } elseif (strlen($value) >= 2 && $value[0] === "'" && $value[-1] === "'") {
                $value = substr($value, 1, -1);
            }

            if (!array_key_exists($name, $_ENV)) {
                $_ENV[$name]  = $value;
                putenv("$name=$value");
            }
        }

        self::$loaded = true;
    }

    /**
     * Obtener una variable de entorno con valor por defecto.
     */
    public static function get(string $key, $default = null)
    {
        $value = $_ENV[$key] ?? getenv($key);
        return ($value !== false && $value !== null) ? $value : $default;
    }

    /**
     * Obtener una variable como booleano.
     */
    public static function bool(string $key, bool $default = false): bool
    {
        $value = self::get($key);
        if ($value === null) {
            return $default;
        }
        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}
