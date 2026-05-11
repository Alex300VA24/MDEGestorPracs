<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Request;
use App\Core\Container;
use App\Core\Logger;
use App\Middleware\SecurityMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\AuthMiddleware;

date_default_timezone_set('America/Lima');
$config = require __DIR__ . '/../config/app.php';

error_reporting(E_ALL);
ini_set('display_startup_errors', $config['debug'] ? '1' : '0');
ini_set('display_errors', $config['debug'] ? '1' : '0');
ini_set('log_errors', '1');

// Configurar logger según entorno
Logger::configure($config['debug']);

// Handler global para excepciones no capturadas
set_exception_handler(function (Throwable $e) use ($config) {
    $code = ($e->getCode() >= 400 && $e->getCode() < 600) ? (int) $e->getCode() : 500;
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');

    Logger::error('Unhandled exception', [
        'message' => $e->getMessage(),
        'file'    => $e->getFile(),
        'line'    => $e->getLine(),
    ]);

    echo json_encode([
        'success' => false,
        'message' => $config['debug'] ? $e->getMessage() : 'Error interno del servidor',
    ], JSON_UNESCAPED_UNICODE);
    exit;
});

SecurityMiddleware::initialize($config);

// ============================================
// IoC Container - Bindings
// ============================================
$container = new Container();

// PDO singleton (a single database connection)
$container->singleton(\PDO::class, function () {
    return \App\Config\Database::getInstance()->getConnection();
});

// Repository bindings (Interface → Implementation)
$container->bind(\App\Contracts\UsuarioRepositoryInterface::class, \App\Repositories\UsuarioRepository::class);
$container->bind(\App\Contracts\SolicitudRepositoryInterface::class, \App\Repositories\SolicitudRepository::class);
$container->bind(\App\Contracts\PracticanteRepositoryInterface::class, \App\Repositories\PracticanteRepository::class);
$container->bind(\App\Contracts\AsistenciaRepositoryInterface::class, \App\Repositories\AsistenciaRepository::class);
$container->bind(\App\Contracts\ReportesRepositoryInterface::class, \App\Repositories\ReportesRepository::class);
$container->bind(\App\Contracts\DashboardRepositoryInterface::class, \App\Repositories\DashboardRepository::class);
$container->bind(\App\Contracts\CertificadoRepositoryInterface::class, \App\Repositories\CertificadoRepository::class);
$container->bind(\App\Contracts\DocumentoRepositoryInterface::class, \App\Repositories\DocumentoRepository::class);
$container->bind(\App\Contracts\MensajeRepositoryInterface::class, \App\Repositories\MensajeRepository::class);
$container->bind(\App\Contracts\EstadoRepositoryInterface::class, \App\Repositories\EstadoRepository::class);
$container->bind(\App\Contracts\AreaRepositoryInterface::class, \App\Repositories\AreaRepository::class);
$container->bind(\App\Contracts\TurnoRepositoryInterface::class, \App\Repositories\TurnoRepository::class);
$container->bind(\App\Contracts\CarreraRepositoryInterface::class, \App\Repositories\CarreraRepository::class);
$container->bind(\App\Contracts\UniversidadRepositoryInterface::class, \App\Repositories\UniversidadRepository::class);

// Service bindings (Interface → Implementation)
$container->bind(\App\Contracts\UsuarioServiceInterface::class, \App\Services\UsuarioService::class);
$container->bind(\App\Contracts\SolicitudServiceInterface::class, \App\Services\SolicitudService::class);
$container->bind(\App\Contracts\PracticanteServiceInterface::class, \App\Services\PracticanteService::class);
$container->bind(\App\Contracts\AsistenciaServiceInterface::class, \App\Services\AsistenciaService::class);
$container->bind(\App\Contracts\ReportesServiceInterface::class, \App\Services\ReportesService::class);
$container->bind(\App\Contracts\DashboardServiceInterface::class, \App\Services\DashboardService::class);
$container->bind(\App\Contracts\CertificadoServiceInterface::class, \App\Services\CertificadoService::class);
$container->bind(\App\Contracts\DocumentoServiceInterface::class, \App\Services\DocumentoService::class);
$container->bind(\App\Contracts\MensajeServiceInterface::class, \App\Services\MensajeService::class);
$container->bind(\App\Contracts\AreaServiceInterface::class, \App\Services\AreaService::class);
$container->bind(\App\Contracts\TurnoServiceInterface::class, \App\Services\TurnoService::class);
$container->bind(\App\Contracts\CarreraServiceInterface::class, \App\Services\CarreraService::class);
$container->bind(\App\Contracts\UniversidadServiceInterface::class, \App\Services\UniversidadService::class);

