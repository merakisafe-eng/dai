<?php
// C:\xampp\htdocs\dai\app\Models\DenunciaLogModel.php

namespace App\Models;

use CodeIgniter\Model;

class DenunciaLogModel extends Model
{
    protected $table = 'denuncia_log';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'denuncia_id', 'usuario_id', 'accion', 'campo_afectado',
        'valor_anterior', 'valor_nuevo', 'descripcion', 'ip', 'user_agent'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'fecha';
    protected $updatedField = false;

    /**
     * Registra una acción en el log de auditoría
     */
public function registrar($denuncia_id, $accion, $descripcion = null, $campo = null, $anterior = null, $nuevo = null)
{
    $request = \Config\Services::request();
    $db = \Config\Database::connect();
    
    $data = [
        'denuncia_id' => $denuncia_id,
        'usuario_id' => session()->get('usuario_id'),
        'accion' => $accion,
        'campo_afectado' => $campo,
        'valor_anterior' => is_array($anterior) ? json_encode($anterior) : $anterior,
        'valor_nuevo' => is_array($nuevo) ? json_encode($nuevo) : $nuevo,
        'descripcion' => $descripcion,
        'ip' => $request->getIPAddress(),
        'user_agent' => (string) $request->getUserAgent()
    ];
    
    return $db->table('denuncia_log')->insert($data);
}

    /**
     * Registra cambios de múltiples campos
     */
    public function registrarCambios($denuncia_id, $cambios, $accion = 'edicion')
    {
        foreach ($cambios as $campo => $valores) {
            $this->registrar(
                $denuncia_id,
                $accion,
                "Campo modificado: $campo",
                $campo,
                $valores['anterior'] ?? null,
                $valores['nuevo'] ?? null
            );
        }
    }

    /**
     * Obtiene el log completo de una denuncia
     */
    public function getLogDenuncia($denuncia_id, $limit = 100)
    {
        $db = \Config\Database::connect();
        return $db->table('denuncia_log dl')
                  ->select('dl.*, u.username, u.nombre, u.apellido')
                  ->join('usuarios u', 'u.id = dl.usuario_id')
                  ->where('dl.denuncia_id', $denuncia_id)
                  ->orderBy('dl.fecha', 'DESC')
                  ->limit($limit)
                  ->get()
                  ->getResultArray();
    }
}