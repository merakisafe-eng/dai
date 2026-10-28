<?php
// C:\xampp\htdocs\dai\app\Models\UsuarioModel.php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username', 'email', 'password_hash', 'nombre', 'apellido',
        'two_factor_secret', 'two_factor_enabled', 'two_factor_codes','activo', 'ultimo_login'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'fecha_creacion';
    protected $updatedField = 'fecha_actualizacion';

    // Método para verificar credenciales
    public function verificarCredenciales($username, $password)
    {
        $usuario = $this->where('username', $username)
                       ->where('activo', 1)
                       ->first();
        
        if ($usuario && password_verify($password, $usuario['password_hash'])) {
            return $usuario;
        }
        
        return null;
    }
 
    //  Método para obtener usuarios con sus roles
    public function getUsuariosConRoles()
    {
                 return $this->select('usuarios.*, GROUP_CONCAT(roles.nombre) as roles, GROUP_CONCAT(roles.id) as roles_id')
                    ->join('usuarios_roles', 'usuarios_roles.usuario_id = usuarios.id', 'left')
                    ->join('roles', 'roles.id = usuarios_roles.rol_id', 'left')
                    ->groupBy('usuarios.id')
                    ->findAll();
    }

    // Método para obtener un usuario con sus roles
    public function getUsuarioConRoles($id)
    {
        return $this->select('usuarios.*, GROUP_CONCAT(roles.nombre) as roles, GROUP_CONCAT(roles.id) as roles_id')
                    ->join('usuarios_roles', 'usuarios_roles.usuario_id = usuarios.id', 'left')
                    ->join('roles', 'roles.id = usuarios_roles.rol_id', 'left')
                    ->where('usuarios.id', $id)
                    ->first();
    }

    // Método para obtener roles de un usuario
    public function getRolesDeUsuario($usuario_id)
    {
        $db = \Config\Database::connect();
        return $db->table('roles')
                  ->select('roles.*')
                  ->join('usuarios_roles', 'usuarios_roles.rol_id = roles.id')
                  ->where('usuarios_roles.usuario_id', $usuario_id)
                  ->get()
                  ->getResultArray();
    }
    //Metodo para crear Controles al usuario
    public function crearUsuarioConRoles($data, $roles)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        // Hash de la contraseña
        if (isset($data['password'])) {
            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            unset($data['password']);
        }

        // Insertar usuario
        $this->insert($data);
        $usuario_id = $this->insertID();

        // Asignar roles
       if (!empty($roles) && is_array($roles)) {
            foreach ($roles as $rol_id) {
                $db->table('usuarios_roles')->insert([
                    'usuario_id' => $usuario_id,
                    'rol_id' => $rol_id
                ]);
            }
        }

        $db->transComplete();
        return $usuario_id;
    }
    //Metodo para catualizar el rol de l usuario
     public function actualizarUsuarioConRoles($id, $data, $roles)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        // Si se envía nueva contraseña
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            unset($data['password']);
        } else {
            unset($data['password']);
        }

        // Actualizar usuario
        $this->update($id, $data);

        // Actualizar roles
        $db->table('usuarios_roles')->where('usuario_id', $id)->delete();
        
        if (!empty($roles)) {
            $rolesData = [];
            foreach ($roles as $rol_id) {
                $rolesData[] = [
                    'usuario_id' => $id,
                    'rol_id' => $rol_id
                ];
            }
            $db->table('usuarios_roles')->insertBatch($rolesData);
        }

        $db->transComplete();
        return true;
    }
    public function habilitar2FA($usuario_id, $secret)
    {
        return $this->update($usuario_id, [
            'two_factor_secret' => $secret,
            'two_factor_enabled' => 1
        ]);
    }

    public function deshabilitar2FA($usuario_id)
    {
        return $this->update($usuario_id, [
            'two_factor_secret' => null,
            'two_factor_enabled' => 0,
            'two_factor_codes' => null
        ]);
    }

    public function guardarCodigosBackup($usuario_id, $codes)
    {
        $db = \Config\Database::connect();
        
        // Eliminar códigos anteriores
        $db->table('two_factor_backup_codes')->where('usuario_id', $usuario_id)->delete();
        
        // Insertar nuevos códigos
        foreach ($codes as $code) {
            $db->table('two_factor_backup_codes')->insert([
                'usuario_id' => $usuario_id,
                'code' => password_hash($code, PASSWORD_DEFAULT)
            ]);
        }
        
        return true;
    }

    public function verificarCodigoBackup($usuario_id, $code)
    {
        $db = \Config\Database::connect();
        
        $codigos = $db->table('two_factor_backup_codes')
                      ->where('usuario_id', $usuario_id)
                      ->where('usado', 0)
                      ->get()
                      ->getResultArray();
        
        foreach ($codigos as $row) {
            if (password_verify($code, $row['code'])) {
                // Marcar como usado
                $db->table('two_factor_backup_codes')
                   ->where('id', $row['id'])
                   ->update(['usado' => 1]);
                return true;
            }
        }
        
        return false;
    }
}