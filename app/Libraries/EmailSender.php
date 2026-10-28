<?php

namespace App\Libraries;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailSender
{
    protected $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(true);
        
        $this->mail->isSMTP();
        $this->mail->Host = 'smtp.gmail.com'; // Tu servidor SMTP
        $this->mail->SMTPAuth = true;
        $this->mail->Username = 'tu-email@gmail.com';
        $this->mail->Password = 'tu-contraseña';
        $this->mail->SMTPSecure = 'tls';
        $this->mail->Port = 587;
        $this->mail->setFrom('tu-email@gmail.com', 'Sistema de Registro');
    }

    public function enviar($to, $subject, $body)
    {
        try {
            $this->mail->addAddress($to);
            $this->mail->isHTML(true);
            $this->mail->Subject = $subject;
            $this->mail->Body = $body;
            
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            log_message('error', 'Error al enviar email: ' . $this->mail->ErrorInfo);
            return false;
        }
    }

    public function enviarBienvenida($nombre, $email)
    {
        $subject = 'Bienvenido al Sistema de Registro';
        $body = "
            <h1>Bienvenido $nombre</h1>
            <p>Tu cuenta ha sido creada exitosamente en el sistema.</p>
            <p>Puedes iniciar sesión en: " . base_url('auth/login') . "</p>
        ";
        return $this->enviar($email, $subject, $body);
    }

    public function enviarNotificacion2FA($email, $codigo)
    {
        $subject = 'Código de Verificación 2FA';
        $body = "
            <h2>Verificación de Dos Factores</h2>
            <p>Tu código de verificación es: <strong style='font-size:24px;'>$codigo</strong></p>
            <p>Este código expira en 5 minutos.</p>
        ";
        return $this->enviar($email, $subject, $body);
    }
}