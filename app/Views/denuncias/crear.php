<!-- C:\xampp\htdocs\dai\app\Views\denuncias\crear.php -->
<?php
$active_menu = 'denuncias';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-file-earmark-plus"></i> Nueva Denuncia</h1>
    <div class="btn-toolbar">
        <a href="' . base_url('denuncias') . '" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>

' . (session()->getFlashdata('errors') ? '
<div class="alert alert-danger">
    <h6><i class="bi bi-exclamation-triangle"></i> Errores:</h6>
    <ul class="mb-0">' . implode('', array_map(function($e) { return '<li>' . $e . '</li>'; }, session()->getFlashdata('errors'))) . '</ul>
</div>' : '') . '

<form action="' . base_url('denuncias/guardar') . '" method="post" enctype="multipart/form-data" id="formDenuncia">
' . csrf_field() . '

<!-- PASO 1: Número de denuncia (automático) -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-hash"></i> Paso 1: Número de Denuncia</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info alert-permanent mb-0">
            <i class="bi bi-info-circle"></i> El número de denuncia se generará automáticamente al guardar con el formato 
            <strong>DADM-' . date('Y') . '-XXXX</strong>
        </div>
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
                    <option value="">-- Seleccione --</option>
                    ' . (function() use ($canales) {
                        $html = '';
                        foreach ($canales as $key => $label) {
                            $html .= '<option value="' . $key . '">' . $label . '</option>';
                        }
                        return $html;
                    })() . '
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Notificación *</label>
                <select name="notificacion" id="notificacion" class="form-select" required>
                    <option value="">-- Primero seleccione un canal --</option>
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
                <label class="form-label">
                    No. Trámite / Memorando
                    <span id="req_no_tramite" class="text-danger" style="display:none;">*</span>
                </label>
                <input type="text" name="no_tramite" id="no_tramite" class="form-control" 
                       placeholder="Ej: QUIPUX-2026-0001">
                <small class="text-muted" id="hint_no_tramite">
                    Obligatorio si: Virtual + Quipux, o Presencial + Centros de Atención
                </small>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Fecha Denuncia / Trámite *</label>
                <input type="date" name="fecha_denuncia" class="form-control" 
                       value="' . date('Y-m-d') . '" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Texto principal de la denuncia * <small>(máx. 2000 caracteres)</small></label>
            <textarea name="texto_denuncia" id="texto_denuncia" class="form-control" rows="6" 
                      maxlength="2000" required onkeyup="contarCaracteres()"></textarea>
            <small class="text-muted"><span id="contador">0</span> / 2000 caracteres</small>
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
                       onchange="toggleGestion()" required>
                <label class="form-check-label" for="clara_si">Sí</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="denuncia_clara" id="clara_no" value="0" 
                       onchange="toggleGestion()" required>
                <label class="form-check-label" for="clara_no">No</label>
            </div>
        </div>
    </div>
</div>

