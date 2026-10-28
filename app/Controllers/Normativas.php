<?php

namespace App\Controllers;

use App\Models\NormativaModel;
use App\Models\LogAuditoriaModel;
use App\Models\PermisoModel;

class Normativas extends BaseController
{
    protected $normativaModel;
    protected $logModel;
    protected $permisoModel;

    public function __construct()
    {
        $this->normativaModel = new NormativaModel();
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

    public function index()
    {
        if (!$this->verificarPermiso('gestionar_normativas')) {
            return redirect()->to('/dashboard')->with('error', 'No tienes permiso');
        }

        $data = [
            'title' => 'Catálogo de Normativas',
            'active_menu' => 'normativas',
            'normativas' => $this->normativaModel->orderBy('nombre', 'ASC')->findAll()
        ];

        return view('normativas/index', $data);
    }

    public function crear()
    {
        if (!$this->verificarPermiso('gestionar_normativas')) {
            return redirect()->to('/normativas')->with('error', 'No tienes permiso');
        }

        $data = [
            'title' => 'Nueva Normativa',
            'active_menu' => 'normativas'
        ];

        return view('normativas/crear', $data);
    }

public function guardar()
{
    if (!$this->verificarPermiso('gestionar_normativas')) {
        return redirect()->to('/normativas')->with('error', 'No tienes permiso');
    }

    $rules = [
        'nombre' => 'required|max_length[200]',
        'articulo' => 'required|max_length[200]'
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $db = \Config\Database::connect();
    
    $data = [
        'nombre' => $this->request->getPost('nombre'),
        'articulo' => $this->request->getPost('articulo'),
        'activo' => 1
    ];

    // ✅ USAR QUERY BUILDER DIRECTO
    $id = $db->table('fichas_normativas')->insert($data);
    $insertID = $db->insertID();

    if ($insertID) {
        $this->logModel->registrar(
            session()->get('usuario_id'),
            'crear_normativa',
            'normativas',
            "Normativa creada: {$data['nombre']} - {$data['articulo']}"
        );

        return redirect()->to('/normativas')->with('success', 'Normativa creada exitosamente');
    }

    return redirect()->back()->with('error', 'Error al crear la normativa');
}
    public function editar($id)
    {
        if (!$this->verificarPermiso('gestionar_normativas')) {
            return redirect()->to('/normativas')->with('error', 'No tienes permiso');
        }

        $normativa = $this->normativaModel->find($id);
        if (!$normativa) {
            return redirect()->to('/normativas')->with('error', 'Normativa no encontrada');
        }

        $data = [
            'title' => 'Editar Normativa',
            'active_menu' => 'normativas',
            'normativa' => $normativa
        ];

        return view('normativas/editar', $data);
    }

 public function actualizar($id)
{
    if (!$this->verificarPermiso('gestionar_normativas')) {
        return redirect()->to('/normativas')->with('error', 'No tienes permiso');
    }

    $rules = [
        'nombre' => 'required|max_length[200]',
        'articulo' => 'required|max_length[200]'
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $db = \Config\Database::connect();
    
    $data = [
        'nombre' => $this->request->getPost('nombre'),
        'articulo' => $this->request->getPost('articulo'),
        'activo' => $this->request->getPost('activo') ?? 0
    ];

    // ✅ USAR QUERY BUILDER DIRECTO
    $db->table('fichas_normativas')
       ->where('id', $id)
       ->update($data);

    $this->logModel->registrar(
        session()->get('usuario_id'),
        'editar_normativa',
        'normativas',
        "Normativa editada: {$data['nombre']} - {$data['articulo']}"
    );

    return redirect()->to('/normativas')->with('success', 'Normativa actualizada');
}

    public function toggleEstado($id)
{
    if (!$this->verificarPermiso('gestionar_normativas')) {
        return $this->response->setJSON(['success' => false, 'message' => 'No tienes permiso']);
    }

    $db = \Config\Database::connect();
    
    $normativa = $db->table('fichas_normativas')->where('id', $id)->get()->getRowArray();
    if (!$normativa) {
        return $this->response->setJSON(['success' => false, 'message' => 'Normativa no encontrada']);
    }

    $nuevoEstado = !$normativa['activo'];
    
    $db->table('fichas_normativas')
       ->where('id', $id)
       ->update(['activo' => $nuevoEstado]);

    $this->logModel->registrar(
        session()->get('usuario_id'),
        'cambiar_estado_normativa',
        'normativas',
        "Normativa {$normativa['nombre']} " . ($nuevoEstado ? 'activada' : 'desactivada')
    );

    return $this->response->setJSON([
        'success' => true,
        'activo' => $nuevoEstado,
        'message' => 'Estado actualizado'
    ]);
}
}