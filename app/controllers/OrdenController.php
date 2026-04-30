<?php

require_once __DIR__ . "/../models/Orden.php";

class OrdenController
{
    private $orden;

    public function __construct()
    {
        $this->orden = new Orden();
    }

    public function crearOrden($idUsuario)
    {
        return $this->orden->crearOrden($idUsuario);
    }

    public function historial($idUsuario)
    {
        return $this->orden->historialUsuario($idUsuario);
    }
}