<?php

namespace App\Repositories;

use App\Contracts\SolicitudRepositoryInterface;
use PDO;
use PDOException;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use Dompdf\Dompdf;
use Dompdf\Options;

class SolicitudRepository extends BaseRepository implements SolicitudRepositoryInterface
{

    protected $table = 'SolicitudPracticas';
    protected $primaryKey = 'SolicitudID';

    // ==================== MÉTODOS DE DOCUMENTOS ====================

    /**
     * Obtener documentos por practicante
     */
    public function obtenerDocumentosPorPracticante($practicanteID)
    {
        $result = $this->executeSPPositional('sp_ObtenerDocumentosPorPracticante', [$practicanteID], 'all');
        return $this->formatBinaryResults($result);
    }

    /**
     * Obtener documento específico por tipo y practicante
     */
    public function obtenerDocumentoPorTipoYPracticante($practicanteID, $tipoDocumento)
    {
        $documento = $this->executeSPPositional(
            'sp_ObtenerDocumentoPorTipoYPracticante',
            [$practicanteID, $tipoDocumento],
            'one'
        );

        if ($documento && isset($documento['Archivo'])) {
            $documento['Archivo'] = $this->convertBinaryToBase64($documento['Archivo']);
        }
        error_log("Documento obtenido para PracticanteID $practicanteID, Tipo: $tipoDocumento - " . ($documento ? "Encontrado" : "No encontrado"));
        return $documento;
    }

    /**
     * Obtener documento por tipo y solicitud
     */
    public function obtenerDocumentoPorTipoYSolicitud($solicitudID, $tipoDocumento)
    {
        $sql = "
            SELECT 
                d.DocumentoID,
                d.SolicitudID,
                d.TipoDocumento,
                d.Observaciones,
                d.FechaSubida,
                d.Archivo
            FROM DocumentoSolicitud d
            WHERE d.SolicitudID = :solicitudID 
            AND d.TipoDocumento = :tipoDocumento
        ";

        $documento = $this->executeQuery($sql, [
            ':solicitudID' => $solicitudID,
            ':tipoDocumento' => $tipoDocumento
        ], 'one');

        if ($documento && isset($documento['Archivo'])) {
            $documento['Archivo'] = $this->convertBinaryToBase64($documento['Archivo']);

            if (isset($documento['FechaSubida'])) {
                $documento['FechaSubida'] = date('d/m/Y', strtotime($documento['FechaSubida']));
            }
        }

        return $documento;
    }

    /**
     * Obtener documentos de la solicitud activa del practicante
     */
    public function obtenerDocumentosSolicitudActiva($practicanteID)
    {
        $sql = "
            SELECT 
                d.DocumentoID,
                d.SolicitudID,
                d.TipoDocumento,
                d.Observaciones,
                d.FechaSubida,
                d.Archivo
            FROM DocumentoSolicitud d
            INNER JOIN SolicitudPracticas s ON d.SolicitudID = s.SolicitudID
            INNER JOIN Estado e ON s.EstadoID = e.EstadoID
            WHERE s.PracticanteID = :practicanteID
            AND e.Abreviatura IN ('PEN', 'REV', 'APR')
            ORDER BY d.FechaSubida DESC
        ";

        $documentos = $this->executeQuery(
            $sql,
            [':practicanteID' => $practicanteID],
            'all'
        );

        // 🔁 FORMATEO CORRECTO A BASE64
        foreach ($documentos as &$doc) {
            if (!empty($doc['Archivo'])) {
                $doc['Archivo'] = base64_encode($doc['Archivo']);
            }
        }

        return $documentos;
    }


    /**
     * Obtener documento por ID
     */
    public function obtenerPorID($documentoID)
    {
        $sql = "
            SELECT 
                d.DocumentoID,
                d.SolicitudID,
                d.TipoDocumento,
                d.Observaciones,
                d.FechaSubida,
                CONVERT(VARCHAR(MAX), CAST(d.Archivo AS VARBINARY(MAX)), 1) AS Archivo
            FROM DocumentoSolicitud d
            WHERE d.DocumentoID = :documentoID
        ";

        return $this->executeQuery($sql, [':documentoID' => $documentoID], 'one');
    }

