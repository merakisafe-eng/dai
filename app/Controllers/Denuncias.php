<?php
// C:\xampp\htdocs\dai\app\Controllers\Denuncias.php

namespace App\Controllers;

use App\Models\DenunciaModel;
use App\Models\DenunciaArchivoModel;
use App\Models\DenunciaLogModel;
use App\Models\DenunciaHistorialModel;
use App\Models\UsuarioModel;
use App\Models\LogAuditoriaModel;
use App\Models\PermisoModel;
use App\Helpers\DenunciaHelper;

class Denuncias extends BaseController
{
    protected $denunciaModel;
    protected $archivoModel;
    protected $denunciaLogModel;
    protected $historialModel;
    protected $usuarioModel;
    protected $logModel;
    protected $permisoModel;

    public function __construct()
    {
        $this->denunciaModel = new DenunciaModel();
        $this->archivoModel = new DenunciaArchivoModel();
        $this->denunciaLogModel = new DenunciaLogModel();
        $this->historialModel = new DenunciaHistorialModel();
        $this->usuarioModel = new UsuarioModel();
        $this->logModel = new LogAuditoriaModel();
        $this->permisoModel = new PermisoModel();

        
        
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }
    }

    /**
     * Obtiene el rol del usuario actual
     */
    private function getRolUsuario()
    {
        $db = \Config\Database::connect();
        $result = $db->table('usuarios_roles ur')
                     ->select('r.nombre')
                     ->join('roles r', 'r.id = ur.rol_id')
                     ->where('ur.usuario_id', session()->get('usuario_id'))
                     ->get()
                     ->getRowArray();
        return $result ? $result['nombre'] : 'usuario';
    }

    /**
     * Verifica un permiso específico
     */
    private function verificarPermiso($permiso)
    {
        return $this->permisoModel->usuarioTienePermiso(session()->get('usuario_id'), $permiso);
    }

    // ============================================
    // RF-10: LISTADO Y FILTROS
    // ============================================

    public function index()
    {
        if (!$this->verificarPermiso('ver_denuncias')) {
            return redirect()->to('/dashboard')->with('error', 'No tienes permiso para ver denuncias');
        }

        $usuario_id = session()->get('usuario_id');
        $rol = $this->getRolUsuario();

        // Filtros (RF-10.1)
        $filtros = [
            'no_denuncia' => $this->request->getGet('no_denuncia'),
            'fecha_desde' => $this->request->getGet('fecha_desde'),
            'fecha_hasta' => $this->request->getGet('fecha_hasta'),
            'admisible' => $this->request->getGet('admisible'),
            'estado' => $this->request->getGet('estado')
        ];
        $filtros = array_filter($filtros, fn($v) => $v !== null && $v !== '');

        // Registrar búsqueda en log (RF-10.1)
            if (!empty($filtros)) {
                $this->logModel->registrar(
                    session()->get('usuario_id'),
                    'buscar_denuncias',
                    'denuncias',
                    'Búsqueda con filtros: ' . json_encode($filtros)
                );
            }
 
        $denuncias = $this->denunciaModel->getDenuncias($filtros, $usuario_id, $rol);
        $estadisticas = $this->denunciaModel->contarPorEstado($usuario_id, $rol);

        //   NUEVO: Obtener días por vencer de configuración
        $configModel = new \App\Models\ConfiguracionModel();
        $diasPorVencer = (int) $configModel->getValor('dias_por_vencer', 5);

        //   NUEVO: Obtener denuncias con alerta
        $alertas = $this->denunciaModel->getDenunciasConAlerta($diasPorVencer, $usuario_id, $rol);

        $data = [
            'title' => 'Gestión de Denuncias',
            'active_menu' => 'denuncias',
            'denuncias' => $denuncias,
            'estadisticas' => $estadisticas,
            'filtros' => $filtros,
            'rol' => $rol,
            'canales' => DenunciaHelper::getCanales(),
            'estados' => DenunciaHelper::getEstados(),
            'dias_por_vencer' => $diasPorVencer,        //   NUEVO
            'alertas' => $alertas,                        //   NUEVO
            'fichas_por_denuncia' => $this->getFichasPorDenuncias($denuncias) 
        ];

        return view('denuncias/index', $data);
    }

    // ============================================
    // CREAR DENUNCIA (Pasos 1-9)
    // ============================================

    public function crear()
    {
        if (!$this->verificarPermiso('crear_denuncias')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso para crear denuncias');
        }

        $data = [
            'title' => 'Nueva Denuncia',
            'active_menu' => 'denuncias',
            'canales' => DenunciaHelper::getCanales(),
            'notificaciones' => DenunciaHelper::getNotificaciones()
        ];

        return view('denuncias/crear', $data);

    }

    public function guardar()
    {
        if (!$this->verificarPermiso('crear_denuncias')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        // Validaciones base
        $rules = [
            'canal_ingreso' => 'required|in_list[virtual,presencial,telefonico]',
            'notificacion' => 'required',
            'fecha_denuncia' => 'required|valid_date',
            'texto_denuncia' => 'required|max_length[2000]',
            'denuncia_clara' => 'required|in_list[0,1]',
            'cumple_requisitos' => 'required|in_list[0,1]',
            'no_tramite' => 'permit_empty|is_unique[denuncias.no_tramite]',

        ];
        $messages = [
            'no_tramite' => [
                'is_unique' => 'El No. Trámite ya existe en el sistema. Debe ser único.'
            ]
        ];
        // Validación condicional: No. Trámite obligatorio según lógica
        $canal = $this->request->getPost('canal_ingreso');
        $notificacion = $this->request->getPost('notificacion');
        if (DenunciaHelper::esNoTramiteObligatorio($canal, $notificacion)) {
            $rules['no_tramite'] = 'required';
        }

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Preparar datos
        $data = [
            'canal_ingreso' => $this->request->getPost('canal_ingreso'),
            'notificacion' => $this->request->getPost('notificacion'),
            'no_tramite' => $this->request->getPost('no_tramite'),
            'fecha_denuncia' => $this->request->getPost('fecha_denuncia'),
            'texto_denuncia' => $this->request->getPost('texto_denuncia'),
            'denuncia_clara' => (int) $this->request->getPost('denuncia_clara'),
            'gestion_necesaria' => $this->request->getPost('gestion_necesaria'),
            'fecha_solicitud' => $this->request->getPost('fecha_solicitud'),
            'informacion_solicitada' => $this->request->getPost('informacion_solicitada'),
            'informacion_completa' => $this->request->getPost('informacion_completa'),
            'cumple_requisitos' => (int) $this->request->getPost('cumple_requisitos'),
            'no_admisible_motivo' => $this->request->getPost('no_admisible_motivo'),
            'fecha_ingreso_cin' => $this->request->getPost('fecha_ingreso_cin')
        ];

        // Calcular fecha fin completar (Fecha solicitud + 10 días)
        if (!empty($data['fecha_solicitud'])) {
            $data['fecha_fin_completar'] = DenunciaHelper::calcularFechaFinCompletar($data['fecha_solicitud']);
        }

        // Crear denuncia
        $resultado = $this->denunciaModel->crearDenuncia($data);
        $denuncia_id = $resultado['id'];
        $no_denuncia = $resultado['no_denuncia'];

        // Subir evidencias
        $archivos = $this->request->getFiles();
        if (!empty($archivos['evidencias'])) {
            $subidos = 0;
            foreach ($archivos['evidencias'] as $archivo) {
                if ($subidos >= 3) break; // Máx 3 archivos
                if ($archivo->isValid() && !$archivo->hasMoved()) {
                    $this->archivoModel->guardarArchivo($denuncia_id, $archivo, 'gestion_completar');
                    $subidos++;
                }
            }
        }

        // Registrar log de auditoría (Paso 8)
        $this->denunciaLogModel->registrar(
            $denuncia_id,
            'creacion',
            "Se generó denuncia N° $no_denuncia por el usuario " . session()->get('username')
        );

        // Registrar en log general del sistema
        $this->logModel->registrar(
            session()->get('usuario_id'),
            'crear_denuncia',
            'denuncias',
            "Denuncia creada: $no_denuncia"
        );

        return redirect()->to('/denuncias/ver/' . $denuncia_id)
                         ->with('success', "Denuncia $no_denuncia creada exitosamente");

    }

    // ============================================
    // VER DETALLE (RF-10.3)
    // ============================================

    public function ver($id)
    {
        if (!$this->verificarPermiso('ver_denuncias')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        $denuncia = $this->denunciaModel->getDenuncia($id);
        if (!$denuncia) {
            return redirect()->to('/denuncias')->with('error', 'Denuncia no encontrada');
        }

        $rol = $this->getRolUsuario();

        // Verificar acceso según rol
        if ($rol == 'usuario' && $denuncia['usuario_id'] != session()->get('usuario_id')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes acceso a esta denuncia');
        }
        if ($rol == 'investigador' && $denuncia['investigador_id'] != session()->get('usuario_id')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes acceso a esta denuncia');
        }

        // Registrar visualización (RF-10.3)
        $this->denunciaLogModel->registrar(
            $id,
            'visualizacion',
            "Usuario " . session()->get('username') . " abrió documento de denuncia N° " . $denuncia['no_denuncia']
        );
        $fichaModel = new \App\Models\FichaAdmisibilidadModel();
        $ficha = $fichaModel->getPorDenuncia($id);
        $data = [
            'title' => 'Detalle de Denuncia',
            'active_menu' => 'denuncias',
            'denuncia' => $denuncia,
            'archivos' => $this->archivoModel->getArchivosDenuncia($id),
            'log' => $this->denunciaLogModel->getLogDenuncia($id),
            'historial' => $this->historialModel->getHistorial($id),
            'rol' => $rol,
            'canales' => DenunciaHelper::getCanales(),
            'estados' => DenunciaHelper::getEstados(),
            'notificacion_label' => DenunciaHelper::getNotificacionLabel($denuncia['notificacion']),
            'ficha' => (new \App\Models\FichaAdmisibilidadModel())->getPorDenuncia($id),
            'puede_asignar' => $this->puedeAsignarInvestigador($id)
        ];

        return view('denuncias/ver', $data);
    }

    // ============================================
    // EDITAR
    // ============================================

    public function editar($id)
    {
        if (!$this->verificarPermiso('editar_denuncias')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        $denuncia = $this->denunciaModel->find($id);
        if (!$denuncia) {
            return redirect()->to('/denuncias')->with('error', 'Denuncia no encontrada');
        }

        // Solo se puede editar si está abierta
        if ($denuncia['estado'] != 'abierta') {
            return redirect()->to('/denuncias/ver/' . $id)->with('error', 'Solo se pueden editar denuncias en estado Abierta');
        }

        // Solo el creador puede editar
        if ($denuncia['usuario_id'] != session()->get('usuario_id')) {
            return redirect()->to('/denuncias')->with('error', 'Solo el creador puede editar');
        }

        $data = [
            'title' => 'Editar Denuncia',
            'active_menu' => 'denuncias',
            'denuncia' => $denuncia,
            'archivos' => $this->archivoModel->getArchivosDenuncia($id),
            'canales' => DenunciaHelper::getCanales(),
            'notificaciones' => DenunciaHelper::getNotificaciones($denuncia['canal_ingreso'])
        ];

        return view('denuncias/editar', $data);

    }

    public function actualizar($id)
    {
        if (!$this->verificarPermiso('editar_denuncias')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        $denuncia = $this->denunciaModel->find($id);
        if (!$denuncia || $denuncia['estado'] != 'abierta') {
            return redirect()->to('/denuncias')->with('error', 'No se puede editar esta denuncia');
        }

        $rules = [
            'canal_ingreso' => 'required|in_list[virtual,presencial,telefonico]',
            'notificacion' => 'required',
            'fecha_denuncia' => 'required|valid_date',
            'texto_denuncia' => 'required|max_length[2000]',
            'denuncia_clara' => 'required|in_list[0,1]',
            'cumple_requisitos' => 'required|in_list[0,1]',
            'no_tramite' => "permit_empty|is_unique[denuncias.no_tramite,id,$id]"
        ];

        $messages = [
            'no_tramite' => [
                'is_unique' => 'El No. Trámite ya existe en el sistema. Debe ser único.'
            ]
        ];
        
        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'canal_ingreso' => $this->request->getPost('canal_ingreso'),
            'notificacion' => $this->request->getPost('notificacion'),
            'no_tramite' => $this->request->getPost('no_tramite'),
            'fecha_denuncia' => $this->request->getPost('fecha_denuncia'),
            'texto_denuncia' => $this->request->getPost('texto_denuncia'),
            'denuncia_clara' => (int) $this->request->getPost('denuncia_clara'),
            'gestion_necesaria' => $this->request->getPost('gestion_necesaria'),
            'fecha_solicitud' => $this->request->getPost('fecha_solicitud'),
            'informacion_solicitada' => $this->request->getPost('informacion_solicitada'),
            'informacion_completa' => $this->request->getPost('informacion_completa'),
            'cumple_requisitos' => (int) $this->request->getPost('cumple_requisitos'),
            'no_admisible_motivo' => $this->request->getPost('no_admisible_motivo'),
            'fecha_ingreso_cin' => $this->request->getPost('fecha_ingreso_cin')
        ];

        if (!empty($data['fecha_solicitud'])) {
            $data['fecha_fin_completar'] = DenunciaHelper::calcularFechaFinCompletar($data['fecha_solicitud']);
        }

        // Detectar cambios para auditoría
        $cambios = [];
        foreach ($data as $campo => $nuevo) {
            if (isset($denuncia[$campo]) && $denuncia[$campo] != $nuevo) {
                $cambios[$campo] = ['anterior' => $denuncia[$campo], 'nuevo' => $nuevo];
            }
        }

        $this->denunciaModel->actualizarDenuncia($id, $data);

        $this->logModel->registrar(
            session()->get('usuario_id'),
            'editar_denuncia',
            'denuncias',
            "Denuncia {$denuncia['no_denuncia']} editada"
        );
        // Registrar cambios en log
        if (!empty($cambios)) {
            $this->denunciaLogModel->registrarCambios($id, $cambios, 'edicion');
        }

        return redirect()->to('/denuncias/ver/' . $id)->with('success', 'Denuncia actualizada');

    }

    // ============================================
    // ASIGNAR INVESTIGADOR
    // ============================================

    public function asignar($id)
    {
        if (!$this->verificarPermiso('asignar_denuncias')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        $denuncia = $this->denunciaModel->getDenuncia($id);
        if (!$denuncia) {
            return redirect()->to('/denuncias')->with('error', 'Denuncia no encontrada');
        }
 //  NUEVO: Verificar que la ficha esté completa
        if (!$this->puedeAsignarInvestigador($id)) {
            return redirect()->to('/denuncias/ver/' . $id)
                            ->with('error', 'Debe completar la ficha de admisibilidad antes de asignar un investigador');
        }
        // Obtener usuarios con rol investigador
        $db = \Config\Database::connect();
        $investigadores = $db->table('usuarios u')
                             ->select('u.id, u.username, u.nombre, u.apellido')
                             ->join('usuarios_roles ur', 'ur.usuario_id = u.id')
                             ->join('roles r', 'r.id = ur.rol_id')
                             ->where('r.nombre', 'investigador')
                             ->where('u.activo', 1)
                             ->get()
                             ->getResultArray();

        $data = [
            'title' => 'Asignar Investigador',
            'active_menu' => 'denuncias',
            'denuncia' => $denuncia,
            'investigadores' => $investigadores
        ];

        return view('denuncias/asignar', $data);

    }

    public function guardarAsignacion($id)
    {
        if (!$this->verificarPermiso('asignar_denuncias')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        $investigador_id = $this->request->getPost('investigador_id');
        if (empty($investigador_id)) {
            return redirect()->back()->with('error', 'Debes seleccionar un investigador');
        }

        $this->denunciaModel->asignarInvestigador($id, $investigador_id);

        $denuncia = $this->denunciaModel->find($id);
        $investigador = $this->usuarioModel->find($investigador_id);

        // Log de auditoría (Paso 9)
        $this->denunciaLogModel->registrar(
            $id,
            'asignacion',
            "Denuncia N° {$denuncia['no_denuncia']} asignada al investigador {$investigador['nombre']} {$investigador['apellido']}"
        );

        $this->logModel->registrar(
            session()->get('usuario_id'),
            'asignar_denuncia',
            'denuncias',
            "Denuncia {$denuncia['no_denuncia']} asignada a {$investigador['username']}"
        );

        return redirect()->to('/denuncias/ver/' . $id)->with('success', 'Investigador asignado correctamente');

    }

    // ============================================
    // CAMBIAR ESTADO
    // ============================================

    public function finalizar($id)
    {
        if (!$this->verificarPermiso('cambiar_estado_denuncias')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        $denuncia = $this->denunciaModel->find($id);
        if (!$denuncia) {
            return redirect()->to('/denuncias')->with('error', 'Denuncia no encontrada');
        }

        if ($denuncia['estado'] != 'asignada') {
            return redirect()->back()->with('error', 'Solo se pueden finalizar denuncias asignadas');
        }

        $this->denunciaModel->cambiarEstado($id, 'finalizada', 'Investigación concluida');

        // Log de auditoría (Paso 9)
        $this->denunciaLogModel->registrar(
            $id,
            'finalizacion',
            "Denuncia N° {$denuncia['no_denuncia']} finalizada por " . session()->get('username')
        );

        return redirect()->to('/denuncias/ver/' . $id)->with('success', 'Denuncia finalizada');
    }

    // ============================================
    // EXPORTAR (RF-10.2)
    // ============================================

    public function exportarCSV()
    {
        if (!$this->verificarPermiso('exportar_denuncias')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        $usuario_id = session()->get('usuario_id');
        $rol = $this->getRolUsuario();
        $filtros = $this->request->getGet();
        $filtros = array_filter($filtros, fn($v) => $v !== null && $v !== '');

        $denuncias = $this->denunciaModel->getDenuncias($filtros, $usuario_id, $rol);

        $filename = 'denuncias_' . date('Y-m-d_H-i-s') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8

        fputcsv($output, [
            'No. Denuncia', 'Canal', 'Notificación', 'Fecha Denuncia',
            'Admisible', 'Estado', 'Creador', 'Investigador', 'Fecha Ingreso CIN'
        ]);

        foreach ($denuncias as $d) {
            fputcsv($output, [
                $d['no_denuncia'],
                DenunciaHelper::getCanales()[$d['canal_ingreso']] ?? $d['canal_ingreso'],
                DenunciaHelper::getNotificacionLabel($d['notificacion']),
                $d['fecha_denuncia'],
                $d['admisible'] ? 'Sí' : 'No',
                DenunciaHelper::getEstados()[$d['estado']] ?? $d['estado'],
                $d['creador_nombre'] . ' ' . $d['creador_apellido'],
                $d['investigador_nombre'] ? $d['investigador_nombre'] . ' ' . $d['investigador_apellido'] : 'Sin asignar',
                $d['fecha_ingreso_cin'] ?? 'N/A'
            ]);
        }

        fclose($output);
        exit;
    }

    // ============================================
    // DESCARGAR ARCHIVO
    // ============================================

    public function descargarArchivo($id)
    {
        $archivo = $this->archivoModel->find($id);
        if (!$archivo) {
            return redirect()->back()->with('error', 'Archivo no encontrado');
        }

        $rutaCompleta = FCPATH . $archivo['ruta'];
        if (!file_exists($rutaCompleta)) {
            return redirect()->back()->with('error', 'Archivo físico no encontrado');
        }

        return $this->response->download($rutaCompleta, null)
                              ->setFileName($archivo['nombre_original']);
    }

    public function eliminarArchivo($id)
    {
        if (!$this->verificarPermiso('gestionar_evidencia')) {
            return redirect()->back()->with('error', 'No tienes permiso');
        }

        $archivo = $this->archivoModel->find($id);
        if (!$archivo) {
            return redirect()->back()->with('error', 'Archivo no encontrado');
        }

        $denuncia_id = $archivo['denuncia_id'];
        $this->archivoModel->eliminarArchivo($id);

        $this->denunciaLogModel->registrar(
            $denuncia_id,
            'eliminar_archivo',
            "Archivo eliminado: {$archivo['nombre_original']}"
        );

         $this->logModel->registrar(
            session()->get('usuario_id'),
            'eliminar_archivo',
            'usuarios',
            "Usuario desactivado: {$usuario['username']}"
        );

        return redirect()->back()->with('success', 'Archivo eliminado');
    }

    /**
 * Verifica si se puede asignar investigador (ficha completa)
 */
private function puedeAsignarInvestigador($denuncia_id)
{
    $fichaModel = new \App\Models\FichaAdmisibilidadModel();
    $ficha = $fichaModel->getPorDenuncia($denuncia_id);
    
    // Si no hay ficha, no se puede asignar
    if (!$ficha) {
        return false;
    }
    
    // Solo si la ficha está completada, descargada, firmada o aprobada
    return in_array($ficha['estado_ficha'], ['completada', 'descargada', 'firmada', 'aprobada']);
}

/**
 * Obtiene las fichas de un listado de denuncias (para el listado)
 */
private function getFichasPorDenuncias($denuncias)
{
    $fichaModel = new \App\Models\FichaAdmisibilidadModel();
    $fichas = [];
    
    foreach ($denuncias as $d) {
        $ficha = $fichaModel->getPorDenuncia($d['id']);
        if ($ficha) {
            $fichas[$d['id']] = $ficha;
        }
    }
    
    return $fichas;
}
}