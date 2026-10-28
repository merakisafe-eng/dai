<?php
// C:\xampp\htdocs\dai\app\Controllers\DenunciaAjax.php

namespace App\Controllers;

use App\Models\DenunciaModel;
use App\Models\DenunciaArchivoModel;
use App\Helpers\DenunciaHelper;

class DenunciaAjax extends BaseController
{
    protected $denunciaModel;
    protected $archivoModel;

    public function __construct()
    {
        $this->denunciaModel = new DenunciaModel();
        $this->archivoModel = new DenunciaArchivoModel();
        
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'No autenticado']);
        }
        
        //   Cerrar la sesión para evitar el error al final del request
        session_write_close();
    }

    /**
     * Obtiene las notificaciones según el canal seleccionado
     * Usado en el formulario de creación (Paso 2)
     */
    public function getNotificaciones()
    {
        $canal = $this->request->getPost('canal');
        $notificaciones = DenunciaHelper::getNotificaciones($canal);
        
        return $this->response->setJSON([
            'success' => true,
            'notificaciones' => $notificaciones
        ]);
    }

    /**
     * Verifica si el campo No. Trámite es obligatorio
     * Usado en el formulario (Paso 3)
     */
    public function verificarNoTramite()
    {
        $canal = $this->request->getPost('canal');
        $notificacion = $this->request->getPost('notificacion');
        
        $obligatorio = DenunciaHelper::esNoTramiteObligatorio($canal, $notificacion);
        
        return $this->response->setJSON([
            'success' => true,
            'obligatorio' => $obligatorio
        ]);
    }

    /**
     * Calcula la fecha fin de completar
     * Usado en el formulario (Paso 5)
     */
    public function calcularFechaFin()
    {
        $fecha_solicitud = $this->request->getPost('fecha_solicitud');
        
        if (empty($fecha_solicitud)) {
            return $this->response->setJSON(['success' => false]);
        }

        $fecha_fin = DenunciaHelper::calcularFechaFinCompletar($fecha_solicitud);
        
        return $this->response->setJSON([
            'success' => true,
            'fecha_fin' => $fecha_fin,
            'fecha_fin_formateada' => date('d/m/Y', strtotime($fecha_fin))
        ]);
    }

    /**
     * Calcula la fecha máxima de atención
     * Usado en el formulario (Paso 7)
     */
    public function calcularFechasControl()
    {
        $fecha_ingreso_cin = $this->request->getPost('fecha_ingreso_cin');
        
        if (empty($fecha_ingreso_cin)) {
            return $this->response->setJSON(['success' => false]);
        }

        $fechas = $this->denunciaModel->calcularFechasControl($fecha_ingreso_cin);
        
        return $this->response->setJSON([
            'success' => true,
            'anio' => $fechas['anio'],
            'mes' => $fechas['mes'],
            'dia' => $fechas['dia'],
            'fecha_maxima_atencion' => $fechas['fecha_maxima_atencion'],
            'fecha_maxima_formateada' => date('d/m/Y', strtotime($fechas['fecha_maxima_atencion']))
        ]);
    }

    /**
     * Elimina un archivo (AJAX)
     */
    public function eliminarArchivo()
    {
        $id = $this->request->getPost('id');
        $archivo = $this->archivoModel->find($id);
        
        if (!$archivo) {
            return $this->response->setJSON(['success' => false, 'message' => 'Archivo no encontrado']);
        }

        $this->archivoModel->eliminarArchivo($id);
        
        return $this->response->setJSON(['success' => true, 'message' => 'Archivo eliminado']);
    }

    /**
     * Obtiene estadísticas para el dashboard
     */
    public function getEstadisticas()
    {
        $estadisticas = $this->denunciaModel->contarPorEstado();
        $admisibles = $this->denunciaModel->contarAdmisibles();
        
        return $this->response->setJSON([
            'success' => true,
            'estados' => $estadisticas,
            'admisibles' => $admisibles
        ]);
    }

    /**
     * Busca denuncias con filtros (AJAX en tiempo real)
     */
    public function buscar()
    {
        $filtros = [
            'no_denuncia' => $this->request->getPost('no_denuncia'),
            'fecha_desde' => $this->request->getPost('fecha_desde'),
            'fecha_hasta' => $this->request->getPost('fecha_hasta'),
            'admisible' => $this->request->getPost('admisible'),
            'estado' => $this->request->getPost('estado')
        ];
        $filtros = array_filter($filtros, fn($v) => $v !== null && $v !== '');
        
        $db = \Config\Database::connect();
        $rol = $db->table('usuarios_roles ur')
                  ->select('r.nombre')
                  ->join('roles r', 'r.id = ur.rol_id')
                  ->where('ur.usuario_id', session()->get('usuario_id'))
                  ->get()
                  ->getRowArray();
        $rol = $rol ? $rol['nombre'] : 'usuario';
        
        $denuncias = $this->denunciaModel->getDenuncias($filtros, session()->get('usuario_id'), $rol);
        
        return $this->response->setJSON([
            'success' => true,
            'total' => count($denuncias),
            'denuncias' => $denuncias
        ]);
    }
}