    /**
     * Obtener documentos por solicitud
     */
    public function obtenerPorSolicitud($solicitudID)
    {
        $sql = "
            SELECT 
                d.DocumentoID,
                d.SolicitudID,
                d.TipoDocumento,
                d.Observaciones,
                d.FechaSubida,
                CONVERT(VARCHAR(MAX), CAST(d.Archivo AS VARBINARY(MAX)), 1) AS Archivo
            FROM DocumentoSolicitud d
            WHERE d.SolicitudID = :solicitudID
            ORDER BY d.FechaSubida DESC
        ";

        return $this->executeQuery($sql, [':solicitudID' => $solicitudID], 'all');
    }

    /**
     * Subir documento
     */
    public function subirDocumento($solicitudID, $tipo, $archivo, $observaciones = null)
    {
        error_log("Subiendo documento para SolicitudID: $solicitudID, Tipo: $tipo");
        error_log(print_r($archivo, true));
        return $this->executeSPWithLOB('sp_SubirDocumento', [
            'solicitudID' => (int)$solicitudID,
            'tipo' => $tipo,
            'archivo' => $archivo,
            'observaciones' => $observaciones
        ]);
    }

    /**
     * Actualizar documento
     */
    public function actualizarDocumento($solicitudID, $tipoDocumento, $archivo = null, $observaciones = null)
    {
        error_log('=== actualizarDocumento repository ===');
        error_log('solicitudID: ' . $solicitudID . ' tipo: ' . gettype($solicitudID));
        error_log('tipoDocumento: ' . $tipoDocumento);
        error_log('archivo: ' . ($archivo ? '存在 (' . strlen($archivo) . ' bytes)' : 'null'));
        
        if ($archivo !== null) {
            return $this->executeSPWithLOB('sp_ActualizarDocumento', [
                'solicitudID' => (int)$solicitudID,
                'tipoDocumento' => $tipoDocumento,
                'archivo' => $archivo,
                'observaciones' => $observaciones
            ]);
        } else {
            // Sin archivo, solo actualizar observaciones
            $sql = "EXEC sp_ActualizarDocumento @SolicitudID = ?, @TipoDocumento = ?, @Observaciones = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(1, (int)$solicitudID, PDO::PARAM_INT);
            $stmt->bindValue(2, $tipoDocumento, PDO::PARAM_STR);
            $stmt->bindValue(3, $observaciones, PDO::PARAM_STR);

            return $stmt->execute();
        }
    }

    /**
     * Crear documento
     */
    public function crearDocumento($solicitudID, $tipoDocumento, $archivo, $observaciones = null)
    {
        $sql = "
            INSERT INTO DocumentoSolicitud (SolicitudID, TipoDocumento, Archivo, Observaciones, FechaSubida)
            OUTPUT INSERTED.DocumentoID
            VALUES (:solicitudID, :tipoDocumento, CONVERT(VARBINARY(MAX), :archivo, 1), :observaciones, GETDATE())
        ";

        return $this->executeQuery($sql, [
            ':solicitudID' => $solicitudID,
            ':tipoDocumento' => $tipoDocumento,
            ':archivo' => $archivo,
            ':observaciones' => $observaciones
        ], 'one')['DocumentoID'] ?? null;
    }

    /**
     * Eliminar documento
     */
    public function eliminarDocumento($documentoID)
    {
        $this->table = 'DocumentoSolicitud';
        $this->primaryKey = 'DocumentoID';
        return $this->executeTransaction(function () use ($documentoID) {
            // Eliminar documento
            $deleted = $this->deleteWhere(['DocumentoID' => $documentoID]);

            if ($deleted > 0) {
                // Reiniciar IDENTITY
                $this->reseedIdentity('DocumentoSolicitud');

                return [
                    'success' => true,
                    'message' => 'Documento eliminado'
                ];
            }

            return [
                'success' => false,
                'message' => 'No se encontró el documento o ya fue eliminado'
            ];
        });
    }

