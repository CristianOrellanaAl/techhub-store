<?php

require_once "../app/controllers/ProductoController.php";

$texto = "";

if (isset($_POST["texto"])) {
    $texto = $_POST["texto"];
}

$controller = new ProductoController();
$productos = $controller->buscar($texto);

foreach ($productos as $producto):
?>

<article class="card">
    <img src="public/img/<?php echo $producto['imagen']; ?>" alt="Producto">

    <h2><?php echo $producto['nombre']; ?></h2>

    <p><?php echo $producto['descripcion']; ?></p>

    <strong>
        $<?php echo number_format($producto['precio'], 0, ',', '.'); ?>
    </strong>

    <button class="btn-carrito" data-id="<?php echo $producto['id_producto']; ?>">
        Agregar al carrito
    </button>
</article>

<?php endforeach; ?>