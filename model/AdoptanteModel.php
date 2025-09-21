<?php
require_once __DIR__ . '/../librerias/DB.php';
require_once __DIR__ . '/../entidad/Adoptante.php';

class AdoptanteModel {

    private $db;

    function __construct() {
        $this->db = DB::getInstance();
    }

    public function agregarAdoptante($nombre, $dni, $direccion, $telefono, $email, $requisitosCumplidos) {
        $adoptante = new Adoptante(null, $nombre, $dni, $direccion, $telefono, $email, $requisitosCumplidos);
        return $this->db->agregarAdoptante($adoptante);
    }

    public function buscarAdoptantePorId($id) {
        return $this->db->buscarAdoptantePorId($id);
    }
    
    public function getTodos() {
        return $this->db->getAdoptantes();
    }

    public function modificarAdoptantePorId($id, $nuevosDatos) {
        return $this->db->modificarAdoptantePorId($id, $nuevosDatos);
    }

    public function eliminarAdoptante($id) {
        return $this->db->eliminarAdoptante($id);
    }
}