    // ==================== MÉTODOS DE SOLICITUDES ====================

    /**
     * Crear solicitud simple
     */
    public function crearSolicitud($practicanteID)
    {
        $result = $this->executeSPPositional('sp_CrearSolicitud', [(int)$practicanteID], 'one');
        return $result ? $result['SolicitudID'] : null;
    }

    /**
     * Crear solicitud con estado específico
     */
    public function crearSolicitudMultiple($practicanteID, $estadoID)
    {
        $sql = "
            INSERT INTO SolicitudPracticas (FechaSolicitud, EstadoID, PracticanteID, AreaID)
            OUTPUT INSERTED.SolicitudID
            VALUES (GETDATE(), :estadoID, :practicanteID, NULL)
        ";

        $result = $this->executeQuery($sql, [
            ':estadoID' => $estadoID,
            ':practicanteID' => $practicanteID
        ], 'one');

        return $result['SolicitudID'] ?? null;
    }

    /**
     * Obtener solicitud por ID
     */
    public function obtenerSolicitudPorID($solicitudID)
    {
        $sql = "
            SELECT 
                s.SolicitudID, 
                s.FechaSolicitud, 
                s.EstadoID, 
                a.NombreArea AS areaNombre, 
                p.Nombres AS practicanteNombre
            FROM SolicitudPracticas s
            INNER JOIN Area a ON s.AreaID = a.AreaID
            INNER JOIN Practicante p ON s.PracticanteID = p.PracticanteID
            WHERE s.SolicitudID = :id
        ";

        return $this->executeQuery($sql, [':id' => $solicitudID], 'one');
    }

    /**
     * Obtener solicitud por practicante
     */
    public function obtenerSolicitudPorPracticante($practicanteID)
    {
        return $this->findFirst(
            ['PracticanteID' => $practicanteID],
            'FechaSolicitud DESC, SolicitudID DESC'
        );
    }

    /**
     * Obtener solicitud activa del practicante
     */
    public function obtenerSolicitudActivaPorPracticante($practicanteID)
    {
        $sql = "
            SELECT TOP 1 
                s.SolicitudID,
                s.FechaSolicitud,
                s.EstadoID,
                s.PracticanteID,
                s.AreaID,
                e.Abreviatura AS EstadoSolicitud,
                e.Descripcion AS EstadoSolicitudDesc,
                a.NombreArea
            FROM SolicitudPracticas s
            INNER JOIN Practicante p ON s.PracticanteID = p.PracticanteID
            INNER JOIN Estado e ON s.EstadoID = e.EstadoID
            LEFT JOIN Area a ON s.AreaID = a.AreaID
            WHERE s.PracticanteID = :practicanteID
                AND e.Abreviatura IN ('REV', 'APR', 'NEG')
                AND NOT (
                    (p.EstadoID in (5, 8) AND e.Abreviatura = 'APR')
                    OR
                    (p.EstadoID in (5, 8) AND e.Abreviatura = 'NEG')
                )
            ORDER BY s.FechaSolicitud DESC,
                        s.SolicitudID DESC
        ";

        return $this->executeQuery($sql, [':practicanteID' => $practicanteID], 'one');
    }

    /**
     * Obtener última solicitud del practicante
     */
    public function obtenerUltimaSolicitudPorPracticante($practicanteID)
    {
        $sql = "
            SELECT TOP 1 
                s.SolicitudID,
                s.FechaSolicitud,
                s.EstadoID,
                e.Abreviatura AS EstadoAbrev,
                e.Descripcion AS EstadoDesc
            FROM SolicitudPracticas s
            INNER JOIN Estado e ON s.EstadoID = e.EstadoID
            WHERE s.PracticanteID = :practicanteID
            ORDER BY s.FechaSolicitud DESC,
                     s.SolicitudID DESC
        ";

        return $this->executeQuery($sql, [':practicanteID' => $practicanteID], 'one');
    }

