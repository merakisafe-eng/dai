<!-- C:\xampp\htdocs\dai\app\Views\layouts\main.php -->
<?= view('layouts/header') ?>
<?= view('layouts/navbar') ?>

<div class="container-fluid">
    <div class="row">
        <?= view('layouts/sidebar', ['active_menu' => $active_menu ?? 'dashboard']) ?>
        
        <main class="col-md-10 ms-sm-auto px-md-4 main-content">
            <!-- Contenido dinámico -->
            <?= $content ?? '' ?>
        </main>
    </div>
</div>
<!-- Scripts al final -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<?= $scripts ?? '' ?>
<script>
// Inicializar DataTable cuando el DOM esté listo
document.addEventListener("DOMContentLoaded", function() {
    if (typeof jQuery !== "undefined" && typeof $.fn.DataTable !== "undefined") {
        $("#tablaLogs").DataTable({
            language: {
                url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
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
        $(".dataTables_filter input").attr("placeholder", "Buscar logs...");
    }
});
</script>
<?= view('layouts/footer') ?>