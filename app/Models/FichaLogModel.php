<?php

namespace App\Models;

use CodeIgniter\Model;

class FichaLogModel extends Model
{
    protected $table = 'fichas_log';
    protected $primaryKey = 'id';
    protected $allowedFields = ['ficha_id', 'usuario_id', 'accion', 'descripcion', 'ip'];
    protected $useTimestamps = true;
    protected $createdField = 'fecha';
    protected $updatedField = false;

    public function registrar($ficha_id, $accion, $descripcion = null)
    {
        $request = \Config\Services::request();
        $db = \Config\Database::connect();
        
        $data = [
            'ficha_id' => $ficha_id,
            'usuario_id' => session()->get('usuario_id'),
            'accion' => $accion,
            'descripcion' => $descripcion,
            'ip' => $request->getIPAddress()
        ];
        
        return $db->table('fichas_log')->insert($data);
    }

    public function getLogFicha($ficha_id, $limit = 100)
    {
        $db = \Config\Database::connect();
        return $db->table('fichas_log fl')
                  ->select('fl.*, u.username, u.nombre, u.apellido')
                  ->join('usuarios u', 'u.id = fl.usuario_id')
                  ->where('fl.ficha_id', $ficha_id)
                  ->orderBy('fl.fecha', 'DESC')
                  ->limit($limit)
                  ->get()
                  ->getResultArray();
    }
}