$request = new Request();
$router = new Router($container);

// Middleware global
$router->addMiddleware(new SecurityMiddleware());
$router->addMiddleware(new CsrfMiddleware());

// ============================================
// RUTAS PÚBLICAS
// ============================================
$router->get('/api/csrf-token', function () {
    header('Content-Type: application/json');
    echo json_encode(['token' => $_SESSION['csrf_token'] ?? '']);
});

$router->post('/api/login', 'UsuarioController@login', ['skip_csrf' => true]);
$router->post('/api/validar-cui', 'UsuarioController@validarCUI');
$router->post('/api/logout', 'UsuarioController@logout');

// ============================================
// RUTAS PROTEGIDAS
// ============================================
$router->group(['middleware' => AuthMiddleware::class], function ($router) {

    $router->get('/api/inicio', 'DashboardController@obtenerDatosInicio');

    // PRACTICANTES 
    $router->group(['prefix' => '/api/practicantes'], function ($router) {
        $router->get('', 'PracticanteController@listarPracticantes');
        $router->post('', 'PracticanteController@registrarPracticante');
        $router->post('/filtrar', 'PracticanteController@filtrarPracticantes');
        $router->post('/aceptar', 'PracticanteController@aceptarPracticante');
        $router->post('/rechazar', 'PracticanteController@rechazarPracticante');
        $router->get('/listar-nombres', 'PracticanteController@listarNombresPracticantes');
        $router->get('/{id}', 'PracticanteController@obtener');
        $router->put('/{id}', 'PracticanteController@actualizar');
        $router->delete('/{id}', 'PracticanteController@eliminar');
    });

    // DOCUMENTOS /SOLICITUDES
    $router->group(['prefix' => '/api/solicitudes'], function ($router) {
        $router->get('/por-practicante', 'SolicitudController@obtenerSolicitudPorPracticante');
        $router->get('/documentos', 'SolicitudController@obtenerDocumentosPorPracticante');
        $router->post('/crearSolicitud', 'SolicitudController@crearSolicitud');
        $router->post('/subirDocumento', 'SolicitudController@subirDocumento');
        $router->post('/actualizarDocumento', 'SolicitudController@actualizarDocumento');
        $router->get('/obtenerPorTipoYPracticante', 'SolicitudController@obtenerDocumentoPorTipoYPracticante');
        $router->get('/obtenerSolicitud', 'SolicitudController@obtenerSolicitudPorID');
        $router->post('/generarCartaAceptacion', 'SolicitudController@generarCartaAceptacion');
        $router->get('/verificarSolicitudParaCarta', 'SolicitudController@verificarSolicitudParaCarta');
        $router->get('/listarSolicitudesAprobadas', 'SolicitudController@listarSolicitudesAprobadas');
        $router->post('/crear', 'SolicitudController@crearNuevaSolicitud');
        $router->get('/obtenerPorTipoYSolicitud', 'SolicitudController@obtenerDocumentoPorTipoYSolicitud');
        $router->delete('/eliminarDocumento/{id}', 'SolicitudController@eliminarDocumento');
        $router->get('/estado/{id}', 'SolicitudController@verificarEstado');
        $router->get('/activa/{id}', 'SolicitudController@obtenerSolicitudActiva');
        $router->get('/historial/{id}', 'SolicitudController@obtenerHistorialSolicitudes');
    });

    // MENSAJES
    $router->group(['prefix' => '/api/mensajes'], function ($router) {
        $router->post('/enviar', 'MensajeController@enviarSolicitud');
        $router->post('/responder', 'MensajeController@responderSolicitud');
        $router->get('/{id}', 'MensajeController@listarMensajes');
        $router->delete('/{id}', 'MensajeController@eliminarMensaje');
    });

    // ÁREAS Y TURNOS
    $router->get('/api/areas', 'AreaController@listar');
    $router->get('/api/turnos', 'TurnoController@listar');
    $router->get('/api/turnos/practicante/{id}', 'TurnoController@obtenerPorPracticante');

    // CARRERAS Y UNIVERSIDADES
    $router->group(['prefix' => '/api/carreras'], function ($router) {
        $router->get('', 'CarreraController@listar');
        $router->post('', 'CarreraController@crear');
    });

    $router->group(['prefix' => '/api/universidades'], function ($router) {
        $router->get('', 'UniversidadController@listar');
        $router->post('', 'UniversidadController@crear');
    });

    // ASISTENCIAS
    $router->group(['prefix' => '/api/asistencias'], function ($router) {
        $router->post('', 'AsistenciaController@listarAsistencias');
        $router->get('/obtener', 'AsistenciaController@obtenerAsistenciaCompleta');
        $router->post('/entrada', 'AsistenciaController@registrarEntrada');
        $router->post('/salida', 'AsistenciaController@registrarSalida');
        $router->post('/pausa/iniciar', 'AsistenciaController@iniciarPausa');
        $router->post('/pausa/finalizar', 'AsistenciaController@finalizarPausa');
    });

    // REPORTES
    $router->group(['prefix' => '/api/reportes'], function ($router) {
        $router->get('/practicantes-activos', 'ReportesController@practicantesActivos');
        $router->get('/practicantes-completados', 'ReportesController@practicantesCompletados');
        $router->get('/por-area', 'ReportesController@practicantesPorArea');
        $router->get('/por-universidad', 'ReportesController@practicantesPorUniversidad');
        $router->get('/asistencia-practicante', 'ReportesController@asistenciaPorPracticante');
        $router->get('/asistencia-dia', 'ReportesController@asistenciaDelDia');
        $router->get('/asistencia-mensual', 'ReportesController@asistenciaMensual');
        $router->get('/asistencia-anual', 'ReportesController@asistenciaAnual');
        $router->get('/horas-acumuladas', 'ReportesController@horasAcumuladas');
        $router->get('/estadisticas-generales', 'ReportesController@estadisticasGenerales');
        $router->get('/promedio-horas', 'ReportesController@promedioHoras');
        $router->get('/comparativo-areas', 'ReportesController@comparativoAreas');
        $router->get('/completo', 'ReportesController@reporteCompleto');
        $router->post('/exportar-pdf', 'ReportesController@exportarPDF');
        $router->post('/exportar-excel', 'ReportesController@exportarExcel');
        $router->post('/exportar-word', 'ReportesController@exportarWord');
    });

    // USUARIOS: '' en lugar de '/'
    $router->group(['prefix' => '/api/usuarios'], function ($router) {
        $router->get('', 'UsuarioController@listar');  //  Sin barra
        $router->post('', 'UsuarioController@crear');  // Sin barra
        $router->post('/filtrar', 'UsuarioController@filtrar');
        $router->get('/{id}', 'UsuarioController@obtener');
        $router->put('/{id}', 'UsuarioController@actualizar');
        $router->delete('/{id}', 'UsuarioController@eliminar');
        $router->put('/{id}/password', 'UsuarioController@cambiarPassword');
    });

    // CERTIFICADOS
    $router->group(['prefix' => '/api/certificados'], function ($router) {
        $router->get('/estadisticas', 'CertificadoController@obtenerEstadisticas');
        $router->get('/listar-practicantes', 'CertificadoController@listarPracticantesParaCertificado');
        $router->post('/generar', 'CertificadoController@generarCertificado');
        $router->get('/informacion/{id}', 'CertificadoController@obtenerInformacionCertificado');
    });
});

// ============================================
// VISTAS
// ============================================
$router->get('/', function () {
    if (!isset($_SESSION['authenticated']) || !$_SESSION['authenticated']) {
        require __DIR__ . '/../app/views/login.php';
        return;
    }
    
    try {
        \App\Config\SecurityConfig::validateSession();
    } catch (\Exception $e) {
        \App\Config\SecurityConfig::destroySession();
        header('Location: ' . BASE_URL . 'login?expired=1');
        exit;
    }
    
    require __DIR__ . '/../app/views/dashboard/index.php';
});

$router->get('/login', function () {
    require __DIR__ . '/../app/views/login.php';
});

$router->get('/dashboard', function () {
    if (!isset($_SESSION['authenticated']) || !$_SESSION['authenticated']) {
        header('Location: ' . BASE_URL . 'login');
        exit;
    }
    
    try {
        \App\Config\SecurityConfig::validateSession();
    } catch (\Exception $e) {
        \App\Config\SecurityConfig::destroySession();
        header('Location: ' . BASE_URL . 'login?expired=1');
        exit;
    }
    
    require __DIR__ . '/../app/views/dashboard/index.php';
});

$router->dispatch($request);
