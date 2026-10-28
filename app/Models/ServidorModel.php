<?php

namespace App\Models;

use CodeIgniter\Model;

class ServidorModel extends Model
{
    protected $table = 'servidores';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'cedula', 'nombre', 'cargo', 'jurisdiccion', 'departamento',
        'unidad', 'tipo_vinculacion', 'fecha_ingreso_sri', 'activo'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Busca servidores por nombre (autocompletar)
     */
    public function buscarPorNombre($termino, $limit = 10)
    {
        return $this->like('nombre', $termino)
                    ->where('activo', 1)
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Obtiene un servidor por cédula
     */
    public function getPorCedula($cedula)
    {
        return $this->where('cedula', $cedula)->first();
    }

    /**
     * Importa servidores desde Excel (array)
     */
    public function importarDesdeArray($datos)
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        $insertados = 0;
        $actualizados = 0;
        $errores = [];
        
        foreach ($datos as $index => $fila) {
            // Validar campos mínimos
            if (empty($fila['cedula']) || empty($fila['nombre'])) {
                $errores[] = "Fila " . ($index + 2) . ": Cédula y Nombre son obligatorios";
                continue;
            }
            
            // Verificar si ya existe
            $existente = $this->where('cedula', $fila['cedula'])->first();
            
            $data = [
                'cedula' => $fila['cedula'],
                'nombre' => $fila['nombre'],
                'cargo' => $fila['cargo'] ?? null,
                'jurisdiccion' => $fila['jurisdiccion'] ?? null,
                'departamento' => $fila['departamento'] ?? null,
                'unidad' => $fila['unidad'] ?? null,
                'tipo_vinculacion' => $fila['tipo_vinculacion'] ?? null,
                'fecha_ingreso_sri' => !empty($fila['fecha_ingreso_sri']) ? $fila['fecha_ingreso_sri'] : null,
                'activo' => 1
            ];
            
            if ($existente) {
                // Actualizar
                $this->update($existente['id'], $data);
                $actualizados++;
            } else {
                // Insertar
                $this->insert($data);
                $insertados++;
            }
        }
        
        $db->transComplete();
        
        return [
            'insertados' => $insertados,
            'actualizados' => $actualizados,
            'errores' => $errores,
            'total' => count($datos)
        ];
    }

    /**
     * Obtiene todos los servidores activos
     */
    public function getActivos()
    {
        return $this->where('activo', 1)->orderBy('nombre', 'ASC')->findAll();
    }
}