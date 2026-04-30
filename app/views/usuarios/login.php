<?php
session_start();
require_once "../../controllers/UsuarioController.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $controller = new UsuarioController();

    $email = $_POST["email"];
    $password = $_POST["password"];

    $usuario = $controller->login($email, $password);

    if ($usuario) {
        $_SESSION["id_usuario"] = $usuario["id_usuario"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["rol"] = $usuario["rol"];

        header("Location: ../../../index.php");
        exit;
    } else {
        $mensaje = "Correo o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - TechHub Store</title>
    <link rel="stylesheet" href="../../../public/css/estilos.css">
</head>
<body>

<header class="header">
    <h1>Iniciar sesión</h1>
</header>

<main class="formulario-contenedor">
    <form method="POST" class="formulario">
        <h2>Acceso de usuario</h2>

        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <button type="submit">Ingresar</button>

        <p><?php echo $mensaje; ?></p>

        <a href="registro.php">Crear cuenta</a>
        <a href="../../../index.php">Volver al inicio</a>
    </form>
</main>

</body>
</html>