<!-- C:\xampp\htdocs\dai\app\Views\denuncias\ver.php -->
<?php
$active_menu = 'denuncias';

// Preparar variables seguras
$estadoActual = $denuncia['estado'] ?? 'abierta';
$labelEstado = $estados[$estadoActual] ?? ucfirst($estadoActual);
$colorEstado = match($estadoActual) {
    'abierta' => 'bg-warning text-dark',
    'asignada' => 'bg-info text-white',
    'finalizada' => 'bg-success text-white',
    default => 'bg-secondary text-white'
};

$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-file-earmark-text"></i> Denuncia ' . $denuncia['no_denuncia'] . '
    </h1>
    <div class="btn-toolbar">
        <button onclick="window.print()" class="btn btn-outline-primary me-2">
            <i class="bi bi-printer"></i> Imprimir
        </button>
        <a href="' . base_url('denuncias') . '" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>

' . (session()->getFlashdata('success') ? '
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle"></i> ' . session()->getFlashdata('success') . '
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>' : '') . '

' . (session()->getFlashdata('error') ? '
<div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-exclamation-triangle"></i> ' . session()->getFlashdata('error') . '
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>' : '') . '

<div class="row">
    <!-- Columna principal -->
    <div class="col-md-8">
        <!-- Encabezado -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> ' . $denuncia['no_denuncia'] . '</h5>
                <span class="badge ' . $colorEstado . ' fs-6">' . $labelEstado . '</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Fecha Denuncia:</strong> ' . date('d/m/Y', strtotime($denuncia['fecha_denuncia'])) . '</p>
                        <p><strong>Canal:</strong> <span class="badge bg-secondary">' . ($canales[$denuncia['canal_ingreso']] ?? $denuncia['canal_ingreso']) . '</span></p>
                        <p><strong>Notificación:</strong> ' . $notificacion_label . '</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Creado por:</strong> ' . $denuncia['creador_nombre'] . ' ' . $denuncia['creador_apellido'] . '</p>
                        ' . ($denuncia['investigador_nombre'] ? '
                        <p><strong>Investigador:</strong> ' . $denuncia['investigador_nombre'] . ' ' . $denuncia['investigador_apellido'] . '</p>' : '') . '
                        <p><strong>Admisible:</strong> ' . ($denuncia['admisible'] ? '<span class="badge bg-success">Sí</span>' : '<span class="badge bg-danger">No</span>') . '</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Datos generales -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Datos Generales</h5>
            </div>
            <div class="card-body">
                <p><strong>No. Trámite:</strong> ' . ($denuncia['no_tramite'] ?: 'N/A') . '</p>
                ' . ($denuncia['fecha_ingreso_cin'] ? '
                <div class="row">
                    <div class="col-md-4"><p><strong>Fecha Ingreso CIN:</strong> ' . date('d/m/Y', strtotime($denuncia['fecha_ingreso_cin'])) . '</p></div>
                    <div class="col-md-4"><p><strong>Año/Mes/Día:</strong> ' . $denuncia['anio'] . '/' . $denuncia['mes'] . '/' . $denuncia['dia'] . '</p></div>
                    <div class="col-md-4"><p><strong>Máx. Atención:</strong> ' . ($denuncia['fecha_maxima_atencion'] ? date('d/m/Y', strtotime($denuncia['fecha_maxima_atencion'])) : 'N/A') . '</p></div>
                </div>' : '') . '
            </div>
        </div>

        <!-- Texto de la denuncia -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-file-text"></i> Texto de la Denuncia</h5>
            </div>
            <div class="card-body">
                <p>' . nl2br(esc($denuncia['texto_denuncia'])) . '</p>
            </div>
        </div>

        <!-- Gestión realizada (si aplica) -->
        ' . ($denuncia['gestion_necesaria'] == 1 ? '
        <div class="card card-shadow mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="bi bi-tools"></i> Gestión Realizada</h5>
            </div>
            <div class="card-body">
                <p><strong>Fecha Solicitud:</strong> ' . ($denuncia['fecha_solicitud'] ? date('d/m/Y', strtotime($denuncia['fecha_solicitud'])) : 'N/A') . '</p>
                <p><strong>Fecha Fin Completar:</strong> ' . ($denuncia['fecha_fin_completar'] ? date('d/m/Y', strtotime($denuncia['fecha_fin_completar'])) : 'N/A') . '</p>
                <p><strong>Información Solicitada:</strong><br>' . nl2br($denuncia['informacion_solicitada'] ?: 'N/A') . '</p>
                <p><strong>Información Completa:</strong><br>' . nl2br($denuncia['informacion_completa'] ?: 'N/A') . '</p>
            </div>
        </div>' : '') . '

        <!-- No admisible -->
        ' . (!$denuncia['cumple_requisitos'] ? '
        <div class="card card-shadow mb-4">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-x-circle"></i> No Admisible</h5>
            </div>
            <div class="card-body">
                <p><strong>Motivo:</strong></p>
                <p>' . nl2br(esc($denuncia['no_admisible_motivo'])) . '</p>
            </div>
        </div>' : '') . '

        <!-- Archivos adjuntos -->
        ' . (!empty($archivos) ? '
        <div class="card card-shadow mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-paperclip"></i> Evidencias (' . count($archivos) . ')</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">' : '') . '
                ' . (!empty($archivos) ? implode('', array_map(function($a) {
                    return '<li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-file-earmark"></i> ' . $a['nombre_original'] . ' 
                        <small class="text-muted">(' . round($a['tamano']/1024, 1) . ' KB)</small></span>
                        <a href="' . base_url('denuncias/descargar-archivo/' . $a['id']) . '" class="btn btn-sm btn-primary">
                            <i class="bi bi-download"></i> Descargar
                        </a>
                    </li>';
                }, $archivos)) . '</ul>
            </div>
        </div>' : '') . '

        <!-- Trazabilidad -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Trazabilidad</h5>
            </div>
            <div class="card-body" style="max-height:400px; overflow-y:auto;">
                <h6>Historial de Estados</h6>
                ' . (!empty($historial) ? '
                <ul class="list-unstyled">' . implode('', array_map(function($h) {
                    return '<li class="mb-2 border-start border-3 border-primary ps-2">
                        <strong>' . $h['username'] . '</strong> 
                        <small class="text-muted">' . date('d/m/Y H:i', strtotime($h['fecha'])) . '</small>
                        <br><small>' . $h['estado_anterior'] . ' → <strong>' . $h['estado_nuevo'] . '</strong></small>
                        ' . ($h['observacion'] ? '<br><small class="text-muted">' . $h['observacion'] . '</small>' : '') . '
                    </li>';
                }, $historial)) . '</ul>' : '<p class="text-muted">Sin cambios de estado</p>') . '
                
                <hr>
                
                <h6>Log de Auditoría</h6>
                ' . (!empty($log) ? '
                <ul class="list-unstyled">' . implode('', array_map(function($l) {
                    return '<li class="mb-2">
                        <strong>' . $l['username'] . '</strong> 
                        <small class="text-muted">' . date('d/m/Y H:i', strtotime($l['fecha'])) . '</small>
                        <br><small>' . $l['descripcion'] . '</small>
                    </li>';
                }, $log)) . '</ul>' : '<p class="text-muted">Sin registros</p>') . '
            </div>
        </div>
    </div>

   <!-- Columna lateral: Acciones -->
