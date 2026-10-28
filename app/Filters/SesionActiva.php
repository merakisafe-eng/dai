<?php
// C:\xampp\htdocs\dai\app\Filters\SesionActiva.php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\SesionActivaModel;
use App\Models\ConfiguracionModel;

class SesionActiva implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Verificar si hay sesión activa
        if (!session()->get('isLoggedIn')) {
            return;
        }

        $session_id = session()->get('session_id') ?? session_id();
        $usuario_id = session()->get('usuario_id');

        if (!$usuario_id) {
            return;
        }

        try {
            $sesionModel = new SesionActivaModel();
            $configModel = new ConfiguracionModel();
            
            //  ACTUALIZAR ACTIVIDAD
            $sesionModel->actualizarActividad($session_id);
            
            // VERIFICAR INACTIVIDAD
            $tiempoInactividad = (int) $configModel->getValor('sesion_tiempo_inactividad', 30);
            
            // Limpiar sesiones inactivas
            $sesionModel->limpiarSesionesInactivas($tiempoInactividad);
            
            //  VERIFICAR QUE LA SESIÓN SIGA ACTIVA
            $db = \Config\Database::connect();
            $sesion = $db->table('sesiones_activas')
                         ->where('session_id', $session_id)
                         ->where('activa', 1)
                         ->get()
                         ->getRowArray();
            
            if (!$sesion) {
                session()->destroy();
                return redirect()->to('/auth/login')->with('error', '🕐 Tu sesión expiró por inactividad o fue cerrada desde otro dispositivo');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Error en filtro SesionActiva: ' . $e->getMessage());
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No hacer nada
    }
}