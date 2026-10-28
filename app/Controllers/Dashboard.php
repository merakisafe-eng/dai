<?php
// C:\xampp\htdocs\dai\app\Controllers\Dashboard.php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\LogAuditoriaModel;

class Dashboard extends BaseController
{
    protected $usuarioModel;
    protected $logModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->logModel = new LogAuditoriaModel();
        
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }
    }

    public function index()
    {
        $total_usuarios = $this->usuarioModel->countAll();
        $usuarios_activos = $this->usuarioModel->where('activo', 1)->countAllResults();
        $total_logs = $this->logModel->contarLogs();
        $ultimos_logs = $this->logModel->getLogsConUsuario(10);

        $data = [
            'title' => 'Dashboard',
            'active_menu' => 'dashboard',
            'total_usuarios' => $total_usuarios,
            'usuarios_activos' => $usuarios_activos,
            'usuarios_inactivos' => $total_usuarios - $usuarios_activos,
            'total_logs' => $total_logs,
            'ultimos_logs' => $ultimos_logs,
            'nombre_usuario' => session()->get('nombre_completo')
        ];

        return view('dashboard/index', $data);
    }
}