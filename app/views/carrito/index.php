<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuarios/login.php");
    exit;
}

require_once "../../controllers/CarritoController.php";
require_once "../../controllers/OrdenController.php";

$carritoController = new CarritoController();
$ordenController = new OrdenController();

$idUsuario = $_SESSION["id_usuario"];

if (isset($_POST["comprar"])) {
    $ordenController->crearOrden($idUsuario);
    $carritoController->vaciar($idUsuario);
    header("Location: index.php?compra=ok");
    exit;
}
if (isset($_POST["eliminar"])) {
    $idProducto = $_POST["id_producto"];
    $carritoController->eliminar($idUsuario, $idProducto);
    header("Location: index.php?eliminado=ok");
    exit;
}

if (isset($_POST["actualizar_cantidad"])) {
    $idProducto = $_POST["id_producto"];
    $accion = $_POST["accion"];

    $carritoController->actualizarCantidad($idUsuario, $idProducto, $accion);

    header("Location: index.php");
    exit;
}

$productos = $carritoController->listar($idUsuario);

$total = 0;
foreach ($productos as $producto) {
    $total += $producto["subtotal"];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito - TechHub Store</title>
    <link rel="stylesheet" href="../../../public/css/estilos.css">
</head>
<body>

<header class="header">
    <h1>Mi carrito</h1>
    <a href="../../../index.php" class="link-header">Volver a la tienda</a>
</header>

<main class="contenedor">

    <?php if (isset($_GET["compra"])): ?>
        <p class="mensaje-ok">Compra realizada correctamente.</p>
    <?php endif; ?>

    <?php if (isset($_GET["eliminado"])): ?>
        <p class="mensaje-ok">Producto eliminado del carrito.</p>
    <?php endif; ?>

    <?php if (count($productos) > 0): ?>

        <table class="tabla">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Acción</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($productos as $producto): ?>
                    <tr>
                        <td><?php echo $producto["nombre"]; ?></td>
                        <td>$<?php echo number_format($producto["precio"], 0, ',', '.'); ?></td>
                        <td>
                            <form method="POST" class="form-cantidad">
                                <input type="hidden" name="id_producto" value="<?php echo $producto["id_producto"]; ?>">
                                <input type="hidden" name="accion" value="restar">
                                <button type="submit" name="actualizar_cantidad" class="btn-cantidad">-</button>
                            </form>

                            <span class="cantidad-numero">
                                <?php echo $producto["cantidad"]; ?>
                            </span>

                            <form method="POST" class="form-cantidad">
                                <input type="hidden" name="id_producto" value="<?php echo $producto["id_producto"]; ?>">
                                <input type="hidden" name="accion" value="sumar">
                                <button type="submit" name="actualizar_cantidad" class="btn-cantidad">+</button>
                            </form>
                        </td>
                        <td>$<?php echo number_format($producto["subtotal"], 0, ',', '.'); ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('¿Deseas eliminar este producto del carrito?');">
                                <input type="hidden" name="id_producto" value="<?php echo $producto["id_producto"]; ?>">
                                <button type="submit" name="eliminar" class="boton-eliminar">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Total: $<?php echo number_format($total, 0, ',', '.'); ?></h2>

        <form method="POST">
            <button type="submit" name="comprar" class="boton">Finalizar compra</button>
        </form>

    <?php else: ?>

        <p>Tu carrito está vacío.</p>

    <?php endif; ?>

</main>

</body>
</html>