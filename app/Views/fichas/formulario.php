<!-- C:\xampp\htdocs\dai\app\Views\fichas\formulario.php -->
<?php
$active_menu = 'denuncias';
$requisitos = json_decode($ficha['requisitos_json'] ?? '[]', true) ?: [];
$urlGuardar = base_url('fichas/guardar-borrador/' . $ficha['id']);
$urlCompletar = base_url('fichas/completar/' . $ficha['id']);
$urlVolver = base_url('denuncias/ver/' . $denuncia['id']);

$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-clipboard-check"></i> Informe de Admisibilidad
        <small class="text-muted">' . $denuncia['no_denuncia'] . '</small>
        <span class="badge bg-' . ($ficha['estado_ficha'] == 'borrador' ? 'warning text-dark' : 'success') . '">
            ' . ucfirst($ficha['estado_ficha']) . '
        </span>
    </h1>
    <div class="btn-toolbar">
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

' . (session()->getFlashdata('errors') ? '
<div class="alert alert-danger">
    <h6><i class="bi bi-exclamation-triangle"></i> Errores:</h6>
    <ul class="mb-0">' . implode('', array_map(function($e) { return '<li>' . $e . '</li>'; }, session()->getFlashdata('errors'))) . '</ul>
</div>' : '') . '

<form action="' . $urlGuardar . '" method="post" enctype="multipart/form-data" id="formFicha">
' . csrf_field() . '

<!-- ============================================ -->
<!-- I. INFORMACIÓN DE LA DENUNCIA -->
<!-- ============================================ -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-info-circle"></i> I. Información de la Denuncia</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">No. Denuncia</label>
                <input type="text" class="form-control" value="' . $denuncia['no_denuncia'] . '" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Fecha de ingreso denuncia CIN</label>
                <input type="text" class="form-control" 
                       value="' . ($denuncia['fecha_ingreso_cin'] ? date('d/m/Y', strtotime($denuncia['fecha_ingreso_cin'])) : 'N/A') . '" readonly>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Canal de Ingreso</label>
                <input type="text" class="form-control" 
                       value="' . ($canales[$denuncia['canal_ingreso']] ?? $denuncia['canal_ingreso']) . '" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Medio</label>
                <input type="text" class="form-control" value="' . $notificacion_label . '" readonly>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tipo *</label>
                <select name="tipo_denuncia" class="form-select" required>
                    <option value="denuncia_administrativa" ' . ($ficha['tipo_denuncia'] == 'denuncia_administrativa' ? 'selected' : '') . '>Denuncia Administrativa</option>
                    <option value="alerta_conducta_irregular" ' . ($ficha['tipo_denuncia'] == 'alerta_conducta_irregular' ? 'selected' : '') . '>Alerta Conducta Irregular</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Fecha de posible infracción</label>
                <input type="date" name="fecha_posible_infraccion" class="form-control" 
                       value="' . ($ficha['fecha_posible_infraccion'] ?? '') . '">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Cumple requisitos?</label>
                <input type="text" class="form-control" 
                       value="' . ($denuncia['cumple_requisitos'] ? 'SÍ' : 'NO') . '" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Resultado análisis *</label>
                <select name="resultado_analisis" class="form-select">
                    <option value="">-- Seleccione --</option>
                    <option value="admisible" ' . ($ficha['resultado_analisis'] == 'admisible' ? 'selected' : '') . '>ADMISIBLE</option>
                    <option value="no_admisible" ' . ($ficha['resultado_analisis'] == 'no_admisible' ? 'selected' : '') . '>NO ADMISIBLE</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">No. Trámite</label>
                <input type="text" class="form-control" value="' . ($denuncia['no_tramite'] ?: 'N/A') . '" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Fecha de Trámite</label>
                <input type="date" name="fecha_tramite" class="form-control" 
                       value="' . ($ficha['fecha_tramite'] ?? $denuncia['fecha_denuncia']) . '">
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- II. DETALLE DE LA DENUNCIA -->
<!-- ============================================ -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-file-text"></i> II. Detalle de la Denuncia</h5>
    </div>
    <div class="card-body">
        <label class="form-label">Detalle (máx. 15.000 caracteres) *</label>
        <textarea name="detalle_denuncia" id="detalle_denuncia" class="form-control" 
                  rows="10" maxlength="15000" required onkeyup="contarDetalle()">' . 
                  ($ficha['detalle_denuncia'] ?: $denuncia['texto_denuncia']) . '</textarea>
        <small class="text-muted"><span id="contador_detalle">' . 
              strlen($ficha['detalle_denuncia'] ?: $denuncia['texto_denuncia']) . 
              '</span> / 15.000 caracteres</small>
    </div>
