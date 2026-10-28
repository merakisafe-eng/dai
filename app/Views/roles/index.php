<!-- C:\xampp\htdocs\dai\app\Views\roles\index.php -->
<?php
$active_menu = 'roles';
$content = '
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-shield"></i> Gestión de Roles</h1>
</div>

<div class="card card-shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="tablaRoles">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Permisos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>';

foreach ($roles as $rol):
    $content .= '
                    <tr>
                        <td>' . $rol['id'] . '</td>
                        <td><strong>' . $rol['nombre'] . '</strong></td>
                        <td>' . $rol['descripcion'] . '</td>
                        <td>';
    if ($rol['permisos']):
        $permisosArray = explode(',', $rol['permisos']);
        foreach ($permisosArray as $permiso):
            $content .= '<span class="badge bg-info me-1">' . trim($permiso) . '</span>';
        endforeach;
    else:
        $content .= '<span class="badge bg-secondary">Sin permisos</span>';
    endif;
    $content .= '</td>
                        <td>
                            <a href="' . base_url('roles/editar/' . $rol['id']) . '" class="btn btn-sm btn-info">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>';
endforeach;

$content .= '
                </tbody>
            </table>
        </div>
    </div>
</div>';

echo view('layouts/main', [
    'title' => 'Roles y Permisos',
    'active_menu' => 'roles',
    'content' => $content
]);
?>