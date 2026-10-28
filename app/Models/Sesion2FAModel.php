<?php

namespace App\Models;

use CodeIgniter\Model;

class Sesion2FAModel extends Model
{
    protected $table = 'sesiones_2fa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['usuario_id', 'codigo', 'expira', 'usado'];
    protected $useTimestamps = false;

    public function generarCodigo($usuario_id)
    {
        // Limpiar códigos expirados
        $this->where('expira <', date('Y-m-d H:i:s'))->delete();
        $this->where('usado', true)->delete();
        
        $codigo = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expira = date('Y-m-d H:i:s', strtotime('+5 minutes'));
        
        $this->insert([
            'usuario_id' => $usuario_id,
            'codigo' => $codigo,
            'expira' => $expira,
            'usado' => false
        ]);
        
        return $codigo;
    }

    public function verificarCodigo($usuario_id, $codigo)
    {
        $sesion = $this->where('usuario_id', $usuario_id)
                      ->where('codigo', $codigo)
                      ->where('expira >', date('Y-m-d H:i:s'))
                      ->where('usado', false)
                      ->first();
        
        if ($sesion) {
            $this->update($sesion['id'], ['usado' => true]);
            return true;
        }
        
        return false;
    }
}