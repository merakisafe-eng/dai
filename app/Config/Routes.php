<?php

namespace Config;

$routes = Services::routes();

// ============================================
// RUTAS DE AUTENTICACIÓN (sin filtros)
// ============================================
$routes->get('/', 'Auth::login');
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/procesar-login', 'Auth::procesarLogin');
$routes->get('auth/logout', 'Auth::logout');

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

$routes->group('password', function($routes) {
    $routes->get('recuperar', 'Password::recuperar');
    $routes->post('enviar-enlace', 'Password::enviarEnlace');
    $routes->get('resetear/(:any)', 'Password::resetear/$1');
    $routes->post('actualizar', 'Password::actualizarPassword');
});

// ============================================
// RUTAS CON FILTROS MÚLTIPLES (auth + permiso)
// ============================================

// DASHBOARD - solo autenticación
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// USUARIOS - auth + permisos
$routes->group('usuarios', ['filter' => 'auth'], function($routes) {
    // Todas las rutas requieren autenticación
    // Y CADA UNA tiene su propio permiso
    $routes->get('/', 'Usuarios::index', ['filter' => 'permiso:ver_usuarios']);
    $routes->get('crear', 'Usuarios::crear', ['filter' => 'permiso:crear_usuarios']);
    $routes->post('guardar', 'Usuarios::guardar', ['filter' => 'permiso:crear_usuarios']);
    $routes->get('editar/(:num)', 'Usuarios::editar/$1', ['filter' => 'permiso:editar_usuarios']);
    $routes->post('actualizar/(:num)', 'Usuarios::actualizar/$1', ['filter' => 'permiso:editar_usuarios']);
    $routes->post('toggle-estado/(:num)', 'Usuarios::toggleEstado/$1', ['filter' => 'permiso:editar_usuarios']);
    $routes->get('eliminar/(:num)', 'Usuarios::eliminar/$1', ['filter' => 'permiso:eliminar_usuarios']);
});

// ROLES - auth + permisos
$routes->group('roles', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Roles::index', ['filter' => 'permiso:ver_roles']);
    $routes->get('editar/(:num)', 'Roles::editar/$1', ['filter' => 'permiso:editar_roles']);
    $routes->post('actualizar/(:num)', 'Roles::actualizar/$1', ['filter' => 'permiso:editar_roles']);
});

// LOGS - auth + permisos
$routes->group('logs', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Logs::index', ['filter' => 'permiso:ver_logs']);
    $routes->get('exportar-csv', 'Logs::exportarCSV', ['filter' => 'permiso:exportar_logs']);
    $routes->post('limpiar', 'Logs::limpiar', ['filter' => 'permiso:eliminar_logs']);
});

// CONFIGURACIÓN - auth + permisos
$routes->group('configuracion', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Configuracion::index', ['filter' => 'permiso:ver_configuracion']);
    $routes->post('actualizar', 'Configuracion::actualizar', ['filter' => 'permiso:editar_configuracion']);
});

// TWO FACTOR - auth
$routes->group('two-factor', ['filter' => 'auth'], function($routes) {
    $routes->get('configurar', 'TwoFactor::configurar');
    $routes->post('habilitar', 'TwoFactor::habilitar');
    $routes->post('deshabilitar', 'TwoFactor::deshabilitar');
    $routes->get('verificar', 'TwoFactor::verificar');
    $routes->post('procesar-verificacion', 'TwoFactor::procesarVerificacion');
});

// ============================================
// RUTAS DE PRUEBA (sin filtros)
// ============================================
$routes->post('test-csrf', 'Test::csrf');
$routes->get('test-xss', 'Test::xss');
$routes->get('seguridad', 'Seguridad::index');

// ============================================
// MÓDULO DE DENUNCIAS
// ============================================