    /**
     * Verificar si tiene solicitudes activas
     */
    public function tieneSolicitudesActivas($practicanteID)
    {
        $sql = "
            SELECT COUNT(*) AS Total
            FROM SolicitudPracticas s
            INNER JOIN Estado e ON s.EstadoID = e.EstadoID
            INNER JOIN Practicante p ON s.PracticanteID = p.PracticanteID
            WHERE s.PracticanteID = :practicanteID
                AND e.Abreviatura IN ('PEN', 'REV', 'APR')
                AND p.PracticanteID = 8
        ";

        $result = $this->executeQuery($sql, [':practicanteID' => $practicanteID], 'one');
        return $result['Total'] > 0;
    }

    /**
     * Obtener historial de solicitudes
     */
    public function obtenerHistorialPorPracticante($practicanteID)
    {
        $sql = "
            SELECT 
                s.SolicitudID,
                s.FechaSolicitud,
                s.EstadoID,
                s.AreaID,
                e.Abreviatura AS EstadoAbrev,
                e.Descripcion AS EstadoDesc,
                a.NombreArea
            FROM SolicitudPracticas s
            INNER JOIN Estado e ON s.EstadoID = e.EstadoID
            LEFT JOIN Area a ON s.AreaID = a.AreaID
            WHERE s.PracticanteID = :practicanteID
            ORDER BY s.FechaSolicitud DESC,
                     s.SolicitudID DESC
        ";

        return $this->executeQuery($sql, [':practicanteID' => $practicanteID], 'all');
    }

    /**
     * Obtener estado de la solicitud
     */
    public function obtenerEstado($solicitudID)
    {
        $sql = "
            SELECT e.Abreviatura, e.Descripcion
            FROM SolicitudPracticas sp
            INNER JOIN Estado e ON sp.EstadoID = e.EstadoID
            WHERE sp.SolicitudID = :solicitudID
        ";

        $row = $this->executeQuery($sql, [':solicitudID' => $solicitudID], 'one');

        return $row ? [
            'abreviatura' => $row['Abreviatura'],
            'descripcion' => $row['Descripcion']
        ] : null;
    }

    // ==================== MIGRACIÓN DE DOCUMENTOS ====================

    /**
     * Migrar documentos de una solicitud a otra
     */
    public function migrarDocumentos($solicitudOrigenID, $solicitudDestinoID)
    {
        return $this->executeTransaction(function () use ($solicitudOrigenID, $solicitudDestinoID) {
            // Contar en tabla específica
            $total = $this->count(
                ['SolicitudID' => $solicitudOrigenID],
                'DocumentoSolicitud' // ← Especificar tabla
            );

            if ($total == 0) {
                return 0;
            }

            // Actualizar en tabla específica
            return $this->updateWhereTable(
                'DocumentoSolicitud', // ← Especificar tabla
                [
                    'SolicitudID' => $solicitudDestinoID,
                    'FechaSubida' => date('Y-m-d H:i:s')
                ],
                ['SolicitudID' => $solicitudOrigenID]
            );
        });
    }

    // ==================== CARTAS DE ACEPTACIÓN ====================

