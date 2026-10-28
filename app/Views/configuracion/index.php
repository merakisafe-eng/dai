<?php
$active_menu = 'configuracion';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-gear"></i> Configuración del Sistema
    </h1>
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

<form action="' . base_url('configuracion/actualizar') . '" method="post" enctype="multipart/form-data">
' . csrf_field() . '

<div class="row">
    <!-- Políticas de Login -->
    <div class="col-md-6 mb-4">
        <div class="card card-shadow h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-shield-lock"></i> Políticas de Login</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Intentos máximos de login</label>
                    <input type="number" name="login_max_intentos" class="form-control" 
                           value="' . ($config['login_max_intentos'] ?? 5) . '" min="1" max="20">
                    <small class="text-muted">Intentos fallidos antes del bloqueo</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Minutos de bloqueo</label>
                    <input type="number" name="login_bloqueo_minutos" class="form-control" 
                           value="' . ($config['login_bloqueo_minutos'] ?? 15) . '" min="1" max="1440">
                </div>

                <div class="mb-3">
                    <label class="form-label">Sesiones máximas activas</label>
                    <input type="number" name="sesiones_max_activas" class="form-control" 
                           value="' . ($config['sesiones_max_activas'] ?? 3) . '" min="1" max="10">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tiempo de inactividad (minutos)</label>
                    <input type="number" name="sesion_tiempo_inactividad" class="form-control" 
                           value="' . ($config['sesion_tiempo_inactividad'] ?? 30) . '" min="1" max="1440">
                </div>

                <div class="mb-3">
                    <label class="form-label">Días para alertar denuncias por vencer</label>
                    <input type="number" name="dias_por_vencer" class="form-control" 
                           value="' . ($config['dias_por_vencer'] ?? 5) . '" min="1" max="30">
                </div>
            </div>
        </div>
    </div>

    <!-- Políticas de Contraseñas -->
    <div class="col-md-6 mb-4">
        <div class="card card-shadow h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-key"></i> Políticas de Contraseñas</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Longitud mínima de contraseña</label>
                    <input type="number" name="password_min_length" class="form-control" 
                           value="' . ($config['password_min_length'] ?? 8) . '" min="6" max="20">
                </div>

                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="password_require_uppercase" value="1" 
                               ' . (($config['password_require_uppercase'] ?? 1) ? 'checked' : '') . '>
                        <label class="form-check-label">Requerir mayúscula</label>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="password_require_lowercase" value="1" 
                               ' . (($config['password_require_lowercase'] ?? 1) ? 'checked' : '') . '>
                        <label class="form-check-label">Requerir minúscula</label>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="password_require_number" value="1" 
                               ' . (($config['password_require_number'] ?? 1) ? 'checked' : '') . '>
                        <label class="form-check-label">Requerir número</label>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="password_require_special" value="1" 
                               ' . (($config['password_require_special'] ?? 1) ? 'checked' : '') . '>
                        <label class="form-check-label">Requerir carácter especial</label>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="2fa_obligatorio" value="1" 
                               ' . (($config['2fa_obligatorio'] ?? 0) ? 'checked' : '') . '>
                        <label class="form-check-label">Obligar 2FA a todos los usuarios</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Configuración de PDF -->
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card card-shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-file-pdf"></i> Configuración del PDF / Informes</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Logo del Header</label>
                        <input type="file" name="pdf_logo_header" class="form-control" accept=".png,.jpg,.jpeg">
                        <small class="text-muted">Recomendado: 1028 x 141 px, PNG o JPG, máx 500 KB</small>
                        ' . (!empty($config['pdf_logo_header']) ? '
                        <div class="mt-2 p-2 border rounded">
                            <img src="' . base_url($config['pdf_logo_header']) . '" style="max-width:100%; max-height:60px;">
                        </div>' : '
                        <div class="mt-2 p-2 border rounded text-center text-muted">
                            <small>Sin logo configurado</small>
                        </div>') . '
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Logo del Footer</label>
                        <input type="file" name="pdf_logo_footer" class="form-control" accept=".png,.jpg,.jpeg">
                        <small class="text-muted">Recomendado: 1028 x 141 px, PNG o JPG, máx 500 KB</small>
                        ' . (!empty($config['pdf_logo_footer']) ? '
                        <div class="mt-2 p-2 border rounded">
                            <img src="' . base_url($config['pdf_logo_footer']) . '" style="max-width:100%; max-height:60px;">
                        </div>' : '
                        <div class="mt-2 p-2 border rounded text-center text-muted">
                            <small>Sin logo configurado</small>
                        </div>') . '
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nombre de la Institución</label>
                        <input type="text" name="pdf_nombre_institucion" class="form-control" 
                               value="' . ($config['pdf_nombre_institucion'] ?? 'SRI') . '">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Texto del Header</label>
                        <input type="text" name="pdf_texto_header" class="form-control" 
                               value="' . ($config['pdf_texto_header'] ?? 'Informe de Admisibilidad') . '">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Texto de Marca de Agua por Defecto</label>
                        <input type="text" name="pdf_marca_agua_default" class="form-control" 
                               value="' . ($config['pdf_marca_agua_default'] ?? 'CONFIDENCIAL') . '">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Texto del Footer</label>
                    <input type="text" name="pdf_texto_footer" class="form-control" 
                           value="' . ($config['pdf_texto_footer'] ?? 'Documento generado automáticamente - Uso interno') . '">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="pdf_mostrar_numero_pagina" 
                                   value="1" ' . (($config['pdf_mostrar_numero_pagina'] ?? 1) ? 'checked' : '') . '>
                            <label class="form-check-label">Mostrar número de página en el footer</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="pdf_marca_agua_activa" 
                                   value="1" ' . (($config['pdf_marca_agua_activa'] ?? 1) ? 'checked' : '') . '>
                            <label class="form-check-label">Activar marca de agua por defecto</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Botón Guardar -->
<div class="row">
    <div class="col-md-12 mb-4">
        <button type="submit" class="btn btn-primary btn-lg w-100">
            <i class="bi bi-save"></i> Guardar Toda la Configuración
        </button>
    </div>
</div>

</form>

<!-- Resumen de requisitos -->
<div class="row">
    <div class="col-md-12">
        <div class="card card-shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Requisitos de Contraseña Actuales</h5>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>🔒 Longitud mínima: <strong>' . ($config['password_min_length'] ?? 8) . '</strong> caracteres</li>
                    <li>Mayúscula: ' . (($config['password_require_uppercase'] ?? 1) ? '✅ Requerida' : '❌ Opcional') . '</li>
                    <li>Minúscula: ' . (($config['password_require_lowercase'] ?? 1) ? '✅ Requerida' : '❌ Opcional') . '</li>
                    <li>Número: ' . (($config['password_require_number'] ?? 1) ? '✅ Requerido' : '❌ Opcional') . '</li>
                    <li>Carácter especial: ' . (($config['password_require_special'] ?? 1) ? '✅ Requerido' : '❌ Opcional') . '</li>
                </ul>
            </div>
        </div>
    </div>
</div>';

echo view('layouts/main', [
    'title' => 'Configuración del Sistema',
    'active_menu' => 'configuracion',
    'content' => $content
]);
?>