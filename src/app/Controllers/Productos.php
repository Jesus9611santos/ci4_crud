<?php

namespace App\Controllers;

use App\Models\ProductoModel;

class Productos extends BaseController 
{
    private $productoModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->productoModel = new ProductoModel();
    }

    // 1. GET /productos -> Muestra la tabla con todos los productos
    public function index() 
    {
        $data['productos'] = $this->productoModel->findAll();
        return view('productos/index', $data);
    }

    // 2. GET /productos/crear -> SÓLO muestra el formulario en blanco
    public function crear() 
    {
        return view('productos/crear');
    }

    // 3. POST /productos/guardar -> SÓLO inserta el nuevo producto y redirecciona
    public function guardar() 
    {
        $this->productoModel->save([
            'nombre' => $this->request->getPost('nombre'),
            'precio' => $this->request->getPost('precio'),
            'stock'  => $this->request->getPost('stock')
        ]);
        
        return redirect()->to('productos');
    }

    // 4. GET /productos/editar/{id} -> SÓLO busca el producto y muestra el formulario lleno
    public function editar($id) 
    {
        $data['producto'] = $this->productoModel->find($id);
        return view('productos/editar', $data);
    }

    // 5. POST /productos/actualizar/{id} -> SÓLO procesa los cambios del formulario de edición
    public function actualizar($id) 
    {
        $this->productoModel->save([
            'id'     => $id, // Al incluir el ID, CodeIgniter sabe que es un UPDATE y no un INSERT
            'nombre' => $this->request->getPost('nombre'),
            'precio' => $this->request->getPost('precio'),
            'stock'  => $this->request->getPost('stock')
        ]);
        
        return redirect()->to('productos');
    }

    // 6. GET /productos/eliminar/{id} -> SÓLO borra el registro de la BD
    public function eliminar($id) 
    {
        $this->productoModel->delete($id);
        return redirect()->to('productos');
    }
}