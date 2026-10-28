<?php
// C:\xampp\htdocs\dai\app\Models\DenunciaModel.php

namespace App\Models;

use CodeIgniter\Model;

class DenunciaModel extends Model
{
    protected $table = 'denuncias';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'no_denuncia', 'canal_ingreso', 'notificacion', 'no_tramite',
        'fecha_denuncia', 'texto_denuncia', 'denuncia_clara',
        'gestion_necesaria', 'fecha_solicitud', 'fecha_fin_completar',
        'informacion_solicitada', 'informacion_completa',
        'cumple_requisitos', 'no_admisible_motivo',
        'fecha_ingreso_cin', 'anio', 'mes', 'dia',
        'fecha_maxima_atencion', 'fecha_real_atencion', 'dias_atencion',
        'admisible', 'estado', 'usuario_id', 'investigador_id', 'activo'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // ============================================
    // LECTURA
    // ============================================

    public function getDenuncias($filtros = [], $usuario_id = null, $rol = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('denuncias d')
                      ->select('d.*, 
                               u.username as creador_username,
                               u.nombre as creador_nombre,
                               u.apellido as creador_apellido,
                               i.username as investigador_username,
                               i.nombre as investigador_nombre,
                               i.apellido as investigador_apellido')
                      ->join('usuarios u', 'u.id = d.usuario_id')
                      ->join('usuarios i', 'i.id = d.investigador_id', 'left')
                      ->where('d.activo', 1)
                      ->orderBy('d.id', 'DESC');

        // Filtro por rol
        if ($rol == 'usuario') {
            $builder->where('d.usuario_id', $usuario_id);
        } elseif ($rol == 'investigador') {
            $builder->where('d.investigador_id', $usuario_id);
        }

        // Filtros de búsqueda (RF-10.1)
        if (!empty($filtros['no_denuncia'])) {
            $builder->like('d.no_denuncia', $filtros['no_denuncia']);
        }
        if (!empty($filtros['fecha_desde'])) {
            $builder->where('d.fecha_denuncia >=', $filtros['fecha_desde']);
        }
        if (!empty($filtros['fecha_hasta'])) {
            $builder->where('d.fecha_denuncia <=', $filtros['fecha_hasta']);
        }
        if (isset($filtros['admisible']) && $filtros['admisible'] !== '') {
            $builder->where('d.admisible', $filtros['admisible']);
        }
        if (!empty($filtros['estado'])) {
            $builder->where('d.estado', $filtros['estado']);
        }

        return $builder->get()->getResultArray();
    }

    public function getDenuncia($id)
    {
        $db = \Config\Database::connect();
        return $db->table('denuncias d')
                  ->select('d.*, 
                           u.username as creador_username,
                           u.nombre as creador_nombre,
                           u.apellido as creador_apellido,
                           i.username as investigador_username,
                           i.nombre as investigador_nombre,
                           i.apellido as investigador_apellido')
                  ->join('usuarios u', 'u.id = d.usuario_id')
                  ->join('usuarios i', 'i.id = d.investigador_id', 'left')
                  ->where('d.id', $id)
                  ->where('d.activo', 1)
                  ->get()
                  ->getRowArray();
    }

    // ============================================
    // CREACIÓN
    // ============================================

    /**
     * Crea una denuncia completa aplicando toda la lógica del flujo
     */
    public function crearDenuncia($data)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Generar número de denuncia
        $secuenciaModel = new DenunciaSecuenciaModel();
        $no_denuncia = $secuenciaModel->generarNumero();

        // 2. Calcular admisibilidad automática
        $admisible = ($data['denuncia_clara'] == 1 && $data['cumple_requisitos'] == 1) ? 1 : 0;

        // 3. Preparar datos
        $denunciaData = [
            'no_denuncia' => $no_denuncia,
            'canal_ingreso' => $data['canal_ingreso'],
            'notificacion' => $data['notificacion'],
            'no_tramite' => $data['no_tramite'] ?? null,
            'fecha_denuncia' => $data['fecha_denuncia'],
            'texto_denuncia' => $data['texto_denuncia'],
            'denuncia_clara' => $data['denuncia_clara'],
            'gestion_necesaria' => $data['gestion_necesaria'] ?? null,
            'fecha_solicitud' => $data['fecha_solicitud'] ?? null,
            'fecha_fin_completar' => $data['fecha_fin_completar'] ?? null,
            'informacion_solicitada' => $data['informacion_solicitada'] ?? null,
            'informacion_completa' => $data['informacion_completa'] ?? null,
            'cumple_requisitos' => $data['cumple_requisitos'],
            'no_admisible_motivo' => $data['no_admisible_motivo'] ?? null,
            'fecha_ingreso_cin' => $data['fecha_ingreso_cin'] ?? null,
            'admisible' => $admisible,
            'estado' => 'abierta',
            'usuario_id' => session()->get('usuario_id'),
            'activo' => 1
        ];

        // 4. Calcular fechas automáticas si viene fecha_ingreso_cin
        if (!empty($denunciaData['fecha_ingreso_cin'])) {
            $fechas = $this->calcularFechasControl($denunciaData['fecha_ingreso_cin']);
            $denunciaData['anio'] = $fechas['anio'];
            $denunciaData['mes'] = $fechas['mes'];
            $denunciaData['dia'] = $fechas['dia'];
            $denunciaData['fecha_maxima_atencion'] = $fechas['fecha_maxima_atencion'];
        }

        // 5. Insertar
        $this->insert($denunciaData);
        $denuncia_id = $this->insertID();

        $db->transComplete();

        return [
            'id' => $denuncia_id,
            'no_denuncia' => $no_denuncia,
            'admisible' => $admisible
        ];
    }

    // ============================================
    // ACTUALIZACIÓN
    // ============================================

public function actualizarDenuncia($id, $data)
{
    $db = \Config\Database::connect();
    $db->transStart();

    // Recalcular admisibilidad
    $actual = $this->find($id);
    $denuncia_clara = $data['denuncia_clara'] ?? $actual['denuncia_clara'];
    $cumple_requisitos = $data['cumple_requisitos'] ?? $actual['cumple_requisitos'];
    $data['admisible'] = ($denuncia_clara == 1 && $cumple_requisitos == 1) ? 1 : 0;

    // Recalcular fechas si cambia fecha_ingreso_cin
    if (!empty($data['fecha_ingreso_cin'])) {
        $fechas = $this->calcularFechasControl($data['fecha_ingreso_cin']);
        //   ASIGNACIÓN DIRECTA, NO array_merge
        $data['anio'] = $fechas['anio'];
        $data['mes'] = $fechas['mes'];
        $data['dia'] = $fechas['dia'];
        $data['fecha_maxima_atencion'] = $fechas['fecha_maxima_atencion'];
    }

    //   USAR db->table() DIRECTAMENTE
    $db->table('denuncias')
       ->where('id', $id)
       ->update($data);

    $db->transComplete();
    return true;
}

    /**
     * Cambia el estado de una denuncia
     */
public function cambiarEstado($id, $nuevo_estado, $observacion = null)
{
    $db = \Config\Database::connect();
    $db->transStart();

    $denuncia = $this->find($id);
    $estado_anterior = $denuncia['estado'];

    //   USAR db->table() DIRECTAMENTE
    $db->table('denuncias')
       ->where('id', $id)
       ->update(['estado' => $nuevo_estado]);

    // Registrar en historial
    $historialModel = new DenunciaHistorialModel();
    $historialModel->registrarCambio($id, $estado_anterior, $nuevo_estado, $observacion);

    // Registrar en log
    $logModel = new DenunciaLogModel();
    $logModel->registrar($id, 'cambio_estado', 
        "Estado cambiado de '$estado_anterior' a '$nuevo_estado'", 
        'estado', $estado_anterior, $nuevo_estado);

    $db->transComplete();
    return true;
}

    /**
     * Asigna un investigador
     */
public function asignarInvestigador($id, $investigador_id)
{
    $db = \Config\Database::connect();
    $db->transStart();

    $denuncia = $this->find($id);
    $anterior = $denuncia['investigador_id'];

    //   USAR db->table() DIRECTAMENTE
    $db->table('denuncias')
       ->where('id', $id)
       ->update([
           'investigador_id' => $investigador_id,
           'estado' => 'asignada'
       ]);

    // Registrar historial de estado
    $historialModel = new DenunciaHistorialModel();
    $historialModel->registrarCambio($id, $denuncia['estado'], 'asignada', 
        "Asignada al investigador ID: $investigador_id");

    // Registrar log
    $logModel = new DenunciaLogModel();
    $logModel->registrar($id, 'asignacion', 
        "Asignada al investigador ID: $investigador_id", 
        'investigador_id', $anterior, $investigador_id);

    $db->transComplete();
    return true;
}

    // ============================================
    // LÓGICA DE FECHAS
    // ============================================

    /**
     * Calcula fechas automáticas del Paso 7
     */
    public function calcularFechasControl($fecha_ingreso_cin)
    {
        $fecha = new \DateTime($fecha_ingreso_cin);
        
        return [
            'anio' => (int) $fecha->format('Y'),
            'mes' => (int) $fecha->format('m'),
            'dia' => (int) $fecha->format('d'),
            'fecha_maxima_atencion' => $this->sumarDiasHabiles($fecha, 20)->format('Y-m-d')
        ];
    }

    /**
     * Suma días hábiles a una fecha (excluye sábados y domingos)
     */
    public function sumarDiasHabiles($fecha, $dias)
    {
        $fecha = clone $fecha;
        $contador = 0;
        
        while ($contador < $dias) {
            $fecha->modify('+1 day');
            $diaSemana = (int) $fecha->format('N'); // 1=Lunes, 7=Domingo
            if ($diaSemana < 6) { // Lunes a Viernes
                $contador++;
            }
        }
        
        return $fecha;
    }

    /**
     * Calcula los días de atención entre dos fechas
     */
    public function calcularDiasAtencion($fecha_inicio, $fecha_fin)
    {
        $inicio = new \DateTime($fecha_inicio);
        $fin = new \DateTime($fecha_fin);
        return $inicio->diff($fin)->days;
    }

    // ============================================
    // ESTADÍSTICAS
    // ============================================

    public function contarPorEstado($usuario_id = null, $rol = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('denuncias')
                    ->select('estado, COUNT(*) as total')
                    ->where('activo', 1)
                    ->groupBy('estado');
        
        // Filtrar por rol
        if ($rol == 'investigador' && $usuario_id) {
            $builder->where('investigador_id', $usuario_id);
        }
        if ($rol == 'usuario' && $usuario_id) {
            $builder->where('usuario_id', $usuario_id);
        }
        
        $result = $builder->get()->getResultArray();
        
        $counts = ['abierta' => 0, 'asignada' => 0, 'finalizada' => 0];
        foreach ($result as $row) {
            $counts[$row['estado']] = (int) $row['total'];
        }
        return $counts;
    }

    public function contarAdmisibles()
    {
        $db = \Config\Database::connect();
        return $db->table('denuncias')
                  ->select('admisible, COUNT(*) as total')
                  ->where('activo', 1)
                  ->groupBy('admisible')
                  ->get()
                  ->getResultArray();
    }
// ============================================
// DÍAS RESTANTES Y ALERTAS
// ============================================

/**
 * Calcula los días restantes para una denuncia
 * Positivo = días que quedan
 * 0 = vence hoy
 * Negativo = vencida
 */
public function calcularDiasRestantes($denuncia)
{
    if (empty($denuncia['fecha_maxima_atencion'])) {
        return null;
    }
    
    $hoy = new \DateTime(date('Y-m-d'));
    $fechaMax = new \DateTime($denuncia['fecha_maxima_atencion']);
    $diff = $hoy->diff($fechaMax);
    
    // Si la fecha máxima es futura, días positivos
    if ($fechaMax >= $hoy) {
        return $diff->days;
    } else {
        return -$diff->days;
    }
}

/**
 * Obtiene el estado de alerta de una denuncia
 * - vencida: ya pasó la fecha máxima
 * - por_vencer: quedan X días o menos
 * - en_plazo: quedan más de X días
 * - finalizada: ya está finalizada (no aplica alerta)
 */
public function getEstadoAlerta($denuncia, $diasPorVencer = 5)
{
    if ($denuncia['estado'] == 'finalizada') {
        return 'finalizada';
    }
    
    $dias = $this->calcularDiasRestantes($denuncia);
    
    if ($dias === null) {
        return 'sin_fecha';
    }
    
    if ($dias < 0) {
        return 'vencida';
    }
    
    if ($dias <= $diasPorVencer) {
        return 'por_vencer';
    }
    
    return 'en_plazo';
}

/**
 * Obtiene denuncias vencidas y por vencer
 */
public function getDenunciasConAlerta($diasPorVencer = 5, $usuario_id = null, $rol = null)
{
    $db = \Config\Database::connect();
    $fechaLimite = date('Y-m-d', strtotime("+$diasPorVencer days"));
    
    $sql = "SELECT d.*, 
                   u.nombre as creador_nombre, 
                   u.apellido as creador_apellido
            FROM denuncias d
            JOIN usuarios u ON u.id = d.usuario_id
            WHERE d.activo = 1
              AND d.estado != 'finalizada'
              AND d.fecha_maxima_atencion IS NOT NULL
              AND d.fecha_maxima_atencion <= ?";
    
    $params = [$fechaLimite];
    
    // Filtrar por rol
    if ($rol == 'investigador' && $usuario_id) {
        $sql .= " AND d.investigador_id = ?";
        $params[] = $usuario_id;
    }
    if ($rol == 'usuario' && $usuario_id) {
        $sql .= " AND d.usuario_id = ?";
        $params[] = $usuario_id;
    }
    
    $sql .= " ORDER BY d.fecha_maxima_atencion ASC";
    
    $query = $db->query($sql, $params);
    $denuncias = $query->getResultArray();
    
    // Clasificar
    $vencidas = [];
    $porVencer = [];
    
    foreach ($denuncias as $d) {
        $dias = $this->calcularDiasRestantes($d);
        $d['dias_restantes'] = $dias;
        
        if ($dias < 0) {
            $vencidas[] = $d;
        } else {
            $porVencer[] = $d;
        }
    }
    
    return [
        'vencidas' => $vencidas,
        'por_vencer' => $porVencer,
        'total' => count($vencidas) + count($porVencer)
    ];
}

}