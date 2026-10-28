<?php
// C:\xampp\htdocs\dai\app\Models\DenunciaHistorialModel.php

namespace App\Models;

use CodeIgniter\Model;

class DenunciaHistorialModel extends Model
{
    protected $table = 'denuncia_historial_estados';
    protected $primaryKey = 'id';
    protected $allowedFields = ['denuncia_id', 'estado_anterior', 'estado_nuevo', 'usuario_id', 'observacion'];
    protected $useTimestamps = true;
    protected $createdField = 'fecha';
    protected $updatedField = false;

    /**
     * Registra un cambio de estado
     */
public function registrarCambio($denuncia_id, $estado_anterior, $estado_nuevo, $observacion = null)
{
    $db = \Config\Database::connect();
    
    $data = [
        'denuncia_id' => $denuncia_id,
        'estado_anterior' => $estado_anterior,
        'estado_nuevo' => $estado_nuevo,
        'usuario_id' => session()->get('usuario_id'),
        'observacion' => $observacion
    ];
    
    return $db->table('denuncia_historial_estados')->insert($data);
}

    /**
     * Obtiene el historial de estados
     */
    public function getHistorial($denuncia_id)
    {
        $db = \Config\Database::connect();
        return $db->table('denuncia_historial_estados dh')
                  ->select('dh.*, u.username, u.nombre, u.apellido')
                  ->join('usuarios u', 'u.id = dh.usuario_id')
                  ->where('dh.denuncia_id', $denuncia_id)
                  ->orderBy('dh.fecha', 'DESC')
                  ->get()
                  ->getResultArray();
    }
}