<?php

require_once "Conexion.php";

class Producto
{
    private $conexion;

    public function __construct()
    {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    public function obtenerProductos()
    {
        $sql = "SELECT * FROM productos ORDER BY id_producto DESC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarProductos($texto)
    {
        $sql = "SELECT * FROM productos 
                WHERE nombre LIKE :texto 
                OR categoria LIKE :texto 
                ORDER BY id_producto DESC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(":texto", "%" . $texto . "%");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function obtenerProductoPorId($idProducto)
    {
        $sql = "SELECT * FROM productos WHERE id_producto = :id_producto";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":id_producto", $idProducto);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}