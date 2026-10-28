<?php

namespace App\Controllers;

use App\Models\RolesModel;
use App\Models\PermisoModel;
use App\Models\LogAuditoriaModel;

class Roles extends BaseController
{
    protected $rolesModel;
    protected $permisoModel;
    protected $logModel;

    public function __construct()
    {
        $this->rolesModel = new RolesModel();
        $this->permisoModel = new PermisoModel();
        $this->logModel = new LogAuditoriaModel();
        
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }
    }

    public function index()
    {
        $data = [
            'title' => 'Gestión de Roles',
            'active_menu' => 'roles',
            'roles' => $this->rolesModel->getRolesConPermisos()
        ];
        
        return view('roles/index', $data);
    }

public function editar($id)
{
    $rol = $this->rolesModel->find($id);
    if (!$rol) {
        return redirect()->to('/roles')->with('error', 'Rol no encontrado');
    }

    $data = [
        'title' => 'Editar Rol',
        'active_menu' => 'roles',
        'rol' => $rol,
        'permisos_actuales' => $this->rolesModel->getPermisosDelRol($id),
        'permisos' => $this->permisoModel->findAll()
    ];
    
    return view('roles/editar', $data);
}

    public function actualizar($id)
    {
        $rules = [
            'nombre' => 'required|min_length[3]|max_length[50]|is_unique[roles.nombre,id,' . $id . ']',
            'descripcion' => 'required|min_length[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion')
        ];

        $this->rolesModel->update($id, $data);

        // Actualizar permisos
        $permisos = $this->request->getPost('permisos') ?? [];
        $this->rolesModel->actualizarPermisos($id, $permisos);

        $this->logModel->registrar(
            session()->get('usuario_id'),
            'editar_rol',
            'roles',
            "Rol editado: {$data['nombre']} | Permisos: " . implode(', ', $permisos)
        );

        return redirect()->to('/roles')->with('success', 'Rol actualizado exitosamente');
    }
}