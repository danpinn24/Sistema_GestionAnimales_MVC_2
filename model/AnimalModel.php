<?php
require_once __DIR__ . '/../librerias/DB.php';
require_once __DIR__ . '/../entidad/Animal.php';

class AnimalModel {

    private $db;

    function __construct() {
        $this->db = DB::getInstance();
    }

    public function agregarAnimal($datos) {
        $animal = new Animal(null,    
            $datos['nombre'],
            $datos['especie'],
            $datos['raza'],
            $datos['edad'],
            $datos['sexo'],
            $datos['caracteristicas'],
            $datos['fechaIngreso'],
            $datos['estado']);
        return $this->db->agregarAnimal($animal);
    }

    public function buscarAnimalPorId($id) {
        return $this->db->buscarAnimalPorId($id);
    }
    
    public function getTodos() {
        return $this->db->getAnimales();
    }
    
    public function modificarAnimalPorId($id, $nuevosDatos) {
        return $this->db->modificarAnimalPorId($id, $nuevosDatos);
    }
    
    public function eliminarAnimal($id) {
        return $this->db->eliminarAnimal($id);
    }
}