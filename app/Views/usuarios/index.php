<!-- C:\xampp\htdocs\dai\app\Views\usuarios\index.php -->
<?php
$active_menu = 'usuarios';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-people"></i> Gestión de Usuarios
       
    </h1>
    <div class="btn-toolbar">
        <a href="' . base_url('usuarios/crear') . '" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Usuario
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
            <table class="table table-hover table-striped" id="tablaUsuarios">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Email</th>
                        <th>Nombre</th>
                        <th>Roles</th>
                        <th>Estado</th>
                        <th>Último Login</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>';

foreach ($usuarios as $usuario):
    $estadoClase = $usuario['activo'] ? 'bg-success' : 'bg-danger';
    $estadoTexto = $usuario['activo'] ? 'Activo' : 'Inactivo';
    $btnClase = $usuario['activo'] ? 'btn-warning' : 'btn-success';
    $btnIcono = $usuario['activo'] ? 'bi-pause-circle' : 'bi-play-circle';
    $btnTexto = $usuario['activo'] ? 'Desactivar' : 'Activar';
    
    $content .= '
                    <tr>
                        <td>' . $usuario['id'] . '</td>
                        <td><strong>' . $usuario['username'] . '</strong></td>
                        <td>' . $usuario['email'] . '</td>
                        <td>' . $usuario['nombre'] . ' ' . $usuario['apellido'] . '</td>
                        <td>';
    
    if ($usuario['roles']):
        $rolesArray = explode(',', $usuario['roles']);
        foreach ($rolesArray as $rol):
            $content .= '<span class="badge bg-primary me-1">' . trim($rol) . '</span>';
        endforeach;
    else:
        $content .= '<span class="badge bg-secondary">Sin roles</span>';
    endif;
    
    $content .= '</td>
                        <td>
                            <span class="badge badge-status ' . $estadoClase . '">
                                ' . $estadoTexto . '
                            </span>
                        </td>
                        <td>' . ($usuario['ultimo_login'] ? date('d/m/Y H:i', strtotime($usuario['ultimo_login'])) : 'Nunca') . '</td>
                        <td class="table-actions">
                            <div class="btn-group btn-group-sm">
                                <a href="' . base_url('usuarios/editar/' . $usuario['id']) . '" 
                                   class="btn btn-sm btn-info" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>';
    
   
    $content .= '
                            </div>
                        </td>
                    </tr>';
endforeach;

$content .= '
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Eliminar -->
<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Desactivación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de desactivar al usuario <strong id="nombreUsuarioEliminar"></strong>?</p>
                <p class="text-warning"><i class="bi bi-exclamation-triangle"></i> El usuario quedará inactivo pero sus registros se conservarán.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="confirmarEliminar" class="btn btn-danger">Desactivar</a>
            </div>
        </div>
    </div>
</div>';

echo view('layouts/main', [
    'title' => 'Gestión de Usuarios',
    'active_menu' => 'usuarios',
    'content' => $content
]);
?>

<!-- Scripts al final, después del layout -->
<script>
// Usar evento DOMContentLoaded para asegurar que todo está cargado
document.addEventListener("DOMContentLoaded", function() {
    // Verificar que jQuery está disponible
    if (typeof jQuery === "undefined") {
        console.error("❌ jQuery no está cargado");
        return;
    }
    
    // Verificar que DataTables está disponible
    if (typeof $.fn.DataTable === "undefined") {
        console.error("❌ DataTables no está cargado");
        return;
    }
    
    console.log("✅ jQuery y DataTables disponibles");
    
    // Inicializar DataTable
    if ($("#tablaUsuarios").length > 0) {
        $("#tablaUsuarios").DataTable({
            language: {
                processing: "Procesando...",
                lengthMenu: "Mostrar _MENU_ registros por página",
                zeroRecords: "No se encontraron resultados",
                info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                infoEmpty: "Mostrando 0 a 0 de 0 registros",
                infoFiltered: "(filtrado de _MAX_ registros totales)",
                search: "Buscar:",
                paginate: {
                    first: "Primero",
                    last: "Último",
                    next: "Siguiente",
                    previous: "Anterior"
                }
            },
            lengthMenu: [
                [10, 15, 25, 50, 100, -1],
                [10, 15, 25, 50, 100, "Todos"]
            ],
            pageLength: 15,
            order: [[0, "desc"]],
            responsive: true,
            stateSave: true,
            autoWidth: false
        });
        
        // Estilizar controles
        $(".dataTables_length select").addClass("form-select form-select-sm d-inline-block w-auto");
        $(".dataTables_filter input").addClass("form-control form-control-sm");
        $(".dataTables_filter input").attr("placeholder", "Buscar usuarios...");
        
        console.log("✅ DataTable de usuarios inicializada");
    }
    
    // Toggle estado (Activar/Desactivar)
    $(document).on("click", ".toggle-estado", function() {
        var btn = $(this);
        var id = btn.data("id");
        var estadoActual = btn.data("estado");
        
        btn.prop("disabled", true);
        btn.html('<span class="spinner-border spinner-border-sm"></span>');
        
        $.ajax({
            url: "<?= base_url('usuarios/toggle-estado') ?>/" + id,
            type: "POST",
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    btn.prop("disabled", false);
                    btn.html('<i class="bi ' + (estadoActual ? "bi-pause-circle" : "bi-play-circle") + '"></i>');
                    alert(response.message || "Error al cambiar estado");
                }
            },
            error: function() {
                btn.prop("disabled", false);
                btn.html('<i class="bi ' + (estadoActual ? "bi-pause-circle" : "bi-play-circle") + '"></i>');
                alert("Error de conexión");
            }
        });
    });
    
    // Eliminar (Desactivar)
    $(document).on("click", ".btn-eliminar", function() {
        var id = $(this).data("id");
        var nombre = $(this).data("nombre");
        $("#nombreUsuarioEliminar").text(nombre);
        $("#confirmarEliminar").attr("href", "<?= base_url('usuarios/eliminar') ?>/" + id);
        $("#modalEliminar").modal("show");
    });
});
</script>