<?php
namespace App\Models;

use CodeIgniter\Model;

class ConfiguracionModel extends Model
{
    protected $table = 'configuracion';
    protected $primaryKey = 'id';
    protected $allowedFields = ['clave', 'valor', 'descripcion'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getValor($clave, $default = null)
    {
        $result = $this->where('clave', $clave)->first();
        return $result ? $result['valor'] : $default;
    }

    public function setValor($clave, $valor, $descripcion = null)
    {
        $data = ['valor' => $valor];
        if ($descripcion !== null) {
            $data['descripcion'] = $descripcion;
        }
        
        $existing = $this->where('clave', $clave)->first();
        if ($existing) {
            return $this->update($existing['id'], $data);
        }
        return $this->insert(['clave' => $clave] + $data);
    }

    public function getConfiguraciones()
    {
        $result = $this->findAll();
        $config = [];
        foreach ($result as $row) {
            $config[$row['clave']] = $row['valor'];
        }
        return $config;
    }
    /**
 * Guarda un archivo de configuración (logos)
 */
public function guardarArchivoConfig($clave, $archivo)
{
    if (!$archivo || !$archivo->isValid() || $archivo->hasMoved()) {
        return false;
    }

    // Validar tamaño (500 KB máximo)
    if ($archivo->getSize() > 500 * 1024) {
        return false;
    }

    // Validar formato
    $extension = strtolower($archivo->getClientExtension());
    if (!in_array($extension, ['png', 'jpg', 'jpeg'])) {
        return false;
    }

    // Nombre único
    $nombreArchivo = $clave . '_' . time() . '.' . $extension;

    // Ruta
    $rutaRelativa = "uploads/config/";
    $rutaCompleta = FCPATH . $rutaRelativa;

    if (!is_dir($rutaCompleta)) {
        mkdir($rutaCompleta, 0755, true);
    }

    // Eliminar el logo anterior si existe
    $anterior = $this->getValor($clave);
    if ($anterior && file_exists(FCPATH . $anterior)) {
        unlink(FCPATH . $anterior);
    }

    // Mover archivo
    $archivo->move($rutaCompleta, $nombreArchivo);

    // Guardar ruta en BD
    return $this->setValor($clave, $rutaRelativa . $nombreArchivo);
}
}