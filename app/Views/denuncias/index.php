<!-- C:\xampp\htdocs\dai\app\Views\denuncias\index.php -->
<?php
$active_menu = 'denuncias';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-file-earmark-text"></i> Gestión de Denuncias
        <span class="badge bg-primary">' . count($denuncias) . ' registros</span>
    </h1>
    <div class="btn-toolbar">
        <a href="' . base_url('denuncias/exportar-csv') . '?' . http_build_query($filtros) . '" class="btn btn-success me-2">
            <i class="bi bi-download"></i> Exportar
        </a>
        <a href="' . base_url('denuncias/crear') . '" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nueva Denuncia
        </a>
    </div>
</div>

<!-- Estadísticas -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h6>Abiertas</h6>
                <h3>' . ($estadisticas['abierta'] ?? 0) . '</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6>Asignadas</h6>
                <h3>' . ($estadisticas['asignada'] ?? 0) . '</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6>Finalizadas</h6>
                <h3>' . ($estadisticas['finalizada'] ?? 0) . '</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6>Total</h6>
                <h3>' . array_sum($estadisticas) . '</h3>
            </div>
        </div>
    </div>
</div>

' . (session()->getFlashdata('success') ? '
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle"></i> ' . session()->getFlashdata('success') . '
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>' : '') . '

<!-- Filtros (RF-10.1) -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtros de Búsqueda</h5>
    </div>
    <div class="card-body">
        <form method="get" action="' . base_url('denuncias') . '" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">No. Denuncia</label>
                <input type="text" name="no_denuncia" class="form-control" 
                       placeholder="DADM-2026-0001" 
                       value="' . ($filtros['no_denuncia'] ?? '') . '">
            </div>
            <div class="col-md-2">
                <label class="form-label">Desde</label>
                <input type="date" name="fecha_desde" class="form-control" 
                       value="' . ($filtros['fecha_desde'] ?? '') . '">
            </div>
            <div class="col-md-2">
                <label class="form-label">Hasta</label>
                <input type="date" name="fecha_hasta" class="form-control" 
                       value="' . ($filtros['fecha_hasta'] ?? '') . '">
            </div>
            <div class="col-md-2">
                <label class="form-label">Admisible</label>
                <select name="admisible" class="form-select">
                    <option value="">Todos</option>
                    <option value="1" ' . (($filtros['admisible'] ?? '') === '1' ? 'selected' : '') . '>Sí</option>
                    <option value="0" ' . (($filtros['admisible'] ?? '') === '0' ? 'selected' : '') . '>No</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="">Todos</option>
                    ' . (function() use ($estados, $filtros) {
                        $html = '';
                        foreach ($estados as $key => $label) {
                            $selected = (isset($filtros['estado']) && $filtros['estado'] == $key) ? 'selected' : '';
                            $html .= '<option value="' . $key . '" ' . $selected . '>' . $label . '</option>';
                        }
                        return $html;
                    })() . '
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Buscar
                </button>
                <a href="' . base_url('denuncias') . '" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i> Limpiar
                </a>
                ' . (!empty($filtros) ? '
                <span class="text-muted ms-3">
                    <i class="bi bi-info-circle"></i> Mostrando ' . count($denuncias) . ' resultados
                </span>' : '') . '
            </div>
        </form>
    </div>
</div>
';