</div>

<!-- ============================================ -->
<!-- III. CUMPLIMIENTO DE REQUISITOS -->
<!-- ============================================ -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-check-square"></i> III. Cumplimiento de Requisitos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 50%;">Requisito</th>
                        <th style="width: 10%;">SI</th>
                        <th style="width: 10%;">NO</th>
                        <th style="width: 25%;">Detalle</th>
                    </tr>
                </thead>
                <tbody>
';

// Los 7 requisitos
$listaRequisitos = [
    1 => 'Identifica al denunciado como servidor del SRI',
    2 => 'Descripción clara de los hechos denunciados',
    3 => 'Fecha, periodo y lugar donde se dieron los hechos',
    4 => 'Proporciona evidencia o pruebas de los hechos denunciados',
    5 => 'Denunciante sustanciador',
    6 => 'Datos del denunciante',
    7 => 'Requerimiento de información adicional al denunciante'
];

foreach ($listaRequisitos as $num => $texto):
    $req = $requisitos['req_' . $num] ?? [];
    $cumple = !empty($req['cumple']);
    $detalle = $req['detalle'] ?? '';
    
    $content .= '
                    <tr>
                        <td>' . $num . '</td>
                        <td>' . $texto . '</td>
                        <td class="text-center">
                            <input type="radio" name="req_' . $num . '_cumple" value="1" 
                                   ' . ($cumple ? 'checked' : '') . ' onchange="toggleDetalle(' . $num . ')">
                        </td>
                        <td class="text-center">
                            <input type="radio" name="req_' . $num . '_cumple" value="0" 
                                   ' . (!$cumple && isset($req['cumple']) ? 'checked' : '') . ' onchange="toggleDetalle(' . $num . ')">
                        </td>
                        <td>
                            <textarea name="req_' . $num . '_detalle" class="form-control form-control-sm" 
                                      rows="2">' . $detalle . '</textarea>
                        </td>
                    </tr>';
    
    // Sub-campos del ítem 1 (Servidor)
    if ($num == 1):
        $servidor = $req['servidor'] ?? [];
        $content .= '
                    <tr id="detalle_req_1" style="' . ($cumple ? '' : 'display:none;') . '">
                        <td colspan="5" class="bg-light">
                            <strong>Datos del Servidor:</strong>
                            <div class="row mt-2">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small">Buscar Servidor por Nombre</label>
                                    <input type="text" id="buscar_servidor" class="form-control form-control-sm" 
                                           placeholder="Escriba el nombre..." autocomplete="off">
                                    <div id="resultados_servidor" class="list-group mt-1" style="position:absolute; z-index:1000; max-height:200px; overflow-y:auto;"></div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small">Nombre del Servidor</label>
                                    <input type="text" name="req_1_nombre_servidor" id="req_1_nombre_servidor" 
                                           class="form-control form-control-sm" value="' . ($servidor['nombre'] ?? '') . '">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label small">Cargo</label>
                                    <input type="text" name="req_1_cargo" id="req_1_cargo" 
                                           class="form-control form-control-sm" value="' . ($servidor['cargo'] ?? '') . '">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label small">Jurisdicción</label>
                                    <input type="text" name="req_1_jurisdiccion" id="req_1_jurisdiccion" 
                                           class="form-control form-control-sm" value="' . ($servidor['jurisdiccion'] ?? '') . '">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label small">Departamento</label>
                                    <input type="text" name="req_1_departamento" id="req_1_departamento" 
                                           class="form-control form-control-sm" value="' . ($servidor['departamento'] ?? '') . '">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label small">Unidad</label>
                                    <input type="text" name="req_1_unidad" id="req_1_unidad" 
                                           class="form-control form-control-sm" value="' . ($servidor['unidad'] ?? '') . '">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label small">Tipo de Vinculación</label>
                                    <input type="text" name="req_1_tipo_vinculacion" id="req_1_tipo_vinculacion" 
                                           class="form-control form-control-sm" value="' . ($servidor['tipo_vinculacion'] ?? '') . '">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label small">Fecha de ingreso al SRI</label>
                                    <input type="date" name="req_1_fecha_ingreso_sri" id="req_1_fecha_ingreso_sri" 
                                           class="form-control form-control-sm" value="' . ($servidor['fecha_ingreso_sri'] ?? '') . '">
                                </div>
                            </div>
                        </td>
                    </tr>';
    endif;
    
    // Sub-campos del ítem 6 (Denunciante)
    if ($num == 6):
        $denunciante = $req['denunciante'] ?? [];
        $content .= '
                    <tr id="detalle_req_6" style="' . ($cumple ? '' : 'display:none;') . '">
                        <td colspan="5" class="bg-light">
                            <strong>Datos del Denunciante:</strong>
                            <div class="row mt-2">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small">Nombre</label>
                                    <input type="text" name="req_6_nombre_denunciante" 
                                           class="form-control form-control-sm" value="' . ($denunciante['nombre'] ?? '') . '">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small">Cédula/RUC</label>
                                    <input type="text" name="req_6_cedula" 
                                           class="form-control form-control-sm" value="' . ($denunciante['cedula'] ?? '') . '">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small">Dirección Electrónica</label>
                                    <input type="email" name="req_6_email" 
                                           class="form-control form-control-sm" value="' . ($denunciante['email'] ?? '') . '">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small">Teléfono</label>
                                    <input type="text" name="req_6_telefono" 
                                           class="form-control form-control-sm" value="' . ($denunciante['telefono'] ?? '') . '">
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label class="form-label small">Dirección (ciudad, calle, ref.)</label>
                                    <input type="text" name="req_6_direccion" 
                                           class="form-control form-control-sm" value="' . ($denunciante['direccion'] ?? '') . '">
                                </div>
                            </div>
                        </td>
                    </tr>';
    endif;
    
    // Sub-campos del ítem 7
    if ($num == 7):
        $requerimiento = $req['requerimiento'] ?? [];
        $content .= '
                    <tr id="detalle_req_7" style="' . ($cumple ? '' : 'display:none;') . '">
                        <td colspan="5" class="bg-light">
                            <strong>Requerimiento de información:</strong>
                            <div class="row mt-2">
                                <div class="col-md-3 mb-2">
                                    <label class="form-label small">Medio</label>
                                    <select name="req_7_medio" class="form-select form-select-sm">
                                        <option value="">--</option>
                                        <option value="correo" ' . (($requerimiento['medio'] ?? '') == 'correo' ? 'selected' : '') . '>Correo electrónico</option>
                                        <option value="llamada" ' . (($requerimiento['medio'] ?? '') == 'llamada' ? 'selected' : '') . '>Llamada telefónica</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="form-label small">Fecha / hora</label>
                                    <input type="datetime-local" name="req_7_fecha_hora" 
                                           class="form-control form-control-sm" value="' . ($requerimiento['fecha_hora'] ?? '') . '">
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label small">N° intentos</label>
                                    <input type="number" name="req_7_intentos" min="0" 
                                           class="form-control form-control-sm" value="' . ($requerimiento['intentos'] ?? '') . '">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label small">Datos adicionales receptados</label>
                                    <input type="text" name="req_7_datos_adicionales" 
                                           class="form-control form-control-sm" value="' . ($requerimiento['datos_adicionales'] ?? '') . '">
                                </div>
                            </div>
                        </td>
                    </tr>';
    endif;