<!-- PASO 5: Gestión realizada (condicional) -->
<div class="card card-shadow mb-4" id="seccion_gestion" style="display:none;">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="bi bi-tools"></i> Paso 5: Gestión Realizada</h5>
    </div>
    <div class="card-body">
        <label class="form-label">¿Es necesario completar información?</label>
        <div class="mb-3">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gestion_necesaria" id="gestion_si" value="1" 
                       onchange="toggleGestionDetalle()">
                <label class="form-check-label" for="gestion_si">Es necesario</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gestion_necesaria" id="gestion_no" value="0" 
                       onchange="toggleGestionDetalle()">
                <label class="form-check-label" for="gestion_no">No es necesario</label>
            </div>
        </div>

        <div id="detalle_gestion" style="display:none;">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de solicitud para completar información</label>
                    <input type="date" name="fecha_solicitud" id="fecha_solicitud" class="form-control" 
                           onchange="calcularFechaFin()">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha fin completar evidencia (automática)</label>
                    <input type="date" name="fecha_fin_completar" id="fecha_fin_completar" class="form-control" readonly>
                    <small class="text-muted">= Fecha solicitud + 10 días</small>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Información a completar / pedido de información</label>
                <textarea name="informacion_solicitada" class="form-control" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Información completa del cliente</label>
                <textarea name="informacion_completa" class="form-control" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Subir Evidencia <small>(máx. 3 archivos, 2 MB cada uno)</small></label>
                <input type="file" name="evidencias[]" id="evidencias" class="form-control" 
                       multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                <small class="text-muted">Formatos permitidos: PDF, JPG, PNG, DOC, DOCX</small>
                <div id="lista_archivos" class="mt-2"></div>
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
                       onchange="toggleNoAdmisible()" required>
                <label class="form-check-label" for="cumple_si">Sí</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="cumple_requisitos" id="cumple_no" value="0" 
                       onchange="toggleNoAdmisible()" required>
                <label class="form-check-label" for="cumple_no">No</label>
            </div>
        </div>

        <div id="seccion_no_admisible" style="display:none;">
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i> Debe justificar el motivo por el cual no es admisible
            </div>
            <div class="mb-3">
                <label class="form-label">Motivo de No Admisibilidad *</label>
                <textarea name="no_admisible_motivo" class="form-control" rows="4" 
                          placeholder="Justifique el motivo..."></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Subir Evidencia <small>(máx. 3 archivos, 2 MB)</small></label>
                <input type="file" name="evidencias_no_admisible[]" class="form-control" 
                       multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
            </div>
        </div>
    </div>
</div>

<!-- PASO 7: Fechas de control -->
<div class="card card-shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Paso 7: Fechas de Control y Seguimiento</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Fecha Ingreso CIN</label>
                <input type="date" name="fecha_ingreso_cin" id="fecha_ingreso_cin" class="form-control" 
                       onchange="calcularFechasControl()">
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Año</label>
                <input type="text" id="anio" class="form-control" readonly>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Mes</label>
                <input type="text" id="mes" class="form-control" readonly>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Día</label>
                <input type="text" id="dia" class="form-control" readonly>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">Máx. Atención</label>
                <input type="date" id="fecha_maxima_atencion" class="form-control" readonly>
                <small class="text-muted">+20 días hábiles</small>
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
        <a href="' . base_url('denuncias') . '" class="btn btn-secondary">
            <i class="bi bi-x-circle"></i> Cancelar
        </a>
        <button type="submit" class="btn btn-success btn-lg">
            <i class="bi bi-save"></i> Guardar Denuncia
        </button>
    </div>
</div>

</form>

<script>
// PASO 2: Notificaciones dinámicas
document.getElementById("canal_ingreso").addEventListener("change", function() {
    const canal = this.value;
    const notificacionSelect = document.getElementById("notificacion");
    
    notificacionSelect.innerHTML = "<option value=\'\'>Cargando...</option>";
    
    fetch("' . base_url('denuncias-ajax/get-notificaciones') . '", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
            "X-Requested-With": "XMLHttpRequest"
        },
        body: "canal=" + encodeURIComponent(canal) + "&' . csrf_token() . '=' . csrf_hash() . '"
    })
    .then(r => r.json())
    .then(data => {
        notificacionSelect.innerHTML = "<option value=\'\'>-- Seleccione --</option>";
        if (data.success) {
            Object.entries(data.notificaciones).forEach(([key, label]) => {
                const opt = document.createElement("option");
                opt.value = key;
                opt.textContent = label;
                notificacionSelect.appendChild(opt);
            });
        }
    });
});

