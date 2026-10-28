<?php

namespace Config;

$routes = Services::routes();

$routes->get('/', 'Auth::login');

$routes->group('auth', function($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('procesar-login', 'Auth::procesarLogin');
    $routes->get('verificar-2fa', 'Auth::verificar2FA');
    $routes->post('procesar-verificacion-2fa', 'Auth::procesarVerificacion2FA');
    $routes->get('logout', 'Auth::logout');
    $routes->get('configurar-2fa', 'Auth::configurar2FA');
    $routes->post('habilitar-2fa', 'Auth::habilitar2FA');
    $routes->post('deshabilitar-2fa', 'Auth::deshabilitar2FA');
});
$routes->get('/', 'Auth::login');
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/procesar-login', 'Auth::procesarLogin');
$routes->get('auth/logout', 'Auth::logout');


// Usuarios
$routes->group('usuarios', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Usuarios::index');
    $routes->get('crear', 'Usuarios::crear');
    $routes->post('guardar', 'Usuarios::guardar');
    $routes->get('editar/(:num)', 'Usuarios::editar/$1');
    $routes->post('actualizar/(:num)', 'Usuarios::actualizar/$1');
    $routes->post('toggle-estado/(:num)', 'Usuarios::toggleEstado/$1');
    $routes->get('eliminar/(:num)', 'Usuarios::eliminar/$1');
});
// Dashboard (con filtro auth)
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Usuarios (con filtro auth)
$routes->get('usuarios', 'Usuarios::index', ['filter' => 'auth']);




// Roles
$routes->group('roles', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Roles::index');
    $routes->get('crear', 'Roles::crear');
    $routes->post('guardar', 'Roles::guardar');
    $routes->get('editar/(:num)', 'Roles::editar/$1');
    $routes->post('actualizar/(:num)', 'Roles::actualizar/$1');
    $routes->get('eliminar/(:num)', 'Roles::eliminar/$1');
});

// Logs
$routes->group('logs', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Logs::index');
    $routes->get('exportar-csv', 'Logs::exportarCSV');
    $routes->post('limpiar', 'Logs::limpiar');
});

// Recuperación de password
$routes->group('password', function($routes) {
    $routes->get('recuperar', 'Password::recuperar');
    $routes->post('enviar-enlace', 'Password::enviarEnlace');
    $routes->get('resetear/(:any)', 'Password::resetear/$1');
    $routes->post('actualizar', 'Password::actualizarPassword');
});

// Rutas para pruebas
$routes->post('test-csrf', 'Test::csrf');
$routes->get('test-xss', 'Test::xss');

$routes->get('seguridad', 'Seguridad::index');

// Two Factor Authentication
$routes->group('two-factor', ['filter' => 'auth'], function($routes) {
    $routes->get('configurar', 'TwoFactor::configurar');
    $routes->post('habilitar', 'TwoFactor::habilitar');
    $routes->post('deshabilitar', 'TwoFactor::deshabilitar');
    $routes->get('verificar', 'TwoFactor::verificar');
    $routes->post('procesar-verificacion', 'TwoFactor::procesarVerificacion');
});


// Configuración
$routes->group('configuracion', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Configuracion::index');
    $routes->post('actualizar', 'Configuracion::actualizar');
});

// Agregar filtro de sesión activa a las rutas protegidas
$routes->group('', ['filter' => 'sesionactiva'], function($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('usuarios', 'Usuarios::index');
    $routes->get('usuarios/crear', 'Usuarios::crear');
    $routes->post('usuarios/guardar', 'Usuarios::guardar');
    $routes->get('usuarios/editar/(:num)', 'Usuarios::editar/$1');
    $routes->post('usuarios/actualizar/(:num)', 'Usuarios::actualizar/$1');
    $routes->post('usuarios/toggle-estado/(:num)', 'Usuarios::toggleEstado/$1');
    $routes->get('usuarios/eliminar/(:num)', 'Usuarios::eliminar/$1');
    
    $routes->get('logs', 'Logs::index');
    $routes->get('logs/exportar-csv', 'Logs::exportarCSV');
    $routes->post('logs/limpiar', 'Logs::limpiar');
    
    $routes->get('roles', 'Roles::index');
    $routes->get('roles/editar/(:num)', 'Roles::editar/$1');
    $routes->post('roles/actualizar/(:num)', 'Roles::actualizar/$1');
    
    $routes->get('configuracion', 'Configuracion::index');
    $routes->post('configuracion/actualizar', 'Configuracion::actualizar');
    
    $routes->get('two-factor/configurar', 'TwoFactor::configurar');
    $routes->post('two-factor/habilitar', 'TwoFactor::habilitar');
    $routes->post('two-factor/deshabilitar', 'TwoFactor::deshabilitar');
    $routes->get('two-factor/verificar', 'TwoFactor::verificar');
    $routes->post('two-factor/procesar-verificacion', 'TwoFactor::procesarVerificacion');
});



