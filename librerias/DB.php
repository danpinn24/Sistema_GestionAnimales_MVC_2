<?php
require_once(__DIR__ . '/../entidad/Animal.php');
require_once(__DIR__ . '/../entidad/Adoptante.php');
require_once(__DIR__ . '/../entidad/Adopcion.php');

class DB {
    private static $instance = null;
    private $animales = [];
    private $adoptantes = [];
    private $adopciones = [];
    private $ultimoIdAnimal = 0;
    private $ultimoIdAdoptante = 0;
    private $ultimoIdAdopcion = 0;

    private function __construct() {}

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new DB();
        }
        return self::$instance;
    }

    // === MÉTODOS PARA ANIMALES ===
    public function agregarAnimal(Animal $animal) {
        $this->ultimoIdAnimal++;
        $nuevoAnimal = new Animal($this->ultimoIdAnimal, $animal->getNombre(), $animal->getEspecie(), $animal->getRaza(), $animal->getEdad(), $animal->getSexo(), $animal->getCaracteristicasFisicas(), $animal->getFechaIngreso(), $animal->getEstado());
        $this->animales[] = $nuevoAnimal;
        return $nuevoAnimal;
    }
    public function getAnimales() {
        return $this->animales;
    }
    public function buscarAnimalPorId($id) {
        foreach ($this->animales as $animal) {
            if ($animal->getId() == $id) return $animal;
        }
        return null;
    }
    public function modificarAnimalPorId($id, $nuevosDatos) {
        $animal = $this->buscarAnimalPorId($id);
        if ($animal) {
            if (isset($nuevosDatos['nombre'])) $animal->setNombre($nuevosDatos['nombre']);
            if (isset($nuevosDatos['especie'])) $animal->setEspecie($nuevosDatos['especie']);
            if (isset($nuevosDatos['raza'])) $animal->setRaza($nuevosDatos['raza']);
            if (isset($nuevosDatos['edad'])) $animal->setEdad($nuevosDatos['edad']);
            if (isset($nuevosDatos['sexo'])) $animal->setSexo($nuevosDatos['sexo']);
            if (isset($nuevosDatos['caracteristicasFisicas'])) $animal->setCaracteristicasFisicas($nuevosDatos['caracteristicasFisicas']);
            if (isset($nuevosDatos['estado'])) $animal->setEstado($nuevosDatos['estado']);
            return true;
        }
        return false;
    }
    public function eliminarAnimal($id) {
        foreach ($this->animales as $key => $animal) {
            if ($animal->getId() == $id) {
                unset($this->animales[$key]);
                $this->animales = array_values($this->animales); // Reindexar
                return true;
            }
        }
        return false;
    }

    // === MÉTODOS PARA ADOPTANTES ===
    public function agregarAdoptante(Adoptante $adoptante) {
        $this->ultimoIdAdoptante++;
        $nuevoAdoptante = new Adoptante($this->ultimoIdAdoptante, $adoptante->getNombre(), $adoptante->getDni(), $adoptante->getDireccion(), $adoptante->getTelefono(), $adoptante->getEmail(), $adoptante->cumpleRequisitos());
        $this->adoptantes[] = $nuevoAdoptante;
        return $nuevoAdoptante;
    }
    public function getAdoptantes() {
        return $this->adoptantes;
    }
    public function buscarAdoptantePorId($id) {
        foreach ($this->adoptantes as $adoptante) {
            if ($adoptante->getId() == $id) return $adoptante;
        }
        return null;
    }
    public function modificarAdoptantePorId($id, $nuevosDatos) {
        $adoptante = $this->buscarAdoptantePorId($id);
        if ($adoptante) {
            if (isset($nuevosDatos['nombre'])) $adoptante->setNombre($nuevosDatos['nombre']);
            if (isset($nuevosDatos['dni'])) $adoptante->setDni($nuevosDatos['dni']);
            if (isset($nuevosDatos['direccion'])) $adoptante->setDireccion($nuevosDatos['direccion']);
            if (isset($nuevosDatos['telefono'])) $adoptante->setTelefono($nuevosDatos['telefono']);
            if (isset($nuevosDatos['email'])) $adoptante->setEmail($nuevosDatos['email']);
            if (isset($nuevosDatos['requisitosCumplidos'])) $adoptante->setRequisitosCumplidos($nuevosDatos['requisitosCumplidos']);
            return true;
        }
        return false;
    }
    public function eliminarAdoptante($id) {
        foreach ($this->adoptantes as $key => $adoptante) {
            if ($adoptante->getId() == $id) {
                unset($this->adoptantes[$key]);
                $this->adoptantes = array_values($this->adoptantes); // Reindexar
                return true;
            }
        }
        return false;
    }

    // === MÉTODOS PARA ADOPCIONES ===
    public function agregarAdopcion(Adopcion $adopcion) {
        $this->ultimoIdAdopcion++;
        $nuevaAdopcion = new Adopcion($this->ultimoIdAdopcion, $adopcion->getIdAnimal(), $adopcion->getIdAdoptante(), $adopcion->getFechaAdopcion());
        $this->adopciones[] = $nuevaAdopcion;
        return $nuevaAdopcion;
    }
    public function getAdopciones() {
        return $this->adopciones;
    }
    public function buscarAdopcionPorId($id) {
        foreach ($this->adopciones as $adopcion) {
            if ($adopcion->getIdAdopcion() == $id) return $adopcion;
        }
        return null;
    }
    public function modificarAdopcionPorId($id, $nuevosDatos) {
        $adopcion = $this->buscarAdopcionPorId($id);
        if ($adopcion) {
            if (isset($nuevosDatos['idAnimal'])) $adopcion->setIdAnimal($nuevosDatos['idAnimal']);
            if (isset($nuevosDatos['idAdoptante'])) $adopcion->setIdAdoptante($nuevosDatos['idAdoptante']);
            if (isset($nuevosDatos['fechaAdopcion'])) $adopcion->setFechaAdopcion($nuevosDatos['fechaAdopcion']);
            return true;
        }
        return false;
    }
    public function eliminarAdopcion($id) {
        foreach ($this->adopciones as $key => $adopcion) {
            if ($adopcion->getIdAdopcion() == $id) {
                unset($this->adopciones[$key]);
                $this->adopciones = array_values($this->adopciones); 
                return true;
            }
        }
        return false;
    }
}