// ALERTA DE VENCIMIENTO (fuera de la cadena, sin errores)
if (!empty($alertas) && $alertas['total'] > 0) {
    $content .= '
<div class="alert alert-warning alert-permanent" role="alert">
    <h5 class="mb-3"><i class="bi bi-exclamation-triangle-fill"></i> Alertas de Vencimiento</h5>
    <div class="row">
        <div class="col-md-6">
            <strong class="text-danger">
                <i class="bi bi-x-circle-fill"></i> Vencidas: ' . count($alertas['vencidas']) . '
            </strong>
            ' . (!empty($alertas['vencidas']) ? '
            <ul class="mb-0 mt-2 small">' . implode('', array_map(function($d) {
                return '<li>
                    <a href="' . base_url('denuncias/ver/' . $d['id']) . '" class="text-danger fw-bold">
                        ' . $d['no_denuncia'] . '
                    </a>
                    <span class="badge bg-danger">' . abs($d['dias_restantes']) . ' días vencida</span>
                </li>';
            }, array_slice($alertas['vencidas'], 0, 5))) . '
            </ul>' . (count($alertas['vencidas']) > 5 ? '<small class="text-muted">Y ' . (count($alertas['vencidas']) - 5) . ' más...</small>' : '') : '') . '
        </div>
        <div class="col-md-6">
            <strong class="text-warning">
                <i class="bi bi-clock-fill"></i> Por vencer (' . $dias_por_vencer . ' días o menos): ' . count($alertas['por_vencer']) . '
            </strong>
            ' . (!empty($alertas['por_vencer']) ? '
            <ul class="mb-0 mt-2 small">' . implode('', array_map(function($d) {
                return '<li>
                    <a href="' . base_url('denuncias/ver/' . $d['id']) . '" class="text-warning fw-bold">
                        ' . $d['no_denuncia'] . '
                    </a>
                    <span class="badge bg-warning text-dark">' . $d['dias_restantes'] . ' días restantes</span>
                </li>';
            }, array_slice($alertas['por_vencer'], 0, 5))) . '
            </ul>' . (count($alertas['por_vencer']) > 5 ? '<small class="text-muted">Y ' . (count($alertas['por_vencer']) - 5) . ' más...</small>' : '') : '') . '
        </div>
    </div>
</div>
';
}

$content .= '
<!-- Tabla (RF-10.2) -->
<div class="card card-shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped" id="tablaDenuncias">
                <thead>
                    <tr>
                        <th>No. Denuncia</th>
                        <th>Canal</th>
                        <th>Admisible</th>
                        <th>Fecha Denuncia</th>
                        <th>Fecha CIN</th>
                        <th>Alerta</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>';

if (!empty($denuncias)):
    foreach ($denuncias as $d):
        $colorEstado = match($d['estado']) {
            'abierta' => 'bg-warning text-dark',
            'asignada' => 'bg-info text-white',
            'finalizada' => 'bg-success text-white',
            'rechazada' => 'bg-danger text-white',
            default => 'bg-secondary text-white'
        };
        $labelEstado = $estados[$d['estado']] ?? $d['estado'];
        
        // Calcular alerta
        $alertaHTML = '<span class="badge bg-secondary">N/A</span>';
        if ($d['estado'] == 'finalizada') {
            $alertaHTML = '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Finalizada</span>';
        } elseif (!empty($d['fecha_maxima_atencion'])) {
            $fechaMax = new \DateTime($d['fecha_maxima_atencion']);
            $hoy = new \DateTime(date('Y-m-d'));
            $diff = $hoy->diff($fechaMax);
            $diasRestantes = $fechaMax >= $hoy ? $diff->days : -$diff->days;
            
            if ($diasRestantes < 0) {
                $alertaHTML = '<span class="badge bg-danger"><i class="bi bi-x-circle"></i> Vencida (' . abs($diasRestantes) . 'd)</span>';
            } elseif ($diasRestantes <= $dias_por_vencer) {
                $alertaHTML = '<span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> ' . $diasRestantes . ' días</span>';
            } else {
                $alertaHTML = '<span class="badge bg-success"><i class="bi bi-check"></i> ' . $diasRestantes . ' días</span>';
            }
        }
        
