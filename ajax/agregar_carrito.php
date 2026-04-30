<?php
session_start();

require_once "../app/controllers/CarritoController.php";

if (!isset($_SESSION["id_usuario"])) {
    echo "login";
    exit;
}

if (isset($_POST["id_producto"])) {
    $idUsuario = $_SESSION["id_usuario"];
    $idProducto = $_POST["id_producto"];

    $controller = new CarritoController();
    $resultado = $controller->agregar($idUsuario, $idProducto, 1);

    if ($resultado) {
        echo "ok";
    } else {
        echo "error";
    }
}