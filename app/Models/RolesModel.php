<?php

namespace App\Models;

use CodeIgniter\Model;

class RolesModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nombre', 'descripcion'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;

    public function getRolesConPermisos()
    {
        return $this->select('roles.*, GROUP_CONCAT(permisos.nombre) as permisos')
                    ->join('roles_permisos', 'roles_permisos.rol_id = roles.id', 'left')
                    ->join('permisos', 'permisos.id = roles_permisos.permiso_id', 'left')
                    ->groupBy('roles.id')
                    ->findAll();
    }

    public function getPermisosDelRol($rol_id)
    {
        $db = \Config\Database::connect();
        return $db->table('permisos')
                  ->select('permisos.*')
                  ->join('roles_permisos', 'roles_permisos.permiso_id = permisos.id')
                  ->where('roles_permisos.rol_id', $rol_id)
                  ->get()
                  ->getResultArray();
    }

    public function actualizarPermisos($rol_id, $permisos)
    {
        $db = \Config\Database::connect();
        
        $db->table('roles_permisos')->where('rol_id', $rol_id)->delete();
        
        if (!empty($permisos)) {
            $data = [];
            foreach ($permisos as $permiso_id) {
                $data[] = [
                    'rol_id' => $rol_id,
                    'permiso_id' => $permiso_id
                ];
            }
            $db->table('roles_permisos')->insertBatch($data);
        }
        
        return true;
    }
        // Método para obtener todos los roles
    public function getRoles()
    {
        return $this->findAll();
    }
}