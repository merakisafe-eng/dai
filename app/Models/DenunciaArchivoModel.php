<?php
// C:\xampp\htdocs\dai\app\Models\DenunciaArchivoModel.php

namespace App\Models;

use CodeIgniter\Model;

class DenunciaArchivoModel extends Model
{
    protected $table = 'denuncia_archivos';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'denuncia_id', 'tipo_evidencia', 'nombre_original', 'nombre_archivo',
        'ruta', 'tipo_mime', 'tamano', 'usuario_id'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;

    /**
     * Procesa y guarda un archivo subido
     * Retorna el ID del archivo o false si hay error
     */
    public function guardarArchivo($denuncia_id, $archivo, $tipo_evidencia = 'otro')
    {
        if (!$archivo || !$archivo->isValid() || $archivo->hasMoved()) {
            return false;
        }

        // Validar tamaño (2 MB máximo)
        if ($archivo->getSize() > 2 * 1024 * 1024) {
            return false;
        }

        // Generar nombre único
        $nombreOriginal = $archivo->getClientName();
        $extension = $archivo->getClientExtension();
        $nombreArchivo = uniqid('den_') . '.' . $extension;

        // Ruta: public/uploads/denuncias/AÑO/XXXX/
        $anio = date('Y');
        $denuncia = (new DenunciaModel())->find($denuncia_id);
        $numero = $denuncia ? str_pad(explode('-', $denuncia['no_denuncia'])[2] ?? '0', 4, '0', STR_PAD_LEFT) : '0';
        
        $rutaRelativa = "uploads/denuncias/{$anio}/{$numero}/";
        $rutaCompleta = FCPATH . $rutaRelativa;

        // Crear carpeta si no existe
        if (!is_dir($rutaCompleta)) {
            mkdir($rutaCompleta, 0755, true);
        }

        // Mover archivo
        $archivo->move($rutaCompleta, $nombreArchivo);

        // Guardar en BD
        return $this->insert([
            'denuncia_id' => $denuncia_id,
            'tipo_evidencia' => $tipo_evidencia,
            'nombre_original' => $nombreOriginal,
            'nombre_archivo' => $nombreArchivo,
            'ruta' => $rutaRelativa . $nombreArchivo,
            'tipo_mime' => $archivo->getClientMimeType(),
            'tamano' => $archivo->getSize(),
            'usuario_id' => session()->get('usuario_id')
        ]);
    }

    /**
     * Obtiene archivos de una denuncia
     */
    public function getArchivosDenuncia($denuncia_id, $tipo = null)
    {
        $builder = $this->where('denuncia_id', $denuncia_id);
        if ($tipo) {
            $builder->where('tipo_evidencia', $tipo);
        }
        return $builder->findAll();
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

    /**
     * Cuenta archivos por tipo
     */
    public function contarPorTipo($denuncia_id, $tipo)
    {
        return $this->where('denuncia_id', $denuncia_id)
                    ->where('tipo_evidencia', $tipo)
                    ->countAllResults();
    }
}