<?php

require_once "Conexion.php";

class Usuario
{
    private $conexion;

    public function __construct()
    {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    public function registrar($nombre, $email, $password)
    {
        try {
            $sql = "INSERT INTO usuarios (nombre, email, password, rol)
                    VALUES (:nombre, :email, :password, 'cliente')";

            $stmt = $this->conexion->prepare($sql);

            $passwordSeguro = password_hash($password, PASSWORD_DEFAULT);

            $stmt->bindParam(":nombre", $nombre);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":password", $passwordSeguro);

            return $stmt->execute();

        } catch (PDOException $e) {
            return false;
        }
    }

    public function login($email, $password)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {
            if (password_verify($password, $usuario["password"]) || $password === $usuario["password"]) {
                return $usuario;
            }
        }

        return false;
    }
}