<?php
// C:\xampp\htdocs\dai\app\Models\SesionActivaModel.php

namespace App\Models;

use CodeIgniter\Model;

class SesionActivaModel extends Model
{
    protected $table = 'sesiones_activas';
    protected $primaryKey = 'id';
    protected $allowedFields = ['usuario_id', 'session_id', 'ip', 'user_agent', 'ultima_actividad', 'activa'];
    protected $useTimestamps = true;
    protected $createdField = 'fecha_inicio';
    protected $updatedField = 'ultima_actividad';
    protected $returnType = 'array';

 // C:\xampp\htdocs\dai\app\Models\SesionActivaModel.php

public function registrarSesion($usuario_id, $session_id, $ip, $user_agent)
{
    // ✅ SI SESSION_ID ESTÁ VACÍO, GENERAR UNO
    if (empty($session_id)) {
        $session_id = md5(uniqid() . $usuario_id . time());
    }
    
    $db = \Config\Database::connect();
    
    // Verificar límite de sesiones
    $configModel = new \App\Models\ConfiguracionModel();
    $maxSesiones = (int) $configModel->getValor('sesiones_max_activas', 3);
    
    $query = $db->query(
        "SELECT COUNT(*) as total FROM sesiones_activas 
         WHERE usuario_id = ? AND activa = 1",
        [$usuario_id]
    );
    $result = $query->getRow();
    $activas = $result ? (int) $result->total : 0;
    
    if ($activas >= $maxSesiones) {
        $db->query(
            "UPDATE sesiones_activas SET activa = 0 
             WHERE usuario_id = ? AND activa = 1 
             ORDER BY fecha_inicio ASC LIMIT 1",
            [$usuario_id]
        );
    }

    //  VERIFICAR SI YA EXISTE LA SESIÓN
    $existe = $db->table('sesiones_activas')
                 ->where('session_id', $session_id)
                 ->get()
                 ->getRowArray();
    
    if ($existe) {
        // Actualizar la existente
        return $db->table('sesiones_activas')
                  ->where('session_id', $session_id)
                  ->update([
                      'usuario_id' => $usuario_id,
                      'ip' => $ip,
                      'user_agent' => $user_agent,
                      'activa' => 1,
                      'ultima_actividad' => date('Y-m-d H:i:s')
                  ]);
    }

    // Insertar nueva sesión
    return $db->table('sesiones_activas')->insert([
        'usuario_id' => $usuario_id,
        'session_id' => $session_id,
        'ip' => $ip,
        'user_agent' => $user_agent,
        'activa' => 1
    ]);
}

    public function actualizarActividad($session_id)
    {
        $db = \Config\Database::connect();
        return $db->table('sesiones_activas')
                  ->where('session_id', $session_id)
                  ->where('activa', 1)
                  ->update(['ultima_actividad' => date('Y-m-d H:i:s')]);
    }

    public function cerrarSesion($session_id)
    {
        $db = \Config\Database::connect();
        return $db->table('sesiones_activas')
                  ->where('session_id', $session_id)
                  ->update(['activa' => 0]);
    }

    public function contarSesionesActivas($usuario_id)
    {
        $db = \Config\Database::connect();
        $query = $db->query(
            "SELECT COUNT(*) as total FROM sesiones_activas 
             WHERE usuario_id = ? AND activa = 1",
            [$usuario_id]
        );
        $result = $query->getRow();
        return $result ? (int) $result->total : 0;
    }

    public function limpiarSesionesInactivas($minutos = 30)
    {
        $fecha_limite = date('Y-m-d H:i:s', strtotime("-$minutos minutes"));
        $db = \Config\Database::connect();
        return $db->table('sesiones_activas')
                  ->where('activa', 1)
                  ->where('ultima_actividad <', $fecha_limite)
                  ->update(['activa' => 0]);
    }
}