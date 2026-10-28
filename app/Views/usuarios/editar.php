<?php
$active_menu = 'usuarios';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-pencil-square"></i> ' . $title . '
    </h1>
    <div class="btn-toolbar">
        <a href="' . base_url('usuarios') . '" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>

' . (session()->getFlashdata('errors') ? '
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle"></i>
    <ul class="mb-0">
        ' . implode('', array_map(function($error) {
            return '<li>' . $error . '</li>';
        }, session()->getFlashdata('errors'))) . '
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>' : '') . '

<div class="card card-shadow">
    <div class="card-body">
        <form action="' . base_url('usuarios/actualizar/' . $usuario['id']) . '" method="post">
            ' . csrf_field() . '
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Usuario *</label>
                    <input type="text" name="username" class="form-control" 
                           value="' . old('username', $usuario['username']) . '" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" 
                           value="' . old('email', $usuario['email']) . '" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="nombre" class="form-control" 
                           value="' . old('nombre', $usuario['nombre']) . '" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Apellido *</label>
                    <input type="text" name="apellido" class="form-control" 
                           value="' . old('apellido', $usuario['apellido']) . '" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nueva Contraseña</label>
                <input type="password" name="password" class="form-control" 
                       placeholder="Dejar en blanco para no cambiar">
                <small class="text-muted">Mínimo 6 caracteres</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Roles *</label>
                <select name="roles[]" class="form-select" multiple required>
                    ' . (function() use ($roles, $roles_usuario) {
                        $html = '';
                        foreach ($roles as $rol) {
                            $selected = in_array($rol['id'], array_column($roles_usuario, 'id')) ? 'selected' : '';
                            $html .= '<option value="' . $rol['id'] . '" ' . $selected . '>' . $rol['nombre'] . '</option>';
                        }
                        return $html;
                    })() . '
                </select>
                <small class="text-muted">Mantén presionado Ctrl para seleccionar múltiples roles</small>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="activo" class="form-check-input" value="1" 
                       ' . ($usuario['activo'] ? 'checked' : '') . '>
                <label class="form-check-label">Activo</label>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Actualizar
            </button>
            <a href="' . base_url('two-factor/configurar') . '" class="btn btn-warning">
                <i class="bi bi-laptop"></i> Habilitar 2FA
            </a>
                        <a href="' . base_url('usuarios') . '" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
        </form>
    </div>
</div>
';

echo view('layouts/main', [
    'title' => $title,
    'active_menu' => 'usuarios',
    'content' => $content
]);
?>