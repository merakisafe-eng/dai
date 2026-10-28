<?php
// C:\xampp\htdocs\dai\app\Controllers\Logs.php

namespace App\Controllers;

use App\Models\LogAuditoriaModel;
use App\Models\UsuarioModel;

class Logs extends BaseController
{
    protected $logModel;
    protected $usuarioModel;

    public function __construct()
    {
        $this->logModel = new LogAuditoriaModel();
        $this->usuarioModel = new UsuarioModel();
        
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }
    }

    public function index()
    {
        // Obtener filtros de la URL
        $filtros = [
            'usuario_id' => $this->request->getGet('usuario_id'),
            'usuario' => $this->request->getGet('usuario'),
            'modulo' => $this->request->getGet('modulo'),
            'accion' => $this->request->getGet('accion'),
            'ip' => $this->request->getGet('ip'),
            'fecha_inicio' => $this->request->getGet('fecha_inicio'),
            'fecha_fin' => $this->request->getGet('fecha_fin')
        ];

        // Limpiar filtros vacíos
        $filtros = array_filter($filtros, function($value) {
            return $value !== null && $value !== '';
        });

        // Obtener datos
        $logs = $this->logModel->getLogsConFiltros($filtros, 200);
        $total_logs = $this->logModel->contarLogsConFiltros($filtros);
        
        // Obtener listas para filtros
        $modulos = $this->logModel->getModulos();
        $acciones = $this->logModel->getAcciones();
        $usuarios = $this->usuarioModel->findAll();

        $data = [
            'title' => 'Logs de Auditoría',
            'active_menu' => 'logs',
            'logs' => $logs,
            'total_logs' => $total_logs,
            'filtros' => $filtros,
            'modulos' => $modulos,
            'acciones' => $acciones,
            'usuarios' => $usuarios
        ];
        
        return view('logs/index', $data);
    }

    public function exportarCSV()
    {
        // Obtener filtros de la URL
        $filtros = [
            'usuario_id' => $this->request->getGet('usuario_id'),
            'usuario' => $this->request->getGet('usuario'),
            'modulo' => $this->request->getGet('modulo'),
            'accion' => $this->request->getGet('accion'),
            'ip' => $this->request->getGet('ip'),
            'fecha_inicio' => $this->request->getGet('fecha_inicio'),
            'fecha_fin' => $this->request->getGet('fecha_fin')
        ];

        $filtros = array_filter($filtros, function($value) {
            return $value !== null && $value !== '';
        });

        return $this->logModel->exportarCSV($filtros);
    }

    public function limpiar()
    {
        $dias = $this->request->getPost('dias') ?? 30;
        $this->logModel->limpiarLogsAntiguos($dias);
        
        $this->logModel->registrar(
            session()->get('usuario_id'),
            'limpiar_logs',
            'logs',
            "Logs eliminados (más de $dias días)"
        );
        
        return redirect()->to('/logs')->with('success', "Logs antiguos eliminados (más de $dias días)");
    }
}