<!-- C:\xampp\htdocs\dai\app\Views\dashboard\index.php -->
<?php
// Configurar variables para el layout
$active_menu = 'dashboard';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="bi bi-speedometer2"></i> Dashboard
    </h1>
    <div class="btn-toolbar">
        <span class="text-muted">
            <i class="bi bi-person-circle"></i> ' . $nombre_usuario . '
        </span>
    </div>
</div>

<!-- Tarjetas de estadísticas -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card card-shadow bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Total Usuarios</h6>
                        <h2 class="mb-0">' . $total_usuarios . '</h2>
                    </div>
                    <div>
                        <i class="bi bi-people fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card card-shadow bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Usuarios Activos</h6>
                        <h2 class="mb-0">' . $usuarios_activos . '</h2>
                    </div>
                    <div>
                        <i class="bi bi-check-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card card-shadow bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Usuarios Inactivos</h6>
                        <h2 class="mb-0">' . $usuarios_inactivos . '</h2>
                    </div>
                    <div>
                        <i class="bi bi-x-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card card-shadow bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Total Logs</h6>
                        <h2 class="mb-0">' . $total_logs . '</h2>
                    </div>
                    <div>
                        <i class="bi bi-clock-history fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gráfico de actividad (simulado) -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card card-shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-activity"></i> Actividad Reciente</h5>
            </div>
            <div class="card-body">
                <canvas id="actividadChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-people"></i> Distribución de Usuarios</h5>
            </div>
            <div class="card-body">
                <canvas id="usuariosChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Últimos logs -->
<div class="card card-shadow">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Últimas Actividades</h5>
        <a href="' . base_url('logs') . '" class="btn btn-sm btn-primary">
            <i class="bi bi-arrow-right"></i> Ver todos
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Acción</th>
                        <th>Módulo</th>
                        <th>Descripción</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
';

if (!empty($ultimos_logs)):
    foreach ($ultimos_logs as $log):
        $badgeColor = match($log['accion']) {
            'login' => 'bg-success',
            'logout' => 'bg-warning',
            'login_fallido' => 'bg-danger',
            'crear_usuario' => 'bg-primary',
            'editar_usuario' => 'bg-info',
            'cambiar_estado_usuario' => 'bg-warning',
            'desactivar_usuario' => 'bg-danger',
            default => 'bg-secondary'
        };
        
        $icon = match($log['accion']) {
            'login' => 'bi-box-arrow-in-right',
            'logout' => 'bi-box-arrow-right',
            'login_fallido' => 'bi-x-circle',
            'crear_usuario' => 'bi-person-plus',
            'editar_usuario' => 'bi-pencil',
            'cambiar_estado_usuario' => 'bi-arrow-repeat',
            'desactivar_usuario' => 'bi-person-x',
            default => 'bi-dot'
        };
        
        $content .= '
                    <tr>
                        <td>
                            <strong>' . ($log['username'] ?? 'Sistema') . '</strong>
                            ' . ($log['nombre'] ? '<br><small>' . $log['nombre'] . ' ' . $log['apellido'] . '</small>' : '') . '
                        </td>
                        <td>
                            <span class="badge ' . $badgeColor . '">
                                <i class="bi ' . $icon . '"></i> ' . $log['accion'] . '
                            </span>
                        </td>
                        <td><span class="badge bg-secondary">' . $log['modulo'] . '</span></td>
                        <td>' . $log['descripcion'] . '</td>
                        <td>' . date('d/m/Y H:i:s', strtotime($log['fecha'])) . '</td>
                    </tr>
';
    endforeach;
else:
    $content .= '
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            <i class="bi bi-inbox"></i> No hay actividades registradas
                        </td>
                    </tr>
';
endif;

$content .= '
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Gráfico de actividad (últimos 7 días)
    const ctx1 = document.getElementById("actividadChart").getContext("2d");
    new Chart(ctx1, {
        type: "line",
        data: {
            labels: ["Lun", "Mar", "Mié", "Jue", "Vie", "Sáb", "Dom"],
            datasets: [{
                label: "Actividad",
                data: [12, 19, 15, 22, 18, 8, 5],
                borderColor: "#0d6efd",
                backgroundColor: "rgba(13, 110, 253, 0.1)",
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Gráfico de usuarios
    const ctx2 = document.getElementById("usuariosChart").getContext("2d");
    new Chart(ctx2, {
        type: "doughnut",
        data: {
            labels: ["Activos", "Inactivos"],
            datasets: [{
                data: [' . $usuarios_activos . ', ' . $usuarios_inactivos . '],
                backgroundColor: ["#198754", "#dc3545"],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: "bottom"
                }
            }
        }
    });
});
</script>
';

// Renderizar con el layout
echo view('layouts/main', [
    'title' => 'Dashboard',
    'active_menu' => 'dashboard',
    'content' => $content
]);
?>