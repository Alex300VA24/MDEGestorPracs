<?php 
require_once __DIR__ . '/../../components/modals/modal-practicante.php';
require_once __DIR__ . '/../../components/modals/modal-ver-practicante.php';
require_once __DIR__ . '/../../components/modals/modal-aceptar-practicante.php';
require_once __DIR__ . '/../../components/modals/modal-mensajes.php';
?>

<div class="max-w-7xl mx-auto">
    
    <div class="gradient-border p-8 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-indigo-400/10 to-purple-400/10 rounded-full blur-3xl -mr-32 -mt-32 pointer-events-none"></div>
        
        <div class="relative z-10">
            <h1 class="text-3xl lg:text-4xl font-bold text-gradient mb-2">
                <i class="fas fa-users text-indigo-500 mr-2"></i>Gestión de Practicantes
            </h1>
            <p class="text-slate-500 text-lg">Administrar solicitudes y estados de practicantes</p>
        </div>
    </div>

    <div class="flex gap-3 mb-6">
        <button class="btn-primary" id="btnNuevoPracticante">
            <i class="fas fa-plus"></i> Nuevo Practicante
        </button>
        <button class="btn-secondary" id="btnMensajes">
            <i class="fas fa-envelope"></i> Mensajes
        </button>
    </div>

    <div class="content-card">
        <h3 class="card-title">Filtros</h3>
        <div class="filter-row">
            <div class="filter-group">
                <label class="form-label" for="filtroNombre">Buscar por nombre:</label>
                <input type="text" id="filtroNombre" class="form-input" placeholder="Ingrese nombre...">
            </div>
            <div class="filter-group">
                <label class="form-label" for="filtroArea">Filtrar por área:</label>
                <select id="filtroArea" class="form-input">
                    <option value="">Todas las áreas</option>
                </select>
            </div>
            <button class="btn-primary self-end" id="btnAplicarFiltros">
                <i class="fas fa-filter"></i> Aplicar Filtros
            </button>
        </div>
    </div>

    <div class="content-card">
        <h3 class="card-title">Lista de Practicantes</h3>
        <div class="table-container">
            <table id="tablaPracticantes" class="data-table">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Nombre Completo</th>
                        <th>Carrera</th>
                        <th>Universidad</th>
                        <th>Fecha Registro</th>
                        <th>Área</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="8" class="text-center py-8 text-slate-400">
                            <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                            <p>Cargando practicantes...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="pagination-container" id="paginacionPracticantes">
            <div class="pagination-info" id="infoPaginacionPracticantes"></div>
            <div class="pagination-controls" id="controlesPaginacionPracticantes"></div>
        </div>
    </div>
</div>

<?php render_practicante_modal(); ?>
<?php render_aceptar_practicante_modal(); ?>
<?php render_mensajes_modal(); ?>
<?php render_enviar_solicitud_modal(); ?>
<?php render_ver_practicante_modal(); ?>
