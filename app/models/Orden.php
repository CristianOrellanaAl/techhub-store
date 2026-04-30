<?php

require_once "Conexion.php";

class Orden
{
    private $conexion;

    public function __construct()
    {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    public function crearOrden($idUsuario)
    {
        try {
            $this->conexion->beginTransaction();

            $sqlCarrito = "SELECT c.id_producto, c.cantidad, p.precio
                           FROM carritos c
                           INNER JOIN productos p ON c.id_producto = p.id_producto
                           WHERE c.id_usuario = :id_usuario";

            $stmtCarrito = $this->conexion->prepare($sqlCarrito);
            $stmtCarrito->bindParam(":id_usuario", $idUsuario);
            $stmtCarrito->execute();

            $productos = $stmtCarrito->fetchAll(PDO::FETCH_ASSOC);

            if (count($productos) == 0) {
                return false;
            }

            $total = 0;

            foreach ($productos as $producto) {
                $total += $producto["cantidad"] * $producto["precio"];
            }

            $sqlOrden = "INSERT INTO ordenes (id_usuario, total)
                         VALUES (:id_usuario, :total)";

            $stmtOrden = $this->conexion->prepare($sqlOrden);
            $stmtOrden->bindParam(":id_usuario", $idUsuario);
            $stmtOrden->bindParam(":total", $total);
            $stmtOrden->execute();

            $idOrden = $this->conexion->lastInsertId();

            foreach ($productos as $producto) {
                $sqlDetalle = "INSERT INTO detalles_orden 
                               (id_orden, id_producto, cantidad, precio_unitario)
                               VALUES (:id_orden, :id_producto, :cantidad, :precio_unitario)";

                $stmtDetalle = $this->conexion->prepare($sqlDetalle);
                $stmtDetalle->bindParam(":id_orden", $idOrden);
                $stmtDetalle->bindParam(":id_producto", $producto["id_producto"]);
                $stmtDetalle->bindParam(":cantidad", $producto["cantidad"]);
                $stmtDetalle->bindParam(":precio_unitario", $producto["precio"]);
                $stmtDetalle->execute();
            }

            $this->conexion->commit();

            return true;

        } catch (PDOException $e) {
            $this->conexion->rollBack();
            return false;
        }
    }

    public function historialUsuario($idUsuario)
    {
        $sql = "SELECT * FROM ordenes 
                WHERE id_usuario = :id_usuario 
                ORDER BY fecha_orden DESC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":id_usuario", $idUsuario);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}