    /**
     * Obtener datos para carta de aceptación
     */
    public function obtenerDatosParaCarta($solicitudID)
    {
        $sql = "
            SELECT 
                p.Nombres,
                p.ApellidoPaterno,
                p.ApellidoMaterno,
                p.Genero,
                p.DNI,
                p.Carrera,
                p.Universidad,
                p.FechaEntrada,
                p.FechaSalida,
                a.NombreArea,
                s.SolicitudID,
                s.FechaSolicitud,
                e.Abreviatura AS EstadoAbreviatura,
                e.Descripcion AS EstadoDescripcion
            FROM SolicitudPracticas s
            INNER JOIN Practicante p ON s.PracticanteID = p.PracticanteID
            INNER JOIN Area a ON s.AreaID = a.AreaID
            INNER JOIN Estado e ON s.EstadoID = e.EstadoID
            WHERE s.SolicitudID = :solicitudID
            AND e.Abreviatura = 'APR'
        ";

        $resultado = $this->executeQuery($sql, [':solicitudID' => $solicitudID], 'one');

        // Validar fechas requeridas
        if ($resultado && (empty($resultado['FechaEntrada']) || empty($resultado['FechaSalida']))) {
            error_log("Advertencia: Practicante sin fechas asignadas para solicitud ID: $solicitudID");
            return null;
        }

        return $resultado;
    }

    /**
     * Verificar si solicitud está aprobada
     */
    public function verificarSolicitudAprobada($solicitudID)
    {
        $sql = "
            SELECT 
                s.SolicitudID,
                s.EstadoID,
                e.Abreviatura,
                e.Descripcion,
                p.Nombres,
                p.ApellidoPaterno,
                p.ApellidoMaterno
            FROM SolicitudPracticas s
            INNER JOIN Estado e ON s.EstadoID = e.EstadoID
            INNER JOIN Practicante p ON s.PracticanteID = p.PracticanteID
            WHERE s.SolicitudID = :solicitudID
        ";

        $resultado = $this->executeQuery($sql, [':solicitudID' => $solicitudID], 'one');

        if (!$resultado) {
            return [
                'valido' => false,
                'mensaje' => 'Solicitud no encontrada'
            ];
        }

        if ($resultado['Abreviatura'] !== 'APR') {
            return [
                'valido' => false,
                'mensaje' => 'La solicitud debe estar en estado Aprobado',
                'estadoActual' => $resultado['Descripcion']
            ];
        }

        return [
            'valido' => true,
            'mensaje' => 'Solicitud válida para generar carta',
            'practicante' => trim($resultado['Nombres'] . ' ' . $resultado['ApellidoPaterno'] . ' ' . $resultado['ApellidoMaterno'])
        ];
    }

    /**
     * Listar solicitudes aprobadas
     */
    public function listarSolicitudesAprobadas()
    {
        $sql = "
            SELECT 
                s.SolicitudID,
                s.FechaSolicitud,
                p.PracticanteID,
                p.Nombres,
                p.ApellidoPaterno,
                p.ApellidoMaterno,
                p.DNI,
                p.Carrera,
                p.Universidad,
                p.FechaEntrada,
                p.FechaSalida,
                a.NombreArea,
                e.Descripcion AS Estado
            FROM SolicitudPracticas s
            INNER JOIN Practicante p ON s.PracticanteID = p.PracticanteID
            INNER JOIN Area a ON s.AreaID = a.AreaID
            INNER JOIN Estado e ON s.EstadoID = e.EstadoID
            WHERE e.Abreviatura = 'APR'
            AND p.FechaEntrada IS NOT NULL
            AND p.FechaSalida IS NOT NULL
            ORDER BY s.FechaSolicitud DESC
        ";

        return $this->executeQuery($sql, [], 'all');
    }

    /**
     * Generar carta en formato Word
     */
    public function generarCartaWord($datos, $numeroExpediente, $nombreDirector, $cargoDirector)
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(11);

        // Configuración de la sección con espacio para membrete
        $section = $phpWord->addSection([
            'marginLeft' => 1800,      // 3.17 cm
            'marginRight' => 1800,     // 3.17 cm
            'marginTop' => 3120,       // 5.5 cm - Espacio para membrete
            'marginBottom' => 1440,    // 2.54 cm
        ]);

        // Estilos
        $titleStyle = ['bold' => true, 'size' => 11, 'name' => 'Arial'];
        $normalStyle = ['size' => 11, 'name' => 'Arial'];
        $boldStyle = ['bold' => true, 'size' => 11, 'name' => 'Arial'];
        $pieStyle = ['size' => 8, 'name' => 'Arial'];

