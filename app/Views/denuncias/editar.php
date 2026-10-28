<!-- C:\xampp\htdocs\dai\app\Views\denuncias\editar.php -->
<?php
$active_menu = 'denuncias';

//  Calcular URLs ANTES de usarlas en $content
$urlActualizar = base_url('denuncias/actualizar/' . $denuncia['id']);
$urlVolver = base_url('denuncias');
$urlVer = base_url('denuncias/ver/' . $denuncia['id']);

//  Obtener valores actuales (o old si hubo error de validación)
$canalActual = old('canal_ingreso', $denuncia['canal_ingreso']);
$notifActual = old('notificacion', $denuncia['notificacion']);
$noTramiteActual = old('no_tramite', $denuncia['no_tramite']);
$fechaDenunciaActual = old('fecha_denuncia', $denuncia['fecha_denuncia']);
$textoActual = old('texto_denuncia', $denuncia['texto_denuncia']);
$claraActual = old('denuncia_clara', $denuncia['denuncia_clara']);
$gestionActual = old('gestion_necesaria', $denuncia['gestion_necesaria']);
$fechaSolicitudActual = old('fecha_solicitud', $denuncia['fecha_solicitud']);
$fechaFinActual = old('fecha_fin_completar', $denuncia['fecha_fin_completar']);
$infoSolicitadaActual = old('informacion_solicitada', $denuncia['informacion_solicitada']);
$infoCompletaActual = old('informacion_completa', $denuncia['informacion_completa']);
$cumpleActual = old('cumple_requisitos', $denuncia['cumple_requisitos']);
$motivoActual = old('no_admisible_motivo', $denuncia['no_admisible_motivo']);
$fechaIngresoCINActual = old('fecha_ingreso_cin', $denuncia['fecha_ingreso_cin']);

$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-pencil"></i> Editar Denuncia ' . $denuncia['no_denuncia'] . '</h1>
    <div class="btn-toolbar">
        <a href="' . $urlVer . '" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>

' . (session()->getFlashdata('errors') ? '
<div class="alert alert-danger">
    <h6><i class="bi bi-exclamation-triangle"></i> Errores:</h6>
    <ul class="mb-0">' . implode('', array_map(function($e) { return '<li>' . $e . '</li>'; }, session()->getFlashdata('errors'))) . '</ul>
</div>' : '') . '

<form action="' . $urlActualizar . '" method="post" enctype="multipart/form-data" id="formDenuncia">
' . csrf_field() . '

<!-- PASO 1: Número de denuncia (solo lectura) -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-hash"></i> Paso 1: Número de Denuncia</h5>
    </div>
    <div class="card-body">
        <label class="form-label">No. Denuncia (no editable)</label>
        <input type="text" class="form-control" value="' . $denuncia['no_denuncia'] . '" readonly>
    </div>
</div>

<!-- PASO 2: Canal de ingreso y Notificación -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-signpost-split"></i> Paso 2: Canal de Ingreso</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Canal de Ingreso *</label>
                <select name="canal_ingreso" id="canal_ingreso" class="form-select" required>
                    <option value="">-- Seleccione --</option>';

foreach ($canales as $key => $label) {
    $selected = ($canalActual == $key) ? 'selected' : '';
    $content .= '<option value="' . $key . '" ' . $selected . '>' . $label . '</option>';
}

$content .= '
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Notificación *</label>
                <select name="notificacion" id="notificacion" class="form-select" required>
                    <option value="">-- Seleccione --</option>';

// Cargar notificaciones del canal actual
$notificacionesActuales = \App\Helpers\DenunciaHelper::getNotificaciones($canalActual);
foreach ($notificacionesActuales as $key => $label) {
    $selected = ($notifActual == $key) ? 'selected' : '';
    $content .= '<option value="' . $key . '" ' . $selected . '>' . $label . '</option>';
}

$content .= '
                </select>
            </div>
        </div>
    </div>
</div>

<!-- PASO 3: Datos generales -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-file-text"></i> Paso 3: Datos de la Denuncia</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">No. Trámite / Memorando</label>
                <input type="text" name="no_tramite" id="no_tramite" class="form-control" 
                       value="' . $noTramiteActual . '">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Fecha Denuncia / Trámite *</label>
                <input type="date" name="fecha_denuncia" class="form-control" 
                       value="' . $fechaDenunciaActual . '" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Texto principal de la denuncia * <small>(máx. 2000 caracteres)</small></label>
            <textarea name="texto_denuncia" id="texto_denuncia" class="form-control" rows="6" 
                      maxlength="2000" required onkeyup="contarCaracteres()">' . $textoActual . '</textarea>
            <small class="text-muted"><span id="contador">' . strlen($textoActual) . '</span> / 2000 caracteres</small>
        </div>
    </div>
</div>

