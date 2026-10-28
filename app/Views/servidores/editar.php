<?php
$active_menu = 'servidores';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-pencil"></i> Editar Servidor</h1>
    <div class="btn-toolbar">
        <a href="' . base_url('servidores') . '" class="btn btn-secondary">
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
        <form action="' . base_url('servidores/actualizar/' . $servidor['id']) . '" method="post">
            ' . csrf_field() . '
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Cédula *</label>
                    <input type="text" name="cedula" class="form-control" 
                           value="' . old('cedula', $servidor['cedula']) . '" maxlength="20" required>
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Nombre Completo *</label>
                    <input type="text" name="nombre" class="form-control" 
                           value="' . old('nombre', $servidor['nombre']) . '" maxlength="200" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Cargo</label>
                    <input type="text" name="cargo" class="form-control" 
                           value="' . old('cargo', $servidor['cargo']) . '" maxlength="200">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jurisdicción</label>
                    <input type="text" name="jurisdiccion" class="form-control" 
                           value="' . old('jurisdiccion', $servidor['jurisdiccion']) . '" maxlength="100">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Departamento</label>
                    <input type="text" name="departamento" class="form-control" 
                           value="' . old('departamento', $servidor['departamento']) . '" maxlength="200">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Unidad</label>
                    <input type="text" name="unidad" class="form-control" 
                           value="' . old('unidad', $servidor['unidad']) . '" maxlength="200">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo de Vinculación</label>
                    <select name="tipo_vinculacion" class="form-select">
                        <option value="">-- Seleccione --</option>
                        ' . (function() use ($servidor) {
                            $tipos = ['Nombramiento', 'Contrato', 'Servicios Profesionales', 'Otro'];
                            $html = '';
                            foreach ($tipos as $tipo) {
                                $selected = (old('tipo_vinculacion', $servidor['tipo_vinculacion']) == $tipo) ? 'selected' : '';
                                $html .= '<option value="' . $tipo . '" ' . $selected . '>' . $tipo . '</option>';
                            }
                            return $html;
                        })() . '
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de Ingreso al SRI</label>
                    <input type="date" name="fecha_ingreso_sri" class="form-control" 
                           value="' . old('fecha_ingreso_sri', $servidor['fecha_ingreso_sri']) . '">
                </div>
            </div>

            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="activo" value="1" 
                       id="activo" ' . ($servidor['activo'] ? 'checked' : '') . '>
                <label class="form-check-label" for="activo">Activo</label>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="' . base_url('servidores') . '" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Actualizar Servidor
                </button>
            </div>
        </form>
    </div>
</div>';

echo view('layouts/main', [
    'title' => 'Editar Servidor',
    'active_menu' => 'servidores',
    'content' => $content
]);
?>