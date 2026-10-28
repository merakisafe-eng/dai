<!-- C:\xampp\htdocs\dai\app\Views\fichas\ver.php -->
<?php
$active_menu = 'denuncias';
$requisitos = $ficha['requisitos'] ?? [];

$urlFormulario = base_url('fichas/formulario/' . $ficha['denuncia_id']);
$urlPdf = base_url('fichas/generar-pdf/' . $ficha['id']);
$urlVolver = base_url('denuncias/ver/' . $ficha['denuncia_id']);

// Estado de la ficha
$estadoColor = match($ficha['estado_ficha']) {
    'borrador' => 'bg-warning text-dark',
    'completada' => 'bg-info text-white',
    'descargada' => 'bg-primary text-white',
    'firmada' => 'bg-secondary text-white',
    'aprobada' => 'bg-success text-white',
    default => 'bg-secondary text-white'
};

$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-file-earmark-check"></i> Ficha de Admisibilidad
        <small class="text-muted">' . $denuncia['no_denuncia'] . '</small>
        <span class="badge ' . $estadoColor . ' fs-6">' . ucfirst($ficha['estado_ficha']) . '</span>
    </h1>
    <div class="btn-toolbar">
        <a href="' . $urlFormulario . '" class="btn btn-warning me-2">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="' . $urlPdf . '" class="btn btn-danger me-2" target="_blank">
            <i class="bi bi-file-pdf"></i> Descargar PDF
        </a>
        <a href="' . $urlVolver . '" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>

' . (session()->getFlashdata('success') ? '
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle"></i> ' . session()->getFlashdata('success') . '
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>' : '') . '

<div class="row">
    <div class="col-md-8">
        <!-- Sección I -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">I. Información de la Denuncia</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6"><p><strong>No. Denuncia:</strong> ' . $denuncia['no_denuncia'] . '</p></div>
                    <div class="col-md-6"><p><strong>Fecha CIN:</strong> ' . ($denuncia['fecha_ingreso_cin'] ? date('d/m/Y', strtotime($denuncia['fecha_ingreso_cin'])) : 'N/A') . '</p></div>
                    <div class="col-md-6"><p><strong>Canal:</strong> ' . ($canales[$denuncia['canal_ingreso']] ?? $denuncia['canal_ingreso']) . '</p></div>
                    <div class="col-md-6"><p><strong>Medio:</strong> ' . $notificacion_label . '</p></div>
                    <div class="col-md-6"><p><strong>Tipo:</strong> ' . ucwords(str_replace('_', ' ', $ficha['tipo_denuncia'])) . '</p></div>
                    <div class="col-md-6"><p><strong>Fecha posible infracción:</strong> ' . ($ficha['fecha_posible_infraccion'] ? date('d/m/Y', strtotime($ficha['fecha_posible_infraccion'])) : 'N/A') . '</p></div>
                    <div class="col-md-6"><p><strong>Cumple requisitos:</strong> ' . ($denuncia['cumple_requisitos'] ? 'SÍ' : 'NO') . '</p></div>
                    <div class="col-md-6"><p><strong>Resultado análisis:</strong> ' . ($ficha['resultado_analisis'] == 'admisible' ? '✅ ADMISIBLE' : ($ficha['resultado_analisis'] == 'no_admisible' ? '❌ NO ADMISIBLE' : 'N/A')) . '</p></div>
                    <div class="col-md-6"><p><strong>No. Trámite:</strong> ' . ($denuncia['no_tramite'] ?: 'N/A') . '</p></div>
                    <div class="col-md-6"><p><strong>Fecha Trámite:</strong> ' . ($ficha['fecha_tramite'] ? date('d/m/Y', strtotime($ficha['fecha_tramite'])) : 'N/A') . '</p></div>
                </div>
            </div>
        </div>

        <!-- Sección II -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">II. Detalle de la Denuncia</h5>
            </div>
            <div class="card-body">
                <p>' . nl2br(esc($ficha['detalle_denuncia'] ?? '')) . '</p>
            </div>
        </div>

        <!-- Sección III: Requisitos -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">III. Cumplimiento de Requisitos</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr><th>#</th><th>Requisito</th><th>SI</th><th>NO</th><th>Detalle</th></tr>
                    </thead>
                    <tbody>';

$listaRequisitos = [
    1 => 'Identifica al denunciado como servidor del SRI',
    2 => 'Descripción clara de los hechos denunciados',
    3 => 'Fecha, periodo y lugar donde se dieron los hechos',
    4 => 'Proporciona evidencia o pruebas de los hechos',
    5 => 'Denunciante sustanciador',
    6 => 'Datos del denunciante',
    7 => 'Requerimiento de información adicional'
];

foreach ($listaRequisitos as $num => $texto):
    $req = $requisitos['req_' . $num] ?? [];
    $cumple = !empty($req['cumple']);
    $detalle = $req['detalle'] ?? '';
    $content .= '
                        <tr>
                            <td>' . $num . '</td>
                            <td>' . $texto . '</td>
                            <td class="text-center">' . ($cumple ? '✅' : '') . '</td>
                            <td class="text-center">' . (!$cumple ? '❌' : '') . '</td>
                            <td>' . $detalle . '</td>
                        </tr>';
