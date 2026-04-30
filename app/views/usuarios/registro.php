<?php
session_start();
require_once "../../controllers/UsuarioController.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $controller = new UsuarioController();

    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $resultado = $controller->registrar($nombre, $email, $password);

    if ($resultado) {
        $mensaje = "Usuario registrado correctamente.";
    } else {
        $mensaje = "No se pudo registrar el usuario.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - TechHub Store</title>
    <link rel="stylesheet" href="../../../public/css/estilos.css">
</head>
<body>

<header class="header">
    <h1>Crear cuenta</h1>
</header>

<main class="formulario-contenedor">
    <form method="POST" class="formulario">
        <h2>Registro de usuario</h2>

        <input type="text" name="nombre" placeholder="Nombre completo" required>
        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <button type="submit">Registrarme</button>

        <p><?php echo $mensaje; ?></p>

        <a href="login.php">Ya tengo cuenta</a>
        <a href="../../../index.php">Volver al inicio</a>
    </form>
</main>

</body>
</html>