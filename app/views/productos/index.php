<?php
require_once __DIR__ . "/../../controllers/ProductoController.php";

$controller = new ProductoController();
$productos = $controller->index();
?>

<section class="productos">
    <?php foreach ($productos as $producto): ?>
        <article class="card">
            <img src="public/img/<?php echo $producto['imagen']; ?>" alt="Producto">

            <h2><?php echo $producto['nombre']; ?></h2>

            <p><?php echo $producto['descripcion']; ?></p>

            <strong>
                $<?php echo number_format($producto['precio'], 0, ',', '.'); ?>
            </strong>

            <a href="app/views/productos/detalle.php?id=<?php echo $producto['id_producto']; ?>" class="boton-link">
                Ver detalle
            </a>

            <button class="btn-carrito" data-id="<?php echo $producto['id_producto']; ?>">
                Agregar al carrito
            </button>
        </article>
    <?php endforeach; ?>
</section>