<div class="col-md-4">
    <!-- ✅ FICHA DE ADMISIBILIDAD -->
    <div class="card card-shadow mb-3">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> Ficha de Admisibilidad</h5>
        </div>
        <div class="card-body">
            ' . (!$ficha ? '
                <p class="text-muted small">No se ha creado la ficha</p>
                <a href="' . base_url('fichas/formulario/' . $denuncia['id']) . '" class="btn btn-primary w-100">
                    <i class="bi bi-plus-circle"></i> Llenar Ficha
                </a>
            ' : '
                <p><strong>Estado:</strong> 
                    <span class="badge bg-' . match($ficha['estado_ficha']) {
                        'borrador' => 'warning text-dark',
                        'completada' => 'info text-white',
                        'descargada' => 'primary text-white',
                        'firmada' => 'secondary text-white',
                        'aprobada' => 'success text-white',
                        default => 'secondary'
                    } . '">' . ucfirst($ficha['estado_ficha']) . '</span>
                </p>
                <a href="' . base_url('fichas/ver/' . $ficha['id']) . '" class="btn btn-info w-100 mb-2">
                    <i class="bi bi-eye"></i> Ver Ficha
                </a>
                ' . (in_array($ficha['estado_ficha'], ['borrador', 'completada']) ? '
                <a href="' . base_url('fichas/formulario/' . $denuncia['id']) . '" class="btn btn-warning w-100">
                    <i class="bi bi-pencil"></i> Editar Ficha
                </a>' : '') . '
            ') . '
        </div>
    </div>

    <!-- Acciones originales -->
    <div class="card card-shadow">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="bi bi-gear"></i> Acciones</h5>
        </div>
        <div class="card-body">
            ' . ($rol == 'usuario' && $denuncia['usuario_id'] == session()->get('usuario_id') && $denuncia['estado'] == 'abierta' ? '
                <a href="' . base_url('denuncias/editar/' . $denuncia['id']) . '" class="btn btn-warning w-100 mb-2">
                    <i class="bi bi-pencil"></i> Editar Denuncia
                </a>
            ' : '') . '

            ' . (in_array($rol, ['admin', 'supervisor']) && $denuncia['estado'] == 'abierta' ? '
                ' . ($puede_asignar ? '
                    <a href="' . base_url('denuncias/asignar/' . $denuncia['id']) . '" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-person-plus"></i> Asignar Investigador
                    </a>
                ' : '
                    <button class="btn btn-secondary w-100 mb-2" disabled title="Complete la ficha primero">
                        <i class="bi bi-lock"></i> Asignar (bloqueado)
                    </button>
                    <div class="alert alert-warning small mb-2">
                        <i class="bi bi-info-circle"></i> Complete la ficha de admisibilidad para habilitar la asignación
                    </div>
                ') . '
            ' : '') . '

            ' . ($rol == 'investigador' && $denuncia['investigador_id'] == session()->get('usuario_id') && $denuncia['estado'] == 'asignada' ? '
                <form action="' . base_url('denuncias/finalizar/' . $denuncia['id']) . '" method="post" 
                      onsubmit="return confirm(\'¿Finalizar esta denuncia?\')">
                    ' . csrf_field() . '
                    <button type="submit" class="btn btn-success w-100 mb-2">
                        <i class="bi bi-check-circle"></i> Finalizar Investigación
                    </button>
                </form>
            ' : '') . '

            <a href="' . base_url('denuncias') . '" class="btn btn-secondary w-100">
                <i class="bi bi-arrow-left"></i> Volver al Listado
            </a>
        </div>
    </div>
</div>
';
echo view('layouts/main', [
    'title' => 'Denuncia ' . $denuncia['no_denuncia'],
    'active_menu' => 'denuncias',
    'content' => $content
]);
?>