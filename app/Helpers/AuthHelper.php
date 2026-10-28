<?php

namespace App\Helpers;

class AuthHelper
{
    public static function verificarAutenticacion()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }
        return true;
    }

    public static function verificarPermiso($permiso)
    {
        if (!session()->get('isLoggedIn')) {
            return false;
        }

        $permisoModel = new \App\Models\PermisoModel();
        return $permisoModel->usuarioTienePermiso(session()->get('usuario_id'), $permiso);
    }

    public static function obtenerUsuarioActual()
    {
        return session()->get('usuario_id') ?? null;
    }
}