<!-- PASO 4: Evaluación de claridad -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-question-circle"></i> Paso 4: Evaluación de Claridad</h5>
    </div>
    <div class="card-body">
        <label class="form-label">¿La denuncia es clara y concisa? *</label>
        <div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="denuncia_clara" id="clara_si" value="1" 
                       ' . ($claraActual == 1 ? 'checked' : '') . ' onchange="toggleGestion()" required>
                <label class="form-check-label" for="clara_si">Sí</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="denuncia_clara" id="clara_no" value="0" 
                       ' . ($claraActual == 0 ? 'checked' : '') . ' onchange="toggleGestion()" required>
                <label class="form-check-label" for="clara_no">No</label>
            </div>
        </div>
    </div>
</div>

<!-- PASO 5: Gestión realizada -->
<div class="card card-shadow mb-4" id="seccion_gestion" style="' . ($claraActual == 0 ? '' : 'display:none;') . '">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="bi bi-tools"></i> Paso 5: Gestión Realizada</h5>
    </div>
    <div class="card-body">
        <label class="form-label">¿Es necesario completar información?</label>
        <div class="mb-3">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gestion_necesaria" id="gestion_si" value="1" 
                       ' . ($gestionActual == 1 ? 'checked' : '') . ' onchange="toggleGestionDetalle()">
                <label class="form-check-label" for="gestion_si">Es necesario</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gestion_necesaria" id="gestion_no" value="0" 
                       ' . ($gestionActual === 0 || $gestionActual === '0' ? 'checked' : '') . ' onchange="toggleGestionDetalle()">
                <label class="form-check-label" for="gestion_no">No es necesario</label>
            </div>
        </div>

        <div id="detalle_gestion" style="' . ($gestionActual == 1 ? '' : 'display:none;') . '">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de solicitud</label>
                    <input type="date" name="fecha_solicitud" id="fecha_solicitud" class="form-control" 
                           value="' . $fechaSolicitudActual . '" onchange="calcularFechaFin()">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha fin completar (automática)</label>
                    <input type="date" name="fecha_fin_completar" id="fecha_fin_completar" class="form-control" 
                           value="' . $fechaFinActual . '" readonly>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Información a completar</label>
                <textarea name="informacion_solicitada" class="form-control" rows="3">' . $infoSolicitadaActual . '</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Información completa del cliente</label>
                <textarea name="informacion_completa" class="form-control" rows="3">' . $infoCompletaActual . '</textarea>
            </div>
        </div>
    </div>
</div>

<!-- PASO 6: Evaluación de requisitos -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-check-square"></i> Paso 6: Evaluación de Requisitos</h5>
    </div>
    <div class="card-body">
        <label class="form-label">¿Cumple requisitos? *</label>
        <div class="mb-3">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="cumple_requisitos" id="cumple_si" value="1" 
                       ' . ($cumpleActual == 1 ? 'checked' : '') . ' onchange="toggleNoAdmisible()" required>
                <label class="form-check-label" for="cumple_si">Sí</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="cumple_requisitos" id="cumple_no" value="0" 
                       ' . ($cumpleActual == 0 ? 'checked' : '') . ' onchange="toggleNoAdmisible()" required>
                <label class="form-check-label" for="cumple_no">No</label>
            </div>
        </div>

        <div id="seccion_no_admisible" style="' . ($cumpleActual == 0 ? '' : 'display:none;') . '">
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i> Debe justificar el motivo
            </div>
            <div class="mb-3">
                <label class="form-label">Motivo de No Admisibilidad *</label>
                <textarea name="no_admisible_motivo" class="form-control" rows="4">' . $motivoActual . '</textarea>
            </div>
        </div>
    </div>
</div>

<!-- PASO 7: Fechas de control -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Paso 7: Fechas de Control</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Fecha Ingreso CIN</label>
                <input type="date" name="fecha_ingreso_cin" id="fecha_ingreso_cin" class="form-control" 
                       value="' . $fechaIngresoCINActual . '" onchange="calcularFechasControl()">
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Año</label>
                <input type="text" id="anio" class="form-control" value="' . ($denuncia['anio'] ?? '') . '" readonly>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Mes</label>
                <input type="text" id="mes" class="form-control" value="' . ($denuncia['mes'] ?? '') . '" readonly>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Día</label>
                <input type="text" id="dia" class="form-control" value="' . ($denuncia['dia'] ?? '') . '" readonly>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Máx. Atención</label>
                <input type="date" id="fecha_maxima_atencion" class="form-control" 
                       value="' . ($denuncia['fecha_maxima_atencion'] ?? '') . '" readonly>
            </div>
        </div>
    </div>
</div>

<!-- PASO 8: Cierre -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="bi bi-check-circle"></i> Paso 8: Cierre y Admisibilidad</h5>
    </div>
    <div class="card-body">
        <div id="resultado_admisibilidad" class="text-center py-4">
            <i class="bi bi-hourglass-split display-1 text-muted"></i>
            <h4 class="mt-3 text-muted">Complete los Pasos 4 y 6 para ver el resultado</h4>
        </div>
    </div>
