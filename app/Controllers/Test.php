<?php

namespace App\Controllers;

class Test extends BaseController
{
    public function csrf()
    {
        echo "<h2>  Prueba CSRF Exitosa</h2>";
        echo "<p>El token CSRF fue validado correctamente.</p>";
        echo "<a href='" . base_url('test_seguridad.php') . "'>Volver a pruebas de seguridad</a>";
    }

    public function xss()
    {
        $mensaje = $this->request->getGet('mensaje') ?? 'Sin mensaje';
        
        echo "<h2>Prueba de XSS Protection</h2>";
        echo "<h3>Mensaje sin escapar (PELIGROSO):</h3>";
        echo "<div style='border: 2px solid red; padding: 10px;'>";
        echo $mensaje;
        echo "</div>";
        
        echo "<h3>Mensaje escapado (SEGURO):</h3>";
        echo "<div style='border: 2px solid green; padding: 10px;'>";
        echo esc($mensaje);
        echo "</div>";
        
        echo "<br><a href='" . base_url('test_seguridad.php') . "'>Volver</a>";
    }
}