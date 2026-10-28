<?php
// C:\xampp\htdocs\dai\app\Models\NormativaModel.php

namespace App\Models;

use CodeIgniter\Model;

class NormativaModel extends Model
{
    protected $table = 'fichas_normativas';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nombre', 'articulo', 'activo'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;  // CLAVE: la tabla no tiene updated_at

    /**
     * Obtiene normativas activas
     */
    public function getActivas()
    {
        return $this->where('activo', 1)->orderBy('nombre', 'ASC')->findAll();
    }

    /**
     * Obtiene normativas de una ficha
     */
    public function getDeFicha($ficha_id)
    {
        $db = \Config\Database::connect();
        return $db->table('fichas_normativas_seleccionadas fns')
                  ->select('fn.*')
                  ->join('fichas_normativas fn', 'fn.id = fns.normativa_id')
                  ->where('fns.ficha_id', $ficha_id)
                  ->get()
                  ->getResultArray();
    }

    /**
     * Guarda las normativas seleccionadas para una ficha
     */
    public function guardarParaFicha($ficha_id, $normativas_ids)
    {
        $db = \Config\Database::connect();
        
        // Eliminar las anteriores
        $db->table('fichas_normativas_seleccionadas')
           ->where('ficha_id', $ficha_id)
           ->delete();
        
        // Insertar las nuevas
        if (!empty($normativas_ids)) {
            foreach ($normativas_ids as $normativa_id) {
                $db->table('fichas_normativas_seleccionadas')->insert([
                    'ficha_id' => $ficha_id,
                    'normativa_id' => $normativa_id
                ]);
            }
        }
        
        return true;
    }
}