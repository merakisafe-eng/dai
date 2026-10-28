<?php

namespace App\Models;

use CodeIgniter\Model;

class FichaArchivoModel extends Model
{
    protected $table = 'fichas_archivos';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'ficha_id', 'tipo', 'nombre_original', 'nombre_archivo',
        'ruta', 'tamano', 'subido_por'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;

    /**
     * Guarda un archivo (PDF generado o firmado)
     */
    public function guardarArchivo($ficha_id, $archivo, $tipo)
    {
        if (!$archivo || !$archivo->isValid() || $archivo->hasMoved()) {
            return false;
        }

        // Validar tamaño (máx 10 MB para PDFs)
        if ($archivo->getSize() > 10 * 1024 * 1024) {
            return false;
        }

        // Generar nombre único
        $nombreOriginal = $archivo->getClientName();
        $extension = $archivo->getClientExtension();
        $nombreArchivo = uniqid('ficha_' . $tipo . '_') . '.' . $extension;

        // Ruta: public/uploads/fichas/
        $rutaRelativa = "uploads/fichas/";
        $rutaCompleta = FCPATH . $rutaRelativa;

        // Crear carpeta si no existe
        if (!is_dir($rutaCompleta)) {
            mkdir($rutaCompleta, 0755, true);
        }

        // Mover archivo
        $archivo->move($rutaCompleta, $nombreArchivo);

        // Guardar en BD
        return $this->insert([
            'ficha_id' => $ficha_id,
            'tipo' => $tipo,
            'nombre_original' => $nombreOriginal,
            'nombre_archivo' => $nombreArchivo,
            'ruta' => $rutaRelativa . $nombreArchivo,
            'tamano' => $archivo->getSize(),
            'subido_por' => session()->get('usuario_id')
        ]);
    }

    /**
     * Obtiene archivos de una ficha
     */
    public function getArchivosFicha($ficha_id, $tipo = null)
    {
        $builder = $this->where('ficha_id', $ficha_id);
        if ($tipo) {
            $builder->where('tipo', $tipo);
        }
        return $builder->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Obtiene el último PDF firmado
     */
    public function getUltimoPdfFirmado($ficha_id)
    {
        return $this->where('ficha_id', $ficha_id)
                    ->where('tipo', 'pdf_firmado')
                    ->orderBy('created_at', 'DESC')
                    ->first();
    }

    /**
     * Elimina un archivo (físico y BD)
     */
    public function eliminarArchivo($id)
    {
        $archivo = $this->find($id);
        if (!$archivo) return false;

        // Eliminar archivo físico
        $rutaCompleta = FCPATH . $archivo['ruta'];
        if (file_exists($rutaCompleta)) {
            unlink($rutaCompleta);
        }

        return $this->delete($id);
    }
}