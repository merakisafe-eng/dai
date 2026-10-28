<?php
namespace App\Models;

use CodeIgniter\Model;

class FichaAdmisibilidadModel extends Model
{
    protected $table = 'denuncia_fichas';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'denuncia_id', 'estado_ficha', 'tipo_denuncia',
        'fecha_posible_infraccion', 'fecha_tramite', 'resultado_analisis',
        'detalle_denuncia', 'requisitos_json', 'tipo_infraccion',
        'analisis_informacion', 'conclusion_analisis',
        'resultado_admisibilidad',
        'firma_servidor_usuario_id', 'firma_servidor_fecha',
        'firma_jefe_usuario_id', 'firma_jefe_fecha',
        'completada', 'fecha_completada', 'created_by', 'updated_by', 
        'marca_agua_texto', 'marca_agua_activa'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // ============================================
    // LECTURA
    // ============================================

    /**
     * Obtiene la ficha de una denuncia
     */
    public function getPorDenuncia($denuncia_id)
    {
        $db = \Config\Database::connect();
        return $db->table('denuncia_fichas df')
                  ->select('df.*, 
                           u1.username as creador_username,
                           u1.nombre as creador_nombre,
                           u1.apellido as creador_apellido,
                           u2.username as firmante_servidor_username,
                           u2.nombre as firmante_servidor_nombre,
                           u2.apellido as firmante_servidor_apellido,
                           u3.username as firmante_jefe_username,
                           u3.nombre as firmante_jefe_nombre,
                           u3.apellido as firmante_jefe_apellido')
                  ->join('usuarios u1', 'u1.id = df.created_by')
                  ->join('usuarios u2', 'u2.id = df.firma_servidor_usuario_id', 'left')
                  ->join('usuarios u3', 'u3.id = df.firma_jefe_usuario_id', 'left')
                  ->where('df.denuncia_id', $denuncia_id)
                  ->get()
                  ->getRowArray();
    }

    /**
     * Obtiene una ficha con todos sus datos relacionados
     */
    public function getCompleta($ficha_id)
    {
        $ficha = $this->find($ficha_id);
        if (!$ficha) return null;

        // Agregar normativas
        $normativaModel = new NormativaModel();
        $ficha['normativas'] = $normativaModel->getDeFicha($ficha_id);

        // Agregar archivos
        $archivoModel = new FichaArchivoModel();
        $ficha['archivos'] = $archivoModel->getArchivosFicha($ficha_id);

        // Decodificar requisitos JSON
        if (!empty($ficha['requisitos_json'])) {
            $ficha['requisitos'] = json_decode($ficha['requisitos_json'], true);
        } else {
            $ficha['requisitos'] = [];
        }

        return $ficha;
    }

    // ============================================
    // CREACIÓN
    // ============================================

    /**
     * Crea una ficha nueva para una denuncia
     */
    public function crearParaDenuncia($denuncia_id, $datos = [])
    {
        // Verificar si ya existe
        $existente = $this->where('denuncia_id', $denuncia_id)->first();
        if ($existente) {
            return $existente['id'];
        }

        $data = array_merge([
            'denuncia_id' => $denuncia_id,
            'estado_ficha' => 'borrador',
            'tipo_denuncia' => 'denuncia_administrativa',
            'created_by' => session()->get('usuario_id')
        ], $datos);

        $this->insert($data);
        $ficha_id = $this->insertID();

        // Registrar en log
        $logModel = new FichaLogModel();
        $logModel->registrar($ficha_id, 'creacion', 'Ficha de admisibilidad creada');

        return $ficha_id;
    }

    // ============================================
    // ACTUALIZACIÓN
    // ============================================

    /**
     * Guarda un borrador (sin validar completitud)
     */
    public function guardarBorrador($ficha_id, $data)
    {
        $data['updated_by'] = session()->get('usuario_id');
        $data['estado_ficha'] = 'borrador';
        $data['completada'] = 0;
        
        // Convertir requisitos a JSON si vienen como array
        if (isset($data['requisitos']) && is_array($data['requisitos'])) {
            $data['requisitos_json'] = json_encode($data['requisitos']);
            unset($data['requisitos']);
        }
        
        $this->update($ficha_id, $data);
        
        // Registrar log
        $logModel = new FichaLogModel();
        $logModel->registrar($ficha_id, 'guardar_borrador', 'Borrador guardado');
        
        return true;
    }

    /**
     * Completa la ficha (valida que todo esté lleno)
     */
    public function completar($ficha_id, $data)
    {
        $data['updated_by'] = session()->get('usuario_id');
        $data['estado_ficha'] = 'completada';
        $data['completada'] = 1;
        $data['fecha_completada'] = date('Y-m-d H:i:s');
        
        if (isset($data['requisitos']) && is_array($data['requisitos'])) {
            $data['requisitos_json'] = json_encode($data['requisitos']);
            unset($data['requisitos']);
        }
        
        $this->update($ficha_id, $data);
        
        // Registrar log
        $logModel = new FichaLogModel();
        $logModel->registrar($ficha_id, 'completada', 'Ficha completada');
        
        return true;
    }

    /**
     * Marca la ficha como descargada
     */
    public function marcarDescargada($ficha_id)
    {
        $this->update($ficha_id, ['estado_ficha' => 'descargada']);
        
        $logModel = new FichaLogModel();
        $logModel->registrar($ficha_id, 'descargada', 'PDF descargado');
        
        return true;
    }

    /**
     * Marca la ficha como firmada (cuando se sube el PDF firmado)
     */
    public function marcarFirmada($ficha_id)
    {
        $this->update($ficha_id, ['estado_ficha' => 'firmada']);
        
        $logModel = new FichaLogModel();
        $logModel->registrar($ficha_id, 'firmada', 'PDF firmado subido');
        
        return true;
    }

    /**
     * Aprueba la ficha (firma del Jefe)
     */
    public function aprobar($ficha_id, $jefe_id)
    {
        $this->update($ficha_id, [
            'estado_ficha' => 'aprobada',
            'firma_jefe_usuario_id' => $jefe_id,
            'firma_jefe_fecha' => date('Y-m-d H:i:s')
        ]);
        
        $logModel = new FichaLogModel();
        $logModel->registrar($ficha_id, 'aprobada', 'Ficha aprobada por el Jefe');
        
        return true;
    }

    // ============================================
    // VALIDACIONES
    // ============================================

    /**
     * Verifica si una ficha está completa (todos los campos obligatorios)
     */
    public function estaCompleta($ficha_id)
    {
        $ficha = $this->find($ficha_id);
        if (!$ficha) return false;

        $errores = [];

        // Validar secciones obligatorias
        if (empty($ficha['tipo_denuncia'])) $errores[] = 'Tipo de denuncia';
        if (empty($ficha['detalle_denuncia'])) $errores[] = 'Detalle de la denuncia';
        if (empty($ficha['requisitos_json'])) $errores[] = 'Requisitos';
        if (empty($ficha['tipo_infraccion'])) $errores[] = 'Tipo de infracción';
        if (empty($ficha['analisis_informacion'])) $errores[] = 'Análisis de la información';
        if (empty($ficha['conclusion_analisis'])) $errores[] = 'Conclusión del análisis';
        if (empty($ficha['resultado_admisibilidad'])) $errores[] = 'Resultado de admisibilidad';

        return empty($errores);
    }

    /**
     * Obtiene los errores de completitud
     */
    public function getErroresCompletitud($ficha_id)
    {
        $ficha = $this->find($ficha_id);
        if (!$ficha) return ['Ficha no encontrada'];

        $errores = [];

        if (empty($ficha['detalle_denuncia'])) $errores[] = 'Falta el detalle de la denuncia';
        if (empty($ficha['requisitos_json'])) $errores[] = 'Faltan los requisitos';
        if (empty($ficha['tipo_infraccion'])) $errores[] = 'Falta el tipo de infracción';
        if (empty($ficha['analisis_informacion'])) $errores[] = 'Falta el análisis de la información';
        if (empty($ficha['conclusion_analisis'])) $errores[] = 'Falta la conclusión del análisis';
        if (empty($ficha['resultado_admisibilidad'])) $errores[] = 'Falta el resultado de admisibilidad';

        return $errores;
    }

    // ============================================
    // CONSULTAS
    // ============================================

    /**
     * Verifica si una denuncia tiene ficha
     */
    public function tieneFicha($denuncia_id)
    {
        return $this->where('denuncia_id', $denuncia_id)->countAllResults() > 0;
    }

    /**
     * Obtiene fichas por estado
     */
    public function getPorEstado($estado)
    {
        return $this->where('estado_ficha', $estado)->findAll();
    }
}