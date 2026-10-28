<?php
// C:\xampp\htdocs\dai\app\Filters\Permiso.php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\PermisoModel;

class Permiso implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Verificar autenticación
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login')->with('error', 'Debes iniciar sesión');
        }

        // Si no hay argumentos (permiso requerido), permitir acceso
        if (empty($arguments)) {
            return;
        }

        $usuario_id = session()->get('usuario_id');
        $permisoRequerido = $arguments[0]; // Ej: 'ver_usuarios'

        $permisoModel = new PermisoModel();
        $tienePermiso = $permisoModel->usuarioTienePermiso($usuario_id, $permisoRequerido);

        if (!$tienePermiso) {
            return redirect()->to('/dashboard')->with('error', 'No tienes permiso para acceder a esta sección');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No hacer nada
    }
}