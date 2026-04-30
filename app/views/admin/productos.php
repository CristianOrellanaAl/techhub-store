<?php
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
    header("Location: ../usuarios/login.php");
    exit;
}

require_once "../../controllers/ProductoController.php";

$controller = new ProductoController();
$productos = $controller->index();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Productos</title>
    <link rel="stylesheet" href="../../../public/css/estilos.css">
</head>
<body>

<header class="header">
    <h1>Panel de Administración</h1>
    <p>Gestión de productos</p>
    <a href="../../../index.php" class="link-header">Volver a la tienda</a>
</header>

<main class="contenedor">

    <h2>Listado de productos</h2>

    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?php echo $producto["id_producto"]; ?></td>
                    <td><?php echo $producto["nombre"]; ?></td>
                    <td><?php echo $producto["categoria"]; ?></td>
                    <td>$<?php echo number_format($producto["precio"], 0, ',', '.'); ?></td>
                    <td><?php echo $producto["stock"]; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</main>

</body>
</html>