<!-- C:\xampp\htdocs\dai\app\Views\denuncias\asignar.php -->
<?php
$active_menu = 'denuncias';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-person-plus"></i> Asignar Investigador</h1>
    <div class="btn-toolbar">
        <a href="' . base_url('denuncias/ver/' . $denuncia['id']) . '" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="card card-shadow">
    <div class="card-header bg-white">
        <h5 class="mb-0">Denuncia: ' . $denuncia['no_denuncia'] . '</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <strong>Título/Texto:</strong><br>
            ' . substr($denuncia['texto_denuncia'], 0, 200) . '...
        </div>

        <form action="' . base_url('denuncias/guardar-asignacion/' . $denuncia['id']) . '" method="post">
            ' . csrf_field() . '
            
            <div class="mb-3">
                <label class="form-label">Seleccione el Investigador *</label>
                <select name="investigador_id" class="form-select" required>
                    <option value="">-- Seleccione --</option>';

foreach ($investigadores as $inv):
    $content .= '<option value="' . $inv['id'] . '" ' . 
                ($denuncia['investigador_id'] == $inv['id'] ? 'selected' : '') . '>' . 
                $inv['nombre'] . ' ' . $inv['apellido'] . ' (' . $inv['username'] . ')</option>';
endforeach;

$content .= '
                </select>
            </div>

            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> Al asignar el investigador, el estado de la denuncia cambiará a <strong>ASIGNADA</strong>.
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Asignar
            </button>
            <a href="' . base_url('denuncias/ver/' . $denuncia['id']) . '" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Cancelar
            </a>
        </form>
    </div>
</div>';

echo view('layouts/main', [
    'title' => 'Asignar Investigador',
    'active_menu' => 'denuncias',
    'content' => $content
]);
?>