endforeach;

$content .= '
                    </tbody>
                </table>

                <!-- Sub-campos del ítem 1 -->
                ' . (!empty($requisitos['req_1']['servidor']['nombre']) ? '
                <div class="mt-3">
                    <h6>Datos del Servidor:</h6>
                    <ul>
                        <li><strong>Nombre:</strong> ' . $requisitos['req_1']['servidor']['nombre'] . '</li>
                        <li><strong>Cargo:</strong> ' . ($requisitos['req_1']['servidor']['cargo'] ?? 'N/A') . '</li>
                        <li><strong>Jurisdicción:</strong> ' . ($requisitos['req_1']['servidor']['jurisdiccion'] ?? 'N/A') . '</li>
                        <li><strong>Departamento:</strong> ' . ($requisitos['req_1']['servidor']['departamento'] ?? 'N/A') . '</li>
                        <li><strong>Unidad:</strong> ' . ($requisitos['req_1']['servidor']['unidad'] ?? 'N/A') . '</li>
                        <li><strong>Tipo Vinculación:</strong> ' . ($requisitos['req_1']['servidor']['tipo_vinculacion'] ?? 'N/A') . '</li>
                        <li><strong>Fecha Ingreso SRI:</strong> ' . ($requisitos['req_1']['servidor']['fecha_ingreso_sri'] ?? 'N/A') . '</li>
                    </ul>
                </div>' : '') . '

                <!-- Sub-campos del ítem 6 -->
                ' . (!empty($requisitos['req_6']['denunciante']['nombre']) ? '
                <div class="mt-3">
                    <h6>Datos del Denunciante:</h6>
                    <ul>
                        <li><strong>Nombre:</strong> ' . $requisitos['req_6']['denunciante']['nombre'] . '</li>
                        <li><strong>Cédula/RUC:</strong> ' . ($requisitos['req_6']['denunciante']['cedula'] ?? 'N/A') . '</li>
                        <li><strong>Email:</strong> ' . ($requisitos['req_6']['denunciante']['email'] ?? 'N/A') . '</li>
                        <li><strong>Teléfono:</strong> ' . ($requisitos['req_6']['denunciante']['telefono'] ?? 'N/A') . '</li>
                        <li><strong>Dirección:</strong> ' . ($requisitos['req_6']['denunciante']['direccion'] ?? 'N/A') . '</li>
                    </ul>
                </div>' : '') . '

                <!-- Sub-campos del ítem 7 -->
                ' . (!empty($requisitos['req_7']['requerimiento']['medio']) ? '
                <div class="mt-3">
                    <h6>Requerimiento de Información:</h6>
                    <ul>
                        <li><strong>Medio:</strong> ' . $requisitos['req_7']['requerimiento']['medio'] . '</li>
                        <li><strong>Fecha/Hora:</strong> ' . ($requisitos['req_7']['requerimiento']['fecha_hora'] ?? 'N/A') . '</li>
                        <li><strong>Intentos:</strong> ' . ($requisitos['req_7']['requerimiento']['intentos'] ?? 'N/A') . '</li>
                        <li><strong>Datos adicionales:</strong> ' . ($requisitos['req_7']['requerimiento']['datos_adicionales'] ?? 'N/A') . '</li>
                    </ul>
                </div>' : '') . '
            </div>
        </div>

        <!-- Sección IV -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">IV. Análisis de la Infracción</h5>
            </div>
            <div class="card-body">
                <p><strong>Tipo de infracción:</strong> ' . ucfirst($ficha['tipo_infraccion'] ?? 'N/A') . '</p>
                <p><strong>Normativas:</strong></p>
                <ul>';

if (!empty($ficha['normativas'])):
    foreach ($ficha['normativas'] as $n):
        $content .= '<li><strong>' . $n['nombre'] . '</strong> - ' . $n['articulo'] . '</li>';
    endforeach;
else:
    $content .= '<li>No hay normativas seleccionadas</li>';
endif;

