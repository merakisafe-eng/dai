<?php

namespace App\Models;

use CodeIgniter\Model;

class PermisoModel extends Model
{
    protected $table = 'permisos';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nombre', 'descripcion', 'modulo'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;

    public function getPermisosPorRol($rol_id)
    {
        return $this->select('permisos.*')
                    ->join('roles_permisos', 'roles_permisos.permiso_id = permisos.id')
                    ->where('roles_permisos.rol_id', $rol_id)
                    ->findAll();
    }

    public function getPermisosPorUsuario($usuario_id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('permisos');
        
        return $builder->select('permisos.*')
                      ->join('roles_permisos', 'roles_permisos.permiso_id = permisos.id')
                      ->join('usuarios_roles', 'usuarios_roles.rol_id = roles_permisos.rol_id')
                      ->where('usuarios_roles.usuario_id', $usuario_id)
                      ->groupBy('permisos.id')
                      ->get()
                      ->getResultArray();
    }

public function usuarioTienePermiso($usuario_id, $permiso_nombre)
{
    $db = \Config\Database::connect();
    
    $query = $db->query("
        SELECT COUNT(*) as total
        FROM usuarios_roles ur
        JOIN roles_permisos rp ON rp.rol_id = ur.rol_id
        JOIN permisos p ON p.id = rp.permiso_id
        WHERE ur.usuario_id = ? AND p.nombre = ?
    ", [$usuario_id, $permiso_nombre]);
    
    $result = $query->getRow();
    return ($result && $result->total > 0);
}
}