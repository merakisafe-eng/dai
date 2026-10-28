<?php
// C:\xampp\htdocs\dai\app\Controllers\TwoFactor.php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\LogAuditoriaModel;

class TwoFactor extends BaseController
{
    protected $usuarioModel;
    protected $logModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->logModel = new LogAuditoriaModel();
    }

    public function configurar()
    {
        // Verificar autenticación
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login')->with('error', 'Debes iniciar sesión');
        }

        $usuario_id = session()->get('usuario_id');
        $usuario = $this->usuarioModel->find($usuario_id);
        
        $data = [
            'title' => 'Configurar 2FA',
            'active_menu' => 'dashboard',
            'usuario' => $usuario,
            'two_factor_enabled' => $usuario['two_factor_enabled'] ?? false
        ];
        
        return view('two_factor/configurar', $data);
    }

    public function habilitar()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login')->with('error', 'Debes iniciar sesión');
        }

        $usuario_id = session()->get('usuario_id');
        
        $secret = $this->generarSecret();
        
        $this->usuarioModel->habilitar2FA($usuario_id, $secret);
        
        $backupCodes = $this->generarCodigosBackup();
        $this->usuarioModel->guardarCodigosBackup($usuario_id, $backupCodes);
        
        $this->logModel->registrar(
            $usuario_id,
            '2fa_habilitado',
            'seguridad',
            "Autenticación de dos factores habilitada"
        );
        
        session()->setFlashdata('backup_codes', $backupCodes);
        session()->setFlashdata('secret', $secret);
        
        return redirect()->to('/two-factor/configurar')->with('success', '2FA habilitado correctamente. Guarda los códigos de respaldo.');
    }

    public function deshabilitar()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login')->with('error', 'Debes iniciar sesión');
        }

        $usuario_id = session()->get('usuario_id');
        
        $this->usuarioModel->deshabilitar2FA($usuario_id);
        
        $this->logModel->registrar(
            $usuario_id,
            '2fa_deshabilitado',
            'seguridad',
            "Autenticación de dos factores deshabilitada"
        );
        
        return redirect()->to('/two-factor/configurar')->with('success', '2FA deshabilitado correctamente');
    }

    public function verificar()
    {
        // VERIFICAR QUE HAYA UNA SESIÓN PENDIENTE DE 2FA
        if (!session()->get('2fa_pending')) {
            return redirect()->to('/auth/login')->with('error', 'No hay verificación pendiente');
        }

        $data = [
            'title' => 'Verificar 2FA'
        ];
        
        return view('two_factor/verificar', $data);
    }

    public function procesarVerificacion()
    {
        // OBTENER EL USUARIO DE LA SESIÓN PENDIENTE
        $usuario_id = session()->get('2fa_user_id');
        
        if (!$usuario_id) {
            return redirect()->to('/auth/login')->with('error', 'Sesión expirada, inicia sesión nuevamente');
        }
        
        $codigo = $this->request->getPost('codigo');
        $tipo = $this->request->getPost('tipo') ?? 'app';
        
        $usuario = $this->usuarioModel->find($usuario_id);
        
        if (!$usuario) {
            return redirect()->to('/auth/login')->with('error', 'Usuario no encontrado');
        }
        
        // Verificar según el tipo
        if ($tipo == 'backup') {
            $valid = $this->usuarioModel->verificarCodigoBackup($usuario_id, $codigo);
        } else {
            $valid = $this->verificarCodigoTOTP($usuario['two_factor_secret'], $codigo);
        }
        
        if ($valid) {
            // LIMPIAR DATOS DE 2FA PENDIENTE
            session()->remove('2fa_pending');
            session()->remove('2fa_user_id');
            session()->remove('2fa_username');
            session()->remove('2fa_email');
            
            // Registrar en log
            $this->logModel->registrar(
                $usuario_id,
                'login_2fa_exitoso',
                'auth',
                "Inicio de sesión exitoso con 2FA: {$usuario['username']}"
            );
            
            //  CREAR SESIÓN COMPLETA
            session()->set([
                'usuario_id' => $usuario['id'],
                'username' => $usuario['username'],
                'nombre_completo' => $usuario['nombre'] . ' ' . $usuario['apellido'],
                'email' => $usuario['email'],
                'isLoggedIn' => true
            ]);
            
            // Actualizar último login
            $this->usuarioModel->update($usuario['id'], ['ultimo_login' => date('Y-m-d H:i:s')]);
            
            return redirect()->to('/dashboard')->with('success', 'Bienvenido ' . $usuario['nombre']);
        }
        
        $this->logModel->registrar(
            $usuario_id,
            '2fa_verificacion_fallida',
            'auth',
            "Intento de verificación 2FA fallido para: {$usuario['username']}"
        );
        
        return redirect()->back()->with('error', 'Código inválido o expirado');
    }

    // ... métodos privados (generarSecret, base32Encode, generarCodigosBackup, verificarCodigoTOTP, generarTOTP)
    private function generarSecret()
    {
        $bytes = random_bytes(20);
        return $this->base32Encode($bytes);
    }

    private function base32Encode($data)
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $output = '';
        $v = 0;
        $vbits = 0;
        
        for ($i = 0; $i < strlen($data); $i++) {
            $v = ($v << 8) | ord($data[$i]);
            $vbits += 8;
            
            while ($vbits >= 5) {
                $vbits -= 5;
                $output .= $alphabet[($v >> $vbits) & 31];
            }
        }
        
        if ($vbits > 0) {
            $output .= $alphabet[($v << (5 - $vbits)) & 31];
        }
        
        return str_pad($output, 32, '=');
    }

    private function generarCodigosBackup($cantidad = 10)
    {
        $codes = [];
        for ($i = 0; $i < $cantidad; $i++) {
            $codes[] = sprintf('%04d-%04d-%04d', 
                random_int(1000, 9999),
                random_int(1000, 9999),
                random_int(1000, 9999)
            );
        }
        return $codes;
    }

    private function verificarCodigoTOTP($secret, $code)
    {
        $time = floor(time() / 30);
        
        for ($i = -1; $i <= 1; $i++) {
            $checkTime = $time + $i;
            $generatedCode = $this->generarTOTP($secret, $checkTime);
            
            if ($generatedCode == $code) {
                return true;
            }
        }
        
        return false;
    }

    private function generarTOTP($secret, $time)
    {
        $secret = str_replace('=', '', $secret);
        $secret = str_split($secret);
        
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $binary = '';
        
        foreach ($secret as $char) {
            $val = strpos($alphabet, $char);
            if ($val === false) continue;
            $binary .= str_pad(decbin($val), 5, '0', STR_PAD_LEFT);
        }
        
        $bytes = '';
        for ($i = 0; $i < strlen($binary); $i += 8) {
            $byte = substr($binary, $i, 8);
            if (strlen($byte) < 8) break;
            $bytes .= chr(bindec($byte));
        }
        
        $time = pack('N*', 0, $time);
        $hmac = hash_hmac('sha1', $time, $bytes, true);
        
        $offset = ord(substr($hmac, -1)) & 0x0F;
        $code = unpack('N', substr($hmac, $offset, 4))[1];
        $code = $code & 0x7FFFFFFF;
        $code = $code % 1000000;
        
        return str_pad($code, 6, '0', STR_PAD_LEFT);
    }
}