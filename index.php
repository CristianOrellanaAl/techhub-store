<?php
session_start();

require_once "app/controllers/ProductoController.php";
require_once "app/controllers/CarritoController.php";

$controller = new ProductoController();
$productos = $controller->index();

$totalCarrito = 0;

if (isset($_SESSION["id_usuario"])) {
    $carritoController = new CarritoController();
    $totalCarrito = $carritoController->contar($_SESSION["id_usuario"]);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TechHub Store</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>

<header class="header">
    <h1>TechHub Store</h1>
    <p>Tu tienda tecnológica online</p>
</header>

<main class="contenedor">
    <nav class="nav">
        <a href="index.php">Inicio</a>

        <?php if (isset($_SESSION["id_usuario"])): ?>
            <a href="app/views/carrito/index.php" class="carrito-link">
                Carrito <span class="badge-carrito"><?php echo $totalCarrito; ?></span>
            </a>
            
            <a href="logout.php">Cerrar sesión</a>
            <span>Hola, <?php echo $_SESSION["nombre"]; ?></span>
        <?php else: ?>
            <a href="app/views/usuarios/login.php">Login</a>
            <a href="app/views/usuarios/registro.php">Registro</a>
        <?php endif; ?>
    </nav>
    <section class="busqueda">
        <input type="text" id="buscar" placeholder="Buscar productos...">
    </section>

    <section id="lista-productos">
        <?php include "app/views/productos/index.php"; ?>
    </section>
</main>

<script src="public/js/ajax.js"></script>
</body>
</html>