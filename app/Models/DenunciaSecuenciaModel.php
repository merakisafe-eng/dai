<?php
// C:\xampp\htdocs\dai\app\Models\DenunciaSecuenciaModel.php

namespace App\Models;

use CodeIgniter\Model;

class DenunciaSecuenciaModel extends Model
{
    protected $table = 'denuncia_secuencia';
    protected $primaryKey = 'id';
    protected $allowedFields = ['anio', 'ultimo_numero'];
    protected $useTimestamps = true;
    protected $createdField = false;
    protected $updatedField = 'updated_at';

    /**
     * Genera el siguiente número de denuncia
     * Formato: DADM-AÑO-XXXX
     */
    public function generarNumero()
{
    $db = \Config\Database::connect();
    $anio = (int) date('Y');
    
    $db->transStart();
    
    // Buscar secuencia del año
    $secuencia = $db->query(
        "SELECT * FROM denuncia_secuencia WHERE anio = ?",
        [$anio]
    )->getRowArray();
    
    if (!$secuencia) {
        // Insertar nueva secuencia
        $db->query(
            "INSERT INTO denuncia_secuencia (anio, ultimo_numero) VALUES (?, ?)",
            [$anio, 1]
        );
        $nuevoNumero = 1;
    } else {
        $nuevoNumero = (int) $secuencia['ultimo_numero'] + 1;
        
        // Actualizar secuencia
        $db->query(
            "UPDATE denuncia_secuencia SET ultimo_numero = ? WHERE anio = ?",
            [$nuevoNumero, $anio]
        );
    }
    
    $db->transComplete();
    
    // Formato: DADM-2026-0001
    return 'DADM-' . $anio . '-' . str_pad($nuevoNumero, 4, '0', STR_PAD_LEFT);
}
    /**
     * Obtiene el último número generado en un año
     */
    public function obtenerUltimoNumero($anio = null)
    {
        $anio = $anio ?? (int) date('Y');
        $secuencia = $this->where('anio', $anio)->first();
        return $secuencia ? (int) $secuencia['ultimo_numero'] : 0;
    }
}