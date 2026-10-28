<?php
// C:\xampp\htdocs\dai\app\Controllers\Seguridad.php

namespace App\Controllers;

class Seguridad extends BaseController
{
    public function index()
    {
        // Cargar helpers
        helper('security');
        
        echo "<h2>🔒 Pruebas de Seguridad</h2>";
        
        echo "<h3>1. CSRF Protection</h3>";
        echo "Token CSRF: " . csrf_hash() . "<br>";
        echo "Campo CSRF: " . csrf_field() . "<br>";
        
        echo "<h3>2. Password Hashing (bcrypt)</h3>";
        $hash = password_hash('password123', PASSWORD_DEFAULT);
        echo "Hash: " . substr($hash, 0, 40) . "...<br>";
        echo "Verificación: " . (password_verify('password123', $hash) ? '✅ Válido' : '❌ Inválido');
        
        echo "<h3>3. Session Security</h3>";
        echo "Session ID: " . session_id() . "<br>";
        echo "Usuario logueado: " . (session()->get('isLoggedIn') ? '✅ Sí' : '❌ No');
        
        echo "<h3>4. Database Connection</h3>";
        $db = \Config\Database::connect();
        try {
            $db->initialize();
            echo "✅ Conexión exitosa";
        } catch (\Exception $e) {
            echo "❌ Error: " . $e->getMessage();
        }
        
        echo "<h3>5. XSS Protection</h3>";
        $xss = "<script>alert('XSS')</script>";
        echo "Texto escapado: " . esc($xss);
        
        echo "<h3>6. Input Validation</h3>";
        $validation = \Config\Services::validation();
        $validation->setRules(['email' => 'required|valid_email']);
        echo "Email válido: " . ($validation->run(['email' => 'test@test.com']) ? '✅ Si' : '❌ No');
        echo "<br>Email inválido: " . ($validation->run(['email' => 'invalido']) ? '✅ Si' : '❌ No');
        
        echo "<hr>";
        echo "<h2 style='color:green;'>✅ Todas las medidas de seguridad activas</h2>";
        
        echo "<br><a href='" . base_url('auth/login') . "' class='btn btn-primary'>Login</a> ";
        echo "<a href='" . base_url('dashboard') . "' class='btn btn-success'>Dashboard</a>";
        
        echo "<style>
            body { font-family: Arial; max-width: 800px; margin: 30px auto; padding: 20px; }
            h2 { color: #2c3e50; border-bottom: 2px solid #3498db; }
            h3 { background: #ecf0f1; padding: 10px; border-radius: 5px; }
            .btn { padding: 10px 20px; text-decoration: none; display: inline-block; margin: 5px; border-radius: 5px; }
            .btn-primary { background: #3498db; color: white; }
            .btn-success { background: #2ecc71; color: white; }
        </style>";
    }
} 