<?php
// C:\xampp\htdocs\dai\app\Filters\TwoFactor.php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class TwoFactor implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Si el usuario tiene 2FA pendiente, redirigir a verificación
        if (session()->get('2fa_pending')) {
            return redirect()->to('/two-factor/verificar');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No hacer nada
    }
}