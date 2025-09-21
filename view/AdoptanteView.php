<?php
class AdoptanteView {
    public function pedirEntrada($mensaje) {
        echo $mensaje;
        return trim(fgets(STDIN));
    }

    public function mostrarListaAdoptantes($adoptantes) {
        echo "===== Lista de Adoptantes =====" . PHP_EOL;
        if (empty($adoptantes)) {
            echo "No hay adoptantes registrados." . PHP_EOL;
        } else {
            foreach ($adoptantes as $adoptante) {
                echo $adoptante . PHP_EOL;
            }
        }
    }

    public function pedirDatosRegistroAdoptante() {
        echo "===== Registrar Nuevo Adoptante =====" . PHP_EOL;
        $datos = [];
        $datos['nombre'] = $this->pedirEntrada("Ingrese el nombre del adoptante: ");
        $datos['dni'] = $this->pedirEntrada("Ingrese el DNI del adoptante: ");
        $datos['direccion'] = $this->pedirEntrada("Ingrese la dirección: ");
        $datos['telefono'] = $this->pedirEntrada("Ingrese el teléfono: ");
        $datos['email'] = $this->pedirEntrada("Ingrese el email: ");

        do {
            $requisitos = strtolower($this->pedirEntrada("¿Cumple los requisitos para adoptar? (s/n): "));
            if ($requisitos === 's') {
                $datos['requisitosCumplidos'] = true;
            } elseif ($requisitos === 'n') {
                $datos['requisitosCumplidos'] = false;
            } else {
                echo "Entrada inválida. Por favor, ingrese 's' o 'n'." . PHP_EOL;
            }
        } while (!isset($datos['requisitosCumplidos']));

        return $datos;
    }
    
    public function mostrarDetallesAdoptante($adoptante) {
        echo "===== Perfil del Adoptante =====" . PHP_EOL;
        echo "ID: " . $adoptante->getId() . PHP_EOL;
        echo "Nombre: " . $adoptante->getNombre() . PHP_EOL;
        echo "DNI: " . $adoptante->getDni() . PHP_EOL;
        echo "Dirección: " . $adoptante->getDireccion() . PHP_EOL;
        echo "Teléfono: " . $adoptante->getTelefono() . PHP_EOL;
        echo "Email: " . $adoptante->getEmail() . PHP_EOL;
        echo "¿Requisitos cumplidos?: " . ($adoptante->cumpleRequisitos() ? 'Sí' : 'No') . PHP_EOL;
    }

    public function mostrarMensajeExito($mensaje) {
        echo "✅ " . $mensaje . PHP_EOL;
    }

    public function mostrarMensajeError($mensaje) {
        echo "❌ " . $mensaje . PHP_EOL;
    }

    public function pedirId($entidad) {
        return (int) $this->pedirEntrada("Ingrese el ID del {$entidad}: ");
    }
    
    public function pedirDatosModificacion($adoptante) {
        echo "Deje en blanco para mantener el valor actual." . PHP_EOL;
        $datos = [];
        $datos['nombre'] = $this->pedirEntrada("Nombre [{$adoptante->getNombre()}]: ");
        $datos['dni'] = $this->pedirEntrada("DNI [{$adoptante->getDni()}]: ");
        $datos['direccion'] = $this->pedirEntrada("Dirección [{$adoptante->getDireccion()}]: ");
        $datos['telefono'] = $this->pedirEntrada("Teléfono [{$adoptante->getTelefono()}]: ");
        $datos['email'] = $this->pedirEntrada("Email [{$adoptante->getEmail()}]: ");
        $req = $this->pedirEntrada("¿Requisitos cumplidos? (s/n) [".($adoptante->cumpleRequisitos() ? 'Sí' : 'No')."]: ");
        if (strtolower($req) === 's') $datos['requisitosCumplidos'] = true;
        if (strtolower($req) === 'n') $datos['requisitosCumplidos'] = false;
        
        return array_filter($datos, fn($valor) => $valor !== '' && $valor !== null);
    }

    public function pedirConfirmacionBorrado($nombre) {
        $respuesta = $this->pedirEntrada("¿Estás seguro/a de que querés borrar a '{$nombre}'? (s/n): ");
        return strtolower($respuesta) === 's';
    }
}