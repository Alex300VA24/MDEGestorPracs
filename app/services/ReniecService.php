<?php

namespace App\Services;

use App\Core\EnvLoader;

class ReniecService
{
    private const API_URL = "https://ws2.pide.gob.pe/Rest/RENIEC/Consultar";

    /**
     * Consulta los datos de una persona en RENIEC por DNI
     */
    public function consultar(string $dni): array
    {
        $dniUsuario = EnvLoader::get('RENIEC_DNI_USUARIO');
        $rucUsuario = EnvLoader::get('RENIEC_RUC_USUARIO');
        $password   = EnvLoader::get('RENIEC_PASSWORD');

        if (empty($dniUsuario) || empty($rucUsuario) || empty($password)) {
            throw new \Exception("Error de configuración: credenciales RENIEC no configuradas");
        }

        $dniConsulta = substr($dni, 0, 8);
        if (!preg_match('/^\d{8}$/', $dniConsulta)) {
            throw new \Exception("DNI inválido para consulta RENIEC");
        }

        $data = [
            "PIDE" => [
                "nuDniConsulta" => $dniConsulta,
                "nuDniUsuario"  => $dniUsuario,
                "nuRucUsuario"  => $rucUsuario,
                "password"      => $password
            ]
        ];

        $jsonData = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        $ch = curl_init(self::API_URL . "?out=json");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => "POST",
            CURLOPT_HTTPHEADER     => [
                "Content-Type: application/json",
                "Accept: application/json"
            ],
            CURLOPT_POSTFIELDS     => $jsonData,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT        => 30
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error_msg = curl_errno($ch) ? curl_error($ch) : null;
        curl_close($ch);

        if ($error_msg) {
            throw new \Exception("Error de conexión con RENIEC: $error_msg");
        }

        if ($httpCode !== 200) {
            throw new \Exception("Error en consulta RENIEC (HTTP $httpCode)");
        }

        $result = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Error al decodificar respuesta de RENIEC");
        }

        return $this->parseResponse($result);
    }

    /**
     * Valida que los nombres proporcionados coincidan con los registrados en RENIEC
     */
    public function validarCoincidencia(string $dni, string $nombres, string $apellidoPaterno, string $apellidoMaterno = ''): void
    {
        $reniecData = $this->consultar($dni);

        $inputNombres         = $this->normalizar($nombres);
        $inputApPat           = $this->normalizar($apellidoPaterno);
        $inputApMat           = $this->normalizar($apellidoMaterno);
        $reniecNombres        = $this->normalizar($reniecData['nombres']);
        $reniecApPat          = $this->normalizar($reniecData['apellidoPaterno']);
        $reniecApMat          = $this->normalizar($reniecData['apellidoMaterno']);

        $errores = [];
        if ($inputNombres !== $reniecNombres) {
            $errores[] = "Nombres no coinciden (RENIEC: '{$reniecData['nombres']}')";
        }
        if ($inputApPat !== $reniecApPat) {
            $errores[] = "Apellido paterno no coincide (RENIEC: '{$reniecData['apellidoPaterno']}')";
        }
        if (!empty($inputApMat) && $inputApMat !== $reniecApMat) {
            $errores[] = "Apellido materno no coincide (RENIEC: '{$reniecData['apellidoMaterno']}')";
        }

        if (!empty($errores)) {
            throw new \Exception("Los datos no coinciden con RENIEC: " . implode("; ", $errores));
        }
    }

    private function parseResponse(array $response): array
    {
        $data = $response['PIDE'] ?? $response['RENIEC'] ?? $response;

        $nombres         = $data['nombres'] ?? $data['Nombres'] ?? null;
        $apellidoPaterno = $data['apellidoPaterno'] ?? $data['ApellidoPaterno'] ?? $data['apellido_paterno'] ?? null;
        $apellidoMaterno = $data['apellidoMaterno'] ?? $data['ApellidoMaterno'] ?? $data['apellido_materno'] ?? null;

        if (!$nombres || !$apellidoPaterno) {
            throw new \Exception("RENIEC: No se encontraron datos para el DNI ingresado");
        }

        return [
            'nombres'         => trim($nombres),
            'apellidoPaterno' => trim($apellidoPaterno),
            'apellidoMaterno' => trim($apellidoMaterno ?? ''),
        ];
    }

    private function normalizar(string $texto): string
    {
        $texto = strtoupper(trim($texto));
        $texto = str_replace(
            ['Á', 'É', 'Í', 'Ó', 'Ú', 'Ü', 'Ñ'],
            ['A', 'E', 'I', 'O', 'U', 'U', 'N'],
            $texto
        );
        $texto = preg_replace('/\s+/', ' ', $texto);
        return trim($texto);
    }
}
