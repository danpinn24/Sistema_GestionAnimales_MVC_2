<?php
require_once __DIR__ . '/../librerias/DB.php';
require_once __DIR__ . '/../entidad/Adopcion.php';
require_once __DIR__ . '/../entidad/Animal.php';

class AdopcionModel {
    private $db;

    function __construct() {
        $this->db = DB::getInstance();
    }

    public function agregarAdopcion($idAnimal, $idAdoptante, $fechaAdopcion) {
        $adopcion = new Adopcion(null, $idAnimal, $idAdoptante, $fechaAdopcion);
        return $this->db->agregarAdopcion($adopcion);
    }

    public function buscarAdopcionPorId($id) {
        return $this->db->buscarAdopcionPorId($id);
    }

    public function getTodos() {
        return $this->db->getAdopciones();
    }
    
    public function modificarAdopcionPorId($id, $nuevosDatos) {
        return $this->db->modificarAdopcionPorId($id, $nuevosDatos);
    }

    public function eliminarAdopcion($id) {
        return $this->db->eliminarAdopcion($id);
    }
}