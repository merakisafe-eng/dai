<?php

namespace App\Controllers;

use App\Models\ServidorModel;
use App\Models\LogAuditoriaModel;
use App\Models\PermisoModel;

class Servidores extends BaseController
{
    protected $servidorModel;
    protected $logModel;
    protected $permisoModel;

    public function __construct()
    {
        $this->servidorModel = new ServidorModel();
        $this->logModel = new LogAuditoriaModel();
        $this->permisoModel = new PermisoModel();
        
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }
    }

    private function verificarPermiso($permiso)
    {
        return $this->permisoModel->usuarioTienePermiso(session()->get('usuario_id'), $permiso);
    }

    // ============================================
    // LISTADO
    // ============================================

    public function index()
    {
        if (!$this->verificarPermiso('gestionar_servidores')) {
            return redirect()->to('/dashboard')->with('error', 'No tienes permiso');
        }

        $data = [
            'title' => 'Catálogo de Servidores',
            'active_menu' => 'servidores',
            'servidores' => $this->servidorModel->orderBy('nombre', 'ASC')->findAll()
        ];

        return view('servidores/index', $data);
    }

    // ============================================
    // CREAR
    // ============================================

    public function crear()
    {
        if (!$this->verificarPermiso('gestionar_servidores')) {
            return redirect()->to('/servidores')->with('error', 'No tienes permiso');
        }

        $data = [
            'title' => 'Nuevo Servidor',
            'active_menu' => 'servidores'
        ];

        return view('servidores/crear', $data);
    }

    public function guardar()
    {
        if (!$this->verificarPermiso('gestionar_servidores')) {
            return redirect()->to('/servidores')->with('error', 'No tienes permiso');
        }

        $rules = [
            'cedula' => 'required|max_length[20]|is_unique[servidores.cedula]',
            'nombre' => 'required|max_length[200]'
        ];

        $messages = [
            'cedula' => [
                'is_unique' => 'Ya existe un servidor con esta cédula.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'cedula' => $this->request->getPost('cedula'),
            'nombre' => $this->request->getPost('nombre'),
            'cargo' => $this->request->getPost('cargo'),
            'jurisdiccion' => $this->request->getPost('jurisdiccion'),
            'departamento' => $this->request->getPost('departamento'),
            'unidad' => $this->request->getPost('unidad'),
            'tipo_vinculacion' => $this->request->getPost('tipo_vinculacion'),
            'fecha_ingreso_sri' => $this->request->getPost('fecha_ingreso_sri') ?: null,
            'activo' => 1
        ];

        $id = $this->servidorModel->insert($data);

        if ($id) {
            $this->logModel->registrar(
                session()->get('usuario_id'),
                'crear_servidor',
                'servidores',
                "Servidor creado: {$data['nombre']} ({$data['cedula']})"
            );

            return redirect()->to('/servidores')->with('success', 'Servidor creado exitosamente');
        }

        return redirect()->back()->with('error', 'Error al crear el servidor');
    }

    // ============================================
    // EDITAR
    // ============================================

    public function editar($id)
    {
        if (!$this->verificarPermiso('gestionar_servidores')) {
            return redirect()->to('/servidores')->with('error', 'No tienes permiso');
        }

        $servidor = $this->servidorModel->find($id);
        if (!$servidor) {
            return redirect()->to('/servidores')->with('error', 'Servidor no encontrado');
        }

        $data = [
            'title' => 'Editar Servidor',
            'active_menu' => 'servidores',
            'servidor' => $servidor
        ];

        return view('servidores/editar', $data);
    }

    public function actualizar($id)
    {
        if (!$this->verificarPermiso('gestionar_servidores')) {
            return redirect()->to('/servidores')->with('error', 'No tienes permiso');
        }

        $servidor = $this->servidorModel->find($id);
        if (!$servidor) {
            return redirect()->to('/servidores')->with('error', 'Servidor no encontrado');
        }

        $rules = [
            'cedula' => "required|max_length[20]|is_unique[servidores.cedula,id,$id]",
            'nombre' => 'required|max_length[200]'
        ];

        $messages = [
            'cedula' => [
                'is_unique' => 'Ya existe otro servidor con esta cédula.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'cedula' => $this->request->getPost('cedula'),
            'nombre' => $this->request->getPost('nombre'),
            'cargo' => $this->request->getPost('cargo'),
            'jurisdiccion' => $this->request->getPost('jurisdiccion'),
            'departamento' => $this->request->getPost('departamento'),
            'unidad' => $this->request->getPost('unidad'),
            'tipo_vinculacion' => $this->request->getPost('tipo_vinculacion'),
            'fecha_ingreso_sri' => $this->request->getPost('fecha_ingreso_sri') ?: null,
            'activo' => $this->request->getPost('activo') ?? 0
        ];

        $this->servidorModel->update($id, $data);

        $this->logModel->registrar(
            session()->get('usuario_id'),
            'editar_servidor',
            'servidores',
            "Servidor editado: {$data['nombre']} ({$data['cedula']})"
        );

        return redirect()->to('/servidores')->with('success', 'Servidor actualizado');
    }

    // ============================================
    // ACTIVAR/DESACTIVAR
    // ============================================

    public function toggleEstado($id)
    {
        if (!$this->verificarPermiso('gestionar_servidores')) {
            return $this->response->setJSON(['success' => false, 'message' => 'No tienes permiso']);
        }

        $servidor = $this->servidorModel->find($id);
        if (!$servidor) {
            return $this->response->setJSON(['success' => false, 'message' => 'Servidor no encontrado']);
        }

        $nuevoEstado = !$servidor['activo'];
        $this->servidorModel->update($id, ['activo' => $nuevoEstado]);

        $this->logModel->registrar(
            session()->get('usuario_id'),
            'cambiar_estado_servidor',
            'servidores',
            "Servidor {$servidor['nombre']} " . ($nuevoEstado ? 'activado' : 'desactivado')
        );

        return $this->response->setJSON([
            'success' => true,
            'activo' => $nuevoEstado,
            'message' => 'Estado actualizado'
        ]);
    }

    // ============================================
    // IMPORTAR DESDE EXCEL
    // ============================================

    public function importar()
    {
        if (!$this->verificarPermiso('gestionar_servidores')) {
            return redirect()->to('/servidores')->with('error', 'No tienes permiso');
        }

        $data = [
            'title' => 'Importar Servidores desde Excel',
            'active_menu' => 'servidores'
        ];

        return view('servidores/importar', $data);
    }

    public function procesarImportacion()
    {
        if (!$this->verificarPermiso('gestionar_servidores')) {
            return redirect()->to('/servidores')->with('error', 'No tienes permiso');
        }

        $archivo = $this->request->getFile('archivo_excel');
        
        if (!$archivo || !$archivo->isValid()) {
            return redirect()->back()->with('error', 'Debes subir un archivo válido');
        }

        // Validar extensión
        $extension = $archivo->getClientExtension();
        if (!in_array($extension, ['xlsx', 'xls', 'csv'])) {
            return redirect()->back()->with('error', 'Solo se permiten archivos .xlsx, .xls o .csv');
        }

        try {
            // Cargar PhpSpreadsheet
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($archivo->getTempName());
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($archivo->getTempName());
            $worksheet = $spreadsheet->getActiveSheet();
            
            $datos = [];
            $header = null;
            
            foreach ($worksheet->getRowIterator() as $rowIndex => $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(false);
                
                $fila = [];
                foreach ($cellIterator as $cell) {
                    $fila[] = $cell->getValue();
                }
                
                // Primera fila = encabezados
                if ($rowIndex === 1) {
                    $header = array_map('strtolower', array_map('trim', $fila));
                    continue;
                }
                
                // Saltar filas vacías
                if (empty(array_filter($fila))) {
                    continue;
                }
                
                // Mapear datos según header
                $registro = [];
                foreach ($header as $colIndex => $colName) {
                    $registro[$colName] = $fila[$colIndex] ?? null;
                }
                
                $datos[] = $registro;
            }

            if (empty($datos)) {
                return redirect()->back()->with('error', 'El archivo no contiene datos');
            }

            $resultado = $this->servidorModel->importarDesdeArray($datos);

            $this->logModel->registrar(
                session()->get('usuario_id'),
                'importar_servidores',
                'servidores',
                "Importación: {$resultado['insertados']} insertados, {$resultado['actualizados']} actualizados"
            );

            // Guardar resultado en sesión para mostrarlo
            session()->setFlashdata('resultado_importacion', $resultado);

            return redirect()->to('/servidores')->with('success', 
                "Importación completada: {$resultado['insertados']} insertados, {$resultado['actualizados']} actualizados"
            );

        } catch (\Exception $e) {
            log_message('error', 'Error importación servidores: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al procesar el archivo: ' . $e->getMessage());
        }
    }

    // ============================================
    // BUSCAR (AUTOCOMPLETAR)
    // ============================================

    public function buscar()
    {
        $termino = $this->request->getGet('q');
        
        if (empty($termino) || strlen($termino) < 2) {
            return $this->response->setJSON([]);
        }

        $servidores = $this->servidorModel->buscarPorNombre($termino, 10);
        
        return $this->response->setJSON($servidores);
    }

    public function getDatos($id)
    {
        $servidor = $this->servidorModel->find($id);
        
        if (!$servidor) {
            return $this->response->setJSON(['success' => false]);
        }

        return $this->response->setJSON([
            'success' => true,
            'servidor' => $servidor
        ]);
    }
}