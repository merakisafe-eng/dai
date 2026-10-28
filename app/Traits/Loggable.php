<?php

namespace App\Traits;

use App\Models\LogAuditoriaModel;

trait Loggable
{
    protected function logCambios($model, $id, $accion, $datos = null)
    {
        $logModel = new LogAuditoriaModel();
        
        $usuario_id = session()->get('usuario_id');
        $modulo = get_class($model);
        $descripcion = "$accion en ID: $id";
        
        if ($datos) {
            $descripcion .= " - Datos: " . json_encode($datos);
        }
        
        $logModel->registrar($usuario_id, $accion, $modulo, $descripcion);
    }
}