<?php

namespace App\Helpers;

/**
 * Helper para validación y procesamiento de archivos subidos
 * Extraído de SolicitudController (SRP)
 */
class FileUploadHelper
{

    /**
     * Tipos MIME permitidos por defecto para documentos
     */
    private const DEFAULT_ALLOWED_MIMES = [
        'application/pdf',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/png',
        'image/jpeg'
    ];

    /**
     * Validar archivo subido
     */
    public static function validateUploadedFile(string $fieldName, int $maxSize = 5242880, array $allowedMimes = []): array
    {
        if (!isset($_FILES[$fieldName])) {
            throw new \Exception("No se encontró el archivo: $fieldName");
        }

        $file = $_FILES[$fieldName];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('Error al subir el archivo: ' . self::getUploadErrorMessage($file['error']));
        }

        if (!file_exists($file['tmp_name'])) {
            throw new \Exception('No se pudo acceder al archivo');
        }

        if ($file['size'] <= 0 || $file['size'] > $maxSize) {
            $maxSizeMB = $maxSize / 1048576;
            throw new \Exception("El archivo excede el tamaño permitido ({$maxSizeMB}MB)");
        }

        // Validar tipo MIME
        $mimes = !empty($allowedMimes) ? $allowedMimes : self::DEFAULT_ALLOWED_MIMES;

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : null;
        if ($finfo) finfo_close($finfo);

        if (!$mime || !in_array($mime, $mimes, true)) {
            throw new \Exception('Tipo de archivo no permitido. Use PDF, DOCX, PNG o JPEG');
        }

        return $file;
    }

    /**
     * Normalizar tipo de documento
     */
    public static function normalizeDocumentType(string $tipo): string
    {
        $tipo = strtolower(trim($tipo));
        $tipo = str_replace([' ', '-'], '_', $tipo);
        $tipo = iconv('UTF-8', 'ASCII//TRANSLIT', $tipo);
        return $tipo;
    }

    /**
     * Obtener mensaje de error de upload
     */
    public static function getUploadErrorMessage(int $errorCode): string
    {
        $errors = [
            UPLOAD_ERR_INI_SIZE   => 'El archivo excede el tamaño máximo permitido por el servidor',
            UPLOAD_ERR_FORM_SIZE  => 'El archivo excede el tamaño máximo permitido por el formulario',
            UPLOAD_ERR_PARTIAL    => 'El archivo se subió parcialmente',
            UPLOAD_ERR_NO_FILE    => 'No se subió ningún archivo',
            UPLOAD_ERR_NO_TMP_DIR => 'Falta la carpeta temporal',
            UPLOAD_ERR_CANT_WRITE => 'Error al escribir el archivo en disco',
            UPLOAD_ERR_EXTENSION  => 'Una extensión de PHP detuvo la subida del archivo'
        ];

        return $errors[$errorCode] ?? 'Error desconocido al subir archivo';
    }
}
