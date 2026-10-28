<?php

namespace App\Controllers;

use App\Models\ConfiguracionModel;
use App\Models\LogAuditoriaModel;

class Configuracion extends BaseController
{
    protected $configModel;
    protected $logModel;

    public function __construct()
    {
        $this->configModel = new ConfiguracionModel();
        $this->logModel = new LogAuditoriaModel();
        
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }
    }

    public function index()
    {
        $configuraciones = $this->configModel->getConfiguraciones();
        
        $data = [
            'title' => 'Configuración de Seguridad',
            'active_menu' => 'configuracion',
            'config' => $configuraciones
        ];
        
        return view('configuracion/index', $data);
    }

public function actualizar()
{
    $campos = [
        'login_max_intentos',
        'login_bloqueo_minutos',
        'sesiones_max_activas',
        'password_min_length',
        'password_require_uppercase',
        'password_require_lowercase',
        'password_require_number',
        'password_require_special',
        'sesion_tiempo_inactividad',
        '2fa_obligatorio',
        'dias_por_vencer',
        'ficha_jefe_rol',
        'pdf_nombre_institucion',
        'pdf_texto_header',
        'pdf_texto_footer',
        'pdf_mostrar_numero_pagina',
        'pdf_marca_agua_default',
        'pdf_marca_agua_activa'
    ];

    // Guardar campos de texto
    foreach ($campos as $campo) {
        $valor = $this->request->getPost($campo);
        if ($valor !== null) {
            $this->configModel->setValor($campo, $valor);
        }
    }

    // ✅ Procesar logos
    $archivos = $this->request->getFiles();
    
    if (!empty($archivos['pdf_logo_header']) && $archivos['pdf_logo_header']->isValid()) {
        $this->configModel->guardarArchivoConfig('pdf_logo_header', $archivos['pdf_logo_header']);
    }
    
    if (!empty($archivos['pdf_logo_footer']) && $archivos['pdf_logo_footer']->isValid()) {
        $this->configModel->guardarArchivoConfig('pdf_logo_footer', $archivos['pdf_logo_footer']);
    }

    // ✅ Procesar checkboxes (que no vienen si están desmarcados)
    $checkboxes = ['password_require_uppercase', 'password_require_lowercase', 
                   'password_require_number', 'password_require_special', 
                   '2fa_obligatorio', 'pdf_mostrar_numero_pagina', 'pdf_marca_agua_activa'];
    
    foreach ($checkboxes as $check) {
        if ($this->request->getPost($check) === null) {
            $this->configModel->setValor($check, '0');
        }
    }

    $this->logModel->registrar(
        session()->get('usuario_id'),
        'configuracion_actualizada',
        'configuracion',
        "Configuración actualizada"
    );

    return redirect()->to('/configuracion')->with('success', 'Configuración actualizada correctamente');
}
}