endforeach;

$content .= '
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- IV. ANÁLISIS DE LA INFRACCIÓN -->
<!-- ============================================ -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> IV. Análisis de la Infracción</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Tipo de infracción *</label>
                <select name="tipo_infraccion" class="form-select" required>
                    <option value="">-- Seleccione --</option>
                    <option value="penal" ' . ($ficha['tipo_infraccion'] == 'penal' ? 'selected' : '') . '>Penal</option>
                    <option value="administrativo" ' . ($ficha['tipo_infraccion'] == 'administrativo' ? 'selected' : '') . '>Administrativo</option>
                </select>
            </div>
            <div class="col-md-8 mb-3">
                <label class="form-label">Normativa(s) y Artículo(s) *</label>
                <div class="border rounded p-2" style="max-height:200px; overflow-y:auto;">';

if (!empty($normativas)):
    $normativasIds = array_column($normativas_seleccionadas, 'id');
    foreach ($normativas as $n):
        $checked = in_array($n['id'], $normativasIds) ? 'checked' : '';
        $content .= '
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="normativas[]" 
                               value="' . $n['id'] . '" id="norm_' . $n['id'] . '" ' . $checked . '>
                        <label class="form-check-label" for="norm_' . $n['id'] . '">
                            <strong>' . $n['nombre'] . '</strong> - ' . $n['articulo'] . '
                        </label>
                    </div>';
    endforeach;
