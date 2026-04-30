<?php
session_start();

require_once "../../controllers/ProductoController.php";

if (!isset($_GET["id"])) {
    header("Location: ../../../index.php");
    exit;
}

$idProducto = $_GET["id"];

$controller = new ProductoController();
$producto = $controller->detalle($idProducto);

if (!$producto) {
    header("Location: ../../../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $producto["nombre"]; ?> - TechHub Store</title>
    <link rel="stylesheet" href="../../../public/css/estilos.css">
</head>
<body>

<header class="header">
    <h1>Detalle del producto</h1>
    <a href="../../../index.php" class="link-header">Volver a la tienda</a>
</header>

<main class="contenedor">
    <section class="detalle-producto">
        <div class="detalle-imagen">
            <img src="../../../public/img/<?php echo $producto["imagen"]; ?>" alt="<?php echo $producto["nombre"]; ?>">
        </div>

        <div class="detalle-info">
            <h2><?php echo $producto["nombre"]; ?></h2>

            <p><?php echo $producto["descripcion"]; ?></p>

            <p><strong>Categoría:</strong> <?php echo $producto["categoria"]; ?></p>

            <p><strong>Stock disponible:</strong> <?php echo $producto["stock"]; ?></p>

            <h3>$<?php echo number_format($producto["precio"], 0, ',', '.'); ?></h3>

            <button class="btn-carrito" data-id="<?php echo $producto['id_producto']; ?>">
                Agregar al carrito
            </button>
        </div>
    </section>
</main>

<script src="../../../public/js/ajax.js"></script>
</body>
</html>