</div>

<!-- Botones -->
<div class="card card-shadow mb-4">
    <div class="card-body text-end">
        <a href="' . $urlVer . '" class="btn btn-secondary">
            <i class="bi bi-x-circle"></i> Cancelar
        </a>
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="bi bi-save"></i> Actualizar Denuncia
        </button>
    </div>
</div>

</form>

<script>
// Cambio de canal → recargar notificaciones
document.getElementById("canal_ingreso").addEventListener("change", function() {
    const canal = this.value;
    const notifSelect = document.getElementById("notificacion");
    notifSelect.innerHTML = "<option value=\'\'>Cargando...</option>";
    
    fetch("' . base_url('denuncias-ajax/get-notificaciones') . '", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "canal=" + encodeURIComponent(canal)
    })
    .then(r => r.json())
    .then(data => {
        notifSelect.innerHTML = "<option value=\'\'>-- Seleccione --</option>";
        if (data.success) {
            Object.entries(data.notificaciones).forEach(([key, label]) => {
                const opt = document.createElement("option");
                opt.value = key;
                opt.textContent = label;
                notifSelect.appendChild(opt);
            });
        }
    });
});

function toggleGestion() {
    const clara = document.querySelector(\'input[name="denuncia_clara"]:checked\');
    document.getElementById("seccion_gestion").style.display = (clara && clara.value === "0") ? "block" : "none";
    calcularAdmisibilidad(); // Agregar
}

function toggleGestionDetalle() {
    const necesaria = document.querySelector(\'input[name="gestion_necesaria"]:checked\');
    document.getElementById("detalle_gestion").style.display = (necesaria && necesaria.value === "1") ? "block" : "none";
}

function calcularFechaFin() {
    const fecha = document.getElementById("fecha_solicitud").value;
    if (!fecha) return;
    fetch("' . base_url('denuncias-ajax/calcular-fecha-fin') . '", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "fecha_solicitud=" + encodeURIComponent(fecha)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) document.getElementById("fecha_fin_completar").value = data.fecha_fin;
    });
}

function toggleNoAdmisible() {
    const cumple = document.querySelector(\'input[name="cumple_requisitos"]:checked\');
    document.getElementById("seccion_no_admisible").style.display = (cumple && cumple.value === "0") ? "block" : "none";
    calcularAdmisibilidad(); //  Agregar
}

function calcularFechasControl() {
    const fecha = document.getElementById("fecha_ingreso_cin").value;
    if (!fecha) return;
    fetch("' . base_url('denuncias-ajax/calcular-fechas-control') . '", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "fecha_ingreso_cin=" + encodeURIComponent(fecha)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById("anio").value = data.anio;
            document.getElementById("mes").value = data.mes;
            document.getElementById("dia").value = data.dia;
            document.getElementById("fecha_maxima_atencion").value = data.fecha_maxima_atencion;
        }
    });
}


function contarCaracteres() {
    document.getElementById("contador").textContent = document.getElementById("texto_denuncia").value.length;
}


// Paso 8: Calcular admisibilidad dinámica
function calcularAdmisibilidad() {
    const clara = document.querySelector(\'input[name="denuncia_clara"]:checked\');
    const cumple = document.querySelector(\'input[name="cumple_requisitos"]:checked\');
    const resultado = document.getElementById(\'resultado_admisibilidad\');
    
    if (!clara || !cumple) {
        resultado.innerHTML = \'<i class="bi bi-hourglass-split display-1 text-muted"></i><h4 class="mt-3 text-muted">Complete los Pasos 4 y 6 para ver el resultado</h4>\';
        return;
    }
    
    const esAdmisible = (clara.value === \'1\' && cumple.value === \'1\');
    
    if (esAdmisible) {
        resultado.innerHTML = \'<i class="bi bi-check-circle-fill display-1 text-success"></i><h2 class="mt-3 text-success fw-bold">✅ ADMISIBLE</h2><p class="text-muted">Denuncia Clara: Sí | Cumple Requisitos: Sí</p>\';
    } else {
        resultado.innerHTML = \'<i class="bi bi-x-circle-fill display-1 text-danger"></i><h2 class="mt-3 text-danger fw-bold">❌ NO ADMISIBLE</h2><p class="text-muted">Denuncia Clara: \' + (clara.value === \'1\' ? \'Sí\' : \'No\') + \' | Cumple Requisitos: \' + (cumple.value === \'1\' ? \'Sí\' : \'No\') + \'</p>\';
    }
}
</script>';
 
// Al cargar la página, calcular admisibilidad con los valores actuales
//calcularAdmisibilidad();

echo view('layouts/main', [
    'title' => 'Editar Denuncia',
    'active_menu' => 'denuncias',
    'content' => $content
]);
?>