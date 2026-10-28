<!-- C:\xampp\htdocs\dai\app\Views\normativas\index.php -->
<?php
$active_menu = 'normativas';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-book"></i> Catálogo de Normativas
        <span class="badge bg-primary">' . count($normativas) . ' registros</span>
    </h1>
    <div class="btn-toolbar">
        <a href="' . base_url('normativas/crear') . '" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nueva Normativa
        </a>
    </div>
</div>

' . (session()->getFlashdata('success') ? '
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle"></i> ' . session()->getFlashdata('success') . '
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>' : '') . '

' . (session()->getFlashdata('error') ? '
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle"></i> ' . session()->getFlashdata('error') . '
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>' : '') . '

<div class="card card-shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped" id="tablaNormativas">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Normativa</th>
                        <th>Artículo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>';

if (!empty($normativas)):
    foreach ($normativas as $n):
        $estadoClase = $n['activo'] ? 'bg-success' : 'bg-danger';
        $estadoTexto = $n['activo'] ? 'Activa' : 'Inactiva';
        $btnIcono = $n['activo'] ? 'bi-pause-circle' : 'bi-play-circle';
        $btnClase = $n['activo'] ? 'btn-warning' : 'btn-success';
        
        $content .= '
                    <tr>
                        <td>' . $n['id'] . '</td>
                        <td><strong>' . $n['nombre'] . '</strong></td>
                        <td>' . $n['articulo'] . '</td>
                        <td><span class="badge ' . $estadoClase . '">' . $estadoTexto . '</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-sm ' . $btnClase . ' toggle-estado" 
                                        data-id="' . $n['id'] . '"
                                        data-estado="' . ($n['activo'] ? 1 : 0) . '"
                                        title="Activar/Desactivar">
                                    <i class="bi ' . $btnIcono . '"></i>
                                </button>
                                <a href="' . base_url('normativas/editar/' . $n['id']) . '" 
                                   class="btn btn-sm btn-info" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </td>
                    </tr>';
    endforeach;
else:
    $content .= '
                    <tr>
                        <td class="text-center text-muted py-4">-</td>
                        <td class="text-center text-muted py-4">-</td>
                        <td class="text-center text-muted py-4">-</td>
                        <td class="text-center text-muted py-4">-</td>
                        <td class="text-center text-muted py-4">-</td>
                    </tr>';
endif;

$content .= '
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    if (typeof jQuery !== "undefined" && typeof $.fn.DataTable !== "undefined") {
        $("#tablaNormativas").DataTable({
            language: {
                processing: "Procesando...",
                lengthMenu: "Mostrar _MENU_ registros por página",
                zeroRecords: "No se encontraron resultados",
                info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                infoEmpty: "Mostrando 0 a 0 de 0 registros",
                infoFiltered: "(filtrado de _MAX_ registros totales)",
                search: "Buscar:",
                paginate: { first: "Primero", last: "Último", next: "Siguiente", previous: "Anterior" }
            },
            lengthMenu: [[15, 25, 50, 100, -1], [15, 25, 50, 100, "Todos"]],
            pageLength: 15,
            order: [[0, "desc"]],
            responsive: true,
            stateSave: true
        });
        
        $(".dataTables_length select").addClass("form-select form-select-sm d-inline-block w-auto");
        $(".dataTables_filter input").addClass("form-control form-control-sm");
    }
    
    // Toggle estado
    document.querySelectorAll(".toggle-estado").forEach(function(btn) {
        btn.addEventListener("click", function() {
            var id = this.dataset.id;
            var icono = this.querySelector("i");
            icono.className = "bi bi-hourglass";
            
            fetch("' . base_url('normativas/toggle-estado') . '/" + id, {
                method: "POST",
                headers: { "X-Requested-With": "XMLHttpRequest" }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || "Error");
                    location.reload();
                }
            })
            .catch(() => {
                alert("Error de conexión");
                location.reload();
            });
        });
    });
});
</script>';

echo view('layouts/main', [
    'title' => 'Catálogo de Normativas',
    'active_menu' => 'normativas',
    'content' => $content
]);
?>