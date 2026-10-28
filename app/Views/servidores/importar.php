<?php
$active_menu = 'servidores';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-file-earmark-excel"></i> Importar Servidores desde Excel</h1>
    <div class="btn-toolbar">
        <a href="' . base_url('servidores') . '" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="card card-shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Instrucciones</h5>
    </div>
    <div class="card-body">
        <p>El archivo Excel debe tener la siguiente estructura en la <strong>primera fila (encabezados)</strong>:</p>
        <table class="table table-bordered table-sm">
            <thead class="table-light">
                <tr>
                    <th>cedula</th>
                    <th>nombre</th>
                    <th>cargo</th>
                    <th>jurisdiccion</th>
                    <th>departamento</th>
                    <th>unidad</th>
                    <th>tipo_vinculacion</th>
                    <th>fecha_ingreso_sri</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1712345678</td>
                    <td>JUAN PEREZ</td>
                    <td>Analista</td>
                    <td>Nacional</td>
                    <td>Asuntos Internos</td>
                    <td>Investigación</td>
                    <td>Nombramiento</td>
                    <td>2020-01-15</td>
                </tr>
            </tbody>
        </table>
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            <strong>Notas:</strong>
            <ul class="mb-0">
                <li>Los encabezados deben estar en la <strong>primera fila</strong> y en minúsculas.</li>
                <li>La <strong>cédula</strong> y el <strong>nombre</strong> son obligatorios.</li>
                <li>Si la cédula ya existe, se <strong>actualizarán</strong> los datos.</li>
                <li>Formatos aceptados: <code>.xlsx</code>, <code>.xls</code>, <code>.csv</code></li>
            </ul>
        </div>
    </div>
</div>

<div class="card card-shadow mt-3">
    <div class="card-body">
        <form action="' . base_url('servidores/procesar-importacion') . '" method="post" enctype="multipart/form-data">
            ' . csrf_field() . '
            
            <div class="mb-3">
                <label class="form-label">Archivo Excel *</label>
                <input type="file" name="archivo_excel" class="form-control" 
                       accept=".xlsx,.xls,.csv" required>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="' . base_url('servidores') . '" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-upload"></i> Importar
                </button>
            </div>
        </form>
    </div>
</div>';

echo view('layouts/main', [
    'title' => 'Importar Servidores',
    'active_menu' => 'servidores',
    'content' => $content
]);
?>