$routes->group('denuncias', ['filter' => 'auth'], function($routes) {
    // Listado y filtros
    $routes->get('/', 'Denuncias::index', ['filter' => 'permiso:ver_denuncias']);
    
    // Crear
    $routes->get('crear', 'Denuncias::crear', ['filter' => 'permiso:crear_denuncias']);
    $routes->post('guardar', 'Denuncias::guardar', ['filter' => 'permiso:crear_denuncias']);
    
    // Ver detalle
    $routes->get('ver/(:num)', 'Denuncias::ver/$1', ['filter' => 'permiso:ver_denuncias']);
    
    // Editar
    $routes->get('editar/(:num)', 'Denuncias::editar/$1', ['filter' => 'permiso:editar_denuncias']);
    $routes->post('actualizar/(:num)', 'Denuncias::actualizar/$1', ['filter' => 'permiso:editar_denuncias']);
    
    // Asignar
    $routes->get('asignar/(:num)', 'Denuncias::asignar/$1', ['filter' => 'permiso:asignar_denuncias']);
    $routes->post('guardar-asignacion/(:num)', 'Denuncias::guardarAsignacion/$1', ['filter' => 'permiso:asignar_denuncias']);
    
    // Cambiar estado
    $routes->post('finalizar/(:num)', 'Denuncias::finalizar/$1', ['filter' => 'permiso:cambiar_estado_denuncias']);
    
    // Exportar
    $routes->get('exportar-csv', 'Denuncias::exportarCSV', ['filter' => 'permiso:exportar_denuncias']);
    
    // Archivos
    $routes->get('descargar-archivo/(:num)', 'Denuncias::descargarArchivo/$1');
    $routes->post('eliminar-archivo/(:num)', 'Denuncias::eliminarArchivo/$1', ['filter' => 'permiso:gestionar_evidencia']);
});

// AJAX de Denuncias
$routes->group('denuncias-ajax', ['filter' => 'auth'], function($routes) {
    $routes->post('get-notificaciones', 'DenunciaAjax::getNotificaciones');
    $routes->post('verificar-no-tramite', 'DenunciaAjax::verificarNoTramite');
    $routes->post('calcular-fecha-fin', 'DenunciaAjax::calcularFechaFin');
    $routes->post('calcular-fechas-control', 'DenunciaAjax::calcularFechasControl');
    $routes->post('eliminar-archivo', 'DenunciaAjax::eliminarArchivo');
    $routes->post('buscar', 'DenunciaAjax::buscar');
    $routes->get('estadisticas', 'DenunciaAjax::getEstadisticas');
});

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

// ============================================
// FICHAS DE ADMISIBILIDAD
// ============================================

$routes->group('fichas', ['filter' => 'auth'], function($routes) {
    // Formulario (crea si no existe)
    $routes->get('formulario/(:num)', 'Fichas::formulario/$1', ['filter' => 'permiso:llenar_ficha_admisibilidad']);
    
    // Guardar borrador
    $routes->post('guardar-borrador/(:num)', 'Fichas::guardarBorrador/$1', ['filter' => 'permiso:llenar_ficha_admisibilidad']);
    
    // Completar ficha
    $routes->post('completar/(:num)', 'Fichas::completar/$1', ['filter' => 'permiso:llenar_ficha_admisibilidad']);
    
    // Ver ficha
    $routes->get('ver/(:num)', 'Fichas::ver/$1', ['filter' => 'permiso:ver_ficha_admisibilidad']);
    
    // Aprobar (Jefe)
    $routes->post('aprobar/(:num)', 'Fichas::aprobar/$1', ['filter' => 'permiso:aprobar_ficha_admisibilidad']);
    
    // Subir PDF firmado
    $routes->post('subir-pdf-firmado/(:num)', 'Fichas::subirPdfFirmado/$1', ['filter' => 'permiso:subir_ficha_firmada']);
    
    // Descargar archivo
    $routes->get('descargar-archivo/(:num)', 'Fichas::descargarArchivo/$1', ['filter' => 'permiso:ver_ficha_admisibilidad']);
    
    // Revertir rechazo
    $routes->post('revertir-rechazo/(:num)', 'Fichas::revertirRechazo/$1', ['filter' => 'permiso:revertir_rechazo']);
    $routes->get('generar-pdf/(:num)', 'Fichas::generarPdf/$1', ['filter' => 'permiso:descargar_ficha_pdf']);
});