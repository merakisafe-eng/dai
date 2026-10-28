<?php
// C:\xampp\htdocs\dai\app\Controllers\Fichas.php

namespace App\Controllers;

use App\Models\FichaAdmisibilidadModel;
use App\Models\FichaLogModel;
use App\Models\FichaArchivoModel;
use App\Models\NormativaModel;
use App\Models\DenunciaModel;
use App\Models\LogAuditoriaModel;
use App\Models\PermisoModel;
use App\Models\UsuarioModel;

class Fichas extends BaseController
{
    protected $fichaModel;
    protected $fichaLogModel;
    protected $archivoModel;
    protected $normativaModel;
    protected $denunciaModel;
    protected $logModel;
    protected $permisoModel;
    protected $usuarioModel;

    public function __construct()
    {
        $this->fichaModel = new FichaAdmisibilidadModel();
        $this->fichaLogModel = new FichaLogModel();
        $this->archivoModel = new FichaArchivoModel();
        $this->normativaModel = new NormativaModel();
        $this->denunciaModel = new DenunciaModel();
        $this->logModel = new LogAuditoriaModel();
        $this->permisoModel = new PermisoModel();
        $this->usuarioModel = new UsuarioModel();
        
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }
    }

    private function verificarPermiso($permiso)
    {
        return $this->permisoModel->usuarioTienePermiso(session()->get('usuario_id'), $permiso);
    }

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

    // ============================================
    // CREAR / EDITAR FICHA
    // ============================================

    /**
     * Abre el formulario de la ficha (crea si no existe)
     */
    public function formulario($denuncia_id)
    {
        if (!$this->verificarPermiso('llenar_ficha_admisibilidad')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso para llenar fichas');
        }

        // El investigador no puede llenar fichas
        if ($this->getRolUsuario() == 'investigador') {
            return redirect()->to('/denuncias')->with('error', 'Los investigadores no pueden llenar fichas');
        }

        $denuncia = $this->denunciaModel->getDenuncia($denuncia_id);
        if (!$denuncia) {
            return redirect()->to('/denuncias')->with('error', 'Denuncia no encontrada');
        }

        // Verificar si ya existe la ficha
        $ficha = $this->fichaModel->getPorDenuncia($denuncia_id);
        
        if (!$ficha) {
            // Crear nueva ficha
            $ficha_id = $this->fichaModel->crearParaDenuncia($denuncia_id);
            $ficha = $this->fichaModel->getPorDenuncia($denuncia_id);
            
            // Registrar en log
            $this->fichaLogModel->registrar($ficha_id, 'creacion', 'Ficha creada para denuncia ' . $denuncia['no_denuncia']);
        }

        // No permitir editar si ya está aprobada
        if ($ficha['estado_ficha'] == 'aprobada') {
            return redirect()->to('/fichas/ver/' . $ficha['id'])->with('error', 'La ficha ya está aprobada y no se puede editar');
        }

$data = [
    'title' => 'Ficha de Admisibilidad - ' . $denuncia['no_denuncia'],
    'active_menu' => 'denuncias',
    'denuncia' => $denuncia,
    'ficha' => $ficha,
    'normativas' => $this->normativaModel->getActivas(),
    'normativas_seleccionadas' => $this->normativaModel->getDeFicha($ficha['id']),
    'archivos' => $this->archivoModel->getArchivosFicha($ficha['id']),
    'rol' => $this->getRolUsuario(),
    'canales' => \App\Helpers\DenunciaHelper::getCanales(),
    'notificacion_label' => \App\Helpers\DenunciaHelper::getNotificacionLabel($denuncia['notificacion'])
];
 



        return view('fichas/formulario', $data);
    }

    // ============================================
    // GUARDAR BORRADOR
    // ============================================

    public function guardarBorrador($ficha_id)
    {
        if (!$this->verificarPermiso('llenar_ficha_admisibilidad')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        if ($this->getRolUsuario() == 'investigador') {
            return redirect()->to('/denuncias')->with('error', 'Los investigadores no pueden llenar fichas');
        }

        $ficha = $this->fichaModel->find($ficha_id);
        if (!$ficha) {
            return redirect()->to('/denuncias')->with('error', 'Ficha no encontrada');
        }

        // Preparar datos
        $data = $this->recogerDatosFormulario();
         
        // Convertir requisitos a JSON
        $data['requisitos_json'] = json_encode($this->recogerRequisitos());

        // Guardar borrador
        $this->fichaModel->guardarBorrador($ficha_id, $data);

        // Guardar normativas seleccionadas
        $normativas_ids = $this->request->getPost('normativas') ?? [];
        $this->normativaModel->guardarParaFicha($ficha_id, $normativas_ids);

        // Procesar archivos subidos
        $this->procesarArchivos($ficha_id);

        // Registrar log
        $this->fichaLogModel->registrar($ficha_id, 'guardar_borrador', 'Borrador guardado');

        return redirect()->to('/fichas/formulario/' . $ficha['denuncia_id'])
                         ->with('success', 'Borrador guardado correctamente');
    }

    // ============================================
    // COMPLETAR FICHA
    // ============================================

    public function completar($ficha_id)
    {
        if (!$this->verificarPermiso('llenar_ficha_admisibilidad')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        if ($this->getRolUsuario() == 'investigador') {
            return redirect()->to('/denuncias')->with('error', 'Los investigadores no pueden llenar fichas');
        }

        $ficha = $this->fichaModel->find($ficha_id);
        if (!$ficha) {
            return redirect()->to('/denuncias')->with('error', 'Ficha no encontrada');
        }

        // Recoger y guardar datos primero
        $data = $this->recogerDatosFormulario();
        $data['requisitos_json'] = json_encode($this->recogerRequisitos());

        // Validar que esté completa
        $this->fichaModel->guardarBorrador($ficha_id, $data);
        $errores = $this->fichaModel->getErroresCompletitud($ficha_id);

        if (!empty($errores)) {
            return redirect()->back()->withInput()->with('errors', $errores);
        }

        // Guardar normativas
        $normativas_ids = $this->request->getPost('normativas') ?? [];
        $this->normativaModel->guardarParaFicha($ficha_id, $normativas_ids);

        // Procesar archivos
        $this->procesarArchivos($ficha_id);

        // Marcar como completada
        $data['requisitos_json'] = json_encode($this->recogerRequisitos());
        $this->fichaModel->completar($ficha_id, $data);

        // ✅ NUEVO: Actualizar estado de la denuncia
        $denuncia = $this->denunciaModel->find($ficha['denuncia_id']);

        // Si el resultado es NO ADMISIBLE → rechazar
        if (isset($data['resultado_admisibilidad']) && $data['resultado_admisibilidad'] == 'no_admisible') {
            $this->denunciaModel->cambiarEstado(
                $ficha['denuncia_id'], 
                'rechazada', 
                'Ficha de admisibilidad: NO ADMISIBLE'
            );
            $this->fichaLogModel->registrar($ficha_id, 'rechazo', 'Denuncia rechazada automáticamente');
        }
        // Si es ADMISIBLE → asegurar estado "abierta" (para luego asignar)
        elseif (isset($data['resultado_admisibilidad']) && $data['resultado_admisibilidad'] == 'admisible') {
            $this->denunciaModel->cambiarEstado(
                $ficha['denuncia_id'], 
                'abierta', 
                'Ficha de admisibilidad completada: ADMISIBLE'
            );
            $this->fichaLogModel->registrar($ficha_id, 'aprobacion', 'Ficha completada, denuncia habilitada para asignación');
        }

        return redirect()->to('/fichas/ver/' . $ficha_id)->with('success', 'Ficha completada exitosamente');
        
        // Registrar en log
        $this->fichaLogModel->registrar($ficha_id, 'completada', 'Ficha completada por ' . session()->get('username'));

        // Verificar si el resultado es NO ADMISIBLE
        if (isset($data['resultado_admisibilidad']) && $data['resultado_admisibilidad'] == 'no_admisible') {
            // Cambiar estado de la denuncia a rechazada
            $this->denunciaModel->cambiarEstado(
                $ficha['denuncia_id'], 
                'rechazada', 
                'Ficha de admisibilidad: NO ADMISIBLE'
            );

            $this->fichaLogModel->registrar($ficha_id, 'rechazo', 'Denuncia rechazada automáticamente');
        }

        return redirect()->to('/fichas/ver/' . $ficha_id)->with('success', 'Ficha completada exitosamente');
    }

    // ============================================
    // VER FICHA
    // ============================================

    public function ver($ficha_id)
    {
        if (!$this->verificarPermiso('ver_ficha_admisibilidad')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        $ficha = $this->fichaModel->getCompleta($ficha_id);
        if (!$ficha) {
            return redirect()->to('/denuncias')->with('error', 'Ficha no encontrada');
        }

        $denuncia = $this->denunciaModel->getDenuncia($ficha['denuncia_id']);

$data = [
    'title' => 'Ficha de Admisibilidad - ' . ($denuncia['no_denuncia'] ?? ''),
    'active_menu' => 'denuncias',
    'ficha' => $ficha,
    'denuncia' => $denuncia,
    'log' => $this->fichaLogModel->getLogFicha($ficha_id),
    'rol' => $this->getRolUsuario(),
    'canales' => \App\Helpers\DenunciaHelper::getCanales(),
    'notificacion_label' => \App\Helpers\DenunciaHelper::getNotificacionLabel($denuncia['notificacion']),// NUEVO: Datos del creador y firmantes
    'creador' => $this->usuarioModel->find($ficha['created_by']),
    'firmante_servidor' => !empty($ficha['firma_servidor_usuario_id']) ? $this->usuarioModel->find($ficha['firma_servidor_usuario_id']) : null,
    'firmante_jefe' => !empty($ficha['firma_jefe_usuario_id']) ? $this->usuarioModel->find($ficha['firma_jefe_usuario_id']) : null
];

        return view('fichas/ver', $data);
    }

    // ============================================
    // FIRMAS
    // ============================================

    /**
     * El Jefe aprueba la ficha
     */
    public function aprobar($ficha_id)
    {
        if (!$this->verificarPermiso('aprobar_ficha_admisibilidad')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso para aprobar fichas');
        }

        if ($this->getRolUsuario() != 'jefe') {
            return redirect()->to('/denuncias')->with('error', 'Solo el Jefe puede aprobar fichas');
        }

        $ficha = $this->fichaModel->find($ficha_id);
        if (!$ficha) {
            return redirect()->to('/denuncias')->with('error', 'Ficha no encontrada');
        }

        if ($ficha['estado_ficha'] != 'firmada') {
            return redirect()->back()->with('error', 'La ficha debe estar firmada antes de aprobar');
        }

        $this->fichaModel->aprobar($ficha_id, session()->get('usuario_id'));

        $this->fichaLogModel->registrar($ficha_id, 'aprobada', 'Ficha aprobada por el Jefe');

        return redirect()->to('/fichas/ver/' . $ficha_id)->with('success', 'Ficha aprobada exitosamente');
    }

    // ============================================
    // SUBIR PDF FIRMADO
    // ============================================

    public function subirPdfFirmado($ficha_id)
    {
        if (!$this->verificarPermiso('subir_ficha_firmada')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        $archivo = $this->request->getFile('pdf_firmado');
        
        if (!$archivo || !$archivo->isValid()) {
            return redirect()->back()->with('error', 'Debes subir un archivo PDF válido');
        }

        // Validar extensión
        if ($archivo->getClientExtension() != 'pdf') {
            return redirect()->back()->with('error', 'Solo se permiten archivos PDF');
        }

        $resultado = $this->archivoModel->guardarArchivo($ficha_id, $archivo, 'pdf_firmado');

        if ($resultado) {
            // Marcar como firmada
            $this->fichaModel->marcarFirmada($ficha_id);

            $this->fichaLogModel->registrar($ficha_id, 'pdf_firmado_subido', 'PDF firmado subido');

            return redirect()->to('/fichas/ver/' . $ficha_id)->with('success', 'PDF firmado subido correctamente');
        }

        return redirect()->back()->with('error', 'Error al subir el PDF');
    }

    // ============================================
    // DESCARGAR ARCHIVO
    // ============================================

    public function descargarArchivo($archivo_id)
    {
        $archivo = $this->archivoModel->find($archivo_id);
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

    // ============================================
    // REVERTIR RECHAZO
    // ============================================

    public function revertirRechazo($denuncia_id)
    {
        if (!$this->verificarPermiso('revertir_rechazo')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        $rol = $this->getRolUsuario();
        if (!in_array($rol, ['jefe', 'supervisor', 'admin'])) {
            return redirect()->to('/denuncias')->with('error', 'Solo Jefe, Supervisor o Admin pueden revertir rechazos');
        }

        $justificacion = $this->request->getPost('justificacion');
        if (empty($justificacion)) {
            return redirect()->back()->with('error', 'La justificación es obligatoria');
        }

        $denuncia = $this->denunciaModel->find($denuncia_id);
        if (!$denuncia) {
            return redirect()->to('/denuncias')->with('error', 'Denuncia no encontrada');
        }

        if ($denuncia['estado'] != 'rechazada') {
            return redirect()->back()->with('error', 'Solo se pueden revertir denuncias rechazadas');
        }

        // Cambiar estado a abierta
        $this->denunciaModel->cambiarEstado($denuncia_id, 'abierta', 'Reversión de rechazo: ' . $justificacion);

        // Registrar en log de la ficha
        $ficha = $this->fichaModel->getPorDenuncia($denuncia_id);
        if ($ficha) {
            $this->fichaLogModel->registrar(
                $ficha['id'], 
                'reversion_rechazo', 
                "Rechazo revertido por " . session()->get('username') . ". Justificación: $justificacion"
            );
        }

        $this->logModel->registrar(
            session()->get('usuario_id'),
            'revertir_rechazo',
            'fichas',
            "Rechazo revertido para denuncia {$denuncia['no_denuncia']}. Justificación: $justificacion"
        );

        return redirect()->to('/denuncias/ver/' . $denuncia_id)->with('success', 'Rechazo revertido correctamente');
    }

    // ============================================
    // MÉTODOS PRIVADOS
    // ============================================

    /**
     * Recoge los datos del formulario de la ficha
     */
    private function recogerDatosFormulario()
    {
        return [
            'tipo_denuncia' => $this->request->getPost('tipo_denuncia'),
            'fecha_posible_infraccion' => $this->request->getPost('fecha_posible_infraccion') ?: null,
            'fecha_tramite' => $this->request->getPost('fecha_tramite') ?: null,
            'resultado_analisis' => $this->request->getPost('resultado_analisis') ?: null,
            'detalle_denuncia' => $this->request->getPost('detalle_denuncia'),
            'tipo_infraccion' => $this->request->getPost('tipo_infraccion') ?: null,
            'analisis_informacion' => $this->request->getPost('analisis_informacion'),
            'conclusion_analisis' => $this->request->getPost('conclusion_analisis'),
            'resultado_admisibilidad' => $this->request->getPost('resultado_admisibilidad') ?: null,
            'updated_by' => session()->get('usuario_id'),
            'marca_agua_texto' => $this->request->getPost('marca_agua_texto'),
            'marca_agua_activa' => $this->request->getPost('marca_agua_activa') ? 1 : 0
        ];
    }

    /**
     * Recoge los 7 requisitos del formulario
     */
    private function recogerRequisitos()
    {
        $requisitos = [];
        
        for ($i = 1; $i <= 7; $i++) {
            $requisitos['req_' . $i] = [
                'cumple' => $this->request->getPost('req_' . $i . '_cumple') ? true : false,
                'detalle' => $this->request->getPost('req_' . $i . '_detalle') ?? ''
            ];
        }

        // Sub-campos del ítem 1 (servidor)
        $requisitos['req_1']['servidor'] = [
            'nombre' => $this->request->getPost('req_1_nombre_servidor'),
            'cargo' => $this->request->getPost('req_1_cargo'),
            'jurisdiccion' => $this->request->getPost('req_1_jurisdiccion'),
            'departamento' => $this->request->getPost('req_1_departamento'),
            'unidad' => $this->request->getPost('req_1_unidad'),
            'tipo_vinculacion' => $this->request->getPost('req_1_tipo_vinculacion'),
            'fecha_ingreso_sri' => $this->request->getPost('req_1_fecha_ingreso_sri')
        ];

        // Sub-campos del ítem 6 (denunciante)
        $requisitos['req_6']['denunciante'] = [
            'nombre' => $this->request->getPost('req_6_nombre_denunciante'),
            'cedula' => $this->request->getPost('req_6_cedula'),
            'email' => $this->request->getPost('req_6_email'),
            'telefono' => $this->request->getPost('req_6_telefono'),
            'direccion' => $this->request->getPost('req_6_direccion')
        ];

        // Sub-campos del ítem 7
        $requisitos['req_7']['requerimiento'] = [
            'medio' => $this->request->getPost('req_7_medio'),
            'fecha_hora' => $this->request->getPost('req_7_fecha_hora'),
            'intentos' => $this->request->getPost('req_7_intentos'),
            'datos_adicionales' => $this->request->getPost('req_7_datos_adicionales')
        ];

        return $requisitos;
    }

    /**
     * Procesa los archivos subidos
     */
    private function procesarArchivos($ficha_id)
    {
        $archivos = $this->request->getFiles();
        
        if (!empty($archivos['evidencias'])) {
            $subidos = 0;
            foreach ($archivos['evidencias'] as $archivo) {
                if ($subidos >= 3) break;
                if ($archivo->isValid() && !$archivo->hasMoved()) {
                    $this->archivoModel->guardarArchivo($ficha_id, $archivo, 'evidencia');
                    $subidos++;
                }
            }
        }
    }
    /**
     * Generar pdf
     */

    public function generarPdf($ficha_id)
    {
        if (!$this->verificarPermiso('descargar_ficha_pdf')) {
            return redirect()->to('/denuncias')->with('error', 'No tienes permiso');
        }

        $ficha = $this->fichaModel->getCompleta($ficha_id);
        if (!$ficha) {
            return redirect()->to('/denuncias')->with('error', 'Ficha no encontrada');
        }

        $denuncia = $this->denunciaModel->getDenuncia($ficha['denuncia_id']);
        
        // ✅ Cargar configuración del PDF
        $configModel = new \App\Models\ConfiguracionModel();
        $pdfConfig = [
            'logo_header' => $configModel->getValor('pdf_logo_header', ''),
            'logo_footer' => $configModel->getValor('pdf_logo_footer', ''),
            'nombre_institucion' => $configModel->getValor('pdf_nombre_institucion', 'SRI'),
            'texto_header' => $configModel->getValor('pdf_texto_header', 'Informe de Admisibilidad'),
            //'texto_footer' => $configModel->getValor('pdf_texto_footer', 'Documento generado automáticamente'),
            'mostrar_numero_pagina' => $configModel->getValor('pdf_mostrar_numero_pagina', 1),
            'marca_agua_default' => $configModel->getValor('pdf_marca_agua_default', 'CONFIDENCIAL'),
            'marca_agua_activa' => $configModel->getValor('pdf_marca_agua_activa', 1)
        ];
        
        // ✅ Marca de agua específica de la ficha (o la default)
        $marcaAgua = !empty($ficha['marca_agua_texto']) ? $ficha['marca_agua_texto'] : $pdfConfig['marca_agua_default'];
        $marcaAguaActiva = isset($ficha['marca_agua_activa']) ? $ficha['marca_agua_activa'] : $pdfConfig['marca_agua_activa'];

        // Datos para la vista de impresión
        $data = [
            'ficha' => $ficha,
            'denuncia' => $denuncia,
            'canales' => \App\Helpers\DenunciaHelper::getCanales(),
            'notificacion_label' => \App\Helpers\DenunciaHelper::getNotificacionLabel($denuncia['notificacion']),
            'creador' => $this->usuarioModel->find($ficha['created_by']),
            'firmante_servidor' => !empty($ficha['firma_servidor_usuario_id']) ? $this->usuarioModel->find($ficha['firma_servidor_usuario_id']) : null,
            'firmante_jefe' => !empty($ficha['firma_jefe_usuario_id']) ? $this->usuarioModel->find($ficha['firma_jefe_usuario_id']) : null,
            'pdf_config' => $pdfConfig,
            'logo_header_base64' => $this->convertirImagenBase64($pdfConfig['logo_header']),
            'logo_footer_base64' => $this->convertirImagenBase64($pdfConfig['logo_footer']),
            'marca_agua' => $marcaAgua,
            'marca_agua_activa' => $marcaAguaActiva
        ];

        // Renderizar la vista como HTML
        $html = view('fichas/imprimir', $data);

        // Generar PDF con DomPDF
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        
        // ✅ Configurar opciones
        $dompdf->getOptions()->setIsRemoteEnabled(true);
        $dompdf->getOptions()->setIsHtml5ParserEnabled(true);
        
        $dompdf->render();
        // ✅ Obtener el canvas
        $canvas = $dompdf->getCanvas();
        $totalPaginas = $canvas->get_page_count();

        // ✅ Agregar número de página
        $canvas->page_text(500, 800, "Página {PAGE_NUM} de {PAGE_COUNT}", null, 9, [0,0,0]);
        // Marcar como descargada
        $this->fichaModel->marcarDescargada($ficha_id);
        
        // Descargar
        $dompdf->stream('ficha_admisibilidad_' . $denuncia['no_denuncia'] . '.pdf', ['Attachment' => true]);
        exit;
    }
    /**
 * Convierte una imagen a base64 para DomPDF
 */
    private function convertirImagenBase64($rutaRelativa)
    {
        if (empty($rutaRelativa)) {
            return '';
        }
        
        $rutaCompleta = FCPATH . $rutaRelativa;
        if (!file_exists($rutaCompleta)) {
            return '';
        }
        
        $tipo = pathinfo($rutaCompleta, PATHINFO_EXTENSION);
        $tipo = $tipo == 'png' ? 'png' : 'jpeg';
        
        $datos = file_get_contents($rutaCompleta);
        return 'data:image/' . $tipo . ';base64,' . base64_encode($datos);
    }
}