        // ==================== ENCABEZADO ====================
        $section->addText(
            'EL GERENTE DE RECURSOS HUMANOS DE LA',
            $titleStyle,
            ['alignment' => Jc::CENTER, 'spaceAfter' => 0]
        );

        $section->addText(
            'MUNICIPALIDAD DISTRITAL DE LA ESPERANZA',
            $titleStyle,
            ['alignment' => Jc::CENTER, 'spaceAfter' => 0]
        );

        $section->addText(
            'EXTIENDE:',
            $titleStyle,
            ['alignment' => Jc::CENTER, 'spaceAfter' => 600]
        );

        // ==================== TÍTULO ====================
        $section->addText(
            'CARTA DE ACEPTACIÓN',
            ['bold' => true, 'size' => 20, 'name' => 'Arial', 'underline' => 'single'],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 600]
        );

        // ==================== FECHA ====================
        $fechaActual = $this->obtenerFechaEnTexto();
        $section->addText($fechaActual, $normalStyle, ['alignment' => 'right', 'spaceAfter' => 360]);

        // ==================== DESTINATARIO ====================
        $section->addText(strtoupper($nombreDirector), $boldStyle, ['spaceAfter' => 0]);
        $section->addText(strtoupper($cargoDirector), $boldStyle, ['spaceAfter' => 360]);

        // ==================== CUERPO ====================
        $nombreCompleto = $datos['Nombres'] . ' ' . $datos['ApellidoPaterno'] . ' ' . $datos['ApellidoMaterno'];
        $genero = $datos['Genero'] === 'M' ? "el Sr." : "la Srta.";
        $admitido = $datos['Genero'] === 'M' ? "admitido" : "admitida";
        $identificado = $datos['Genero'] === 'M' ? "identificado" : "identificada";

        $textRun = $section->addTextRun(['alignment' => Jc::BOTH, 'spaceAfter' => 240]);
        $textRun->addText('Tengo el agrado de dirigirme a usted con la finalidad de hacer de su conocimiento que ', $normalStyle);
        $textRun->addText($genero . ' ' . strtoupper($nombreCompleto), $boldStyle);
        $textRun->addText(', ' . $identificado . ' con ', $normalStyle);
        $textRun->addText('DNI N° ' . $datos['DNI'], $boldStyle);
        $textRun->addText(', estudiante de la carrera profesional de ', $normalStyle);
        $textRun->addText(strtoupper($datos['Carrera']), $boldStyle);
        $textRun->addText(' de la ' . $datos['Universidad'], $normalStyle);
        $textRun->addText(', ha sido ' . $admitido . ' para que realice ', $normalStyle);
        $textRun->addText('Programa de Voluntariado Municipal', $boldStyle);
        $textRun->addText(' en el Área de ', $normalStyle);
        $textRun->addText(strtoupper($datos['NombreArea']), $boldStyle);
        $textRun->addText('.', $normalStyle);

        // ==================== FECHAS ====================
        $fechaEntrada = date('d.m.Y', strtotime($datos['FechaEntrada']));
        $fechaSalida = date('d.m.Y', strtotime($datos['FechaSalida']));

        $textRun2 = $section->addTextRun(['alignment' => Jc::BOTH, 'spaceAfter' => 360]);
        $textRun2->addText('A partir del día ', $normalStyle);
        $textRun2->addText($fechaEntrada . ' al ' . $fechaSalida, $boldStyle);
        $textRun2->addText(', los días ', $normalStyle);
        $textRun2->addText('lunes a viernes de 08:00 a.m. a 1:30 p.m.', $boldStyle);

        // ==================== DESPEDIDA ====================
        $section->addText(
            'Aprovecho la oportunidad para expresarle mi consideración y estima personal.',
            $normalStyle,
            ['alignment' => Jc::BOTH, 'spaceAfter' => 600]
        );

        $section->addText('Atentamente,', $normalStyle, ['spaceAfter' => 1200]);

        // ==================== PIE ====================
        $section->addText('VAMG/svv', $pieStyle, ['spaceAfter' => 40]);
        $section->addText('C.c. Archivo', $pieStyle, ['spaceAfter' => 40]);
        $section->addText('Exp. Nº ' . $numeroExpediente, $pieStyle);

        // Guardar archivo
        return $this->guardarArchivo($phpWord, $nombreCompleto, 'docx');
    }

    /**
     * Generar carta en formato PDF
     */
    public function generarCartaPDF($datos, $numeroExpediente, $nombreDirector, $cargoDirector)
    {
        $nombreCompleto = $datos['Nombres'] . ' ' . $datos['ApellidoPaterno'] . ' ' . $datos['ApellidoMaterno'];
        $fechaEntrada = date('d.m.Y', strtotime($datos['FechaEntrada']));
        $fechaSalida = date('d.m.Y', strtotime($datos['FechaSalida']));
        $fechaActual = $this->obtenerFechaEnTexto();

        $genero = $datos['Genero'] === 'M' ? "el Sr." : "la Srta.";
        $identificado = $datos['Genero'] === 'M' ? "identificado" : "identificada";
        $admitido = $datos['Genero'] === 'M' ? "admitido" : "admitida";

        $html = $this->generarHTMLCarta([
            'nombreCompleto' => $nombreCompleto,
            'genero' => $genero,
            'identificado' => $identificado,
            'admitido' => $admitido,
            'dni' => $datos['DNI'],
            'carrera' => $datos['Carrera'],
            'universidad' => $datos['Universidad'],
            'area' => $datos['NombreArea'],
            'fechaEntrada' => $fechaEntrada,
            'fechaSalida' => $fechaSalida,
            'fechaActual' => $fechaActual,
            'nombreDirector' => $nombreDirector,
            'cargoDirector' => $cargoDirector,
            'numeroExpediente' => $numeroExpediente
        ]);

        // Generar PDF
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Guardar archivo
        $directorioCartas = __DIR__ . '/../../public/cartas/';
        if (!file_exists($directorioCartas)) {
            mkdir($directorioCartas, 0777, true);
        }

        $anio = date('Y');
        $nombreArchivo = "CARTA_ACEPTACION_{$anio}_{$nombreCompleto}.pdf";
        $nombreArchivo = $this->limpiarNombreArchivo($nombreArchivo);
        $rutaArchivo = $directorioCartas . $nombreArchivo;

        file_put_contents($rutaArchivo, $dompdf->output());

        return [
            'ruta' => $rutaArchivo,
            'nombre' => $nombreArchivo,
            'url' => '/MDEGestorPracs/public/cartas/' . $nombreArchivo
        ];
    }

    // ==================== MÉTODOS PRIVADOS DE UTILIDAD ====================

    /**
     * Guardar archivo Word o PDF
     */
    private function guardarArchivo($phpWord, $nombreCompleto, $extension)
    {
        $directorioCartas = __DIR__ . '/../../public/cartas/';
        if (!file_exists($directorioCartas)) {
            mkdir($directorioCartas, 0777, true);
        }

        $anio = date('Y');
        $nombreArchivo = "CARTA_ACEPTACION_{$anio}_{$nombreCompleto}.{$extension}";
        $nombreArchivo = $this->limpiarNombreArchivo($nombreArchivo);
        $rutaArchivo = $directorioCartas . $nombreArchivo;

        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save($rutaArchivo);

        return [
            'ruta' => $rutaArchivo,
            'nombre' => $nombreArchivo,
            'url' => '/MDEGestorPracs/public/cartas/' . $nombreArchivo
        ];
    }

    /**
     * Generar HTML para PDF
     */
    private function generarHTMLCarta($datos)
    {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                @page {
                    margin: 1.5cm 2.5cm 2cm 2.5cm;
                }
                body { 
                    font-family: Arial, sans-serif; 
                    font-size: 11pt; 
                    line-height: 1.5; 
                    color: #000;
                    padding-top: 4cm;
                }
                .encabezado { 
                    text-align: center; 
                    font-weight: bold; 
                    font-size: 11pt; 
                    margin-bottom: 20px;
                    line-height: 1.3;
                }
                .titulo { 
                    text-align: center; 
                    font-weight: bold; 
                    font-size: 18pt; 
                    text-decoration: underline; 
                    margin: 20px 0;
                    letter-spacing: 1px;
                }
                .fecha { 
                    text-align: right; 
                    margin: 20px 0; 
                }
                .destinatario { 
                    font-weight: bold; 
                    margin: 20px 0;
                    line-height: 1.3;
                }
                .contenido { 
                    text-align: justify; 
                    margin: 18px 0;
                    line-height: 1.6;
                }
                .despedida { 
                    margin-top: 30px;
                    line-height: 1.6;
                }
                .firma { 
                    margin-top: 60px; 
                    font-size: 8pt;
                    line-height: 1.4;
                }
                .bold { 
                    font-weight: bold; 
                }
            </style>
        </head>
        <body>
            <div class="encabezado">
                EL GERENTE DE RECURSOS HUMANOS DE LA<br>
                MUNICIPALIDAD DISTRITAL DE LA ESPERANZA<br>
                EXTIENDE:
            </div>
            
            <div class="titulo">CARTA DE ACEPTACIÓN</div>
            
            <div class="fecha">' . $datos['fechaActual'] . '</div>
            
            <div class="destinatario">
                ' . strtoupper($datos['nombreDirector']) . '<br>
                ' . strtoupper($datos['cargoDirector']) . '
            </div>
            
            <div class="contenido">
                Tengo el agrado de dirigirme a usted con la finalidad de hacer de su conocimiento que 
                <span class="bold">' . $datos['genero'] . ' ' . strtoupper($datos['nombreCompleto']) . '</span>, 
                ' . $datos['identificado'] . ' con <span class="bold">DNI N° ' . $datos['dni'] . '</span>, 
                estudiante de la carrera profesional de <span class="bold">' . strtoupper($datos['carrera']) . '</span> 
                de la ' . $datos['universidad'] . ', ha sido ' . $datos['admitido'] . ' para que realice 
                <span class="bold">Programa de Voluntariado Municipal</span> en el Área de 
                <span class="bold">' . strtoupper($datos['area']) . '</span>.
            </div>
            
            <div class="contenido">
                A partir del día <span class="bold">' . $datos['fechaEntrada'] . ' al ' . $datos['fechaSalida'] . '</span>, 
                los días <span class="bold">lunes a viernes de 08:00 a.m. a 1:30 p.m.</span>
            </div>
            
            <div class="despedida">
                Aprovecho la oportunidad para expresarle mi consideración y estima personal.<br><br>
                Atentamente,<br><br><br>
            </div>
            
            <div class="firma">
                VAMG/svv<br>
                C.c. Archivo<br>
                Exp. Nº ' . $datos['numeroExpediente'] . '
            </div>
        </body>
        </html>';
    }

    /**
     * Obtener fecha en formato texto
     */
    private function obtenerFechaEnTexto()
    {
        $meses = [
            1 => 'enero',
            2 => 'febrero',
            3 => 'marzo',
            4 => 'abril',
            5 => 'mayo',
            6 => 'junio',
            7 => 'julio',
            8 => 'agosto',
            9 => 'septiembre',
            10 => 'octubre',
            11 => 'noviembre',
            12 => 'diciembre'
        ];

        $dia = date('d');
        $mes = $meses[(int)date('m')];
        $anio = date('Y');

        return "La Esperanza, $dia de $mes del $anio";
    }

    /**
     * Limpiar nombre de archivo
     */
    private function limpiarNombreArchivo($nombre)
    {
        $nombre = str_replace(' ', '_', $nombre);
        $nombre = preg_replace('/[^A-Za-z0-9_\-.]/', '', $nombre);
        return $nombre;
    }
}
