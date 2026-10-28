<?php
// C:\xampp\htdocs\dai\app\Controllers\Auth.php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\LogAuditoriaModel;


class Auth extends BaseController
{
    protected $usuarioModel;
    protected $logModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->logModel = new LogAuditoriaModel();
    }

    public function login()
    {
        // Si ya está logueado, redirigir
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        $data['title'] = 'Iniciar Sesión';
        return view('auth/login', $data);
    }

    public function procesarLogin()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Datos inválidos');
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $usuario = $this->usuarioModel->verificarCredenciales($username, $password);

        if (!$usuario) {
            $this->logModel->registrar(
                null,
                'login_fallido',
                'auth',
                "Intento de login fallido para usuario: $username"
            );
            return redirect()->back()->with('error', 'Credenciales incorrectas o usuario inactivo');
        }

        // VERIFICAR SI TIENE 2FA HABILITADO
        if ($usuario['two_factor_enabled'] == 1) {
            // Guardar datos temporales en sesión
            session()->set([
                '2fa_user_id' => $usuario['id'],
                '2fa_username' => $usuario['username'],
                '2fa_pending' => true,
                '2fa_email' => $usuario['email']
            ]);
            
            $this->logModel->registrar(
                $usuario['id'],
                '2fa_pendiente',
                'auth',
                "Usuario necesita verificación 2FA: $username"
            );
            
            //  REDIRIGIR A VERIFICACIÓN 2FA
            return redirect()->to('/two-factor/verificar')->with('info', 'Verifica tu identidad con 2FA');
        }

        // Login sin 2FA
        return $this->loginExitoso($usuario);
    }

    private function loginExitoso($usuario)
    {
        // Actualizar último login
        $this->usuarioModel->update($usuario['id'], ['ultimo_login' => date('Y-m-d H:i:s')]);

        // Crear sesión
        session()->set([
            'usuario_id' => $usuario['id'],
            'username' => $usuario['username'],
            'nombre_completo' => $usuario['nombre'] . ' ' . $usuario['apellido'],
            'email' => $usuario['email'],
            'isLoggedIn' => true
        ]);

        // Registrar login exitoso
        $this->logModel->registrar(
            $usuario['id'],
            'login',
            'auth',
            "Inicio de sesión exitoso: {$usuario['username']}"
        );

        return redirect()->to('/dashboard')->with('success', 'Bienvenido ' . $usuario['nombre']);
    }

    public function logout()
    {
        $usuario_id = session()->get('usuario_id');
        $username = session()->get('username');
        
        if ($usuario_id) {
            $this->logModel->registrar(
                $usuario_id,
                'logout',
                'auth',
                "Cierre de sesión: $username"
            );
        }
        
        session()->destroy();
        return redirect()->to('/auth/login')->with('success', 'Sesión cerrada correctamente');
    }
}