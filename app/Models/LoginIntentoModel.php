<?php
namespace App\Models;

use CodeIgniter\Model;

class LoginIntentoModel extends Model
{
    protected $table = 'login_intentos';
    protected $primaryKey = 'id';
    protected $allowedFields = ['usuario_id', 'ip', 'username'];
    protected $useTimestamps = true;
    protected $createdField = 'fecha';
    protected $updatedField = false;

    public function registrarIntento($ip, $username, $usuario_id = null)
    {
        $db = \Config\Database::connect();
        
        // Insertar directamente con valores
        $sql = "INSERT INTO login_intentos (ip, username, usuario_id) VALUES (?, ?, ?)";
        return $db->query($sql, [(string)$ip, (string)$username, $usuario_id]);
    }

    public function contarIntentos($ip, $username, $minutos = 15)
    {
        $db = \Config\Database::connect();
        
        // Usar UNIX_TIMESTAMP para comparar
        $sql = "SELECT COUNT(*) as total FROM login_intentos 
                WHERE ip = ? AND username = ? 
                AND UNIX_TIMESTAMP(fecha) > UNIX_TIMESTAMP(NOW()) - ? * 60";
        
        $query = $db->query($sql, [(string)$ip, (string)$username, (int)$minutos]);
        $result = $query->getRow();
        
        $total = $result ? (int)$result->total : 0;
        
        log_message('debug', "CONTADOR FINAL: Intentos para $username desde $ip: $total en los últimos $minutos minutos");
        
        return $total;
    }

    public function limpiarIntentos($ip, $username)
    {
        $db = \Config\Database::connect();
        $sql = "DELETE FROM login_intentos WHERE ip = ? AND username = ?";
        return $db->query($sql, [(string)$ip, (string)$username]);
    }

    public function limpiarIntentosAntiguos($minutos = 60)
    {
        $db = \Config\Database::connect();
        $sql = "DELETE FROM login_intentos WHERE UNIX_TIMESTAMP(fecha) < UNIX_TIMESTAMP(NOW()) - ? * 60";
        return $db->query($sql, [(int)$minutos]);
    }
}