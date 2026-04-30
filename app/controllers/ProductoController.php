<?php

require_once __DIR__ . "/../models/Producto.php";

class ProductoController
{
    private $producto;

    public function __construct()
    {
        $this->producto = new Producto();
    }

    public function index()
    {
        return $this->producto->obtenerProductos();
    }

    public function buscar($texto)
    {
        return $this->producto->buscarProductos($texto);
    }
    
    public function detalle($idProducto)
    {
        return $this->producto->obtenerProductoPorId($idProducto);
    }
}