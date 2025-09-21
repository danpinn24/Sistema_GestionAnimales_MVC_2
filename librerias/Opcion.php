<?php
class Opcion {
    private $nombre;
    private $accion;

    function __construct($nombre, $accion) {
        $this->nombre = $nombre;
        $this->accion = $accion;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function getAccion() {
        return $this->accion;
    }
}