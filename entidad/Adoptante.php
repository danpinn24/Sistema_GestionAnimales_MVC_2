<?php
class Adoptante {
    private $id;
    private $nombre;
    private $dni;
    private $direccion;
    private $telefono;
    private $email;
    private $requisitosCumplidos;

    public function __construct($id, $nombre, $dni, $direccion, $telefono, $email, $requisitosCumplidos) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->dni = $dni;
        $this->direccion = $direccion;
        $this->telefono = $telefono;
        $this->email = $email;
        $this->requisitosCumplidos = $requisitosCumplidos;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getDni() { return $this->dni; }
    public function getDireccion() { return $this->direccion; }
    public function getTelefono() { return $this->telefono; }
    public function getEmail() { return $this->email; }
    public function cumpleRequisitos() { return $this->requisitosCumplidos; }

    // Setters
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function setDni($dni) { $this->dni = $dni; }
    public function setDireccion($direccion) { $this->direccion = $direccion; }
    public function setTelefono($telefono) { $this->telefono = $telefono; }
    public function setEmail($email) { $this->email = $email; }
    public function setRequisitosCumplidos($valor) { $this->requisitosCumplidos = $valor; }

    public function __toString() {
        $requisitos = $this->requisitosCumplidos ? 'Sí' : 'No';
        return "ID: {$this->id}, Nombre: {$this->nombre}, DNI: {$this->dni}, Requisitos: {$requisitos}";
    }
}