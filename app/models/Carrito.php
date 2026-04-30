<?php

require_once "Conexion.php";

class Carrito
{
    private $conexion;

    public function __construct()
    {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    public function agregarProducto($idUsuario, $idProducto, $cantidad)
    {
        $sqlBuscar = "SELECT * FROM carritos 
                      WHERE id_usuario = :id_usuario 
                      AND id_producto = :id_producto";

        $stmtBuscar = $this->conexion->prepare($sqlBuscar);
        $stmtBuscar->bindParam(":id_usuario", $idUsuario);
        $stmtBuscar->bindParam(":id_producto", $idProducto);
        $stmtBuscar->execute();

        $producto = $stmtBuscar->fetch(PDO::FETCH_ASSOC);

        if ($producto) {
            $sql = "UPDATE carritos 
                    SET cantidad = cantidad + :cantidad 
                    WHERE id_usuario = :id_usuario 
                    AND id_producto = :id_producto";
        } else {
            $sql = "INSERT INTO carritos (id_usuario, id_producto, cantidad) 
                    VALUES (:id_usuario, :id_producto, :cantidad)";
        }

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":id_usuario", $idUsuario);
        $stmt->bindParam(":id_producto", $idProducto);
        $stmt->bindParam(":cantidad", $cantidad);

        return $stmt->execute();
    }

    public function obtenerCarrito($idUsuario)
    {
        $sql = "SELECT c.id_carrito, c.cantidad, p.nombre, p.precio, p.imagen,
                       p.id_producto, (c.cantidad * p.precio) AS subtotal
                FROM carritos c
                INNER JOIN productos p ON c.id_producto = p.id_producto
                WHERE c.id_usuario = :id_usuario";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":id_usuario", $idUsuario);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function vaciarCarrito($idUsuario)
    {
        $sql = "DELETE FROM carritos WHERE id_usuario = :id_usuario";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":id_usuario", $idUsuario);

        return $stmt->execute();
    }

    public function eliminarProducto($idUsuario, $idProducto)
    {
        $sql = "DELETE FROM carritos 
                WHERE id_usuario = :id_usuario 
                AND id_producto = :id_producto";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":id_usuario", $idUsuario);
        $stmt->bindParam(":id_producto", $idProducto);

        return $stmt->execute();
    }   

    public function actualizarCantidad($idUsuario, $idProducto, $accion)
    {
        // Primero obtenemos la cantidad actual
        $sqlBuscar = "SELECT cantidad FROM carritos 
                    WHERE id_usuario = :id_usuario 
                    AND id_producto = :id_producto";

        $stmtBuscar = $this->conexion->prepare($sqlBuscar);
        $stmtBuscar->bindParam(":id_usuario", $idUsuario);
        $stmtBuscar->bindParam(":id_producto", $idProducto);
        $stmtBuscar->execute();

        $producto = $stmtBuscar->fetch(PDO::FETCH_ASSOC);

        if (!$producto) {
            return false;
        }

        $cantidadActual = $producto["cantidad"];

        if ($accion === "sumar") {
            $nuevaCantidad = $cantidadActual + 1;
        } elseif ($accion === "restar") {
            $nuevaCantidad = $cantidadActual - 1;
        } else {
            return false;
        }

        // Si la cantidad queda en 0, eliminamos el producto del carrito
        if ($nuevaCantidad <= 0) {
            return $this->eliminarProducto($idUsuario, $idProducto);
        }

        $sql = "UPDATE carritos 
                SET cantidad = :cantidad 
                WHERE id_usuario = :id_usuario 
                AND id_producto = :id_producto";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":cantidad", $nuevaCantidad);
        $stmt->bindParam(":id_usuario", $idUsuario);
        $stmt->bindParam(":id_producto", $idProducto);

        return $stmt->execute();
    }

    public function contarProductos($idUsuario)
    {
        $sql = "SELECT SUM(cantidad) AS total_productos 
                FROM carritos 
                WHERE id_usuario = :id_usuario";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":id_usuario", $idUsuario);
        $stmt->execute();

        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($resultado["total_productos"] == null) {
            return 0;
        }

        return $resultado["total_productos"];
    }
}