else:
    $content .= '<p class="text-muted mb-0">No hay normativas registradas. <a href="' . base_url('normativas/crear') . '" target="_blank">Crear normativa</a></p>';
endif;

$content .= '
                </div>
                <small class="text-muted">Puede seleccionar varias normativas</small>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- V. ANÁLISIS DE LA INFORMACIÓN -->
<!-- ============================================ -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-search"></i> V. Análisis de la Información</h5>
    </div>
    <div class="card-body">
        <label class="form-label">Análisis (máx. 5.000 caracteres) *</label>
        <textarea name="analisis_informacion" id="analisis_informacion" class="form-control" 
                  rows="8" maxlength="5000" required onkeyup="contarAnalisis()">' . 
                  ($ficha['analisis_informacion'] ?? '') . '</textarea>
        <small class="text-muted"><span id="contador_analisis">' . 
              strlen($ficha['analisis_informacion'] ?? '') . 
              '</span> / 5.000 caracteres</small>
    </div>
</div>

<!-- ============================================ -->
<!-- VI. CONCLUSIÓN DEL ANÁLISIS -->
<!-- ============================================ -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-check2-square"></i> VI. Conclusión del Análisis</h5>
    </div>
    <div class="card-body">
        <label class="form-label">Conclusión (máx. 5.000 caracteres) *</label>
        <textarea name="conclusion_analisis" id="conclusion_analisis" class="form-control" 
                  rows="8" maxlength="5000" required onkeyup="contarConclusion()">' . 
                  ($ficha['conclusion_analisis'] ?? '') . '</textarea>
        <small class="text-muted"><span id="contador_conclusion">' . 
              strlen($ficha['conclusion_analisis'] ?? '') . 
              '</span> / 5.000 caracteres</small>
    </div>
</div>
<!-- Marca de Agua -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0"><i class="bi bi-droplet"></i> Marca de Agua del PDF</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8 mb-3">
                <label class="form-label">Texto de la marca de agua</label>
                <input type="text" name="marca_agua_texto" class="form-control" 
                       value="' . ($ficha['marca_agua_texto'] ?? 'CONFIDENCIAL') . '"
                       placeholder="Ej: CONFIDENCIAL, BORRADOR, COPIA">
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-check form-switch mt-4">
                    <input class="form-check-input" type="checkbox" name="marca_agua_activa" 
                           value="1" ' . (($ficha['marca_agua_activa'] ?? 1) ? 'checked' : '') . '>
                    <label class="form-check-label">Activar marca de agua</label>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ============================================ -->
<!-- VII. RESULTADO DE LA ADMISIBILIDAD -->
<!-- ============================================ -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="bi bi-check-circle"></i> VII. Resultado de la Admisibilidad</h5>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">Resultado *</label>
            <div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="resultado_admisibilidad" 
                           id="resultado_si" value="admisible" 
                           ' . ($ficha['resultado_admisibilidad'] == 'admisible' ? 'checked' : '') . ' required>
                    <label class="form-check-label text-success fw-bold" for="resultado_si">
                        ✅ ADMISIBLE
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="resultado_admisibilidad" 
                           id="resultado_no" value="no_admisible" 
                           ' . ($ficha['resultado_admisibilidad'] == 'no_admisible' ? 'checked' : '') . ' required>
                    <label class="form-check-label text-danger fw-bold" for="resultado_no">
                        ❌ NO ADMISIBLE
                    </label>
                </div>
            </div>
        </div>

        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Una vez completada, la ficha se descargará para firma electrónica externa.
            Luego deberá subir el PDF firmado.
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- ARCHIVOS ADJUNTOS -->
<!-- ============================================ -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0"><i class="bi bi-paperclip"></i> Archivos Adjuntos</h5>
    </div>
    <div class="card-body">
        ' . (!empty($archivos) ? '
        <div class="mb-3">
            <h6>Archivos subidos:</h6>
            <ul class="list-group">' . implode('', array_map(function($a) {
                return '<li class="list-group-item d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-file-earmark"></i> ' . $a['nombre_original'] . '</span>
                    <span>
                        <a href="' . base_url('fichas/descargar-archivo/' . $a['id']) . '" class="btn btn-sm btn-primary">
                            <i class="bi bi-download"></i>
                        </a>
                    </span>
                </li>';
            }, $archivos)) . '</ul>
        </div>' : '') . '
        
        <div class="mb-3">
            <label class="form-label">Subir evidencias (máx. 3 archivos, 2 MB cada uno)</label>
            <input type="file" name="evidencias[]" class="form-control" 
                   multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            <small class="text-muted">Formatos: PDF, JPG, PNG, DOC, DOCX</small>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- BOTONES DE ACCIÓN -->
