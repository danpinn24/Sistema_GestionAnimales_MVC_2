<?php
require_once __DIR__ . '/../model/AdopcionModel.php';
require_once __DIR__ . '/../model/AnimalModel.php';
require_once __DIR__ . '/../model/AdoptanteModel.php';
require_once __DIR__ . '/../view/AdopcionView.php';
require_once __DIR__ . '/../view/AnimalView.php';
require_once __DIR__ . '/../view/AdoptanteView.php';
require_once __DIR__ . '/../entidad/Adopcion.php';
require_once __DIR__ . '/../entidad/Animal.php';
require_once __DIR__ . '/../entidad/Adoptante.php';

class AdopcionController {
    private $view;
    private $adopcionModel;
    private $animalModel;
    private $adoptanteModel;
    private $animalView;
    private $adoptanteView;

    public function __construct() {
        $this->view = new AdopcionView();
        $this->adopcionModel = new AdopcionModel();
        $this->animalModel = new AnimalModel();
        $this->adoptanteModel = new AdoptanteModel();
        $this->animalView = new AnimalView();
        $this->adoptanteView = new AdoptanteView();
    }
    
    public function verAnimalesDisponibles(){
        $animales = $this->animalModel->getTodos();
        $listos = array_filter($animales, function($animal) {
            return strtolower($animal->getEstado()) === 'listo para adopcion';
        });

        if (empty($listos)) {
            $this->view->mostrarMensaje("No hay animales listos para adopción en este momento.");
        } else {
            $this->view->mostrarAnimalesDisponibles($listos);
        }
        $this->view->leerEntrada("\nPresione ENTER para continuar...");
    }

    public function verAdoptantesHabilitados(){
        $adoptantes = $this->adoptanteModel->getTodos();
        $habilitados = array_filter($adoptantes, function($adoptante) {
            return $adoptante->cumpleRequisitos();
        });

        if (empty($habilitados)) {
            $this->view->mostrarMensaje("No hay adoptantes habilitados para adopción en este momento.");
        } else {
            $this->view->mostrarAdoptantesHabilitados($habilitados);
        }
        $this->view->leerEntrada("\nPresione ENTER para continuar...");
    }
    
    public function realizarAdopcion() {
        $this->verAnimalesDisponibles();
        $idAnimal = intval($this->view->leerEntrada("Ingrese el ID del animal a adoptar: "));
        $animal = $this->animalModel->buscarAnimalPorId($idAnimal);

        if (!$animal) {
            $this->view->mostrarMensaje("❌ Animal no encontrado. Operación cancelada.");
            $this->view->leerEntrada("\nPresione ENTER para continuar...");
            return;
        }

        $this->verAdoptantesHabilitados();
        $idAdoptante = intval($this->view->leerEntrada("Ingrese el ID del adoptante: "));
        $adoptante = $this->adoptanteModel->buscarAdoptantePorId($idAdoptante);

        if (!$adoptante) {
            $this->view->mostrarMensaje("❌ Adoptante no encontrado. Operación cancelada.");
            $this->view->leerEntrada("\nPresione ENTER para continuar...");
            return;
        }
        
        if (strtolower($animal->getEstado()) !== 'listo para adopcion') {
            $this->view->mostrarMensaje("❌ El animal no está listo para adopción. Estado actual: {$animal->getEstado()}.");
            $this->view->leerEntrada("\nPresione ENTER para continuar...");
            return;
        }

        if (!$adoptante->cumpleRequisitos()) {
            $this->view->mostrarMensaje("❌ El adoptante no cumple con los requisitos para adoptar.");
            $this->view->leerEntrada("\nPresione ENTER para continuar...");
            return;
        }

        $fechaAdopcion = date("Y-m-d");
        $this->adopcionModel->agregarAdopcion($idAnimal, $idAdoptante, $fechaAdopcion);

        // Cambiar el estado del animal a 'adoptado'
        $this->animalModel->modificarAnimalPorId($idAnimal, ['estado' => 'adoptado']);

        $this->view->mostrarMensaje("✅ Adopción registrada con éxito.");
        $this->view->leerEntrada("\nPresione ENTER para continuar...");
    }

    public function modificarAdopcion() {
        $this->listarAdopciones();
        $id = intval($this->view->leerEntrada("\nIngrese el ID de la adopción a modificar: "));
        $adopcion = $this->adopcionModel->buscarAdopcionPorId($id);

        if ($adopcion) {
            $this->view->mostrarMensaje("Adopción encontrada.");
            $nuevosDatos = $this->view->pedirDatosModificacionAdopcion($adopcion);
            if (!empty($nuevosDatos)) {
                if ($this->adopcionModel->modificarAdopcionPorId($id, $nuevosDatos)) {
                    $this->view->mostrarMensaje("✅ Adopción modificada con éxito.");
                } else {
                    $this->view->mostrarMensaje("❌ No se pudo modificar la adopción.");
                }
            } else {
                $this->view->mostrarMensaje("No se realizaron cambios.");
            }
        } else {
            $this->view->mostrarMensaje("❌ Adopción no encontrada.");
        }
        $this->view->leerEntrada("\nPresione ENTER para continuar...");
    }

    public function borrarAdopcion() {
        $this->listarAdopciones();
        $id = intval($this->view->leerEntrada("\nIngrese el ID de la adopción a borrar: "));
        $adopcion = $this->adopcionModel->buscarAdopcionPorId($id);

        if ($adopcion) {
            $confirmacion = strtolower($this->view->leerEntrada("¿Está seguro de que desea eliminar la adopción (s/n)? "));
            if ($confirmacion === 's') {
                if ($this->adopcionModel->eliminarAdopcion($id)) {
                    $this->view->mostrarMensaje("✅ Adopción eliminada con éxito.");
                } else {
                    $this->view->mostrarMensaje("❌ No se pudo eliminar la adopción.");
                }
            } else {
                $this->view->mostrarMensaje("❌ Operación cancelada.");
            }
        } else {
            $this->view->mostrarMensaje("❌ Adopción no encontrada.");
        }
        $this->view->leerEntrada("\nPresione ENTER para continuar...");
    }
    
    public function listarAdopciones() {
        $adopciones = $this->adopcionModel->getTodos();
        if (empty($adopciones)) {
            $this->view->mostrarMensaje("\nNo hay adopciones registradas.");
        } else {
            $this->view->mostrarListaAdopciones($adopciones);
        }
        $this->view->leerEntrada("\nPresione ENTER para continuar...");
    }

    public function verDetallesAdopcion() {
        $this->listarAdopciones();
        $id = intval($this->view->leerEntrada("\nIngrese el ID de la adopción para ver detalles: "));
        $adopcion = $this->adopcionModel->buscarAdopcionPorId($id);

        if ($adopcion) {
            $animal = $this->animalModel->buscarAnimalPorId($adopcion->getIdAnimal());
            $adoptante = $this->adoptanteModel->buscarAdoptantePorId($adopcion->getIdAdoptante());
            $this->view->mostrarDetallesAdopcion($adopcion, $animal, $adoptante);
        } else {
            $this->view->mostrarMensaje("❌ Adopción no encontrada.");
        }
        $this->view->leerEntrada("\nPresione ENTER para continuar...");
    }
}