$content .= '
                    <tr>
                        <td><strong>' . $d['no_denuncia'] . '</strong></td>
                        <td><span class="badge bg-secondary">' . ($canales[$d['canal_ingreso']] ?? $d['canal_ingreso']) . '</span></td>
                        <td>' . ($d['admisible'] ? '<span class="badge bg-success">Sí</span>' : '<span class="badge bg-danger">No</span>') . '</td>
                        <td>' . date('d/m/Y', strtotime($d['fecha_denuncia'])) . '</td>
                        <td>' . ($d['fecha_ingreso_cin'] ? date('d/m/Y', strtotime($d['fecha_ingreso_cin'])) : 'N/A') . '</td>
                        <td>' . $alertaHTML . '</td>
                        <td><span class="badge ' . $colorEstado . '">' . $labelEstado . '</span></td>
                        <td>
                            <a href="' . base_url('denuncias/ver/' . $d['id']) . '" class="btn btn-sm btn-info" title="Ver">
                                <i class="bi bi-eye"></i>
                            </a>';

// ✅ Botón de Ficha (con la variable pre-calculada)
$tieneFicha = isset($fichas_por_denuncia[$d['id']]);
if ($tieneFicha):
    $fichaId = $fichas_por_denuncia[$d['id']]['id'];
    $content .= '
                            <a href="' . base_url('fichas/ver/' . $fichaId) . '" 
                               class="btn btn-sm btn-secondary" title="Ver Ficha">
                                <i class="bi bi-clipboard-check"></i>
                            </a>';
else:
    $content .= '
                            <a href="' . base_url('fichas/formulario/' . $d['id']) . '" 
                               class="btn btn-sm btn-primary" title="Llenar Ficha">
                                <i class="bi bi-clipboard-plus"></i>
                            </a>';
endif;

// Botón editar
if ($d['estado'] == 'abierta' && $d['usuario_id'] == session()->get('usuario_id')):
    $content .= '
                            <a href="' . base_url('denuncias/editar/' . $d['id']) . '" class="btn btn-sm btn-warning" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>';
endif;

// Botón asignar
if (in_array($rol, ['admin', 'supervisor']) && $d['estado'] == 'abierta'):
    $content .= '
                            <a href="' . base_url('denuncias/asignar/' . $d['id']) . '" class="btn btn-sm btn-primary" title="Asignar">
                                <i class="bi bi-person-plus"></i>
                            </a>';
endif;

$content .= '
                        </td>
                    </tr>';
    endforeach;
else:
    $content .= '
                    <tr>
                        <td class="text-center text-muted py-4">-</td>
                        <td class="text-center text-muted py-4">-</td>
                        <td class="text-center text-muted py-4">-</td>
                        <td class="text-center text-muted py-4">-</td>
                        <td class="text-center text-muted py-4">-</td>
                        <td class="text-center text-muted py-4">-</td>
                        <td class="text-center text-muted py-4">-</td>
                        <td class="text-center text-muted py-4">-</td>
                    </tr>';
endif;

$content .= '
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    if (typeof jQuery !== "undefined" && typeof $.fn.DataTable !== "undefined") {
        $("#tablaDenuncias").DataTable({
            language: {
                processing: "Procesando...",
                lengthMenu: "Mostrar _MENU_ registros por página",
                zeroRecords: "No se encontraron resultados",
                info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                infoEmpty: "Mostrando 0 a 0 de 0 registros",
                infoFiltered: "(filtrado de _MAX_ registros totales)",
                search: "Buscar:",
                paginate: {
                    first: "Primero", last: "Último",
                    next: "Siguiente", previous: "Anterior"
                }
            },
            lengthMenu: [[20, 25, 50, 100, -1], [20, 25, 50, 100, "Todos"]],
            pageLength: 20,
            order: [[3, "desc"]],
            columnDefs: [
                { targets: [5], orderable: false }
            ],
            responsive: true,
            stateSave: true,
            autoWidth: false
        });
        
        $(".dataTables_length select").addClass("form-select form-select-sm d-inline-block w-auto");
        $(".dataTables_filter input").addClass("form-control form-control-sm");
    }
});
</script>';

echo view('layouts/main', [
    'title' => 'Gestión de Denuncias',
    'active_menu' => 'denuncias',
    'content' => $content
]);
?>