<?php
require_once __DIR__ . '/../model/AdoptanteModel.php';
require_once __DIR__ . '/../view/AdoptanteView.php';
require_once __DIR__ . '/../entidad/Adoptante.php';

class AdoptanteController {
    private $view;
    private $model;

    public function __construct() {
        $this->view = new AdoptanteView();
        $this->model = new AdoptanteModel();
    }

    public function registrar() {
        $datos = $this->view->pedirDatosRegistroAdoptante();
        $nuevoAdoptante = $this->model->agregarAdoptante(
            $datos['nombre'],
            $datos['dni'],
            $datos['direccion'],
            $datos['telefono'],
            $datos['email'],
            $datos['requisitosCumplidos']
        );
        $this->view->mostrarMensajeExito("Adoptante '" . $nuevoAdoptante->getNombre() . "' (ID: " . $nuevoAdoptante->getId() . ") registrado con éxito.");
        $this->view->pedirEntrada("\nPresione ENTER para continuar...");
    }

    public function modificar() {
        $this->listar();
        $id = $this->view->pedirId("adoptante a modificar");
        $adoptante = $this->model->buscarAdoptantePorId($id);

        if ($adoptante) {
            $nuevosDatos = $this->view->pedirDatosModificacion($adoptante);
            if ($this->model->modificarAdoptantePorId($id, $nuevosDatos)) {
                $this->view->mostrarMensajeExito("Adoptante modificado con éxito.");
            } else {
                $this->view->mostrarMensajeError("No se pudo modificar el adoptante.");
            }
        } else {
            $this->view->mostrarMensajeError("No se encontró ningún adoptante con ese ID.");
        }
        $this->view->pedirEntrada("\nPresione ENTER para continuar...");
    }

    public function borrar() {
        $this->listar();
        $id = $this->view->pedirId("adoptante a borrar");
        $adoptante = $this->model->buscarAdoptantePorId($id);

        if ($adoptante) {        
            if ($this->view->pedirConfirmacionBorrado($adoptante->getNombre())) {
                if ($this->model->eliminarAdoptante($id)) {
                    $this->view->mostrarMensajeExito("Adoptante '" . $adoptante->getNombre() . "' eliminado con éxito.");
                } else {
                    $this->view->mostrarMensajeError("No se pudo eliminar el adoptante.");
                }
            } else {
                $this->view->mostrarMensajeError("Operación cancelada.");
            }
        } else {
            $this->view->mostrarMensajeError("No se encontró ningún adoptante con ese ID.");
        }
        $this->view->pedirEntrada("\nPresione ENTER para continuar...");
    }

    public function listar() {
        $adoptantes = $this->model->getTodos();
        $this->view->mostrarListaAdoptantes($adoptantes);
        $this->view->pedirEntrada("\nPresione ENTER para continuar...");
    }

    public function verDetalles() {
        $this->listar();
        $id = $this->view->pedirId("adoptante para ver detalles");
        $adoptante = $this->model->buscarAdoptantePorId($id);
        if ($adoptante) {
            $this->view->mostrarDetallesAdoptante($adoptante);
        } else {
            $this->view->mostrarMensajeError("No se encontró un adoptante con ese ID.");
        }
        $this->view->pedirEntrada("\nPresione ENTER para continuar...");
    }
}