$content .= '
                </ul>
            </div>
        </div>

        <!-- Sección V -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">V. Análisis de la Información</h5>
            </div>
            <div class="card-body">
                <p>' . nl2br(esc($ficha['analisis_informacion'] ?? '')) . '</p>
            </div>
        </div>

        <!-- Sección VI -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">VI. Conclusión del Análisis</h5>
            </div>
            <div class="card-body">
                <p>' . nl2br(esc($ficha['conclusion_analisis'] ?? '')) . '</p>
            </div>
        </div>

        <!-- Sección VII -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">VII. Resultado de la Admisibilidad</h5>
            </div>
            <div class="card-body text-center">
                ' . ($ficha['resultado_admisibilidad'] == 'admisible' ? '
                <h3 class="text-success">✅ ADMISIBLE</h3>' : '
                <h3 class="text-danger">❌ NO ADMISIBLE</h3>') . '
            </div>
        </div>

        <!-- Firmas -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Firmas de Responsabilidad</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 text-center">
                        <p><strong>Servidor Responsable:</strong></p>
                        <p>' . (!empty($firmante_servidor) ? $firmante_servidor['nombre'] . ' ' . $firmante_servidor['apellido'] : ($creador ? $creador['nombre'] . ' ' . $creador['apellido'] : 'No asignado')) . '</p>
                        <p>' . ($ficha['firma_servidor_fecha'] ? date('d/m/Y H:i', strtotime($ficha['firma_servidor_fecha'])) : 'Pendiente') . '</p>
                    </div>
                    <div class="col-md-6 text-center">
                        <p><strong>Aprobado por:</strong></p>
                        <p>' . (!empty($firmante_jefe) ? $firmante_jefe['nombre'] . ' ' . $firmante_jefe['apellido'] : 'Pendiente') . '</p>
                        <p>' . ($ficha['firma_jefe_fecha'] ? date('d/m/Y H:i', strtotime($ficha['firma_jefe_fecha'])) : 'Pendiente') . '</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Columna lateral: Acciones y Archivos -->
    <div class="col-md-4">
        <!-- Acciones según estado -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-gear"></i> Acciones</h5>
            </div>
            <div class="card-body">';

// Acciones según estado y rol
if ($ficha['estado_ficha'] == 'completada' || $ficha['estado_ficha'] == 'descargada'):
    $content .= '
                <form action="' . base_url('fichas/subir-pdf-firmado/' . $ficha['id']) . '" method="post" enctype="multipart/form-data" class="mb-3">
                    ' . csrf_field() . '
                    <label class="form-label">Subir PDF Firmado</label>
                    <input type="file" name="pdf_firmado" class="form-control form-control-sm mb-2" accept=".pdf" required>
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-upload"></i> Subir PDF Firmado
                    </button>
                </form>';
endif;

if ($ficha['estado_ficha'] == 'firmada' && $rol == 'jefe'):
    $content .= '
                <form action="' . base_url('fichas/aprobar/' . $ficha['id']) . '" method="post" 
                      onsubmit="return confirm(\'¿Aprobar esta ficha?\')">
                    ' . csrf_field() . '
                    <button type="submit" class="btn btn-success w-100 mb-2">
                        <i class="bi bi-check-circle"></i> Aprobar Ficha
                    </button>
                </form>';
endif;

// Revertir rechazo
if ($denuncia['estado'] == 'rechazada' && in_array($rol, ['jefe', 'supervisor', 'admin'])):
    $content .= '
                <button class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#modalRevertir">
                    <i class="bi bi-arrow-counterclockwise"></i> Revertir Rechazo
                </button>';
endif;

$content .= '
            </div>
        </div>

        <!-- Archivos -->
        <div class="card card-shadow mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-paperclip"></i> Archivos</h5>
            </div>
            <div class="card-body">';

if (!empty($ficha['archivos'])):
    $content .= '<ul class="list-group">';
    foreach ($ficha['archivos'] as $a):
        $icono = $a['tipo'] == 'pdf_firmado' ? 'bi-file-pdf text-danger' : 'bi-file-earmark';
        $content .= '
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span><i class="bi ' . $icono . '"></i> ' . $a['nombre_original'] . '</span>
                    <a href="' . base_url('fichas/descargar-archivo/' . $a['id']) . '" class="btn btn-sm btn-primary">
                        <i class="bi bi-download"></i>
                    </a>
                </li>';
    endforeach;
    $content .= '</ul>';
else:
    $content .= '<p class="text-muted">No hay archivos adjuntos</p>';
endif;

$content .= '
            </div>
        </div>

        <!-- Log de la ficha -->
        <div class="card card-shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Trazabilidad</h5>
            </div>
            <div class="card-body" style="max-height:300px; overflow-y:auto;">
                ' . (!empty($log) ? '
                <ul class="list-unstyled small">' . implode('', array_map(function($l) {
                    return '<li class="mb-2 border-start border-3 border-primary ps-2">
                        <strong>' . $l['username'] . '</strong><br>
                        <small class="text-muted">' . date('d/m/Y H:i', strtotime($l['fecha'])) . '</small><br>
                        <span>' . $l['accion'] . '</span>
                        ' . ($l['descripcion'] ? '<br><small class="text-muted">' . $l['descripcion'] . '</small>' : '') . '
                    </li>';
                }, $log)) . '</ul>' : '<p class="text-muted">Sin registros</p>') . '
            </div>
        </div>
    </div>
</div>

<!-- Modal Revertir Rechazo -->
<div class="modal fade" id="modalRevertir" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Revertir Rechazo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="' . base_url('fichas/revertir-rechazo/' . $denuncia['id']) . '" method="post">
                <div class="modal-body">
                    ' . csrf_field() . '
                    <p>¿Está seguro de revertir el rechazo de esta denuncia?</p>
                    <div class="mb-3">
                        <label class="form-label">Justificación *</label>
                        <textarea name="justificacion" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">Revertir</button>
                </div>
            </form>
        </div>
    </div>
</div>';

echo view('layouts/main', [
    'title' => 'Ficha de Admisibilidad',
    'active_menu' => 'denuncias',
    'content' => $content
]);
?>