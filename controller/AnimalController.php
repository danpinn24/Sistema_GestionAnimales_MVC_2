<?php
require_once __DIR__ . '/../model/AnimalModel.php';
require_once __DIR__ . '/../view/AnimalView.php';
require_once __DIR__ . '/../entidad/Animal.php';

class AnimalController {
    private $view;
    private $model;

    public function __construct() {
        $this->view = new AnimalView();
        $this->model = new AnimalModel();
    }

    public function registrar() {
        $datos = $this->view->pedirDatosRegistroAnimal();
        $nuevoAnimal = $this->model->agregarAnimal($datos);
        $this->view->mostrarMensajeExito("Animal '" . $nuevoAnimal->getNombre() . "' (ID: " . $nuevoAnimal->getId() . ") registrado con éxito.");
        $this->view->pedirEntrada("\nPresione ENTER para continuar...");
    }

    public function modificar() {
        $this->listar();
        $id = $this->view->pedirId("animal a modificar");
        $animal =$this->model->buscarAnimalPorId($id);

        if ($animal) {
            $nuevosDatos = $this->view->pedirDatosModificacion($animal);
            if ($this->model->modificarAnimalPorId($id, $nuevosDatos)) {
                $this->view->mostrarMensajeExito("Animal modificado con éxito.");
            } else {
                $this->view->mostrarMensajeError("No se pudo modificar el animal.");
            }
        } else {
            $this->view->mostrarMensajeError("No se encontró ningún animal con ese ID.");
        }
        $this->view->pedirEntrada("\nPresione ENTER para continuar...");
    }

    public function borrar() {
        $this->listar();
        $id = $this->view->pedirId("animal a borrar");
        $animal = $this->model->buscarAnimalPorId($id);

        if ($animal) {
            if ($this->view->pedirConfirmacionBorrado($animal->getNombre())) {
                if ($this->model->eliminarAnimal($id)) {
                    $this->view->mostrarMensajeExito("Animal '" . $animal->getNombre() . "' eliminado con éxito.");
                } else {
                    $this->view->mostrarMensajeError("No se pudo eliminar el animal.");
                }
            } else {
                $this->view->mostrarMensajeError("Operación cancelada.");
            }
        } else {
            $this->view->mostrarMensajeError("No se encontró ningún animal con ese ID.");
        }
        $this->view->pedirEntrada("\nPresione ENTER para continuar...");
    }

    public function listar() {
        $animales = $this->model->getTodos();
        $this->view->mostrarListaAnimales($animales);
        $this->view->pedirEntrada("\nPresione ENTER para continuar...");
    }

    public function verDetalles() {
        $this->listar();
        $id = $this->view->pedirId("animal para ver detalles");
        $animal = $this->model->buscarAnimalPorId($id);
        if ($animal) {
            $this->view->mostrarDetallesAnimal($animal);
        } else {
            $this->view->mostrarMensajeError("No se encontró ningún animal con ese ID.");
        }
        $this->view->pedirEntrada("\nPresione ENTER para continuar...");
    }
}