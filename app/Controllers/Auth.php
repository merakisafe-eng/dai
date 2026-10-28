<?php
// C:\xampp\htdocs\dai\app\Controllers\Auth.php - Actualizar

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\LogAuditoriaModel;
use App\Models\ConfiguracionModel;
use App\Models\LoginIntentoModel;
use App\Models\SesionActivaModel;
use App\Helpers\PasswordHelper;

class Auth extends BaseController
{
    protected $usuarioModel;
    protected $logModel;
    protected $configModel;
    protected $loginIntentoModel;
    protected $sesionActivaModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->logModel = new LogAuditoriaModel();
        $this->configModel = new ConfiguracionModel();
        $this->loginIntentoModel = new LoginIntentoModel();
        $this->sesionActivaModel = new SesionActivaModel();
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        $data['title'] = 'Iniciar Sesión';
        return view('auth/login', $data);
    }


// C:\xampp\htdocs\dai\app\Controllers\Auth.php
// Solo la parte de procesarLogin que maneja intentos

public function procesarLogin()
{
    $rules = [
        'username' => 'required|min_length[3]|max_length[50]',
        'password' => 'required'
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('error', 'Datos inválidos');
    }

    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');
    $ip = $this->request->getIPAddress();

    // CONFIGURACIÓN
    $maxIntentos = (int) $this->configModel->getValor('login_max_intentos', 3);
    $minutosBloqueo = (int) $this->configModel->getValor('login_bloqueo_minutos', 10);
    
    // CONTAR INTENTOS
    $intentos = $this->loginIntentoModel->contarIntentos($ip, $username, $minutosBloqueo);
    
    log_message('debug', "INTENTOS ACTUALES: $intentos de $maxIntentos permitidos");
    
    // VERIFICAR BLOQUEO
    if ($intentos >= $maxIntentos) {
        $this->logModel->registrar(
            null,
            'login_bloqueado',
            'auth',
            "IP $ip bloqueada por $minutosBloqueo minutos"
        );
        return redirect()->back()->with('error', "🚫 Demasiados intentos. Bloqueado por $minutosBloqueo minutos.");
    }

    // VERIFICAR CREDENCIALES
    $usuario = $this->usuarioModel->verificarCredenciales($username, $password);

    if (!$usuario) {
        // REGISTRAR INTENTO FALLIDO
        $this->loginIntentoModel->registrarIntento($ip, $username);
        
        // CONTAR NUEVAMENTE
        $nuevosIntentos = $this->loginIntentoModel->contarIntentos($ip, $username, $minutosBloqueo);
        $intentosRestantes = $maxIntentos - $nuevosIntentos;
        
        log_message('debug', "NUEVOS INTENTOS: $nuevosIntentos, Restantes: $intentosRestantes");
        
        $this->logModel->registrar(
            null,
            'login_fallido',
            'auth',
            "Intento fallido para $username (Intento #$nuevosIntentos de $maxIntentos)"
        );
        
        if ($intentosRestantes > 0) {
            $mensaje = "❌ Credenciales incorrectas. Te quedan <strong>$intentosRestantes</strong> intentos.";
        } else {
            $mensaje = "🚫 Bloqueado por <strong>$minutosBloqueo</strong> minutos.";
        }
        
        return redirect()->back()->with('error', $mensaje);
    }

    // LOGIN EXITOSO - LIMPIAR INTENTOS
    $this->loginIntentoModel->limpiarIntentos($ip, $username);

    // VERIFICAR 2FA
    if ($usuario['two_factor_enabled']) {
        session()->set([
            '2fa_user_id' => $usuario['id'],
            '2fa_username' => $usuario['username'],
            '2fa_pending' => true
        ]);
        
        $this->logModel->registrar(
            $usuario['id'],
            '2fa_pendiente',
            'auth',
            "Usuario necesita verificación 2FA: $username"
        );
        
        return redirect()->to('/two-factor/verificar')->with('info', 'Verifica tu identidad con 2FA');
    }

    return $this->loginExitoso($usuario);
}
// C:\xampp\htdocs\dai\app\Controllers\Auth.php
// Reemplazar el método loginExitoso

private function loginExitoso($usuario)
{
    // OBTENER SESSION_ID DE FORMA SEGURA
    $session = session();
    $session_id = $session->get('session_id') ?? session_id();
    
    // Si está vacío, generar uno
    if (empty($session_id)) {
        session_regenerate_id();
        $session_id = session_id();
    }
    
    // Registrar sesión activa
    try {
        $ip = $this->request->getIPAddress();
        $user_agent = $this->request->getUserAgent();
        
        $this->sesionActivaModel->registrarSesion($usuario['id'], $session_id, $ip, $user_agent);
    } catch (\Exception $e) {
        log_message('error', 'Error al registrar sesión activa: ' . $e->getMessage());
    }

    // Actualizar último login
    $this->usuarioModel->update($usuario['id'], ['ultimo_login' => date('Y-m-d H:i:s')]);

    // Crear sesión
    session()->set([
        'usuario_id' => $usuario['id'],
        'username' => $usuario['username'],
        'nombre_completo' => $usuario['nombre'] . ' ' . $usuario['apellido'],
        'email' => $usuario['email'],
        'isLoggedIn' => true,
        'session_id' => $session_id
    ]);

    // Registrar log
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
        $session_id = session()->get('session_id') ?? session_id();
        
        if ($usuario_id) {
            //  CERRAR SESIÓN ACTIVA
            $this->sesionActivaModel->cerrarSesion($session_id);
            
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