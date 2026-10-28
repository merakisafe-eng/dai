<?php
// C:\xampp\htdocs\dai\public\ver_permisos.php

require_once '../app/Config/Paths.php';
$paths = new \Config\Paths();

require_once $paths->systemDirectory . '/Boot.php';

$app = \Config\Services::codeigniter();
$app->initialize();



$db = \Config\Database::connect();

// Usuario a verificar (cambia el ID)
$usuario_id = 2; // ID del supervisor

echo "<h2>🔍 Permisos del Usuario ID: $usuario_id</h2>";

// Obtener información del usuario
$query = $db->query("SELECT * FROM usuarios WHERE id = ?", [$usuario_id]);
$usuario = $query->getRowArray();
echo "<p><strong>Usuario:</strong> " . ($usuario ? $usuario['username'] : 'No encontrado') . "</p>";

// Obtener roles del usuario
$query = $db->query("
    SELECT r.nombre as rol
    FROM usuarios_roles ur
    JOIN roles r ON r.id = ur.rol_id
    WHERE ur.usuario_id = ?
", [$usuario_id]);
$roles = $query->getResultArray();
echo "<p><strong>Roles:</strong> " . implode(', ', array_column($roles, 'rol')) . "</p>";

// Obtener permisos del usuario
$query = $db->query("
    SELECT p.nombre, p.modulo
    FROM usuarios_roles ur
    JOIN roles_permisos rp ON rp.rol_id = ur.rol_id
    JOIN permisos p ON p.id = rp.permiso_id
    WHERE ur.usuario_id = ?
    GROUP BY p.id
", [$usuario_id]);
$permisos = $query->getResultArray();

echo "<h3>Permisos:</h3>";
if (empty($permisos)) {
    echo "<p style='color:red;'>❌ El usuario NO tiene ningún permiso</p>";
} else {
    echo "<ul>";
    foreach ($permisos as $p) {
        echo "<li><strong>{$p['nombre']}</strong> <small class='text-muted'>({$p['modulo']})</small></li>";
    }
    echo "</ul>";
}

// Verificar permisos específicos
echo "<h3>Verificar permisos específicos:</h3>";
$permisosVerificar = ['ver_usuarios', 'ver_logs', 'ver_roles', 'ver_configuracion', 'ver_dashboard'];

foreach ($permisosVerificar as $permiso) {
    $query = $db->query("
        SELECT COUNT(*) as total
        FROM usuarios_roles ur
        JOIN roles_permisos rp ON rp.rol_id = ur.rol_id
        JOIN permisos p ON p.id = rp.permiso_id
        WHERE ur.usuario_id = ? AND p.nombre = ?
    ", [$usuario_id, $permiso]);
    $result = $query->getRow();
    $tiene = $result && $result->total > 0;
    echo "<p>" . ($tiene ? '✅' : '❌') . " $permiso</p>";
}

echo "<br><a href='/dai/public/dashboard'>Volver</a>";
?>