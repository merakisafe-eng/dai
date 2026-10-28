<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\LogAuditoriaModel;

class Password extends BaseController
{
    protected $usuarioModel;
    protected $logModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->logModel = new LogAuditoriaModel();
    }

    public function recuperar()
    {
        return view('auth/recuperar_password');
    }

    public function enviarEnlace()
    {
        $email = $this->request->getPost('email');
        
        $usuario = $this->usuarioModel->where('email', $email)->first();
        
        if (!$usuario) {
            return redirect()->back()->with('error', 'Email no registrado en el sistema');
        }
        
        // Generar token
        $token = bin2hex(random_bytes(32));
        $this->usuarioModel->update($usuario['id'], ['reset_token' => $token]);
        
        // Enviar email (implementar con PHPMailer)
        $this->enviarEmailRecuperacion($usuario['email'], $token);
        
        $this->logModel->registrar(
            $usuario['id'],
            'recuperacion_password',
            'auth',
            'Solicitud de recuperación de contraseña'
        );
        
        return redirect()->to('/auth/login')->with('success', 'Se ha enviado un enlace de recuperación a tu email');
    }

    public function resetear($token)
    {
        $usuario = $this->usuarioModel->where('reset_token', $token)->first();
        
        if (!$usuario) {
            return redirect()->to('/auth/login')->with('error', 'Token inválido o expirado');
        }
        
        return view('auth/resetear_password', ['token' => $token]);
    }

    public function actualizarPassword()
    {
        $token = $this->request->getPost('token');
        $password = $this->request->getPost('password');
        
        $usuario = $this->usuarioModel->where('reset_token', $token)->first();
        
        if (!$usuario) {
            return redirect()->to('/auth/login')->with('error', 'Token inválido');
        }
        
        $this->usuarioModel->update($usuario['id'], [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'reset_token' => null
        ]);
        
        $this->logModel->registrar(
            $usuario['id'],
            'password_reset',
            'auth',
            'Contraseña actualizada mediante recuperación'
        );
        
        return redirect()->to('/auth/login')->with('success', 'Contraseña actualizada exitosamente');
    }

    private function enviarEmailRecuperacion($email, $token)
    {
        // Implementar envío de email con PHPMailer
        // Por ahora, solo mostramos el enlace en la sesión
        session()->setFlashdata('info', 'Enlace de recuperación: ' . base_url("password/resetear/$token"));
    }
}