<!-- ============================================ -->
<div class="card card-shadow mb-4">
    <div class="card-body text-end">
        <a href="' . $urlVolver . '" class="btn btn-secondary">
            <i class="bi bi-x-circle"></i> Cancelar
        </a>
        <button type="submit" class="btn btn-warning">
            <i class="bi bi-save"></i> Guardar Borrador
        </button>
        <button type="button" class="btn btn-success" onclick="completarFicha()">
            <i class="bi bi-check-circle"></i> Completar Ficha
        </button>
    </div>
</div>
';

// El resto de secciones van en el siguiente mensaje
$content .= '
</form>';

 ?> 
<script>
// ✅ Mostrar/ocultar sub-campos según selección
function toggleDetalle(numReq) {
    var radioSi = document.querySelector('input[name="req_' + numReq + '_cumple"][value="1"]');
    var detalle = document.getElementById('detalle_req_' + numReq);
    
    if (detalle) {
        if (radioSi && radioSi.checked) {
            detalle.style.display = 'table-row';
        } else {
            detalle.style.display = 'none';
        }
    }
}

// ✅ Contadores de caracteres
function contarDetalle() {
    var texto = document.getElementById('detalle_denuncia').value;
    document.getElementById('contador_detalle').textContent = texto.length;
}

function contarAnalisis() {
    var texto = document.getElementById('analisis_informacion').value;
    document.getElementById('contador_analisis').textContent = texto.length;
}

function contarConclusion() {
    var texto = document.getElementById('conclusion_analisis').value;
    document.getElementById('contador_conclusion').textContent = texto.length;
}

// ✅ Completar ficha (valida antes de enviar)
function completarFicha() {
    if (!confirm('¿Está seguro de completar la ficha? Una vez completada no se podrá editar sin permiso.')) {
        return;
    }
    
    var form = document.getElementById('formFicha');
    form.action = '<?= $urlCompletar ?>';
    form.submit();
}

// ✅ Al cargar la página, aplicar estado inicial
document.addEventListener('DOMContentLoaded', function() {
    toggleDetalle(1);
    toggleDetalle(6);
    toggleDetalle(7);
    
    contarDetalle();
    contarAnalisis();
    contarConclusion();
    
    // ✅ Autocompletar servidor
    var buscarServidor = document.getElementById('buscar_servidor');
    if (buscarServidor) {
        buscarServidor.addEventListener('input', function() {
            var termino = this.value;
            var resultados = document.getElementById('resultados_servidor');
            
            if (termino.length < 2) {
                resultados.innerHTML = '';
                return;
            }
            
            fetch('<?= base_url('servidores/buscar') ?>?q=' + encodeURIComponent(termino), {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(r => r.json())
            .then(data => {
                resultados.innerHTML = '';
                if (data.length > 0) {
                    data.forEach(function(servidor) {
                        var item = document.createElement('a');
                        item.href = '#';
                        item.className = 'list-group-item list-group-item-action';
                        item.innerHTML = '<strong>' + servidor.nombre + '</strong> - ' + (servidor.cargo || 'Sin cargo');
                        item.addEventListener('click', function(e) {
                            e.preventDefault();
                            llenarServidor(servidor);
                            resultados.innerHTML = '';
                            buscarServidor.value = '';
                        });
                        resultados.appendChild(item);
                    });
                } else {
                    resultados.innerHTML = '<div class="list-group-item text-muted">No se encontraron servidores</div>';
                }
            })
            .catch(err => console.error('Error:', err));
        });
    }
});

// ✅ Llenar campos del servidor
function llenarServidor(servidor) {
    document.getElementById('req_1_nombre_servidor').value = servidor.nombre || '';
    document.getElementById('req_1_cargo').value = servidor.cargo || '';
    document.getElementById('req_1_jurisdiccion').value = servidor.jurisdiccion || '';
    document.getElementById('req_1_departamento').value = servidor.departamento || '';
    document.getElementById('req_1_unidad').value = servidor.unidad || '';
    document.getElementById('req_1_tipo_vinculacion').value = servidor.tipo_vinculacion || '';
    document.getElementById('req_1_fecha_ingreso_sri').value = servidor.fecha_ingreso_sri || '';
}
</script>
<?php
echo view('layouts/main', [
    'title' => 'Ficha de Admisibilidad',
    'active_menu' => 'denuncias',
    'content' => $content
]);
?>