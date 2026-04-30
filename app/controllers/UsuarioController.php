<?php

require_once __DIR__ . "/../models/Usuario.php";

class UsuarioController
{
    private $usuario;

    public function __construct()
    {
        $this->usuario = new Usuario();
    }

    public function registrar($nombre, $email, $password)
    {
        if (empty($nombre) || empty($email) || empty($password)) {
            return false;
        }

        return $this->usuario->registrar($nombre, $email, $password);
    }

    public function login($email, $password)
    {
        if (empty($email) || empty($password)) {
            return false;
        }

        return $this->usuario->login($email, $password);
    }
}