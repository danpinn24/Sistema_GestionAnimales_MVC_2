<?php
class Adopcion {
    private $idAdopcion;
    private $idAnimal;
    private $idAdoptante;
    private $fechaAdopcion;

    public function __construct($idAdopcion, $idAnimal, $idAdoptante, $fechaAdopcion) {
        $this->idAdopcion = $idAdopcion;
        $this->idAnimal = $idAnimal;
        $this->idAdoptante = $idAdoptante;
        $this->fechaAdopcion = $fechaAdopcion;
    }

    // Getters
    public function getIdAdopcion() { return $this->idAdopcion; }
    public function getIdAnimal() { return $this->idAnimal; }
    public function getIdAdoptante() { return $this->idAdoptante; }
    public function getFechaAdopcion() { return $this->fechaAdopcion; }

    // Setters
    public function setIdAnimal($id) { $this->idAnimal = $id; }
    public function setIdAdoptante($id) { $this->idAdoptante = $id; }
    public function setFechaAdopcion($fecha) { $this->fechaAdopcion = $fecha; }

    public function __toString() {
        return "ID Adopción: {$this->idAdopcion} - Animal ID: {$this->idAnimal} - Adoptante ID: {$this->idAdoptante} - Fecha: {$this->fechaAdopcion}";
    }
}