<?php

require_once __DIR__ . "/../models/Carrito.php";

class CarritoController
{
    private $carrito;

    public function __construct()
    {
        $this->carrito = new Carrito();
    }

    public function agregar($idUsuario, $idProducto, $cantidad = 1)
    {
        return $this->carrito->agregarProducto($idUsuario, $idProducto, $cantidad);
    }

    public function listar($idUsuario)
    {
        return $this->carrito->obtenerCarrito($idUsuario);
    }

    public function vaciar($idUsuario)
    {
        return $this->carrito->vaciarCarrito($idUsuario);
    }

    public function eliminar($idUsuario, $idProducto)
    {
        return $this->carrito->eliminarProducto($idUsuario, $idProducto);
    }
    
    public function actualizarCantidad($idUsuario, $idProducto, $accion)
    {
        return $this->carrito->actualizarCantidad($idUsuario, $idProducto, $accion);
    }
    
    public function contar($idUsuario)
    {
        return $this->carrito->contarProductos($idUsuario);
    }
}