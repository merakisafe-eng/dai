<!-- C:\xampp\htdocs\dai\app\Views\logs\index.php -->
<?php
$active_menu = 'logs';

// Función para generar color automático
function getColorFromString($text) {
    $colors = ['bg-primary', 'bg-success', 'bg-info', 'bg-warning', 'bg-danger', 'bg-secondary', 'bg-dark'];
    $hash = 0;
    for ($i = 0; $i < strlen($text); $i++) {
        $hash += ord($text[$i]);
    }
    return $colors[$hash % count($colors)];
}

$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-clock-history"></i> Logs de Auditoría
        <!-- <span class="badge bg-primary">' . $total_logs . ' registros</span> -->
    </h1>
    <div class="btn-toolbar">
        <a href="' . base_url('logs/exportar-csv') . '?' . http_build_query($filtros) . '" class="btn btn-success me-2">
            <i class="bi bi-download"></i> Exportar CSV
        </a>
       <!-- <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalLimpiar">
            <i class="bi bi-trash"></i> Limpiar Antiguos
        </button> -->
    </div>
</div>

' . (session()->getFlashdata('success') ? '
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle"></i> ' . session()->getFlashdata('success') . '
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>' : '') . '

<!-- Filtros -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtros</h5>
    </div>
    <div class="card-body">
        <form method="get" action="' . base_url('logs') . '" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Usuario</label>
                <select name="usuario_id" class="form-select">
                    <option value="">Todos</option>';

foreach ($usuarios as $user) {
    $selected = (isset($filtros['usuario_id']) && $filtros['usuario_id'] == $user['id']) ? 'selected' : '';
    $content .= '<option value="' . $user['id'] . '" ' . $selected . '>' . $user['username'] . ' (' . $user['nombre'] . ' ' . $user['apellido'] . ')</option>';
}

$content .= '
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Módulo</label>
                <select name="modulo" class="form-select">
                    <option value="">Todos</option>';

foreach ($modulos as $modulo) {
    $selected = (isset($filtros['modulo']) && $filtros['modulo'] == $modulo['modulo']) ? 'selected' : '';
    $content .= '<option value="' . $modulo['modulo'] . '" ' . $selected . '>' . $modulo['modulo'] . '</option>';
}

$content .= '
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Acción</label>
                <select name="accion" class="form-select">
                    <option value="">Todas</option>';

foreach ($acciones as $accion) {
    $selected = (isset($filtros['accion']) && $filtros['accion'] == $accion['accion']) ? 'selected' : '';
    $content .= '<option value="' . $accion['accion'] . '" ' . $selected . '>' . $accion['accion'] . '</option>';
}

$content .= '
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">IP</label>
                <input type="text" name="ip" class="form-control" placeholder="192.168.1.1" 
                       value="' . ($filtros['ip'] ?? '') . '">
            </div>
            <div class="col-md-3">
                <label class="form-label">Rango de Fechas</label>
                <div class="input-group">
                    <input type="date" name="fecha_inicio" class="form-control" 
                           value="' . ($filtros['fecha_inicio'] ?? '') . '">
                    <span class="input-group-text">a</span>
                    <input type="date" name="fecha_fin" class="form-control" 
                           value="' . ($filtros['fecha_fin'] ?? '') . '">
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Filtrar
                </button>
                <a href="' . base_url('logs') . '" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i> Limpiar filtros
                </a>
                ' . (!empty($filtros) ? '
                <span class="text-muted ms-3">
                    <i class="bi bi-info-circle"></i> Mostrando ' . count($logs) . ' de ' . $total_logs . ' registros
                </span>' : '') . '
            </div>
        </form>
    </div>
</div>

<!-- Tabla de logs -->
<div class="card card-shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped" id="tablaLogs">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Acción</th>
                        <th>Módulo</th>
                        <th>Descripción</th>
                        <th>IP</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>';

if (!empty($logs)):
    foreach ($logs as $log):
        $color = getColorFromString($log['accion']);
        $content .= '
                    <tr>
                        <td>' . $log['id'] . '</td>
                        <td>
                            <strong>' . ($log['username'] ?? 'Sistema') . '</strong>
                            ' . ($log['nombre'] ? '<br><small>' . $log['nombre'] . ' ' . $log['apellido'] . '</small>' : '') . '
                        </td>
                        <td><span class="badge ' . $color . '">' . $log['accion'] . '</span></td>
                        <td><span class="badge bg-secondary">' . $log['modulo'] . '</span></td>
                        <td>' . $log['descripcion'] . '</td>
                        <td><code>' . $log['ip'] . '</code></td>
                        <td>' . date('d/m/Y H:i:s', strtotime($log['fecha'])) . '</td>
                    </tr>';
    endforeach;
else:
    $content .= '
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            No hay logs que coincidan con los filtros seleccionados
                        </td>
                    </tr>';
endif;

$content .= '
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Limpiar Logs -->
<div class="modal fade" id="modalLimpiar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Limpiar Logs Antiguos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="' . base_url('logs/limpiar') . '" method="post">
                <div class="modal-body">
                    ' . csrf_field() . '
                    <p>Eliminar logs con más de:</p>
                    <div class="input-group">
                        <input type="number" name="dias" class="form-control" value="30" min="1" required>
                        <span class="input-group-text">días</span>
                    </div>
                    <p class="text-danger mt-2">
                        <i class="bi bi-exclamation-triangle"></i> Esta acción no se puede deshacer
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </div>
            </form>
        </div>
    </div>
</div>';

echo view('layouts/main', [
    'title' => 'Logs de Auditoría',
    'active_menu' => 'logs',
    'content' => $content
]);
?>