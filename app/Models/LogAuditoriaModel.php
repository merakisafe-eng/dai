<?php
namespace App\Models;

use CodeIgniter\Model;

class LogAuditoriaModel extends Model
{
    protected $table = 'logs_auditoria';
    protected $primaryKey = 'id';
    protected $allowedFields = ['usuario_id', 'accion', 'modulo', 'descripcion', 'ip', 'user_agent'];
    protected $useTimestamps = true;
    protected $createdField = 'fecha';
    protected $updatedField = false;

    public function registrar($usuario_id, $accion, $modulo, $descripcion = '')
    {
        $request = \Config\Services::request();
        
        $db = \Config\Database::connect();
        
        $data = [
            'usuario_id' => $usuario_id,
            'accion' => $accion,
            'modulo' => $modulo,
            'descripcion' => $descripcion,
            'ip' => $request->getIPAddress(),
            'user_agent' => $request->getUserAgent()
        ];

        // Usar Query Builder directamente
        return $db->table('logs_auditoria')->insert($data);
    }

 public function getLogsConFiltros($filtros = [], $limit = 100, $offset = 0)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('logs_auditoria')
                      ->select('logs_auditoria.*, usuarios.username, usuarios.nombre, usuarios.apellido')
                      ->join('usuarios', 'usuarios.id = logs_auditoria.usuario_id', 'left')
                      ->orderBy('logs_auditoria.fecha', 'DESC');

        // Aplicar filtros
        if (!empty($filtros['usuario_id'])) {
            $builder->where('logs_auditoria.usuario_id', $filtros['usuario_id']);
        }

        if (!empty($filtros['usuario'])) {
            $builder->like('usuarios.username', $filtros['usuario']);
        }

        if (!empty($filtros['modulo'])) {
            $builder->where('logs_auditoria.modulo', $filtros['modulo']);
        }

        if (!empty($filtros['accion'])) {
            $builder->where('logs_auditoria.accion', $filtros['accion']);
        }

        if (!empty($filtros['ip'])) {
            $builder->like('logs_auditoria.ip', $filtros['ip']);
        }

        if (!empty($filtros['fecha_inicio']) && !empty($filtros['fecha_fin'])) {
            $builder->where('logs_auditoria.fecha >=', $filtros['fecha_inicio'] . ' 00:00:00');
            $builder->where('logs_auditoria.fecha <=', $filtros['fecha_fin'] . ' 23:59:59');
        } elseif (!empty($filtros['fecha_inicio'])) {
            $builder->where('logs_auditoria.fecha >=', $filtros['fecha_inicio'] . ' 00:00:00');
        } elseif (!empty($filtros['fecha_fin'])) {
            $builder->where('logs_auditoria.fecha <=', $filtros['fecha_fin'] . ' 23:59:59');
        }

        return $builder->limit($limit, $offset)->get()->getResultArray();
    }

    public function contarLogsConFiltros($filtros = [])
    {
        $db = \Config\Database::connect();
        $builder = $db->table('logs_auditoria')
                      ->join('usuarios', 'usuarios.id = logs_auditoria.usuario_id', 'left');

        if (!empty($filtros['usuario_id'])) {
            $builder->where('logs_auditoria.usuario_id', $filtros['usuario_id']);
        }

        if (!empty($filtros['usuario'])) {
            $builder->like('usuarios.username', $filtros['usuario']);
        }

        if (!empty($filtros['modulo'])) {
            $builder->where('logs_auditoria.modulo', $filtros['modulo']);
        }

        if (!empty($filtros['accion'])) {
            $builder->where('logs_auditoria.accion', $filtros['accion']);
        }

        if (!empty($filtros['ip'])) {
            $builder->like('logs_auditoria.ip', $filtros['ip']);
        }

        if (!empty($filtros['fecha_inicio']) && !empty($filtros['fecha_fin'])) {
            $builder->where('logs_auditoria.fecha >=', $filtros['fecha_inicio'] . ' 00:00:00');
            $builder->where('logs_auditoria.fecha <=', $filtros['fecha_fin'] . ' 23:59:59');
        } elseif (!empty($filtros['fecha_inicio'])) {
            $builder->where('logs_auditoria.fecha >=', $filtros['fecha_inicio'] . ' 00:00:00');
        } elseif (!empty($filtros['fecha_fin'])) {
            $builder->where('logs_auditoria.fecha <=', $filtros['fecha_fin'] . ' 23:59:59');
        }

        return $builder->countAllResults();
    }

    public function getModulos()
    {
        $db = \Config\Database::connect();
        return $db->table('logs_auditoria')
                  ->select('modulo')
                  ->distinct()
                  ->get()
                  ->getResultArray();
    }

    public function getAcciones()
    {
        $db = \Config\Database::connect();
        return $db->table('logs_auditoria')
                  ->select('accion')
                  ->distinct()
                  ->get()
                  ->getResultArray();
    }
    public function getLogsConUsuario($limit = 100, $offset = 0)
    {
        return $this->getLogsConFiltros([], $limit, $offset);
    }

    public function getLogsPorUsuario($usuario_id, $limit = 50)
    {
        return $this->getLogsConFiltros(['usuario_id' => $usuario_id], $limit);
    }

    public function contarLogs()
    {
        $db = \Config\Database::connect();
        return $db->table('logs_auditoria')->countAllResults();
    }
    public function exportarCSV($filtros = [])
    {
        $logs = $this->getLogsConFiltros($filtros, 10000);
        
        $filename = 'logs_auditoria_' . date('Y-m-d_H-i-s') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Usuario', 'Acción', 'Módulo', 'Descripción', 'IP', 'User Agent', 'Fecha']);
        
        foreach ($logs as $log) {
            fputcsv($output, [
                $log['id'],
                $log['username'] ?? 'Sistema',
                $log['accion'],
                $log['modulo'],
                $log['descripcion'],
                $log['ip'],
                $log['user_agent'],
                $log['fecha']
            ]);
        }
        
        fclose($output);
        exit;
    }
}