// Usuarios - solo admin y usuarios con permiso*******
$routes->group('usuarios', ['filter' => 'permiso:ver_usuarios'], function($routes) {
    $routes->get('/', 'Usuarios::index');
    $routes->get('crear', 'Usuarios::crear', ['filter' => 'permiso:crear_usuarios']);
    $routes->post('guardar', 'Usuarios::guardar', ['filter' => 'permiso:crear_usuarios']);
    $routes->get('editar/(:num)', 'Usuarios::editar/$1', ['filter' => 'permiso:editar_usuarios']);
    $routes->post('actualizar/(:num)', 'Usuarios::actualizar/$1', ['filter' => 'permiso:editar_usuarios']);
    $routes->post('toggle-estado/(:num)', 'Usuarios::toggleEstado/$1', ['filter' => 'permiso:editar_usuarios']);
    $routes->get('eliminar/(:num)', 'Usuarios::eliminar/$1', ['filter' => 'permiso:eliminar_usuarios']);
});

// Roles - solo admin
$routes->group('roles', ['filter' => 'permiso:ver_roles'], function($routes) {
    $routes->get('/', 'Roles::index');
    $routes->get('editar/(:num)', 'Roles::editar/$1', ['filter' => 'permiso:editar_roles']);
    $routes->post('actualizar/(:num)', 'Roles::actualizar/$1', ['filter' => 'permiso:editar_roles']);
});

// Logs - solo usuarios con permiso
$routes->group('logs', ['filter' => 'permiso:ver_logs'], function($routes) {
    $routes->get('/', 'Logs::index');
    $routes->get('exportar-csv', 'Logs::exportarCSV', ['filter' => 'permiso:exportar_logs']);
    $routes->post('limpiar', 'Logs::limpiar', ['filter' => 'permiso:eliminar_logs']);
});

// Configuración - solo admin
$routes->group('configuracion', ['filter' => 'permiso:ver_configuracion'], function($routes) {
    $routes->get('/', 'Configuracion::index');
    $routes->post('actualizar', 'Configuracion::actualizar', ['filter' => 'permiso:editar_configuracion']);
});

// Dashboard - cualquiera autenticado
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);
// ============================================
// CATÁLOGO DE SERVIDORES
// ============================================

$routes->group('servidores', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Servidores::index', ['filter' => 'permiso:gestionar_servidores']);
    $routes->get('crear', 'Servidores::crear', ['filter' => 'permiso:gestionar_servidores']);
    $routes->post('guardar', 'Servidores::guardar', ['filter' => 'permiso:gestionar_servidores']);
    $routes->get('editar/(:num)', 'Servidores::editar/$1', ['filter' => 'permiso:gestionar_servidores']);
    $routes->post('actualizar/(:num)', 'Servidores::actualizar/$1', ['filter' => 'permiso:gestionar_servidores']);
    $routes->post('toggle-estado/(:num)', 'Servidores::toggleEstado/$1', ['filter' => 'permiso:gestionar_servidores']);
    $routes->get('importar', 'Servidores::importar', ['filter' => 'permiso:gestionar_servidores']);
    $routes->post('procesar-importacion', 'Servidores::procesarImportacion', ['filter' => 'permiso:gestionar_servidores']);
    $routes->get('buscar', 'Servidores::buscar');
    $routes->get('get-datos/(:num)', 'Servidores::getDatos/$1');
});

// ============================================
// CATÁLOGO DE NORMATIVAS
// ============================================

$routes->group('normativas', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Normativas::index', ['filter' => 'permiso:gestionar_normativas']);
    $routes->get('crear', 'Normativas::crear', ['filter' => 'permiso:gestionar_normativas']);
    $routes->post('guardar', 'Normativas::guardar', ['filter' => 'permiso:gestionar_normativas']);
    $routes->get('editar/(:num)', 'Normativas::editar/$1', ['filter' => 'permiso:gestionar_normativas']);
    $routes->post('actualizar/(:num)', 'Normativas::actualizar/$1', ['filter' => 'permiso:gestionar_normativas']);
    $routes->post('toggle-estado/(:num)', 'Normativas::toggleEstado/$1', ['filter' => 'permiso:gestionar_normativas']);
});