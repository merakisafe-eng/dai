<!-- C:\xampp\htdocs\dai\app\Views\normativas\crear.php -->
<?php
$active_menu = 'normativas';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-book"></i> Nueva Normativa</h1>
    <div class="btn-toolbar">
        <a href="' . base_url('normativas') . '" class="btn btn-secondary">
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
        <form action="' . base_url('normativas/guardar') . '" method="post">
            ' . csrf_field() . '
            
            <div class="mb-3">
                <label class="form-label">Nombre de la Normativa *</label>
                <input type="text" name="nombre" class="form-control" 
                       value="' . old('nombre') . '" maxlength="200" required
                       placeholder="Ej: LOSEP, COIP, Código del Trabajo">
                <small class="text-muted">Nombre de la ley o código</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Artículo(s) *</label>
                <input type="text" name="articulo" class="form-control" 
                       value="' . old('articulo') . '" maxlength="200" required
                       placeholder="Ej: Artículos 22, Artículos 42">
                <small class="text-muted">Número o rango de artículos</small>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="' . base_url('normativas') . '" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Guardar Normativa
                </button>
            </div>
        </form>
    </div>
</div>';

echo view('layouts/main', [
    'title' => 'Nueva Normativa',
    'active_menu' => 'normativas',
    'content' => $content
]);
?>