<!-- C:\xampp\htdocs\dai\app\Views\roles\editar.php -->
<?php
$active_menu = 'roles';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-shield"></i> Editar Rol: ' . $rol['nombre'] . '
    </h1>
    <div class="btn-toolbar">
        <a href="' . base_url('roles') . '" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>

' . (session()->getFlashdata('errors') ? '
<div class="alert alert-danger">
    <ul class="mb-0">' . implode('', array_map(function($e) { return '<li>' . $e . '</li>'; }, session()->getFlashdata('errors'))) . '</ul>
</div>' : '') . '

<div class="card card-shadow">
    <div class="card-body">
        <form action="' . base_url('roles/actualizar/' . $rol['id']) . '" method="post">
            ' . csrf_field() . '
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre del Rol *</label>
                    <input type="text" name="nombre" class="form-control" 
                           value="' . old('nombre', $rol['nombre']) . '" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Descripción</label>
                    <input type="text" name="descripcion" class="form-control" 
                           value="' . old('descripcion', $rol['descripcion']) . '">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Permisos</label>
                <div class="row">
                    ' . (function() use ($permisos, $permisos_actuales) {
                        $html = '';
                        $permisosAgrupados = [];
                        foreach ($permisos as $p) {
                            $modulo = $p['modulo'] ?? 'general';
                            $permisosAgrupados[$modulo][] = $p;
                        }
                        
                        foreach ($permisosAgrupados as $modulo => $items) {
                            $html .= '<div class="col-md-6 mb-3">';
                            $html .= '<div class="card"><div class="card-header bg-light"><strong>' . ucfirst($modulo) . '</strong></div>';
                            $html .= '<div class="card-body" style="max-height:200px;overflow-y:auto;">';
                            foreach ($items as $p) {
                                $checked = in_array($p['id'], array_column($permisos_actuales, 'id')) ? 'checked' : '';
                                $html .= '<div class="form-check">';
                                $html .= '<input class="form-check-input" type="checkbox" name="permisos[]" 
                                            value="' . $p['id'] . '" id="permiso_' . $p['id'] . '" ' . $checked . '>';
                                $html .= '<label class="form-check-label" for="permiso_' . $p['id'] . '">';
                                $html .= $p['nombre'];
                                if ($p['descripcion']) {
                                    $html .= ' <small class="text-muted">(' . $p['descripcion'] . ')</small>';
                                }
                                $html .= '</label></div>';
                            }
                            $html .= '</div></div></div>';
                        }
                        return $html;
                    })() . '
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Actualizar
            </button>
            <a href="' . base_url('roles') . '" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
        </form>
    </div>
</div>';

echo view('layouts/main', [
    'title' => 'Editar Rol',
    'active_menu' => 'roles',
    'content' => $content
]);
?>