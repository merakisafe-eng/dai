<?php
// C:\xampp\htdocs\dai\app\Filters\Auth.php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $currentRoute = $request->getPath();
        
        //EXCLUIR RUTAS DE 2FA QUE NO REQUIEREN AUTENTICACIÓN COMPLETA
        $excludeRoutes = [
            'two-factor/verificar',
            'two-factor/procesar-verificacion'
        ];
        
        // Si la ruta está en la lista de exclusión, permitir acceso
        if (in_array($currentRoute, $excludeRoutes)) {
            // Solo permitir si hay una sesión pendiente de 2FA
            if (!session()->get('2fa_pending')) {
                return redirect()->to('/auth/login')->with('error', 'No hay verificación pendiente');
            }
            return;
        }
        
        // Para todas las demás rutas, verificar autenticación
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login')->with('error', 'Debes iniciar sesión');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No hacer nada
    }
}