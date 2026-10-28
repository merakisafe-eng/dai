<?php
// C:\xampp\htdocs\dai\app\Controllers\Usuarios.php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\RolesModel;
use App\Models\LogAuditoriaModel;
use App\Helpers\PasswordHelper;

class Usuarios extends BaseController
{
    protected $usuarioModel;
    protected $rolesModel;
    protected $logModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->rolesModel = new RolesModel();
        $this->logModel = new LogAuditoriaModel();
        
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }
    }

    public function index()
    {
        $data = [
            'title' => 'Gestión de Usuarios',
            'active_menu' => 'usuarios',
            'usuarios' => $this->usuarioModel->getUsuariosConRoles(),
            'total_usuarios' => $this->usuarioModel->countAll(),
            'usuarios_activos' => $this->usuarioModel->where('activo', 1)->countAllResults()
        ];
        
        return view('usuarios/index', $data);
    }

    public function crear()
    {
        $data = [
            'title' => 'Crear Usuario',
            'active_menu' => 'usuarios',
            'roles' => $this->rolesModel->findAll()
        ];
        
        return view('usuarios/crear', $data);
    }

    public function guardar()
{
    $rules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[usuarios.username]',
        'email' => 'required|valid_email|is_unique[usuarios.email]',
        'password' => 'required|min_length[6]',
        'nombre' => 'required|min_length[2]',
        'apellido' => 'required|min_length[2]',
        'roles' => 'required'
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $data = [
        'username' => $this->request->getPost('username'),
        'email' => $this->request->getPost('email'),
        'password' => $this->request->getPost('password'),
        'nombre' => $this->request->getPost('nombre'),
        'apellido' => $this->request->getPost('apellido'),
        'activo' => $this->request->getPost('activo') ?? 1
    ];

    // Validar contraseña
    $password = $this->request->getPost('password');
    $erroresPassword = PasswordHelper::validar($password);
    if (!empty($erroresPassword)) {
        return redirect()->back()->withInput()->with('errors', $erroresPassword);
    }

    $roles = $this->request->getPost('roles');
    if (!is_array($roles)) {
        $roles = [$roles];
    }

    $usuario_id = $this->usuarioModel->crearUsuarioConRoles($data, $roles);

    if ($usuario_id) {
        // Registrar en log con try-catch para evitar errores
        try {
            $this->logModel->registrar(
                session()->get('usuario_id'),
                'crear_usuario',
                'usuarios',
                "Usuario creado: {$data['username']} | Roles: " . implode(', ', $roles)
            );
        } catch (\Exception $e) {
            // Si falla el log, no interrumpe el flujo
            log_message('error', 'Error al registrar log: ' . $e->getMessage());
        }

        return redirect()->to('/usuarios')->with('success', 'Usuario creado exitosamente');
    }

    return redirect()->back()->with('error', 'Error al crear el usuario');
}


    public function editar($id)
    {
        $usuario = $this->usuarioModel->getUsuarioConRoles($id);
        if (!$usuario) {
            return redirect()->to('/usuarios')->with('error', 'Usuario no encontrado');
        }

        $data = [
            'title' => 'Editar Usuario',
            'active_menu' => 'usuarios',
            'usuario' => $usuario,
            'roles_usuario' => $this->usuarioModel->getRolesDeUsuario($id),
            'roles' => $this->rolesModel->findAll()
        ];
        
        return view('usuarios/editar', $data);
    }

    public function actualizar($id)
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[usuarios.username,id,' . $id . ']',
            'email' => 'required|valid_email|is_unique[usuarios.email,id,' . $id . ']',
            'nombre' => 'required|min_length[2]',
            'apellido' => 'required|min_length[2]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'nombre' => $this->request->getPost('nombre'),
            'apellido' => $this->request->getPost('apellido'),
            'activo' => $this->request->getPost('activo') ?? 0
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = $password;
        }

            $password = $this->request->getPost('password');
    if (!empty($password)) {
        $erroresPassword = PasswordHelper::validar($password);
        if (!empty($erroresPassword)) {
            return redirect()->back()->withInput()->with('errors', $erroresPassword);
        }
    }

        $roles = $this->request->getPost('roles');
        if (!is_array($roles)) {
            $roles = [$roles];
        }

        $this->usuarioModel->actualizarUsuarioConRoles($id, $data, $roles);

        // Registrar en log
        $this->logModel->registrar(
            session()->get('usuario_id'),
            'editar_usuario',
            'usuarios',
            "Usuario editado: ID $id | Roles: " . implode(', ', $roles)
        );

        return redirect()->to('/usuarios')->with('success', 'Usuario actualizado exitosamente');
    }

public function toggleEstado($id)
{
    // Configurar respuesta como JSON
    $this->response->setContentType('application/json');
    
    $usuario = $this->usuarioModel->find($id);
    if (!$usuario) {
        return $this->response->setJSON([
            'success' => false, 
            'message' => 'Usuario no encontrado'
        ]);
    }

    // No permitir desactivar al propio usuario
    if ($id == session()->get('usuario_id')) {
        return $this->response->setJSON([
            'success' => false, 
            'message' => 'No puedes desactivar tu propio usuario'
        ]);
    }

    $nuevoEstado = !$usuario['activo'];
    $this->usuarioModel->update($id, ['activo' => $nuevoEstado]);
    
    $estadoTexto = $nuevoEstado ? 'Activo' : 'Inactivo';
    
    // Registrar en log
    $this->logModel->registrar(
        session()->get('usuario_id'),
        'cambiar_estado_usuario',
        'usuarios',
        "Estado del usuario {$usuario['username']} cambiado a: $estadoTexto"
    );
    
    return $this->response->setJSON([
        'success' => true,
        'activo' => $nuevoEstado,
        'estado_texto' => $estadoTexto,
        'message' => "Usuario {$estadoTexto} correctamente"
    ]);
}
    public function eliminar($id)
    {
        if ($id == session()->get('usuario_id')) {
            return redirect()->to('/usuarios')->with('error', 'No puedes desactivar tu propio usuario');
        }

        $usuario = $this->usuarioModel->find($id);
        if (!$usuario) {
            return redirect()->to('/usuarios')->with('error', 'Usuario no encontrado');
        }

        // Desactivar en lugar de eliminar
        $this->usuarioModel->update($id, ['activo' => 0]);
        
        // Registrar en log
        $this->logModel->registrar(
            session()->get('usuario_id'),
            'desactivar_usuario',
            'usuarios',
            "Usuario desactivado: {$usuario['username']}"
        );
        
        return redirect()->to('/usuarios')->with('success', 'Usuario desactivado exitosamente');
    }
}