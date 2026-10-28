<?php
// C:\xampp\htdocs\dai\public\crear_admin.php

// Configuración manual sin autoload
define('ROOTPATH', __DIR__ . '/..');
require_once ROOTPATH . '/app/Config/Paths.php';
$paths = new \Config\Paths();

// Incluir sistema
require_once $paths->systemDirectory . '/Boot.php';

// Iniciar framework
$app = \Config\Services::codeigniter();
$app->initialize();

// Conectar a base de datos
$db = \Config\Database::connect();

echo "<h2>🔧 Creando usuario administrador</h2>";

// Verificar si ya existe
$existe = $db->table('usuarios')->where('username', 'admin')->get()->getRow();

if ($existe) {
    echo "<p style='color:orange;'>⚠️ El usuario admin ya existe.</p>";
    echo "<p><strong>Usuario:</strong> admin</p>";
    echo "<p><strong>Contraseña:</strong> password</p>";
    echo "<p><a href='" . base_url('auth/login') . "'>Ir al login</a></p>";
    exit;
}

// Crear usuario
$password_hash = password_hash('password', PASSWORD_DEFAULT);

$data = [
    'username' => 'admin',
    'email' => 'admin@sistema.com',
    'password_hash' => $password_hash,
    'nombre' => 'Administrador',
    'apellido' => 'del Sistema',
    'two_factor_enabled' => 0,
    'activo' => 1
];

$db->table('usuarios')->insert($data);
$usuario_id = $db->insertID();

// Asignar rol admin
$db->table('usuarios_roles')->insert([
    'usuario_id' => $usuario_id,
    'rol_id' => 1
]);

echo "<p style='color:green;'>✅ Usuario administrador creado exitosamente!</p>";
echo "<p><strong>Usuario:</strong> admin</p>";
echo "<p><strong>Contraseña:</strong> password</p>";
echo "<p><a href='" . base_url('auth/login') . "' class='btn btn-primary'>Ir al Login</a></p>";