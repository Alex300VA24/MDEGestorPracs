<?php

namespace App\Helpers;

use App\Security\InputValidator;

/**
 * Validador centralizado
 * Unifica validateId, validateRequired, validateEmail, etc.
 * que antes estaban duplicados en BaseController y BaseService
 */
class Validator
{

    /**
     * Validar que un ID sea válido (numérico y positivo)
     */
    public static function validateId($id, string $fieldName = 'ID'): void
    {
        if (empty($id) || !is_numeric($id) || $id <= 0) {
            throw new \Exception("$fieldName inválido");
        }

        InputValidator::validateInt($id, 1);
    }

    /**
     * Validar campos requeridos en un array de datos
     */
    public static function validateRequired(array $data, array $requiredFields): void
    {
        $missing = [];

        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || (is_string($data[$field]) && trim($data[$field]) === '')) {
                $missing[] = $field;
            }
        }

        if (!empty($missing)) {
            throw new \Exception('Campos requeridos faltantes: ' . implode(', ', $missing));
        }
    }

    /**
     * Validar formato de email
     */
    public static function validateEmail(string $email, string $fieldName = 'Email'): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("$fieldName no tiene un formato válido");
        }
    }

    /**
     * Validar DNI (8 dígitos)
     */
    public static function validateDNI(string $dni): void
    {
        if (!preg_match('/^\d{8}$/', $dni)) {
            throw new \Exception('DNI debe tener 8 dígitos numéricos');
        }
    }

    /**
     * Validar fecha con formato específico
     */
    public static function validateDate(string $date, string $format = 'Y-m-d', string $fieldName = 'Fecha'): \DateTime
    {
        $d = \DateTime::createFromFormat($format, $date);
        if (!$d || $d->format($format) !== $date) {
            throw new \Exception("$fieldName no tiene un formato válido");
        }
        return $d;
    }

    /**
     * Validar rango de fechas
     */
    public static function validateDateRange(string $startDate, string $endDate, string $startFieldName = 'Fecha inicio', string $endFieldName = 'Fecha fin'): void
    {
        $start = strtotime($startDate);
        $end = strtotime($endDate);

        if ($start === false || $end === false) {
            throw new \Exception("Formato de fecha inválido");
        }

        if ($start >= $end) {
            throw new \Exception("$startFieldName debe ser anterior a $endFieldName");
        }
    }

    /**
     * Validar longitud de string
     */
    public static function validateStringLength(string $string, int $min, ?int $max = null, string $fieldName = 'Campo'): void
    {
        $length = strlen($string);

        if ($length < $min) {
            throw new \Exception("$fieldName debe tener al menos $min caracteres");
        }

        if ($max !== null && $length > $max) {
            throw new \Exception("$fieldName no debe exceder $max caracteres");
        }
    }

    /**
     * Validar que un valor esté en una lista permitida
     */
    public static function validateInList($value, array $allowedValues, string $fieldName = 'Valor'): void
    {
        if (!in_array($value, $allowedValues, true)) {
            throw new \Exception("$fieldName debe ser uno de: " . implode(', ', $allowedValues));
        }
    }

    /**
     * Validar número en rango
     */
    public static function validateNumberRange($number, $min, $max, string $fieldName = 'Número'): void
    {
        if ($number < $min || $number > $max) {
            throw new \Exception("$fieldName debe estar entre $min y $max");
        }
    }

    /**
     * Validar archivo subido (tamaño y tipo MIME)
     */
    public static function validateFile(array $file, int $maxSize = 5242880, array $allowedMimeTypes = []): void
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('Error al subir el archivo');
        }

        if ($file['size'] > $maxSize) {
            $maxSizeMB = $maxSize / 1048576;
            throw new \Exception("El archivo excede el tamaño máximo permitido ({$maxSizeMB}MB)");
        }

        if (!empty($allowedMimeTypes)) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime, $allowedMimeTypes, true)) {
                throw new \Exception('Tipo de archivo no permitido');
            }
        }
    }
}