// PASO 3: Verificar si No. Trámite es obligatorio
document.getElementById("notificacion").addEventListener("change", function() {
    const canal = document.getElementById("canal_ingreso").value;
    const notificacion = this.value;
    
    fetch("' . base_url('denuncias-ajax/verificar-no-tramite') . '", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
            "X-Requested-With": "XMLHttpRequest"
        },
        body: "canal=" + encodeURIComponent(canal) + "&notificacion=" + encodeURIComponent(notificacion) + "&' . csrf_token() . '=' . csrf_hash() . '"
    })
    .then(r => r.json())
    .then(data => {
        const req = document.getElementById("req_no_tramite");
        const input = document.getElementById("no_tramite");
        if (data.obligatorio) {
            req.style.display = "inline";
            input.required = true;
        } else {
            req.style.display = "none";
            input.required = false;
        }
    });
});

// PASO 4: Toggle gestión
function toggleGestion() {
    const clara = document.querySelector(\'input[name="denuncia_clara"]:checked\');
    const seccion = document.getElementById("seccion_gestion");
    if (clara && clara.value === "0") {
        seccion.style.display = "block";
    } else {
        seccion.style.display = "none";
    }
    calcularAdmisibilidad(); //  Agregar esta línea
}

// PASO 5: Toggle detalle gestión
function toggleGestionDetalle() {
    const necesaria = document.querySelector(\'input[name="gestion_necesaria"]:checked\');
    const detalle = document.getElementById("detalle_gestion");
    if (necesaria && necesaria.value === "1") {
        detalle.style.display = "block";
    } else {
        detalle.style.display = "none";
    }
   
}
 
// PASO 5: Calcular fecha fin
function calcularFechaFin() {
    const fecha = document.getElementById("fecha_solicitud").value;
    if (!fecha) return;
    
    fetch("' . base_url('denuncias-ajax/calcular-fecha-fin') . '", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
            "X-Requested-With": "XMLHttpRequest"
        },
        body: "fecha_solicitud=" + encodeURIComponent(fecha) + "&' . csrf_token() . '=' . csrf_hash() . '"
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById("fecha_fin_completar").value = data.fecha_fin;
        }
    });
}

// PASO 6: Toggle no admisible
function toggleNoAdmisible() {
    const cumple = document.querySelector(\'input[name="cumple_requisitos"]:checked\');
    const seccion = document.getElementById("seccion_no_admisible");
    if (cumple && cumple.value === "0") {
        seccion.style.display = "block";
    } else {
        seccion.style.display = "none";
    }
         calcularAdmisibilidad(); // Agregar esta línea
}

// PASO 7: Calcular fechas control
function calcularFechasControl() {
    const fecha = document.getElementById("fecha_ingreso_cin").value;
    if (!fecha) return;
    
    fetch("' . base_url('denuncias-ajax/calcular-fechas-control') . '", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
            "X-Requested-With": "XMLHttpRequest"
        },
        body: "fecha_ingreso_cin=" + encodeURIComponent(fecha) + "&' . csrf_token() . '=' . csrf_hash() . '"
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

// Contador de caracteres
function contarCaracteres() {
    const texto = document.getElementById("texto_denuncia").value;
    document.getElementById("contador").textContent = texto.length;
}



// Validar archivos
document.getElementById("evidencias").addEventListener("change", function() {
    if (this.files.length > 3) {
        alert("Solo puede subir máximo 3 archivos");
        this.value = "";
        return;
    }
    for (let f of this.files) {
        if (f.size > 2 * 1024 * 1024) {
            alert("El archivo " + f.name + " excede 2 MB");
            this.value = "";
            return;
        }
    }
    const lista = document.getElementById("lista_archivos");
    lista.innerHTML = "";
    for (let f of this.files) {
        const div = document.createElement("div");
        div.className = "badge bg-info me-2 mb-1";
        div.textContent = f.name + " (" + (f.size/1024).toFixed(1) + " KB)";
        lista.appendChild(div);
    }
});
</script>';

echo view('layouts/main', [
    'title' => 'Nueva Denuncia',
    'active_menu' => 'denuncias',
    'content' => $content
]);
?>