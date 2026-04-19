<?php

namespace App\Helpers;

/**
 * Clase de sanitización centralizada
 * Elimina la duplicación entre BaseController y BaseService
 */
class Sanitizer
{

    /**
     * Sanitizar un string contra XSS
     */
    public static function sanitizeString(string $string): string
    {
        return htmlspecialchars(strip_tags(trim($string)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitizar un array de datos recursivamente
     */
    public static function sanitizeData(array $data): array
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $sanitized[$key] = self::sanitizeString($value);
            } elseif (is_array($value)) {
                $sanitized[$key] = self::sanitizeData($value);
            } else {
                $sanitized[$key] = $value;
            }
        }

        return $sanitized;
    }
}
